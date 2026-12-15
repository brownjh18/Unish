<x-app-layout>
    <x-ui.page-header
        title="New assignment"
        subtitle="Post work for one of your courses. Students will see it immediately."
        icon="fa-plus"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.assignments.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to assignments</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Assignment details" icon="fa-file-pen">
                <form method="POST" action="{{ route('teacher.assignments.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <x-ui.input name="title" label="Title" :value="old('title')" required placeholder="e.g. Chapter 4 problem set" />
                    <x-ui.select name="course_id" label="Course" :options="$courses->pluck('name', 'id')->all()" :selected="old('course_id')" required />
                    <div class="space-y-4 rounded-xl border border-slate-200 p-4 dark:border-neutral-700">
                        <x-ui.textarea name="description" label="Instructions" :value="old('description')" :rows="5" placeholder="Explain what students need to do" />
                        <div>
                            <label for="file" class="field-label">Instruction file <span class="font-normal text-slate-400">(optional - PDF, DOC, DOCX, PPT, XLS, images)</span></label>
                            <input id="file" name="files[]" type="file" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.zip" class="field-input !py-2 text-sm">
                            @error('file')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="due_date" type="date" label="Due date" :value="old('due_date')" required />
                    </div>

                    <div class="border-t border-slate-100 pt-5 dark:border-neutral-800">
                        @include('teacher.partials.question-builder', ['questions' => collect(), 'name' => 'questions'])
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('teacher.assignments.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-paper-plane">Publish assignment</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Tips for good assignments" icon="fa-lightbulb">
            <ul class="space-y-3 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Give clear, specific instructions.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Attach a rubric or reference file if useful.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Set a realistic due date with enough notice.</li>
            </ul>
        </x-ui.card>
    </div>
</x-app-layout>
