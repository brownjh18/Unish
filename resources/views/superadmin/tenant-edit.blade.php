@php
    $isSuspended = (bool) ($tenant->data['suspended'] ?? false);
@endphp

<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$tenant->data['school_name'] ?? 'School'"
        subtitle="Update school information and settings."
        icon="fa-pen-to-square"
        eyebrow="Super Admin"
    >
        <x-ui.button :href="route('superadmin.tenants.index')" variant="secondary" icon="fa-arrow-left" size="sm">All schools</x-ui.button>
        <x-ui.button :href="route('superadmin.tenants.show', $tenant->id)" variant="secondary" icon="fa-eye" size="sm">View school</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="School information" icon="fa-school">
                @if (session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                        <p class="mb-1 font-semibold">Please fix the following:</p>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('superadmin.tenants.update', $tenant->id) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="school_name" class="field-label">School name *</label>
                            <input id="school_name" name="school_name" type="text" value="{{ old('school_name', $tenant->data['school_name'] ?? '') }}" required class="field-input">
                            @error('school_name')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="school_level" class="field-label">School level *</label>
                            <select id="school_level" name="school_level" required class="field-select">
                                <option value="primary" @selected(old('school_level', $tenant->school_level) === 'primary')>Primary</option>
                                <option value="secondary" @selected(old('school_level', $tenant->school_level) === 'secondary')>Secondary</option>
                                <option value="tertiary" @selected(old('school_level', $tenant->school_level) === 'tertiary')>Tertiary</option>
                            </select>
                            @error('school_level')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="domain" class="field-label">Domain *</label>
                            <input id="domain" name="domain" type="text" value="{{ old('domain', $tenant->domain) }}" required class="field-input">
                            @error('domain')<p class="field-error">{{ $message }}</p>@else<p class="mt-1 text-xs text-slate-400">Used for the school subdomain.</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="address" label="Address" :value="old('address', $tenant->data['address'] ?? '')" />
                        <x-ui.input name="phone" label="Phone" :value="old('phone', $tenant->data['phone'] ?? '')" />
                        <x-ui.input name="email" type="email" label="Email" :value="old('email', $tenant->data['email'] ?? '')" />
                        <x-ui.input name="website" label="Website" :value="old('website', $tenant->data['website'] ?? '')" placeholder="https://" />
                        <div class="sm:col-span-2">
                            @php $tData = $tenant->data ?? []; $schoolCode = $tData['school_code'] ?? ''; @endphp
                            <x-ui.input name="student_number_format" label="Student/Staff number format" :value="old('student_number_format', $tData['student_number_format'] ?? '{C}/{YYYY}/{ROLE}/{SEQ:4}')" placeholder="{C}/{YYYY}/{ROLE}/{SEQ:4}" />
                            <p class="mt-1.5 text-xs text-slate-400">Format: <span class="font-semibold">{C}/{YYYY}/{ROLE}/{SEQ:4}</span> (e.g. {{ $schoolCode ?: 'SCH001' }}/{{ date('Y') }}/STU/0001). {C}=school code, {YYYY}=year, {ROLE}=STU/TCH, {SEQ:4}=sequence. Existing numbers remain permanent.</p>
                            @if($schoolCode)<p class="mt-1 text-xs text-slate-500">School code: <span class="font-semibold">{{ $schoolCode }}</span></p>@endif
                        </div>
                    </div>

                    <div>
                        <label for="logo" class="field-label">Logo</label>
                        <input id="logo" name="logo" type="file" accept="image/*" class="field-input !py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-400">JPEG, PNG, JPG, GIF. Max 2MB.</p>
                        @if (!empty($tenant->logo))
                            <div class="mt-2 flex flex-wrap items-center gap-3 text-xs">
                                <a href="{{ asset('storage/'.$tenant->logo) }}" target="_blank" class="font-medium text-sky-600 dark:text-sky-400 hover:underline">View current logo</a>
                                @if (Route::has('superadmin.tenants.logo.delete'))
                                    <form method="POST" action="{{ route('superadmin.tenants.logo.delete', $tenant->id) }}" onsubmit="return confirm('Remove the current logo?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-rose-600 hover:underline">Remove logo</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                        @error('logo')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('superadmin.tenants.show', $tenant->id)" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <div class="space-y-6">

            <x-ui.card title="School name appeals" icon="fa-file-signature">
                @php $pendingReqs = ($nameChangeRequests ?? collect())->where('status','pending'); @endphp
                @if ($pendingReqs->isEmpty())
                    <p class="text-sm text-slate-500 dark:text-neutral-400">No pending school name change appeals.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($pendingReqs as $ar)
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm dark:border-amber-500/30 dark:bg-amber-500/10">
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $ar->current_name }} ? {{ $ar->requested_name }}</p>
                                <p class="mt-1 text-xs text-slate-600 dark:text-neutral-300">{{ $ar->reason }}</p>
                                <div class="mt-2 flex gap-2">
                                    <form method="POST" action="{{ route('superadmin.tenants.name-change.approve', [$tenant->id, $ar->id]) }}">@csrf<button class="btn btn-primary btn-sm">Approve</button></form>
                                    <form method="POST" action="{{ route('superadmin.tenants.name-change.reject', [$tenant->id, $ar->id]) }}">@csrf<button class="btn btn-secondary btn-sm">Reject</button></form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                @if (($nameChangeRequests ?? collect())->where('status','!=','pending')->isNotEmpty())
                    <div class="mt-4 border-t border-slate-100 pt-3 dark:border-neutral-800 space-y-1">
                        @foreach (($nameChangeRequests ?? collect())->where('status','!=','pending')->take(3) as $ar)
                            <div class="flex items-center justify-between text-xs text-slate-600 dark:text-neutral-300"><span>{{ $ar->requested_name }}</span><x-ui.badge :tone="$ar->status==='approved'?'success':'danger'" size="sm">{{ ucfirst($ar->status) }}</x-ui.badge></div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
            <x-ui.card title="Status" icon="fa-shield-halved">
                <p class="mb-4 text-sm text-slate-600 dark:text-neutral-300">{{ $isSuspended ? 'This school is currently suspended.' : 'This school is active and operational.' }}</p>
                <form method="POST" action="{{ $isSuspended ? route('superadmin.tenants.activate', $tenant->id) : route('superadmin.tenants.suspend', $tenant->id) }}" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="redirect_to" value="{{ route('superadmin.tenants.show', $tenant->id) }}">
                    <button type="submit" class="btn {{ $isSuspended ? 'btn-primary' : 'btn-secondary' }} w-full justify-center">
                        {{ $isSuspended ? 'Activate school' : 'Suspend school' }}
                    </button>
                </form>
            </x-ui.card>

            <x-ui.card title="Danger zone" icon="fa-triangle-exclamation">
                <p class="mb-4 text-sm text-slate-600 dark:text-neutral-300">Permanently delete this school and associated data. This cannot be undone.</p>
                <form method="POST" action="{{ route('superadmin.tenants.delete', $tenant->id) }}" onsubmit="return confirm('Permanently delete this school? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-full justify-center"><i class="fas fa-trash"></i> Delete school</button>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
