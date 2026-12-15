<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Basic counts
        $totalStudents = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'student')->count();
        $totalTeachers = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();
        $totalCourses = Course::count();

        // Recent activity
        $recentAssignments = \App\Models\Assignment::with('course')->latest()->take(5)->get();
        $recentExams = \App\Models\Exam::with('course')->latest()->take(5)->get();

        // Pending assignments and exams
        $pendingAssignments = \App\Models\Assignment::where('due_date', '>', now())->count();
        $overdueAssignments = \App\Models\Assignment::where('due_date', '<', now())->count();

        // Payment statistics
        $totalRevenue = \App\Models\Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = \App\Models\Invoice::where('status', 'pending')->sum('amount');

        // Student performance overview
        $topPerformingStudents = \App\Models\AssignmentSubmission::selectRaw('student_id, AVG(grade) as avg_grade')
            ->whereNotNull('grade')
            ->groupBy('student_id')
            ->orderBy('avg_grade', 'desc')
            ->take(5)
            ->with('student')
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalCourses',
            'recentAssignments',
            'recentExams',
            'pendingAssignments',
            'overdueAssignments',
            'totalRevenue',
            'pendingPayments',
            'topPerformingStudents'
        ));
    }

    // User Management
    public function users(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $tenantId = auth()->user()->tenant_id;
        $query = User::query()->where('tenant_id', $tenantId);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->get('role'));
        }

        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            default => $query->orderByDesc('created_at'),
        };

        $users = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => User::where('tenant_id', $tenantId)->count(),
            'students' => User::where('tenant_id', $tenantId)->where('role', 'student')->count(),
            'teachers' => User::where('tenant_id', $tenantId)->where('role', 'teacher')->count(),
            'admins' => User::where('tenant_id', $tenantId)->whereIn('role', ['admin', 'superadmin'])->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function createUser()
    {
        $this->authorize('create', User::class);

        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $this->authorize('create', User::class);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,teacher,student',
            'phone_number' => 'nullable|string|max:30',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone_number' => $request->phone_number,
            'email_verified_at' => now(),
            'tenant_id' => auth()->user()->tenant_id,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function editUser(User $user)
    {
        $this->authorize('update', $user);

        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorize('update', $user);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,teacher,student',
            'phone_number' => 'nullable|string|max:30',
        ]);

        $user->update($request->only(['name', 'email', 'role', 'phone_number']));

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        $this->authorize('delete', $user);
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account.');
        }
        \App\Support\Audit::log('user.deleted', $user, $user->toArray(), []);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    // Class Management
    public function classes()
    {
        $this->authorize('viewAny', SchoolClass::class);
        $classes = SchoolClass::with(['teacher', 'streams'])
            ->withCount(['students', 'courses'])
            ->orderBy('name')
            ->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function createClass()
    {
        $this->authorize('create', SchoolClass::class);
        $teachers = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'teacher')->get();

        return view('admin.classes.create', compact('teachers'));
    }

    public function storeClass(Request $request)
    {
        $this->authorize('create', SchoolClass::class);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:users,id',
        ]);

        SchoolClass::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }

    public function editClass(SchoolClass $class)
    {
        $this->authorize('update', $class);
        $teachers = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'teacher')->get();

        return view('admin.classes.edit', compact('class', 'teachers'));
    }

    public function updateClass(Request $request, SchoolClass $class)
    {
        $this->authorize('update', $class);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_id' => 'required|exists:users,id',
        ]);

        $class->update($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully.');
    }

    public function deleteClass(SchoolClass $class)
    {
        $this->authorize('delete', $class);
        $class->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully.');
    }

    // Course Management
    public function courses()
    {
        $this->authorize('viewAny', Course::class);
        $courses = Course::with('schoolClass', 'teacher', 'coTeacher')
            ->withCount(['assignments', 'students'])
            ->orderBy('name')
            ->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function createCourse()
    {
        $this->authorize('create', Course::class);
        $classes = SchoolClass::all();
        $teachers = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'teacher')->get();

        return view('admin.courses.create', compact('classes', 'teachers'));
    }

    public function storeCourse(Request $request)
    {
        $this->authorize('create', Course::class);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'required|exists:users,id',
            'co_teacher_id' => 'nullable|exists:users,id|different:teacher_id',
            'curriculum' => 'nullable|string|max:255',
            'is_compulsory' => 'nullable|boolean',
        ]);

        Course::create([
            'name' => $request->name,
            'description' => $request->description,
            'class_id' => $request->class_id,
            'teacher_id' => $request->teacher_id,
            'co_teacher_id' => $request->co_teacher_id ?: null,
            'curriculum' => $request->curriculum,
            'is_compulsory' => $request->boolean('is_compulsory'),
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function editCourse(Course $course)
    {
        $this->authorize('update', $course);
        $classes = SchoolClass::all();
        $teachers = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'teacher')->get();

        return view('admin.courses.edit', compact('course', 'classes', 'teachers'));
    }

    public function updateCourse(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'required|exists:users,id',
            'co_teacher_id' => 'nullable|exists:users,id|different:teacher_id',
            'curriculum' => 'nullable|string|max:255',
            'is_compulsory' => 'nullable|boolean',
        ]);

        $course->update([
            'name' => $request->name,
            'description' => $request->description,
            'class_id' => $request->class_id,
            'teacher_id' => $request->teacher_id,
            'co_teacher_id' => $request->co_teacher_id ?: null,
            'curriculum' => $request->curriculum,
            'is_compulsory' => $request->boolean('is_compulsory'),
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    public function deleteCourse(Course $course)
    {
        $this->authorize('delete', $course);
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully.');
    }

    public function showCourse(Course $course)
    {
        $this->authorize('view', $course);
        $course->load(['schoolClass', 'teacher', 'coTeacher', 'students', 'assignments']);

        $enrolledIds = $course->students->pluck('id');
        $availableStudents = User::where('tenant_id', auth()->user()->tenant_id)
            ->where('role', 'student')
            ->when($course->class_id, fn ($q) => $q->whereHas('classes', fn ($c) => $c->where('school_classes.id', $course->class_id)))
            ->whereNotIn('id', $enrolledIds)
            ->orderBy('name')
            ->get();

        $allSchoolStudents = User::where('tenant_id', auth()->user()->tenant_id)
            ->where('role', 'student')
            ->whereNotIn('id', $enrolledIds)
            ->orderBy('name')
            ->get();

        return view('admin.courses.show', compact('course', 'availableStudents', 'allSchoolStudents'));
    }

    public function enrollCourseStudent(Request $request, Course $course)
    {
        $this->authorize('update', $course);
        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $student = User::where('id', $validated['student_id'])
            ->where('tenant_id', auth()->user()->tenant_id)
            ->where('role', 'student')
            ->firstOrFail();

        $course->students()->syncWithoutDetaching([$student->id]);

        return redirect()->route('admin.courses.show', $course)->with('success', $student->name.' enrolled successfully.');
    }

    public function unenrollCourseStudent(Course $course, User $student)
    {
        $this->authorize('update', $course);
        abort_unless($student->tenant_id === auth()->user()->tenant_id, 403);

        $course->students()->detach($student->id);

        return redirect()->route('admin.courses.show', $course)->with('success', $student->name.' removed from course.');
    }

    // School profile
    public function school()
    {
        $tenant = \App\Models\Tenant::with('domains')->find(auth()->user()->tenant_id);
        $nameChangeRequests = \App\Models\SchoolNameChangeRequest::where('tenant_id', auth()->user()->tenant_id)
            ->latest()->take(10)->get();

        return view('admin.school.edit', compact('tenant', 'nameChangeRequests'));
    }

    public function updateSchool(Request $request)
    {
        $tenant = \App\Models\Tenant::findOrFail(auth()->user()->tenant_id);

        $data = $request->validate([
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'motto' => 'nullable|string|max:255',
            'student_number_format' => 'nullable|string|max:64',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $logoPath = $tenant->logo;
        if ($request->hasFile('logo')) {
            if ($tenant->logo && \Storage::disk('public')->exists($tenant->logo)) {
                \Storage::disk('public')->delete($tenant->logo);
            }
            $logoPath = $request->file('logo')->store('school-logos', 'public');
        }

        $newData = array_merge($tenant->data ?? [], [
                'address' => $data['address'] ?? null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'website' => $data['website'] ?? null,
                'motto' => $data['motto'] ?? null,
                'student_number_format' => $data['student_number_format'] ?? null,
                'updated_at' => now()->toDateTimeString(),
            ]);
        if (empty($newData['school_code'])) {
            $parts = preg_split('/\s+/', trim((string)($data['school_name'] ?? 'SCH')));
            $code = '';
            foreach ($parts as $part) { $clean = preg_replace('/[^A-Za-z0-9]/', '', $part); if ($clean !== '') $code .= strtoupper(substr($clean,0,1)); }
            $newData['school_code'] = substr($code ?: 'SCH', 0, 4);
        }
        $tenant->update([
            'logo' => $logoPath,
            'data' => $newData,
        ]);

        return redirect()->route('admin.school.edit')->with('success', 'School profile updated successfully.');
    }



    public function submitSchoolNameChangeRequest(Request $request)
    {
        $tenant = \App\Models\Tenant::findOrFail(auth()->user()->tenant_id);
        $data = $request->validate([
            'requested_name' => 'required|string|max:255',
            'reason' => 'required|string|max:2000',
        ]);

        $pending = \App\Models\SchoolNameChangeRequest::where('tenant_id', $tenant->id)
            ->where('status', 'pending')->exists();
        if ($pending) {
            return back()->withErrors(['requested_name' => 'You already have a pending school name change appeal.'])->withInput();
        }

        \App\Models\SchoolNameChangeRequest::create([
            'tenant_id' => $tenant->id,
            'requested_by' => auth()->id(),
            'current_name' => $tenant->school_name,
            'requested_name' => $data['requested_name'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'School name change appeal submitted to super admin.');
    }
    // Announcements
    public function announcements()
    {
        $announcements = \App\Models\Announcement::with('author')->latest()->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:5000',
            'audience' => 'required|in:all,teachers,students',
        ]);

        \App\Models\Announcement::create([
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'body' => $data['body'],
            'audience' => $data['audience'],
            'published_at' => now(),
        ]);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement published successfully.');
    }

    public function destroyAnnouncement(\App\Models\Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement deleted.');
    }

    // Reports
    public function reports()
    {
        $totalStudents = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'student')->count();
        $totalTeachers = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'teacher')->count();
        $totalClasses = SchoolClass::count();
        $totalCourses = Course::count();
        $totalAssignments = \App\Models\Assignment::count();
        $submitted = \App\Models\AssignmentSubmission::whereIn('status', ['submitted', 'graded'])->count();
        $graded = \App\Models\AssignmentSubmission::whereNotNull('grade')->count();
        $assignmentAverage = \App\Models\AssignmentSubmission::whereNotNull('grade')->avg('grade');
        $totalExams = \App\Models\Exam::count();
        $examResultsCount = \App\Models\ExamResult::whereNotNull('marks_obtained')->count();
        $examAverage = \App\Models\ExamResult::whereNotNull('marks_obtained')
            ->with('exam:id,total_marks')
            ->get()
            ->map(function ($r) {
                $total = $r->exam->total_marks ?? 0;

                return $total > 0 ? ($r->marks_obtained / $total) * 100 : null;
            })
            ->filter(fn ($v) => $v !== null)
            ->avg();
        $averageGrade = collect([$assignmentAverage, $examAverage])->filter(fn ($v) => $v !== null)->avg();
        $attendanceRate = null;

        try {
            $attendanceTotal = \App\Models\Attendance::count();
            $attendancePresent = \App\Models\Attendance::whereIn('status', ['present', 'late'])->count();
            $attendanceRate = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100, 1) : null;
        } catch (\Throwable $e) {
            $attendanceRate = null;
        }

        $classBreakdown = SchoolClass::withCount(['students', 'courses'])->orderBy('name')->get();

        return view('admin.reports.index', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalCourses',
            'totalAssignments',
            'submitted',
            'graded',
            'assignmentAverage',
            'totalExams',
            'examResultsCount',
            'examAverage',
            'averageGrade',
            'attendanceRate',
            'classBreakdown'
        ));
    }

    public function logs()
    {
        $tenantId = auth()->user()->tenant_id;

        $logs = \App\Models\AuditLog::with('user')
            ->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)
                    ->orWhereHas('user', function ($uq) use ($tenantId) {
                        $uq->where('tenant_id', $tenantId);
                    });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.logs.index', compact('logs'));
    }

    // Grading Scales
    public function gradingScales()
    {
        return redirect()->route('admin.grading.index');
    }

    public function createGradingScale()
    {
        return redirect()->route('admin.grading.create');
    }

    public function storeGradingScale(Request $request)
    {
        return redirect()->route('admin.grading.index');
    }

    // Analytics
    public function analytics()
    {
        // User Analytics
        $totalStudents = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'student')->count();
        $totalTeachers = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'teacher')->count();
        $totalAdmins = User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'admin')->count();

        // Academic Analytics
        $totalClasses = SchoolClass::count();
        $totalCourses = Course::count();
        $totalAssignments = \App\Models\Assignment::count();
        $totalExams = \App\Models\Exam::count();

        // Assignment Analytics
        $submittedAssignments = \App\Models\AssignmentSubmission::where('status', 'submitted')->count();
        $gradedAssignments = \App\Models\AssignmentSubmission::whereNotNull('grade')->count();
        $averageGrade = \App\Models\AssignmentSubmission::whereNotNull('grade')->avg('grade');

        // Financial Analytics
        $totalRevenue = \App\Models\Payment::where('status', 'completed')->sum('amount');
        $monthlyRevenue = \App\Models\Payment::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        $pendingPayments = \App\Models\Invoice::where('status', 'pending')->sum('amount');

        // Library Analytics
        $totalResources = \App\Models\LibraryResource::count();
        $totalBorrows = 0; // Would need a borrow tracking system

        // Performance Analytics
        $topCourses = \App\Models\Course::withCount('assignments')
            ->orderBy('assignments_count', 'desc')
            ->take(5)
            ->get();

        $classPerformance = \App\Models\SchoolClass::with(['students' => function ($query) {
            $query->with(['assignmentSubmissions' => function ($q) {
                $q->whereNotNull('grade');
            }]);
        }])->get()->map(function ($class) {
            $avgGrade = $class->students->flatMap->assignmentSubmissions->avg('grade');

            return [
                'class' => $class,
                'average_grade' => $avgGrade,
                'student_count' => $class->students->count(),
            ];
        });

        // Monthly trends (last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyData[] = [
                'month' => $date->format('M Y'),
                'students' => User::where('tenant_id', auth()->user()->tenant_id)->where('role', 'student')
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count(),
                'revenue' => \App\Models\Payment::where('status', 'completed')
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('amount'),
            ];
        }

        return view('admin.analytics', compact(
            'totalStudents',
            'totalTeachers',
            'totalAdmins',
            'totalClasses',
            'totalCourses',
            'totalAssignments',
            'totalExams',
            'submittedAssignments',
            'gradedAssignments',
            'averageGrade',
            'totalRevenue',
            'monthlyRevenue',
            'pendingPayments',
            'totalResources',
            'topCourses',
            'classPerformance',
            'monthlyData'
        ));
    }

    // Library
    public function library()
    {
        $resources = \App\Http\Controllers\LibraryController::accessibleQuery(auth()->user())->with('uploader')->latest()->get();
        return view('admin.library.index', compact('resources'));
    }
    public function createLibraryResource()
    {
        return view('admin.library.create');
    }
    public function storeLibraryResource(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,mp4,webm,mov,avi,mkv,mp3,wav,jpg,jpeg,png,gif,webp|max:51200',
        ]);
        $file = $request->file('file');
        $path = $file->store('library', 'public');
        \App\Models\LibraryResource::create([
            'tenant_id' => auth()->user()->tenant_id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'],
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
            'is_public' => true,
            'is_global' => false,
        ]);
        return redirect()->route('admin.library.index')->with('success', 'Resource uploaded.');
    }
    public function showLibraryResource(\App\Models\LibraryResource $resource)
    {
        $this->authorize('view', $resource);
        $resource->load('uploader');
        return view('admin.library.show', compact('resource'));
    }
    public function destroyLibraryResource(\App\Models\LibraryResource $resource)
    {
        $this->authorize('delete', $resource);
        if ($resource->file_path && \Storage::disk('public')->exists($resource->file_path)) \Storage::disk('public')->delete($resource->file_path);
        $resource->delete();
        return redirect()->route('admin.library.index')->with('success', 'Resource deleted.');
    }

}
