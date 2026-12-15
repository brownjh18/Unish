<x-app-layout>
    <x-ui.page-header
        title="Payment failed"
        subtitle="The payment could not be completed."
        icon="fa-circle-xmark"
        eyebrow="Finance"
    />

    <div class="max-w-2xl">
        <x-ui.card>
            <div class="py-6 text-center sm:py-8">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-rose-100 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400">
                    <i class="fas fa-times text-2xl"></i>
                </div>
                <h3 class="font-display text-2xl font-extrabold text-slate-900 dark:text-white">Payment could not be completed</h3>
                <p class="mt-2 text-sm text-slate-500 dark:text-neutral-400">{{ $message ?? 'Please try again or contact support.' }}</p>
                <div class="mt-6 flex flex-wrap justify-center gap-2">
                    <x-ui.button :href="route('dashboard')" variant="primary" icon="fa-house">Back to dashboard</x-ui.button>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
