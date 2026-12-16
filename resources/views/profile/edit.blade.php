<x-app-layout>
    <x-ui.page-header
        title="My profile"
        subtitle="Manage your account information, security and profile picture."
        icon="fa-user-circle"
        eyebrow="Account"
    />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="Profile picture" icon="fa-image">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="shrink-0">
                        @if (auth()->user()->profile_picture_url)
                            <img src="{{ auth()->user()->profile_picture_url }}" alt="Profile picture" class="h-24 w-24 rounded-2xl object-cover ring-1 ring-slate-200 dark:ring-neutral-700">
                        @else
                            <div class="flex h-24 w-24 items-center justify-center rounded-2xl bg-[color:var(--accent-soft)] text-2xl font-bold accent-text">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 space-y-3">
                        <form method="POST" action="{{ route('profile.picture.upload') }}" enctype="multipart/form-data" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            @csrf
                            <input type="file" name="profile_picture" accept="image/*" class="field-input !py-2 text-sm">
                            <x-ui.button type="submit" variant="primary" size="sm" icon="fa-upload">{{ auth()->user()->profile_picture ? 'Replace' : 'Upload' }}</x-ui.button>
                        </form>
                        @error('profile_picture')<p class="field-error">{{ $message }}</p>@enderror
                        @if (auth()->user()->profile_picture)
                            <form method="POST" action="{{ route('profile.picture.delete') }}" onsubmit="return confirm('Delete your profile picture?')">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="danger" size="sm" icon="fa-trash">Remove picture</x-ui.button>
                            </form>
                        @endif
                        <p class="text-xs text-slate-400">JPEG, PNG, JPG or GIF. Max 2MB.</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Profile information" icon="fa-id-card">
                <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('patch')
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="field-label">Full name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required class="field-input">
                            @error('name')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="field-label">Login email (not changeable)</label>
                            <input id="email" type="email" value="{{ auth()->user()->email }}" class="field-input bg-slate-50 dark:bg-neutral-800/60" readonly disabled>
                            <p class="mt-1.5 text-xs text-slate-400">Teachers and students sign in with student/staff number. This email is permanent.</p>
                        </div>
                        <div>
                            <label for="security_email" class="field-label">Security email (optional)</label>
                            <input id="security_email" name="security_email" type="email" value="{{ old('security_email', auth()->user()->security_email) }}" class="field-input" placeholder="you@example.com">
                            @error('security_email')<p class="field-error">{{ $message }}</p>@enderror
                            <p class="mt-1.5 text-xs text-slate-400">Used for account recovery/security notifications. You can change this anytime.</p>
                        </div>
                    </div>

                    @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                            <p>Your email address is unverified.</p>
                            <button form="send-verification" class="mt-1 font-semibold underline">Re-send verification email</button>
                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-emerald-700 dark:text-emerald-300">A new verification link has been sent.</p>
                            @endif
                        </div>
                    @endif

                    <div class="flex items-center gap-3">
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                        @if (session('status') === 'profile-updated')
                            <span class="text-sm text-emerald-600 dark:text-emerald-400">Saved.</span>
                        @endif
                    </div>
                </form>
                <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="hidden">@csrf</form>
            </x-ui.card>

            <x-ui.card title="Security" subtitle="Use a strong password to keep your account secure." icon="fa-lock">
                <form method="post" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    @method('put')
                    <div>
                        <label for="current_password" class="field-label">Current password</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="field-input">
                        @error('current_password', 'updatePassword')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="field-label">New password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" class="field-input">
                            @error('password', 'updatePassword')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="field-label">Confirm password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="field-input">
                            @error('password_confirmation', 'updatePassword')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-ui.button type="submit" variant="primary" icon="fa-key">Update password</x-ui.button>
                        @if (session('status') === 'password-updated')
                            <span class="text-sm text-emerald-600 dark:text-emerald-400">Updated.</span>
                        @endif
                    </div>
                </form>
            </x-ui.card>
        </div>

        <div class="space-y-6">
            <x-ui.card title="Account overview" icon="fa-circle-info">
                <div class="mb-4 flex items-center gap-3">
                    <x-ui.avatar :name="auth()->user()->name ?? 'User'" size="lg" />
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-500 dark:text-neutral-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Role</dt><dd><x-ui.badge tone="accent">{{ ucfirst(auth()->user()->role ?? 'user') }}</x-ui.badge></dd></div>
                    @if (auth()->user()->tenant)
                        <div class="flex justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">School</dt><dd class="font-semibold text-right text-slate-900 dark:text-white">{{ auth()->user()->tenant->school_name }}</dd></div>
                    @endif
                    @if (in_array(auth()->user()->role, ['student','teacher']))
                        @php auth()->user()->ensureStudentNumber(); @endphp
                        <div class="flex justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">{{ auth()->user()->role === 'teacher' ? 'Staff number' : 'Student number' }}</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ auth()->user()->student_number ?? '?' }}</dd></div>
                    @endif
                    <div class="flex justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Member since</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ auth()->user()->created_at?->format('M j, Y') ?? 'N/A' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500 dark:text-neutral-400">Verified</dt><dd><x-ui.badge :tone="auth()->user()->email_verified_at ? 'success' : 'warning'">{{ auth()->user()->email_verified_at ? 'Verified' : 'Pending' }}</x-ui.badge></dd></div>
                </dl>
            </x-ui.card>

            @if (in_array(auth()->user()->role, ['student','teacher']))
                @php auth()->user()->ensureAttendanceQrToken(); @endphp
                <x-ui.card title="Attendance QR code" subtitle="Use this QR for school check-in/check-out." icon="fa-qrcode">
                    <div class="flex flex-col items-center gap-3">
                        <div id="attendanceQr" class="rounded-xl border border-slate-200 bg-white p-3 dark:border-neutral-700"></div>
                        <p class="text-[11px] text-slate-500 text-center break-all">{{ auth()->user()->attendance_qr_token }}</p>
                        <button type="button" id="downloadQrBtn" class="btn btn-secondary btn-sm w-full justify-center"><i class="fas fa-download"></i> Download QR</button>
                    </div>
                </x-ui.card>
            @endif

            @if (!in_array(auth()->user()->role, ['student','teacher']))
            <x-ui.card title="Danger zone" icon="fa-triangle-exclamation">
                <p class="mb-4 text-sm text-slate-600 dark:text-neutral-300">Permanently delete your account and all associated data.</p>
                <button onclick="document.getElementById('deleteModal').classList.remove('hidden')" class="btn btn-danger w-full justify-center"><i class="fas fa-trash"></i> Delete account</button>
            </x-ui.card>
            @endif
        </div>
    </div>

    @if (!in_array(auth()->user()->role, ['student','teacher']))
    <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 p-4">
        <div class="mx-auto mt-20 max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-neutral-700 dark:bg-neutral-900">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="font-display text-xl font-bold text-slate-900 dark:text-white">Delete account</h3>
                <button onclick="document.getElementById('deleteModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 dark:hover:text-neutral-200"><i class="fas fa-times"></i></button>
            </div>
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                This action is permanent. All your data will be deleted.
            </div>
            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')
                <div>
                    <label for="deleteConfirmation" class="field-label">Type DELETE to confirm</label>
                    <input type="text" name="password" id="deleteConfirmation" class="field-input" placeholder="Type DELETE to confirm" required>
                    <p class="mt-1 text-xs text-slate-400">This is required to prevent accidental deletion.</p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('deleteModal').classList.add('hidden')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-danger">Permanently delete</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if (in_array(auth()->user()->role, ['student','teacher']))
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>
            (function(){
                var el = document.getElementById('attendanceQr');
                if(!el || typeof QRCode === 'undefined') return;
                var token = @json(auth()->user()->attendance_qr_token);
                el.innerHTML = '';
                new QRCode(el, { text: token, width: 180, height: 180, correctLevel: QRCode.CorrectLevel.M });
                document.getElementById('downloadQrBtn')?.addEventListener('click', function(){
                    var canvas = el.querySelector('canvas');
                    var img = el.querySelector('img');
                    var url = canvas ? canvas.toDataURL('image/png') : (img ? img.src : null);
                    if(!url) return;
                    var a = document.createElement('a');
                    a.href = url; a.download = 'attendance-qr.png'; a.click();
                });
            })();
        </script>
    @endif
</x-app-layout>
