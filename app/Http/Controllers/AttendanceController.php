<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        abort_unless(in_array($user->role, ['admin', 'superadmin', 'teacher', 'student']), 403);

        if ($user->role === 'student') {
            return redirect()->route('attendance.student');
        }

        $date = $request->get('date', now()->toDateString());
        $query = Attendance::with(['user', 'student', 'schoolClass'])
            ->whereDate('date', $date)
            ->orderByDesc('check_in_at');

        if ($user->role === 'teacher') {
            $classIds = SchoolClass::where('teacher_id', $user->id)->pluck('id')
                ->merge(\App\Models\Course::where(function($q) use ($user){
                    $q->where('teacher_id',$user->id)->orWhere('co_teacher_id',$user->id);
                })->whereNotNull('class_id')->pluck('class_id'))
                ->unique()->values();
            $query->where(function($q) use ($classIds, $user) {
                $q->whereIn('class_id', $classIds)
                  ->orWhereHas('user', function($uq) use ($classIds) {
                      $uq->where('role','student')->whereHas('classes', fn($cq)=>$cq->whereIn('school_classes.id',$classIds));
                  });
            });
        }

        $records = $query->paginate(50)->withQueryString();
        $summary = [
            'total' => (clone $query)->count(),
            'present' => (clone $query)->whereNotNull('check_in_at')->count(),
            'checked_out' => (clone $query)->whereNotNull('check_out_at')->count(),
            'on_site' => (clone $query)->whereNotNull('check_in_at')->whereNull('check_out_at')->count(),
        ];

        return view('attendance.index', compact('records', 'date', 'summary'));
    }

    public function scanPage()
    {
        $this->authorizeAdmin();
        return view('attendance.scan');
    }

    public function scan(Request $request)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'token' => 'nullable|string|max:128',
            'student_number' => 'nullable|string|max:64',
        ]);

        $token = trim((string)($data['token'] ?? ''));
        $studentNumber = trim((string)($data['student_number'] ?? ''));
        if ($token === '' && $studentNumber === '') {
            return response()->json(['ok'=>false,'status'=>'error','message'=>'Provide a QR code or student number.'], 422);
        }

        $person = null;
        if ($studentNumber !== '') {
            $person = User::where('student_number', $studentNumber)->first();
        }
        if (! $person && $token !== '') {
            $person = User::where('attendance_qr_token', $token)->first();
        }
        if (! $person) {
            return response()->json(['ok'=>false,'status'=>'error','message'=>'Unknown QR code or student number. This person is not registered.'], 404);
        }
        if (! in_array($person->role, ['student','teacher'])) {
            return response()->json(['ok'=>false,'status'=>'error','message'=>'This QR code is not valid for attendance.'], 422);
        }

        $today = now()->toDateString();
        $classId = $this->resolveClassId($person);

        $attendance = Attendance::where('student_id', $person->id)->whereDate('date', $today)->first();
        if (! $attendance) {
            $attendance = Attendance::create([
                'tenant_id' => $person->tenant_id,
                'class_id' => $classId,
                'student_id' => $person->id,
                'user_id' => $person->id,
                'teacher_id' => auth()->id(),
                'date' => $today,
                'status' => now()->format('H:i') > '08:15' ? 'late' : 'present',
                'check_in_at' => now(),
                'check_in_method' => 'qr',
            ]);
            return response()->json([
                'ok' => true,
                'status' => 'checked_in',
                'message' => $person->name.' checked in at '.now()->format('H:i').'.',
                'person' => ['name'=>$person->name,'role'=>$person->role],
                'time' => now()->format('H:i'),
            ]);
        }

        if ($attendance->check_in_at && ! $attendance->check_out_at) {
            $attendance->update([
                'check_out_at' => now(),
                'check_out_method' => 'qr',
            ]);
            return response()->json([
                'ok' => true,
                'status' => 'checked_out',
                'message' => $person->name.' checked out at '.now()->format('H:i').'.',
                'person' => ['name'=>$person->name,'role'=>$person->role],
                'time' => now()->format('H:i'),
            ]);
        }

        if ($attendance->check_in_at && $attendance->check_out_at) {
            return response()->json([
                'ok' => true,
                'status' => 'complete',
                'message' => $person->name.' has already checked in and out today.',
                'person' => ['name'=>$person->name,'role'=>$person->role],
                'check_in' => optional($attendance->check_in_at)->format('H:i'),
                'check_out' => optional($attendance->check_out_at)->format('H:i'),
            ]);
        }

        // Has row but no check_in_at (legacy/manual) - treat as check in
        $attendance->update([
            'check_in_at' => now(),
            'check_in_method' => 'qr',
            'status' => $attendance->status ?: 'present',
        ]);
        return response()->json([
            'ok' => true,
            'status' => 'checked_in',
            'message' => $person->name.' checked in at '.now()->format('H:i').'.',
            'person' => ['name'=>$person->name,'role'=>$person->role],
            'time' => now()->format('H:i'),
        ]);
    }

    public function student()
    {
        $user = auth()->user();
        $records = Attendance::with('schoolClass')
            ->where(function($q) use ($user) {
                $q->where('student_id', $user->id)->orWhere('user_id', $user->id);
            })
            ->orderByDesc('date')
            ->paginate(30);

        return view('attendance.student', compact('records'));
    }

    public function export(Request $request)
    {
        $this->authorizeAdmin();
        $query = Attendance::with(['student', 'user', 'schoolClass'])->orderByDesc('date');
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Name', 'Role', 'Class', 'Check in', 'Check out', 'Status', 'Notes']);
            foreach ($query->cursor() as $r) {
                $person = $r->user ?: $r->student;
                fputcsv($out, [
                    optional($r->date)->toDateString(),
                    $person->name ?? '',
                    $person->role ?? '',
                    $r->schoolClass->name ?? '',
                    optional($r->check_in_at)->format('H:i'),
                    optional($r->check_out_at)->format('H:i'),
                    $r->status,
                    $r->notes,
                ]);
            }
            fclose($out);
        }, 'attendance.csv', ['Content-Type' => 'text/csv']);
    }

    private function authorizeAdmin(): void
    {
        abort_unless(in_array(auth()->user()->role, ['admin', 'superadmin']), 403);
    }

    private function resolveClassId(User $person): ?int
    {
        if ($person->role === 'student') {
            $class = $person->classes()->first();
            if ($class) return $class->id;
        } else {
            $class = SchoolClass::where('teacher_id', $person->id)->first();
            if ($class) return $class->id;
            $course = \App\Models\Course::where(function($q) use ($person){
                $q->where('teacher_id',$person->id)->orWhere('co_teacher_id',$person->id);
            })->whereNotNull('class_id')->first();
            if ($course) return $course->class_id;
        }
        // fallback: any class in tenant (attendance table may require class_id)
        return SchoolClass::where('tenant_id', $person->tenant_id)->value('id');
    }
}
