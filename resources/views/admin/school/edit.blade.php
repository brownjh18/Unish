@php
    $data = $tenant->data ?? [];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="School profile"
        subtitle="Keep your school's public details accurate and up to date."
        icon="fa-building-columns"
        eyebrow="School workspace"
    >
        @if ($tenant)
            <x-ui.badge :tone="$tenant->verification_status === 'verified' ? 'success' : 'warning'" dot>
                {{ ucfirst($tenant->verification_status ?? 'pending') }}
            </x-ui.badge>
        @endif
    </x-ui.page-header>

    @if (! $tenant)
        <x-ui.card>
            <x-ui.empty-state icon="fa-building-columns" title="No school linked" message="Your account is not linked to a school tenant yet. Contact the platform team." />
        </x-ui.card>
    @else
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <div class="xl:col-span-2">
                <x-ui.card title="School details" subtitle="These details appear on your portal and communications." icon="fa-pen-to-square">
                    <form method="POST" action="{{ route('admin.school.update') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label class="field-label">School name</label>
                                <input type="text" value="{{ $tenant->school_name }}" class="field-input bg-slate-50 dark:bg-neutral-800/60 cursor-not-allowed" readonly disabled>
                                <p class="mt-1.5 text-xs text-slate-400">School name can only be changed by submitting an appeal to the super admin.</p>
                            </div>
                            <x-ui.input name="motto" label="Motto" :value="$data['motto'] ?? ''" placeholder="Knowledge is power" />
                            <x-ui.input name="email" type="email" label="School email" :value="$tenant->email" />
                            <x-ui.input name="phone" label="Phone number" :value="$tenant->phone" />
                            <x-ui.input name="website" type="url" label="Website" :value="$tenant->website" placeholder="https://" />
                            <x-ui.input name="address" label="Address" :value="$tenant->address" />
                            <div class="sm:col-span-2">
                                <x-ui.input name="student_number_format" label="Student/Staff number format" :value="$data['student_number_format'] ?? '{C}/{YYYY}/{ROLE}/{SEQ:4}'" placeholder="{C}/{YYYY}/{ROLE}/{SEQ:4}" />
                                <p class="mt-1.5 text-xs text-slate-400">Format example: <span class="font-semibold">{C}/{YYYY}/{ROLE}/{SEQ:4}</span>. Placeholders: {C} school code, {YYYY}/{YY} year, {ROLE} (STU/TCH), {SEQ:4}/{SEQ:3}/{SEQ} sequence. Existing numbers stay permanent.</p>
                                @php
                                    $schoolCode = $data['school_code'] ?? '';
                                    if (! $schoolCode) {
                                        $parts = preg_split('/\s+/', trim((string)($tenant->school_name ?? 'SCH')));
                                        $schoolCode = '';
                                        foreach ($parts as $part) { $clean = preg_replace('/[^A-Za-z0-9]/', '', $part); if ($clean !== '') $schoolCode .= strtoupper(substr($clean,0,1)); }
                                        $schoolCode = substr($schoolCode ?: 'SCH', 0, 4);
                                    }
                                @endphp
                                <p class="mt-1 text-xs text-slate-500">School code: <span class="font-semibold">{{ $schoolCode }}</span> <span class="text-slate-400">(used in {SCHOOL})</span></p>
                            </div>
                        </div>

                        <div>
                            <label for="logo" class="field-label">School logo</label>
                            <div class="flex items-center gap-4">
                                @if ($tenant->logo)
                                    <img src="{{ Storage::disk('public')->url($tenant->logo) }}" alt="School logo" class="h-14 w-14 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-neutral-700">
                                @else
                                    <span class="icon-tile h-14 w-14 text-lg"><i class="fas fa-school"></i></span>
                                @endif
                                <input id="logo" name="logo" type="file" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-slate-700 dark:text-neutral-400 dark:file:bg-slate-800 dark:file:text-slate-200">
                            </div>
                            @error('logo')<p class="field-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                            <x-ui.button :href="route('admin.dashboard')" variant="secondary">Cancel</x-ui.button>
                            <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                        </div>
                    </form>
                </x-ui.card>
            </div>

            <div class="space-y-6">
                <x-ui.card title="School snapshot" icon="fa-circle-info">
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500 dark:text-neutral-400">Tenant ID</dt>
                            <dd class="truncate font-mono text-xs font-semibold">{{ $tenant->id }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500 dark:text-neutral-400">School level</dt>
                            <dd class="font-semibold">{{ ucfirst($tenant->school_level ?? '—') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500 dark:text-neutral-400">Category</dt>
                            <dd class="font-semibold">{{ ucfirst($tenant->school_category ?? '—') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500 dark:text-neutral-400">Domain</dt>
                            <dd class="truncate font-semibold">{{ $tenant->domain ?: '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500 dark:text-neutral-400">Joined</dt>
                            <dd class="font-semibold">{{ $tenant->created_at?->format('M d, Y') }}</dd>
                        </div>
                    </dl>
                </x-ui.card>

                @php $nameReq = $data['name_change_request'] ?? null; @endphp
                <x-ui.card title="School name change" subtitle="Appeal to super admin" icon="fa-file-signature">
                    @if ($nameReq && ($nameReq['status'] ?? '') === 'pending')
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                            <p class="font-semibold">Pending approval</p>
                            <p class="mt-1 text-xs">Requested: {{ $nameReq['requested_name'] ?? '' }}</p>
                            <p class="mt-1 text-xs">Reason: {{ $nameReq['reason'] ?? '' }}</p>
                        </div>
                    @elseif ($nameReq && ($nameReq['status'] ?? '') === 'approved')
                        <div class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                            <p class="font-semibold">Approved</p>
                            <p class="mt-1 text-xs">School name updated to {{ $nameReq['requested_name'] ?? $tenant->school_name }}.</p>
                        </div>
                    @elseif ($nameReq && ($nameReq['status'] ?? '') === 'rejected')
                        <div class="mb-3 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                            <p class="font-semibold">Rejected</p>
                            <p class="mt-1 text-xs">Your previous request was rejected. You can submit a new appeal.</p>
                        </div>
                    @endif

                    @if (! $nameReq || ($nameReq['status'] ?? '') !== 'pending')
                        <form method="POST" action="{{ route('admin.school.name-change-request') }}" class="space-y-3">
                            @csrf
                            <div>
                                <label class="field-label">Requested school name</label>
                                <input name="requested_school_name" type="text" class="field-input" value="{{ old('requested_school_name') }}" required maxlength="255" placeholder="New school name">
                            </div>
                            <div>
                                <label class="field-label">Reason for change</label>
                                <textarea name="reason" class="field-input min-h-[90px]" required maxlength="1000" placeholder="Explain why the school name should change">{{ old('reason') }}</textarea>
                            </div>
                            <x-ui.button type="submit" variant="primary" size="sm" icon="fa-paper-plane">Submit appeal</x-ui.button>
                        </form>
                    @endif
                </x-ui.card>

                <x-ui.card title="Need a change?" subtitle="Some settings are managed by the platform team." icon="fa-life-ring">
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">To change your domain, plan or verification status, contact Unish support.</p>
                    <x-slot name="footer">
                        <x-ui.button :href="route('support.index')" variant="soft" size="sm" icon="fa-headset">Contact support</x-ui.button>
                    </x-slot>
                </x-ui.card>
            </div>
        </div>
    @endif
</x-app-layout>
