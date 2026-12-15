@props([
    'title' => 'Report',
    'subtitle' => null,
    'student' => null,
    'meta' => [],
])
@php
    $tenant = auth()->user()?->tenant;
    $schoolName = $tenant?->school_name ?? config('app.name', 'Unish');
    $schoolAddress = $tenant?->address ?? '';
    $schoolPhone = $tenant?->phone ?? '';
    $schoolEmail = $tenant?->email ?? ($tenant?->data['school_email'] ?? '');
    $logo = $tenant?->logo ? asset('storage/'.$tenant->logo) : asset('favicon.svg');
@endphp
<div {{ $attributes->merge(['class' => 'print-only mb-6 border-b-2 border-slate-800 pb-4']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="flex items-center gap-4">
            <img src="{{ $logo }}" alt="Logo" class="h-16 w-16 rounded-lg object-contain">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Unish School Portal</p>
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $schoolName }}</h1>
                <p class="text-xs text-slate-600">
                    {{ collect([$schoolAddress, $schoolPhone, $schoolEmail])->filter()->implode(' ? ') }}
                </p>
            </div>
        </div>
        <div class="text-right text-xs text-slate-600">
            <p class="text-lg font-bold text-slate-900">{{ $title }}</p>
            @if($subtitle)<p>{{ $subtitle }}</p>@endif
            <p>Generated: {{ now()->format('M d, Y H:i') }}</p>
            @foreach($meta as $k => $v)
                <p><span class="font-semibold">{{ $k }}:</span> {{ $v }}</p>
            @endforeach
        </div>
    </div>
    @if($student)
        <div class="mt-4 flex items-center gap-4 rounded-lg border border-slate-200 bg-slate-50 p-3">
            @php $photo = $student->profile_picture_url ?? null; @endphp
            @if($photo)
                <img src="{{ $photo }}" alt="{{ $student->name }}" class="h-16 w-16 rounded-full object-cover border border-slate-300">
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-700 text-xl font-bold text-white">{{ strtoupper(mb_substr($student->name,0,1)) }}</div>
            @endif
            <div class="text-sm">
                <p class="text-base font-bold text-slate-900">{{ $student->name }}</p>
                <p class="text-slate-600">{{ $student->email }}</p>
                <p class="text-slate-600">
                    {{ $student->student_id ? 'ID: '.$student->student_id.' ? ' : '' }}
                    {{ $student->phone_number ? 'Phone: '.$student->phone_number : '' }}
                </p>
            </div>
        </div>
    @endif
</div>
