<x-app-layout>
    <x-ui.page-header
        title="Add a class"
        subtitle="Create a class and assign a class teacher. You can add streams after saving."
        icon="fa-plus"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.classes.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to classes</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Class details" icon="fa-layer-group">
                <form method="POST" action="{{ route('admin.classes.store') }}" class="space-y-5">
                    @csrf

                    <x-ui.input name="name" label="Class name" :value="old('name')" required placeholder="e.g. Grade 10A" />
                    <x-ui.textarea name="description" label="Description" :value="old('description')" :rows="4" placeholder="Optional notes about this class" />
                    <x-ui.select name="teacher_id" label="Class teacher" :options="$teachers->pluck('name', 'id')->all()" :selected="old('teacher_id')" required hint="The teacher responsible for this class group." />

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.classes.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Create class</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Good to know" icon="fa-lightbulb">
            <ul class="space-y-3 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Each class can have one class teacher.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Add streams (e.g. A, B, Blue) to split large classes.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Courses are assigned to classes, then to teachers.</li>
            </ul>
        </x-ui.card>
    </div>
</x-app-layout>
