<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$exam->title"
        subtitle="Update the exam schedule or details."
        icon="fa-pen-to-square"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.exams.results', $exam)" variant="secondary" icon="fa-ranking-star" size="sm">Results</x-ui.button>
        <x-ui.button :href="route('teacher.exams.index')" variant="ghost" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Exam details" icon="fa-file-pen">
                <form method="POST" action="{{ route('teacher.exams.update', $exam) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input name="title" label="Title" :value="$exam->title" required />
                    <x-ui.textarea name="description" label="Description" :value="$exam->description" :rows="4" />
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="exam_date" type="datetime-local" label="Exam date &amp; time" :value="optional($exam->exam_date)->format('Y-m-d\TH:i')" required />
                        <x-ui.input name="duration" type="number" min="30" max="480" label="Duration (minutes)" :value="$exam->duration" required />
                    </div>

                    <div class="border-t border-slate-100 pt-5 dark:border-neutral-800">
                        @include('teacher.partials.question-builder', ['questions' => $exam->assessmentQuestions, 'name' => 'questions', 'locked' => $exam->assessmentAttempts()->exists()])
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('teacher.exams.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Exam snapshot" icon="fa-circle-info">
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Course</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $exam->course->name ?? 'N/A' }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Results</span>
                    <x-ui.badge tone="accent">{{ $exam->results()->count() }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Duration</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $exam->duration }} min</span>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
