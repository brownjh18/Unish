<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$gradingScale->name"
        subtitle="Update this grade band's range or default status."
        icon="fa-pen-to-square"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.grading.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to grading</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Grade band" icon="fa-ranking-star">
                <form method="POST" action="{{ route('admin.grading.update', $gradingScale) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input name="name" label="Scale name" :value="$gradingScale->name" required />
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.select name="scale_type" label="Scale type" :options="['percentage' => 'Percentage', 'letter' => 'Letter', 'gpa' => 'GPA']" :selected="$gradingScale->scale_type" required />
                        <x-ui.input name="grade" label="Grade" :value="$gradingScale->grade" required />
                        <x-ui.input name="min_score" type="number" step="0.01" label="Minimum score" :value="$gradingScale->min_score" required />
                        <x-ui.input name="max_score" type="number" step="0.01" label="Maximum score" :value="$gradingScale->max_score" required />
                    </div>
                    <x-ui.textarea name="description" label="Description" :value="$gradingScale->description" :rows="3" />

                    <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700 dark:text-neutral-200">
                        <input type="checkbox" name="is_default" value="1" @checked($gradingScale->is_default)
                               class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20 dark:border-neutral-600 dark:bg-neutral-900">
                        Set as the default grading scale
                    </label>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.grading.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Band snapshot" icon="fa-circle-info">
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Grade</span>
                    <span class="font-display text-xl font-extrabold text-slate-900 dark:text-white">{{ $gradingScale->grade }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Range</span>
                    <span class="font-semibold">{{ number_format($gradingScale->min_score, 1) }} – {{ number_format($gradingScale->max_score, 1) }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Type</span>
                    <x-ui.badge tone="accent">{{ ucfirst($gradingScale->scale_type) }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Default</span>
                    <x-ui.badge :tone="$gradingScale->is_default ? 'success' : 'neutral'">{{ $gradingScale->is_default ? 'Yes' : 'No' }}</x-ui.badge>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
