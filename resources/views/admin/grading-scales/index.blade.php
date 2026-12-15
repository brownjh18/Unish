<x-app-layout>
    <x-ui.page-header title="Grading scales" subtitle="Define grading scales for your school." icon="fa-sliders" eyebrow="School workspace">
        <x-ui.button :href="route('admin.grading.index')" variant="primary" icon="fa-list" size="sm">Open grading</x-ui.button>
    </x-ui.page-header>
    <x-ui.card>
        <x-ui.empty-state icon="fa-sliders" title="Use the grading system" message="Grading scale management is handled in the Admin Grading section. This placeholder remains for compatibility." />
        <div class="mt-4 flex justify-center">
            <x-ui.button :href="route('admin.grading.index')" variant="secondary" icon="fa-arrow-right">Go to grading</x-ui.button>
        </div>
    </x-ui.card>
</x-app-layout>
