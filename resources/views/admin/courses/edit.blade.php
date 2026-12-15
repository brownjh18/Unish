@php
    $tenant = auth()->user()->tenant;
    $label = $tenant?->courseLabel() ?? 'Course';
    $labelPlural = $tenant?->courseLabel(true) ?? 'Courses';
@endphp
<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$course->name"
        :subtitle="'Update '.strtolower($label).' details, class and teacher assignment.'"
        icon="fa-pen-to-square"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.courses.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to {{ strtolower($labelPlural) }}</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card :title="$label.' details'" icon="fa-book-open">
                <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input name="name" :label="$label.' name'" :value="$course->name" required />
                    <x-ui.textarea name="description" label="Description" :value="$course->description" :rows="4" />

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.select name="class_id" label="Class" :options="$classes->pluck('name', 'id')->all()" :selected="$course->class_id" required />
                        <x-ui.select name="teacher_id" label="Teacher" :options="$teachers->pluck('name', 'id')->all()" :selected="$course->teacher_id" required />
                        <x-ui.select name="co_teacher_id" label="Co-teacher (optional)" :options="$teachers->pluck('name', 'id')->all()" :selected="$course->co_teacher_id" placeholder="No co-teacher" />
                        <x-ui.input name="curriculum" label="Curriculum" :value="$course->curriculum" placeholder="e.g. National curriculum" />
                        <div class="flex items-end pb-1">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700 dark:text-neutral-200">
                                <input type="checkbox" name="is_compulsory" value="1" @checked($course->is_compulsory)
                                       class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20 dark:border-neutral-600 dark:bg-neutral-900">
                                This is a compulsory (core) {{ strtolower($label) }}
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.courses.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Course snapshot" icon="fa-circle-info">
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                    <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Assignments</span>
                    <x-ui.badge tone="violet">{{ $course->assignments()->count() }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                    <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Enrolled students</span>
                    <x-ui.badge tone="success">{{ $course->students()->count() }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                    <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Type</span>
                    <x-ui.badge :tone="$course->is_compulsory ? 'amber' : 'neutral'">{{ $course->is_compulsory ? 'Compulsory' : 'Elective' }}</x-ui.badge>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
