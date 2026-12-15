@php
    $tenant = auth()->user()->tenant;
    $label = $tenant?->courseLabel() ?? 'Course';
    $labelPlural = $tenant?->courseLabel(true) ?? 'Courses';
@endphp
<x-app-layout>
    <x-ui.page-header
        :title="'Add a '.strtolower($label)"
        :subtitle="'Create a '.strtolower($label).' and assign it to a class and teacher.'"
        icon="fa-plus"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.courses.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to {{ strtolower($labelPlural) }}</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card :title="$label.' details'" icon="fa-book-open">
                <form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-5">
                    @csrf

                    <x-ui.input name="name" :label="$label.' name'" :value="old('name')" required placeholder="e.g. Mathematics" />
                    <x-ui.textarea name="description" label="Description" :value="old('description')" :rows="4" placeholder="Optional {{ strtolower($label) }} description" />

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.select name="class_id" label="Class" :options="$classes->pluck('name', 'id')->all()" :selected="old('class_id')" required />
                        <x-ui.select name="teacher_id" label="Teacher" :options="$teachers->pluck('name', 'id')->all()" :selected="old('teacher_id')" required />
                        <x-ui.select name="co_teacher_id" label="Co-teacher (optional)" :options="$teachers->pluck('name', 'id')->all()" :selected="old('co_teacher_id')" placeholder="No co-teacher" />
                        <x-ui.input name="curriculum" label="Curriculum" :value="old('curriculum')" placeholder="e.g. National curriculum" />
                        <div class="flex items-end pb-1">
                            <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700 dark:text-neutral-200">
                                <input type="checkbox" name="is_compulsory" value="1" @checked(old('is_compulsory'))
                                       class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20 dark:border-neutral-600 dark:bg-neutral-900">
                                This is a compulsory (core) {{ strtolower($label) }}
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.courses.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Create {{ strtolower($label) }}</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="How courses work" icon="fa-lightbulb">
            <ul class="space-y-3 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> A course belongs to one class.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Each course can have a lead teacher and an optional co-teacher.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Compulsory courses are shown as core subjects.</li>
            </ul>
        </x-ui.card>
    </div>
</x-app-layout>
