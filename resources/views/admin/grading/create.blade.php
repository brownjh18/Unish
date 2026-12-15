<x-app-layout>
    <x-ui.page-header
        title="Add grading scale"
        subtitle="Create a grade band such as A, B, C or a GPA range."
        icon="fa-plus"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.grading.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to grading</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Grade band" icon="fa-ranking-star">
                <form method="POST" action="{{ route('admin.grading.store') }}" class="space-y-5">
                    @csrf

                    <x-ui.input name="name" label="Scale name" :value="old('name')" required placeholder="e.g. A (Excellent)" />
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.select name="scale_type" label="Scale type" :options="['percentage' => 'Percentage', 'letter' => 'Letter', 'gpa' => 'GPA']" :selected="old('scale_type', 'percentage')" required />
                        <x-ui.input name="grade" label="Grade" :value="old('grade')" required placeholder="e.g. A" />
                        <x-ui.input name="min_score" type="number" step="0.01" label="Minimum score" :value="old('min_score')" required />
                        <x-ui.input name="max_score" type="number" step="0.01" label="Maximum score" :value="old('max_score')" required />
                    </div>
                    <x-ui.textarea name="description" label="Description" :value="old('description')" :rows="3" placeholder="Optional note shown to staff" />

                    <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-700 dark:text-neutral-200">
                        <input type="checkbox" name="is_default" value="1" @checked(old('is_default'))
                               class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900/20 dark:border-neutral-600 dark:bg-neutral-900">
                        Set as the default grading scale
                    </label>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.grading.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Create scale</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Grade bands explained" icon="fa-circle-info">
            <p class="text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                Each band maps a score range to a grade. For example, 90–100 = A, 80–89 = B. Bands should not overlap and the default scale is used when marking new work.
            </p>
        </x-ui.card>
    </div>
</x-app-layout>
