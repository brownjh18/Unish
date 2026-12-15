<x-app-layout>
    <x-ui.page-header title="Create grading scale" subtitle="This page is a placeholder; use the grading system." icon="fa-plus-circle" eyebrow="School workspace">
        <x-ui.button :href="route('admin.grading-scales.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>
    <x-ui.card>
        <x-ui.empty-state icon="fa-plus-circle" title="Not available here" message="Grading scale creation is available through the grading controller flow." />
        <div class="mt-4 flex justify-center gap-2">
            <x-ui.button :href="route('admin.grading-scales.index')" variant="secondary">Back</x-ui.button>
            <x-ui.button :href="route('admin.grading.index')" variant="primary">Open grading</x-ui.button>
        </div>
    </x-ui.card>
</x-app-layout>
