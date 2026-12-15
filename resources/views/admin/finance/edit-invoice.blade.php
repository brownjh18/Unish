<x-app-layout>
    <x-ui.page-header
        :title="'Edit invoice #'.$invoice->id"
        subtitle="Update the invoice details, amount or payment status."
        icon="fa-file-pen"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.show-invoice', $invoice)" variant="secondary" icon="fa-arrow-left" size="sm">View invoice</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Invoice details" icon="fa-file-invoice">
                <form method="POST" action="{{ route('admin.finance.update-invoice', $invoice) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.select name="student_id" label="Student" :options="$students->pluck('name', 'id')->all()" :selected="$invoice->student_id" required />
                    <x-ui.input name="description" label="Description" :value="$invoice->description" required />
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <x-ui.input name="amount" type="number" step="0.01" min="0" label="Amount" :value="$invoice->amount" required />
                        <x-ui.input name="due_date" type="date" label="Due date" :value="optional($invoice->due_date)->format('Y-m-d')" required />
                        <x-ui.select name="status" label="Status" :options="['pending' => 'Pending', 'unpaid' => 'Unpaid', 'paid' => 'Paid', 'overdue' => 'Overdue', 'cancelled' => 'Cancelled']" :selected="$invoice->status" required />
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.finance.invoices')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Invoice snapshot" icon="fa-circle-info">
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Student</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $invoice->student->name ?? 'N/A' }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Created</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $invoice->created_at?->format('M d, Y') }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Payments</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $invoice->payments()->count() }}</span>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
