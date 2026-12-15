@extends('layouts.auth')

@section('title', 'Register your school · Unish')

@section('panel-width', 'max-w-2xl')

@section('aside')
    <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-indigo-100">
        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
        School onboarding
    </p>

    <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white xl:text-[3.35rem]">
        Bring your whole school onto <span class="text-gradient">one portal.</span>
    </h1>

    <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-300 xl:text-lg">
        Register your institution, choose the right curriculum structure, and get a dedicated workspace ready for your team.
    </p>

    <ul class="mt-8 space-y-4">
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">Primary: Local / National (P1–P7) or International (Grade 1–6)</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">Secondary: O-Level (S1–S4), A-Level (S5–S6), or both</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-xs text-emerald-300"><i class="fas fa-check"></i></span>
            <span class="text-sm">Tertiary: register the programs your students take</span>
        </li>
        <li class="flex items-start gap-3 text-slate-200">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-xs text-indigo-300"><i class="fas fa-envelope-circle-check"></i></span>
            <span class="text-sm">Confirm your school email with a 6-digit code, then choose a plan — demo only, no payment today</span>
        </li>
    </ul>

    <div class="mt-9 grid grid-cols-3 gap-3">
        <div class="glass rounded-2xl p-4">
            <p class="font-display text-2xl font-extrabold text-white">15+</p>
            <p class="mt-1 text-xs text-slate-300">Schools</p>
        </div>
        <div class="glass rounded-2xl p-4">
            <p class="font-display text-2xl font-extrabold text-white">3</p>
            <p class="mt-1 text-xs text-slate-300">Portals</p>
        </div>
        <div class="glass rounded-2xl p-4">
            <p class="font-display text-2xl font-extrabold text-white">24/7</p>
            <p class="mt-1 text-xs text-slate-300">Access</p>
        </div>
    </div>
@endsection

@section('toplinks')
    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800">
        <i class="fas fa-right-to-bracket text-indigo-500"></i> <span class="hidden sm:inline">Sign in</span>
    </a>
@endsection

@section('content')
    <div class="mb-7">
        <p class="inline-flex items-center gap-2 rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
            <i class="fas fa-school"></i> Get started
        </p>
        <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">Create your school account</h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-neutral-400 sm:text-base">Step 1 of 3: tell us about your institution and its lead administrator.</p>
    </div>

    <!-- Progress -->
    <ol class="mb-7 flex items-center gap-2 text-xs sm:gap-3">
        <li class="flex items-center gap-2 font-semibold text-indigo-600 dark:text-indigo-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-indigo-600 text-[11px] font-bold text-white">1</span>
            <span class="hidden sm:inline">School details</span>
        </li>
        <li class="h-px flex-1 bg-slate-200 dark:bg-neutral-800"></li>
        <li class="flex items-center gap-2 text-slate-500 dark:text-neutral-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full border border-slate-300 text-[11px] font-bold dark:border-neutral-700">2</span>
            <span class="hidden sm:inline">Verification</span>
        </li>
        <li class="h-px flex-1 bg-slate-200 dark:bg-neutral-800"></li>
        <li class="flex items-center gap-2 text-slate-500 dark:text-neutral-400">
            <span class="flex h-7 w-7 items-center justify-center rounded-full border border-slate-300 text-[11px] font-bold dark:border-neutral-700">3</span>
            <span class="hidden sm:inline">Payment plan</span>
        </li>
    </ol>

    @if ($errors->has('error'))
        <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            <i class="fas fa-circle-exclamation mt-0.5"></i>
            <span>{{ $errors->first('error') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('school.register') }}" class="space-y-7">
        @csrf

        <!-- ================= SCHOOL ================= -->
        <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900 sm:p-7">
            <div class="mb-5 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300"><i class="fas fa-building-columns"></i></span>
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900 dark:text-white">School details</h3>
                    <p class="text-xs text-slate-500 dark:text-neutral-400">The basics we need to set up your workspace.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="school_name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">School name</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-school"></i></span>
                        <input id="school_name" name="school_name" value="{{ old('school_name') }}" required autofocus
                            placeholder="e.g. Greenhill Primary School"
                            class="field has-icon {{ $errors->has('school_name') ? 'field-error' : '' }}">
                    </div>
                    @error('school_name')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <span class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">School level</span>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ([
                            ['value' => 'primary', 'icon' => 'fa-book-open', 'title' => 'Primary', 'desc' => 'P1–P7 or Grade 1–6'],
                            ['value' => 'secondary', 'icon' => 'fa-graduation-cap', 'title' => 'Secondary', 'desc' => 'O-Level, A-Level or both'],
                            ['value' => 'tertiary', 'icon' => 'fa-building-columns', 'title' => 'Tertiary', 'desc' => 'Programs & years'],
                        ] as $level)
                            <label class="relative block cursor-pointer">
                                <input type="radio" name="school_level" value="{{ $level['value'] }}" class="peer sr-only" @checked(old('school_level') === $level['value'])>
                                <span class="flex h-full flex-col gap-1.5 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:ring-2 peer-checked:ring-indigo-500/20 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-500 dark:border-neutral-700 dark:bg-neutral-950/40 dark:peer-checked:bg-indigo-500/10">
                                    <span class="flex items-center gap-2 text-sm font-bold text-slate-900 dark:text-white">
                                        <i class="fas {{ $level['icon'] }} text-indigo-600 dark:text-indigo-400"></i>
                                        {{ $level['title'] }}
                                    </span>
                                    <span class="text-xs text-slate-500 dark:text-neutral-400">{{ $level['desc'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('school_level')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div id="categoryGroup" class="hidden sm:col-span-2">
                    <span class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Curriculum / category</span>
                    <div id="categoryOptions" class="grid gap-3 sm:grid-cols-3"></div>
                    @error('school_category')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div id="programsGroup" class="hidden sm:col-span-2">
                    <label for="programs" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Programs offered</label>
                    <textarea id="programs" name="programs" rows="3"
                        placeholder="One per line, e.g.&#10;Bachelor of Computer Science&#10;Bachelor of Business Administration"
                        class="field {{ $errors->has('programs') ? 'field-error' : '' }}">{{ old('programs') }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-neutral-400">Each program gets Year 1–3 classes automatically.</p>
                    @error('programs')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="domain" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">School domain</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-globe"></i></span>
                        <input id="domain" name="domain" value="{{ old('domain') }}" required
                            placeholder="greenhill.unish.test" autocomplete="off" spellcheck="false"
                            class="field has-icon pr-12 {{ $errors->has('domain') ? 'field-error' : '' }}">
                        <span id="domainSpinner" class="absolute inset-y-0 right-0 hidden w-12 items-center justify-center text-slate-400">
                            <i class="fas fa-circle-notch animate-spin text-sm"></i>
                        </span>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-neutral-400">This becomes your school's private web address.</p>

                    <div id="domainStatus" class="mt-3 hidden items-start gap-2 rounded-xl border px-3.5 py-2.5 text-sm" role="status" aria-live="polite">
                        <i id="domainStatusIcon" class="mt-0.5"></i>
                        <span id="domainStatusText"></span>
                    </div>

                    <div id="domainSuggestions" class="mt-3 hidden">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Available suggestions</p>
                        <div id="domainSuggestionList" class="mt-2 flex flex-wrap gap-2"></div>
                    </div>

                    @error('domain')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="school_address" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">School address</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-location-dot"></i></span>
                        <input id="school_address" name="school_address" value="{{ old('school_address') }}" required
                            placeholder="Street, city, country"
                            class="field has-icon {{ $errors->has('school_address') ? 'field-error' : '' }}">
                    </div>
                    @error('school_address')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="school_phone" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">School phone</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-phone"></i></span>
                        <input id="school_phone" name="school_phone" type="tel" value="{{ old('school_phone') }}" required
                            placeholder="+256 700 000 000"
                            class="field has-icon {{ $errors->has('school_phone') ? 'field-error' : '' }}">
                    </div>
                    @error('school_phone')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="school_email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">School email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-envelope"></i></span>
                        <input id="school_email" name="school_email" type="email" value="{{ old('school_email') }}" required
                            placeholder="info@yourschool.com"
                            class="field has-icon {{ $errors->has('school_email') ? 'field-error' : '' }}">
                    </div>
                    @error('school_email')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="school_website" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Website <span class="font-normal text-slate-400">(optional)</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-link"></i></span>
                        <input id="school_website" name="school_website" type="url" value="{{ old('school_website') }}"
                            placeholder="https://yourschool.com"
                            class="field has-icon {{ $errors->has('school_website') ? 'field-error' : '' }}">
                    </div>
                    @error('school_website')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <!-- ================= ADMIN ================= -->
        <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900 sm:p-7">
            <div class="mb-5 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300"><i class="fas fa-user-tie"></i></span>
                <div>
                    <h3 class="font-display text-base font-bold text-slate-900 dark:text-white">Administrator account</h3>
                    <p class="text-xs text-slate-500 dark:text-neutral-400">This person will manage the school and invite everyone else.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="admin_first_name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">First name</label>
                    <input id="admin_first_name" name="admin_first_name" value="{{ old('admin_first_name') }}" required
                        placeholder="Jane"
                        class="field {{ $errors->has('admin_first_name') ? 'field-error' : '' }}">
                    @error('admin_first_name')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="admin_last_name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Last name</label>
                    <input id="admin_last_name" name="admin_last_name" value="{{ old('admin_last_name') }}" required
                        placeholder="Doe"
                        class="field {{ $errors->has('admin_last_name') ? 'field-error' : '' }}">
                    @error('admin_last_name')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="admin_email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Admin email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-envelope"></i></span>
                        <input id="admin_email" name="admin_email" type="email" value="{{ old('admin_email') }}" required
                            placeholder="admin@yourschool.com"
                            class="field has-icon {{ $errors->has('admin_email') ? 'field-error' : '' }}">
                    </div>
                    @error('admin_email')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="admin_phone" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Admin phone</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-phone"></i></span>
                        <input id="admin_phone" name="admin_phone" type="tel" value="{{ old('admin_phone') }}" required
                            placeholder="+256 700 000 000"
                            class="field has-icon {{ $errors->has('admin_phone') ? 'field-error' : '' }}">
                    </div>
                    @error('admin_phone')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="admin_gender" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Gender</label>
                    <select id="admin_gender" name="admin_gender" required class="field {{ $errors->has('admin_gender') ? 'field-error' : '' }}">
                        <option value="">Select gender</option>
                        <option value="male" @selected(old('admin_gender') === 'male')>Male</option>
                        <option value="female" @selected(old('admin_gender') === 'female')>Female</option>
                        <option value="other" @selected(old('admin_gender') === 'other')>Other</option>
                    </select>
                    @error('admin_gender')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="admin_address" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Admin address</label>
                    <input id="admin_address" name="admin_address" value="{{ old('admin_address') }}" required
                        placeholder="Street, city, country"
                        class="field {{ $errors->has('admin_address') ? 'field-error' : '' }}">
                    @error('admin_address')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Password</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-lock"></i></span>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            placeholder="At least 8 characters"
                            class="field has-icon pr-12 {{ $errors->has('password') ? 'field-error' : '' }}">
                        <button type="button" data-password-toggle="password" aria-label="Show password"
                            class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-slate-600 dark:hover:text-neutral-200">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5" id="strengthBars">
                        <span class="h-1.5 flex-1 rounded-full bg-slate-200 dark:bg-neutral-700"></span>
                        <span class="h-1.5 flex-1 rounded-full bg-slate-200 dark:bg-neutral-700"></span>
                        <span class="h-1.5 flex-1 rounded-full bg-slate-200 dark:bg-neutral-700"></span>
                        <span class="h-1.5 flex-1 rounded-full bg-slate-200 dark:bg-neutral-700"></span>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-neutral-400" id="strengthLabel">Use 8+ characters with a number and symbol.</p>
                    @error('password')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-neutral-300">Confirm password</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="fas fa-lock"></i></span>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                            placeholder="Repeat your password"
                            class="field has-icon pr-12">
                        <button type="button" data-password-toggle="password_confirmation" aria-label="Show password"
                            class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-slate-600 dark:hover:text-neutral-200">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')<p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <!-- ================= SUBMIT ================= -->
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-neutral-800 dark:bg-neutral-900 sm:p-6">
            <div class="flex items-start gap-3 rounded-2xl bg-slate-50 p-4 dark:bg-neutral-950/50">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300"><i class="fas fa-shield-halved text-xs"></i></span>
                <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-400">
                    Next, we email a 6-digit verification code to your school email. After that you pick a plan — <span class="font-semibold text-slate-900 dark:text-white">demo only, no payment today</span> — and your school enters the superadmin review queue.
                </p>
            </div>

            <button type="submit"
                class="group mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:from-indigo-500 hover:via-violet-500 hover:to-fuchsia-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/30">
                <i class="fas fa-envelope-circle-check"></i>
                Continue to verification
                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
            </button>

            <p class="mt-4 text-center text-sm text-slate-600 dark:text-neutral-400">
                Already registered?
                <a href="{{ route('login') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-500 dark:text-indigo-400">Sign in instead</a>
            </p>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        // ---------- School level & category ----------
        var levelInputs = document.querySelectorAll('input[name="school_level"]');
        var categoryGroup = document.getElementById('categoryGroup');
        var categoryOptions = document.getElementById('categoryOptions');
        var programsGroup = document.getElementById('programsGroup');
        var programs = document.getElementById('programs');
        var oldCategory = @json(old('school_category'));

        var categories = {
            primary: [
                { value: 'local', title: 'Local / National', desc: 'P1 – P7 curriculum', icon: 'fa-book-open' },
                { value: 'international', title: 'International', desc: 'Grade 1 – Grade 6', icon: 'fa-globe' }
            ],
            secondary: [
                { value: 'o-level', title: 'O-Level', desc: 'Senior 1 – Senior 4', icon: 'fa-layer-group' },
                { value: 'a-level', title: 'A-Level', desc: 'Senior 5 – Senior 6', icon: 'fa-graduation-cap' },
                { value: 'both', title: 'Both O & A Level', desc: 'Senior 1 – Senior 6', icon: 'fa-school' }
            ]
        };

        function selectedLevel() {
            var checked = document.querySelector('input[name="school_level"]:checked');
            return checked ? checked.value : '';
        }

        function cardClasses() {
            return 'flex h-full flex-col gap-1.5 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:ring-2 peer-checked:ring-indigo-500/20 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-500 dark:border-neutral-700 dark:bg-neutral-950/40 dark:peer-checked:bg-indigo-500/10';
        }

        function renderCategories() {
            var level = selectedLevel();
            var options = categories[level] || [];
            categoryOptions.innerHTML = '';

            if (options.length) {
                categoryGroup.classList.remove('hidden');
                options.forEach(function (option) {
                    var label = document.createElement('label');
                    label.className = 'relative block cursor-pointer';

                    var input = document.createElement('input');
                    input.type = 'radio';
                    input.name = 'school_category';
                    input.value = option.value;
                    input.className = 'peer sr-only';
                    if (oldCategory === option.value) input.checked = true;

                    var card = document.createElement('span');
                    card.className = cardClasses();
                    card.innerHTML =
                        '<span class="flex items-center gap-2 text-sm font-bold text-slate-900 dark:text-white">' +
                            '<i class="fas ' + option.icon + ' text-indigo-600 dark:text-indigo-400"></i>' + option.title +
                        '</span>' +
                        '<span class="text-xs text-slate-500 dark:text-neutral-400">' + option.desc + '</span>';

                    label.appendChild(input);
                    label.appendChild(card);
                    categoryOptions.appendChild(label);
                });
            } else {
                categoryGroup.classList.add('hidden');
            }

            if (level === 'tertiary') {
                programsGroup.classList.remove('hidden');
                if (programs) programs.setAttribute('required', 'required');
            } else {
                programsGroup.classList.add('hidden');
                if (programs) programs.removeAttribute('required');
            }
        }

        levelInputs.forEach(function (input) {
            input.addEventListener('change', renderCategories);
        });
        renderCategories();

        if (oldCategory) {
            var oldLevel = selectedLevel();
            if (oldLevel) renderCategories();
        }

        // ---------- Password visibility ----------
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-password-toggle'));
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                var icon = btn.querySelector('i');
                if (icon) icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            });
        });

        // ---------- Password strength ----------
        var password = document.getElementById('password');
        var bars = document.getElementById('strengthBars');
        var label = document.getElementById('strengthLabel');
        var colors = ['#ef4444', '#f59e0b', '#eab308', '#22c55e'];
        var names = ['Weak', 'Fair', 'Good', 'Strong'];

        function scorePassword(value) {
            var score = 0;
            if (value.length >= 8) score++;
            if (value.length >= 12) score++;
            if (/[0-9]/.test(value)) score++;
            if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;
            return Math.min(score, 4);
        }

        if (password && bars && label) {
            password.addEventListener('input', function () {
                var value = password.value;
                var score = value ? Math.max(1, scorePassword(value)) : 0;
                Array.prototype.forEach.call(bars.children, function (bar, index) {
                    bar.style.backgroundColor = index < score ? colors[score - 1] : '';
                });
                if (!value) {
                    label.textContent = 'Use 8+ characters with a number and symbol.';
                    label.className = 'mt-1.5 text-xs text-slate-500 dark:text-neutral-400';
                } else {
                    label.textContent = names[score - 1] + ' password';
                    label.className = 'mt-1.5 text-xs font-medium';
                    label.style.color = colors[score - 1];
                }
            });
        }

        // ---------- Domain availability ----------
        var domainCheckUrl = @json(route('school.domain.check', [], false));
        var domainInput = document.getElementById('domain');
        var schoolNameInput = document.getElementById('school_name');
        var domainStatus = document.getElementById('domainStatus');
        var domainStatusText = document.getElementById('domainStatusText');
        var domainStatusIcon = document.getElementById('domainStatusIcon');
        var domainSuggestions = document.getElementById('domainSuggestions');
        var domainSuggestionList = document.getElementById('domainSuggestionList');
        var domainSpinner = document.getElementById('domainSpinner');
        var domainTimer = null;
        var domainRequest = 0;

        var domainStyles = {
            available: 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300',
            taken: 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300',
            invalid: 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300',
            checking: 'border-slate-200 bg-slate-50 text-slate-600 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-300'
        };
        var domainIcons = {
            available: 'fas fa-circle-check',
            taken: 'fas fa-circle-xmark',
            invalid: 'fas fa-circle-exclamation',
            checking: 'fas fa-circle-notch animate-spin'
        };

        function setDomainStatus(state, text) {
            if (!domainStatus) return;
            domainStatus.className = 'mt-3 flex items-start gap-2 rounded-xl border px-3.5 py-2.5 text-sm ' + (domainStyles[state] || domainStyles.checking);
            domainStatusIcon.className = 'mt-0.5 ' + (domainIcons[state] || domainIcons.checking);
            domainStatusText.textContent = text;
            domainStatus.classList.remove('hidden');
        }

        function hideDomainStatus() {
            if (domainStatus) domainStatus.classList.add('hidden');
        }

        function renderSuggestions(list) {
            if (!domainSuggestionList || !domainSuggestions) return;
            domainSuggestionList.innerHTML = '';

            if (!list || !list.length) {
                domainSuggestions.classList.add('hidden');
                return;
            }

            list.forEach(function (suggestion) {
                var button = document.createElement('button');
                button.type = 'button';
                button.className = 'inline-flex items-center gap-1.5 rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:border-indigo-400 hover:bg-indigo-100 dark:border-indigo-500/30 dark:bg-indigo-500/10 dark:text-indigo-300';
                button.innerHTML = '<i class="fas fa-wand-magic-sparkles"></i>' + suggestion;
                button.addEventListener('click', function () {
                    domainInput.value = suggestion;
                    domainInput.dispatchEvent(new Event('input', { bubbles: true }));
                    checkDomain();
                });
                domainSuggestionList.appendChild(button);
            });

            domainSuggestions.classList.remove('hidden');
        }

        function checkDomain() {
            if (!domainInput) return;

            var value = domainInput.value.trim();
            var schoolName = schoolNameInput ? schoolNameInput.value.trim() : '';
            var requestId = ++domainRequest;
            var looksLikeDomain = value.indexOf('.') !== -1;

            if (value !== '' && !looksLikeDomain) {
                setDomainStatus('invalid', 'Enter a full domain, like ' + (value.replace(/[^a-z0-9-]/gi, '') || 'greenhill') + '.unish.test');
            } else if (!value && !schoolName) {
                hideDomainStatus();
            }

            if (domainSpinner) domainSpinner.classList.remove('hidden');
            if (value && looksLikeDomain) setDomainStatus('checking', 'Checking availability\u2026');

            var params = new URLSearchParams({
                domain: value,
                school_name: schoolName,
                school_level: selectedLevel()
            });

            fetch(domainCheckUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json' } })
                .then(function (response) {
                    return response.ok ? response.json() : Promise.reject(response);
                })
                .then(function (data) {
                    if (requestId !== domainRequest) return;

                    if (!data.valid) {
                        if (value !== '') setDomainStatus('invalid', data.message);
                        renderSuggestions(data.suggestions);
                    } else if (data.available) {
                        setDomainStatus('available', data.message);
                        renderSuggestions([]);
                    } else {
                        setDomainStatus('taken', data.message);
                        renderSuggestions(data.suggestions);
                    }
                })
                .catch(function () {
                    if (requestId !== domainRequest) return;
                    if (value !== '') setDomainStatus('invalid', 'Could not check this domain right now. You can still submit it.');
                })
                .finally(function () {
                    if (domainSpinner && requestId === domainRequest) domainSpinner.classList.add('hidden');
                });
        }

        function scheduleDomainCheck() {
            clearTimeout(domainTimer);
            domainTimer = setTimeout(checkDomain, 450);
        }

        if (domainInput) {
            domainInput.addEventListener('input', scheduleDomainCheck);
            domainInput.addEventListener('blur', checkDomain);
        }

        if (schoolNameInput) {
            schoolNameInput.addEventListener('input', function () {
                if (!domainInput || domainInput.value.trim() === '') scheduleDomainCheck();
            });
        }

        levelInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                if (domainInput && domainInput.value.trim() !== '') scheduleDomainCheck();
            });
        });

        if (domainInput && domainInput.value.trim() !== '') {
            checkDomain();
        }
    })();
</script>
@endpush
