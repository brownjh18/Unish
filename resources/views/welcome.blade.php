<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('components.theme-init')
    <meta name="description" content="Unish brings admissions, attendance, timetables, exams, fees, and communication into one connected school portal for primary, secondary, and tertiary institutions.">
    <meta name="theme-color" content="#f6f7fc">
    <title>Unish — Every part of school, in sync</title>
    @vite(['resources/css/app.css', 'resources/css/welcome.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
</head>
<body class="landing-page">
    <a class="landing-skip-link" href="#main-content">Skip to content</a>

    <nav class="landing-nav" aria-label="Main navigation">
        <div class="landing-container landing-nav__inner">
            <a class="landing-brand" href="{{ route('welcome') }}" aria-label="Unish home">
                <span class="landing-brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M5 14.5 20 6l15 8.5-15 8.5L5 14.5Z" fill="currentColor" opacity=".96"/>
                        <path d="M10 18v10h20V18M15 20v5m5-5v5m5-5v5M7 32h26" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M33 16.5v7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="landing-brand__wordmark">Unish</span>
                <span class="landing-brand__tagline">School, in sync.</span>
            </a>

            <div class="landing-nav__links">
                <a href="#platform">Platform</a>
                <a href="#community">Who it’s for</a>
                <a href="#about">Our approach</a>
            </div>

            <div class="landing-nav__actions">
                @auth
                    <a class="landing-nav__login" href="{{ route('dashboard') }}">My workspace</a>
                @else
                    <a class="landing-nav__login" href="{{ route('login') }}">Log in</a>
                @endauth
                <a class="landing-button landing-button--nav" href="{{ auth()->check() ? route('dashboard') : route('register') }}">
                    @auth Open dashboard @else Register your school @endauth
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

            <details class="landing-mobile-menu">
                <summary aria-label="Navigation menu">
                    <span>Menu</span>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </summary>
                <div class="landing-mobile-menu__panel">
                    <a href="#platform">Platform</a>
                    <a href="#community">Who it’s for</a>
                    <a href="#about">Our approach</a>
                    @auth
                        <a href="{{ route('dashboard') }}">My workspace</a>
                        <a class="landing-button landing-button--nav" href="{{ route('dashboard') }}">Open dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Log in</a>
                        <a class="landing-button landing-button--nav" href="{{ route('register') }}">Register your school</a>
                    @endauth
                </div>
            </details>
        </div>
    </nav>

    <main id="main-content">
        <section class="landing-hero" id="home">
            <div class="landing-hero__glow landing-hero__glow--one" aria-hidden="true"></div>
            <div class="landing-hero__glow landing-hero__glow--two" aria-hidden="true"></div>
            <div class="landing-hero__grid" aria-hidden="true"></div>

            <div class="landing-container landing-hero__layout">
                <div class="landing-hero__copy">
                    <p class="landing-eyebrow landing-hero__eyebrow">
                        <span class="landing-eyebrow__dot" aria-hidden="true"></span>
                        A connected home for every school
                    </p>
                    <h1>Make the school day <span>work as one.</span></h1>
                    <p class="landing-hero__intro">
                        Unish brings admissions, attendance, timetables, exams, fees, and communication into one connected portal—so students, teachers, and administrators can focus on what matters: learning.
                    </p>
                    <div class="landing-hero__actions">
                        <a class="landing-button landing-button--primary" href="{{ auth()->check() ? route('dashboard') : route('register') }}">
                            @auth Open your school workspace @else Bring your school to Unish @endauth
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a class="landing-button landing-button--quiet" href="#platform">
                            Explore the platform
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v11m-4-4 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                    <div class="landing-hero__audience">
                        <span class="landing-hero__audience-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20m16 0v-1.6a3.4 3.4 0 0 0-2.6-3.3M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm10-3.5a3.5 3.5 0 0 1-2.5 3.35" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span>Made for school leaders, teachers, and learners</span>
                    </div>
                </div>

                <div class="landing-hero__visual">
                    <p class="landing-hero__visual-caption">A clearer view of your school day</p>
                    <div class="landing-preview" aria-hidden="true">
                        <div class="landing-preview__topbar">
                            <div class="landing-preview__brand">
                                <span class="landing-preview__brand-icon">
                                    <svg viewBox="0 0 24 24" fill="none"><path d="M3 9.5 12 4l9 5.5-9 5-9-5Z" fill="currentColor"/><path d="M6 12v5h12v-5M9 14v2m3-2v2m3-2v2M4 20h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </span>
                                <span>Unish</span>
                            </div>
                            <span class="landing-preview__status"><i></i> School overview</span>
                            <span class="landing-preview__avatar">S</span>
                        </div>
                        <div class="landing-preview__body">
                            <aside class="landing-preview__sidebar">
                                <span class="landing-preview__side-label">WORKSPACE</span>
                                <span class="landing-preview__side-item landing-preview__side-item--active"><b>◫</b> Overview</span>
                                <span class="landing-preview__side-item"><b>▦</b> Academics</span>
                                <span class="landing-preview__side-item"><b>♧</b> Community</span>
                                <span class="landing-preview__side-item"><b>◷</b> Operations</span>
                                <span class="landing-preview__side-item"><b>↗</b> Progress</span>
                                <div class="landing-preview__sidebar-note">
                                    <span class="landing-preview__note-mark">✦</span>
                                    <span>One place for the work that matters.</span>
                                </div>
                            </aside>
                            <div class="landing-preview__content">
                                <div class="landing-preview__heading">
                                    <div>
                                        <span class="landing-preview__overline">YOUR SCHOOL, AT A GLANCE</span>
                                        <h2>A day in sync</h2>
                                    </div>
                                    <span class="landing-preview__date">Today <b>⌄</b></span>
                                </div>
                                <div class="landing-preview__tiles">
                                    <div class="landing-preview__tile landing-preview__tile--violet">
                                        <span class="landing-preview__tile-icon">✳</span>
                                        <span class="landing-preview__tile-label">Learning</span>
                                        <strong>Courses &amp; classes</strong>
                                        <span class="landing-preview__tile-foot">Lessons, assignments, exams</span>
                                    </div>
                                    <div class="landing-preview__tile landing-preview__tile--mint">
                                        <span class="landing-preview__tile-icon">↗</span>
                                        <span class="landing-preview__tile-label">School life</span>
                                        <strong>People &amp; progress</strong>
                                        <span class="landing-preview__tile-foot">Learners, teachers, families</span>
                                    </div>
                                </div>
                                <div class="landing-preview__schedule">
                                    <div class="landing-preview__schedule-head">
                                        <strong>Keep the essentials close</strong>
                                        <span>Connected tools</span>
                                    </div>
                                    <div class="landing-preview__schedule-row">
                                        <span class="landing-preview__schedule-icon landing-preview__schedule-icon--blue">▤</span>
                                        <span><b>Timetables</b><small>Plan the rhythm of the day</small></span>
                                        <span class="landing-preview__row-arrow">↗</span>
                                    </div>
                                    <div class="landing-preview__schedule-row">
                                        <span class="landing-preview__schedule-icon landing-preview__schedule-icon--peach">◎</span>
                                        <span><b>Fees &amp; payments</b><small>Keep school operations visible</small></span>
                                        <span class="landing-preview__row-arrow">↗</span>
                                    </div>
                                    <div class="landing-preview__schedule-row">
                                        <span class="landing-preview__schedule-icon landing-preview__schedule-icon--green">⌂</span>
                                        <span><b>Learning resources</b><small>Help everyone find what they need</small></span>
                                        <span class="landing-preview__row-arrow">↗</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="landing-preview__bottomline">
                            <span><i></i> One connected school portal</span>
                            <span>Designed for real school days</span>
                        </div>
                    </div>
                    <span class="landing-float-tag landing-float-tag--top"><span>01</span> Learn together</span>
                    <span class="landing-float-tag landing-float-tag--bottom"><span>02</span> Run with clarity</span>
                </div>
            </div>

            <div class="landing-container landing-hero__foot">
                <span>One portal. Many moving parts.</span>
                <a href="#platform" aria-label="Scroll to explore the Unish platform">
                    Scroll to explore
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 3v13m-5-5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </section>

        <section class="landing-capabilities" aria-label="What Unish brings together">
            <div class="landing-container landing-capabilities__inner">
                <p>One home for</p>
                <span>Academics</span>
                <i aria-hidden="true"></i>
                <span>Admissions &amp; attendance</span>
                <i aria-hidden="true"></i>
                <span>Timetables &amp; exams</span>
                <i aria-hidden="true"></i>
                <span>Fees &amp; communication</span>
            </div>
        </section>

        <section class="landing-platform" id="platform">
            <div class="landing-container">
                <div class="landing-platform__intro" data-reveal>
                    <div>
                        <p class="landing-eyebrow"><span class="landing-eyebrow__dash"></span> ONE CONNECTED PLATFORM</p>
                        <h2>Less switching.<br><span>More meaningful work.</span></h2>
                    </div>
                    <p class="landing-platform__description">
                        School life moves across classrooms, people, and priorities. Unish brings admissions, attendance, classes, learning, fees, and communication into a shared place—so information is easier to find and everyday work feels more connected.
                    </p>
                </div>

                <div class="landing-platform__showcase" data-reveal>
                    <div class="landing-platform__visual" aria-hidden="true">
                        <div class="landing-orbit landing-orbit--one"></div>
                        <div class="landing-orbit landing-orbit--two"></div>
                        <div class="landing-orbit__core">
                            <span class="landing-orbit__logo">
                                <svg viewBox="0 0 40 40" fill="none"><path d="M5 14.5 20 6l15 8.5-15 8.5L5 14.5Z" fill="currentColor"/><path d="M10 18v10h20V18M15 20v5m5-5v5m5-5v5M7 32h26" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <strong>One school</strong>
                            <span>moving together</span>
                        </div>
                        <span class="landing-orbit__node landing-orbit__node--top"><b>01</b> Learning</span>
                        <span class="landing-orbit__node landing-orbit__node--right"><b>02</b> Operations</span>
                        <span class="landing-orbit__node landing-orbit__node--bottom"><b>03</b> Progress</span>
                        <span class="landing-orbit__spark landing-orbit__spark--one"></span>
                        <span class="landing-orbit__spark landing-orbit__spark--two"></span>
                    </div>
                    <div class="landing-platform__list">
                        <article class="landing-feature">
                            <span class="landing-feature__number">01</span>
                            <div>
                                <h3>Teach and learn</h3>
                                <p>Bring courses, assignments, exams, grades, and attendance into a clearer learning flow.</p>
                            </div>
                            <span class="landing-feature__arrow" aria-hidden="true">↗</span>
                        </article>
                        <article class="landing-feature">
                            <span class="landing-feature__number">02</span>
                            <div>
                                <h3>Keep school life moving</h3>
                                <p>Organize admissions, classes, people, schedules, and the work behind the school day.</p>
                            </div>
                            <span class="landing-feature__arrow" aria-hidden="true">↗</span>
                        </article>
                        <article class="landing-feature">
                            <span class="landing-feature__number">03</span>
                            <div>
                                <h3>Make progress visible</h3>
                                <p>Keep learning resources, performance, fees, and essential updates within reach.</p>
                            </div>
                            <span class="landing-feature__arrow" aria-hidden="true">↗</span>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="landing-community" id="community">
            <div class="landing-community__texture" aria-hidden="true"></div>
            <div class="landing-container landing-community__layout">
                <div class="landing-community__copy" data-reveal>
                    <p class="landing-eyebrow landing-eyebrow--light"><span class="landing-eyebrow__dash"></span> BUILT AROUND PEOPLE</p>
                    <h2>One school.<br><span>Every role in rhythm.</span></h2>
                    <p>When the whole school can find what they need, it’s easier to focus on what matters: helping students learn and thrive.</p>
                    <a class="landing-text-link landing-text-link--light" href="{{ route('register') }}">
                        Find your school’s rhythm
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <div class="landing-community__roles" data-reveal>
                    <article class="landing-role">
                        <span class="landing-role__icon landing-role__icon--violet" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 20h18M5 20V8l7-4 7 4v12M9 20v-5h6v5M8 10h.01M12 10h.01M16 10h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h3>School leaders</h3><p>Keep classes, people, and operations in view.</p></div>
                        <span class="landing-role__index">01</span>
                    </article>
                    <article class="landing-role">
                        <span class="landing-role__icon landing-role__icon--mint" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 19.5V4.8A1.8 1.8 0 0 1 5.8 3H20v17H5.8A1.8 1.8 0 0 1 4 18.2m0 0A1.8 1.8 0 0 1 5.8 16H20M8 7h8m-8 4h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h3>Teachers</h3><p>Plan courses, assignments, and exams with less friction.</p></div>
                        <span class="landing-role__index">02</span>
                    </article>
                    <article class="landing-role">
                        <span class="landing-role__icon landing-role__icon--peach" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 3.5 7.5 12 12l8.5-4.5L12 3Zm-6 7.7V16l6 3.5 6-3.5v-5.3M20.5 7.5v7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h3>Students</h3><p>Reach coursework, resources, and grades in one place.</p></div>
                        <span class="landing-role__index">03</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="landing-approach" id="about">
            <div class="landing-container landing-approach__layout">
                <div class="landing-approach__statement" data-reveal>
                    <p class="landing-eyebrow"><span class="landing-eyebrow__dash"></span> A BETTER SCHOOL EXPERIENCE</p>
                    <h2>Technology should make room for <span>the human side</span> of education.</h2>
                    <p>Unish is a subscription-based, multi-tenant school portal for primary, secondary, and tertiary institutions. It connects the everyday work of education without losing sight of the people at its heart.</p>
                    <a class="landing-text-link" href="{{ route('features') }}">
                        Discover what Unish can do
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <aside class="landing-day-card" data-reveal aria-labelledby="landing-day-card-title">
                    <div class="landing-day-card__header">
                        <span class="landing-day-card__mark" aria-hidden="true">✦</span>
                        <div><span>THE UNISH APPROACH</span><h3 id="landing-day-card-title">Make every moment count.</h3></div>
                    </aside>
                    <div class="landing-day-card__steps">
                        <div class="landing-day-step">
                            <span class="landing-day-step__dot landing-day-step__dot--blue"></span>
                            <span><b>Plan</b><small>Bring structure to the school day.</small></span>
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div class="landing-day-step">
                            <span class="landing-day-step__dot landing-day-step__dot--violet"></span>
                            <span><b>Teach</b><small>Give learning the tools and space it needs.</small></span>
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div class="landing-day-step">
                            <span class="landing-day-step__dot landing-day-step__dot--mint"></span>
                            <span><b>Grow</b><small>Keep progress and people connected.</small></span>
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                    </div>
                    <div class="landing-day-card__footer"><span></span> A connected day starts with a clearer view.</div>
                </div>
            </div>
        </section>

        <section class="landing-cta" id="contact">
            <div class="landing-cta__orb landing-cta__orb--one" aria-hidden="true"></div>
            <div class="landing-cta__orb landing-cta__orb--two" aria-hidden="true"></div>
            <div class="landing-container landing-cta__inner" data-reveal>
                <div>
                    <p class="landing-eyebrow landing-eyebrow--light"><span class="landing-eyebrow__dot" aria-hidden="true"></span> YOUR SCHOOL, IN SYNC</p>
                    <h2>Make space for what matters.</h2>
                    <p>Bring your school’s learning, admissions, attendance, and operations into one connected place with Unish.</p>
                </div>
                <div class="landing-cta__actions">
                    <a class="landing-button landing-button--white" href="{{ auth()->check() ? route('dashboard') : route('register') }}">
                        @auth Open your workspace @else Register your school @endauth
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    @auth
                        <a class="landing-cta__login" href="{{ route('dashboard') }}">Go to your dashboard</a>
                    @else
                        <a class="landing-cta__login" href="{{ route('login') }}">Already part of Unish? Log in</a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-container">
            <div class="landing-footer__main">
                <div class="landing-footer__brand">
                    <a class="landing-brand" href="{{ route('welcome') }}" aria-label="Unish home">
                        <span class="landing-brand__mark" aria-hidden="true">
                            <svg viewBox="0 0 40 40" fill="none">
                                <path d="M5 14.5 20 6l15 8.5-15 8.5L5 14.5Z" fill="currentColor" opacity=".96"/>
                                <path d="M10 18v10h20V18M15 20v5m5-5v5m5-5v5M7 32h26" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M33 16.5v7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="landing-brand__wordmark">Unish</span>
                    </a>
                    <p>One connected school portal for learning, operations, and the people who bring it all to life.</p>
                </div>
                <div class="landing-footer__links">
                    <div><strong>Explore</strong><a href="#platform">Platform</a><a href="#community">Who it’s for</a><a href="{{ route('features') }}">Features</a><a href="{{ route('pricing') }}">Pricing</a></div>
                    <div><strong>Unish</strong><a href="{{ route('about') }}">About</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('documentation') }}">Documentation</a><a href="{{ route('status') }}">System status</a></div>
                </div>
                <div class="landing-footer__contact">
                    <strong>We’re here to help</strong>
                    <a href="mailto:support@unishportal.com">support@unishportal.com</a>
                    <a href="tel:+256760255970">+256 760 255970</a>
                    <span>Made for schools, with care.</span>
                </div>
            </div>
            <div class="landing-footer__bottom">
                <span>© {{ date('Y') }} Unish Portal. All rights reserved.</span>
                <div><a href="{{ route('privacy-policy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a><a href="{{ route('cookie-policy') }}">Cookies</a></div>
            </div>
        </div>
    </footer>
</body>
</html>
