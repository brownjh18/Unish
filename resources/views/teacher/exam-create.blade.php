<x-app-layout>
    <x-ui.page-header
        title="New exam"
        subtitle="Schedule an exam for one of your courses."
        icon="fa-plus"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.exams.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to exams</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Exam details" icon="fa-file-pen">
                <form method="POST" action="{{ route('teacher.exams.store') }}" class="space-y-5">
                    @csrf

                    <x-ui.input name="title" label="Title" :value="old('title')" required placeholder="e.g. End of term mathematics" />
                    <x-ui.select name="course_id" label="Course" :options="$courses->pluck('name', 'id')->all()" :selected="old('course_id')" required />
                    <x-ui.textarea name="description" label="Description" :value="old('description')" :rows="4" placeholder="What the exam covers" />
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="exam_date" type="datetime-local" label="Exam date &amp; time" :value="old('exam_date')" required />
                        <x-ui.input name="duration" type="number" min="30" max="480" label="Duration (minutes)" :value="old('duration', 60)" required />
                    </div>

                    <div class="border-t border-slate-100 pt-5 dark:border-neutral-800">
                        @include('teacher.partials.question-builder', ['questions' => collect(), 'name' => 'questions'])
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('teacher.exams.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-calendar-plus">Schedule exam</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Exam checklist" icon="fa-lightbulb">
            <ul class="space-y-3 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Pick a slot that doesn't clash with other exams.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Give enough time for the paper length.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Record results after marking.</li>
            </ul>
        </x-ui.card>
    </div>
</x-app-layout>
