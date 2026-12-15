<x-app-layout>
    <x-ui.page-header
        title="About Unish"
        subtitle="A modern school portal built for students, teachers and administrators."
        icon="fa-circle-info"
        eyebrow="Platform"
    />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <x-ui.card class="xl:col-span-2" title="Our mission" icon="fa-bullseye">
            <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">Unish empowers educational institutions with technology that simplifies administration, enhances teaching, and improves student outcomes through a clear, reliable digital experience.</p>
            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4 dark:bg-neutral-800/60">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">For schools</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400">Centralized management for users, classes, courses, finance and reporting.</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4 dark:bg-neutral-800/60">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">For learners</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-neutral-400">Assignments, exams, grades, resources and attendance in one place.</p>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Core values" icon="fa-star">
            <ul class="space-y-3 text-sm text-slate-600 dark:text-neutral-300">
                <li class="flex gap-2"><i class="fas fa-check accent-text mt-0.5"></i><span><strong class="text-slate-900 dark:text-white">Clarity</strong> — simple, focused workflows.</span></li>
                <li class="flex gap-2"><i class="fas fa-check accent-text mt-0.5"></i><span><strong class="text-slate-900 dark:text-white">Reliability</strong> — consistent and secure operations.</span></li>
                <li class="flex gap-2"><i class="fas fa-check accent-text mt-0.5"></i><span><strong class="text-slate-900 dark:text-white">Care</strong> — built around real school needs.</span></li>
            </ul>
        </x-ui.card>
    </div>
</x-app-layout>
