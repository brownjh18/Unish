@php
    $statusTone = ['paid' => 'success', 'pending' => 'warning', 'unpaid' => 'warning', 'overdue' => 'danger', 'cancelled' => 'neutral'];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Invoices"
        subtitle="Every fee invoice issued to students, with live payment status."
        icon="fa-file-invoice"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.index')" variant="secondary" icon="fa-arrow-left" size="sm">Finance</x-ui.button>
        <x-ui.button :href="route('admin.finance.create-invoice')" variant="primary" icon="fa-plus" size="sm">Create invoice</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="All invoices" :subtitle="$invoices->total().' invoices'" icon="fa-file-invoice" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Due date</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <x-ui.avatar :name="$invoice->student->name ?? 'Student'" size="sm" />
                                    <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $invoice->student->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="max-w-[18rem] truncate text-xs text-slate-500">{{ $invoice->description }}</td>
                            <td class="text-sm font-bold text-slate-900 dark:text-white">${{ number_format($invoice->amount, 2) }}</td>
                            <td class="text-xs text-slate-500">{{ optional($invoice->due_date)->format('M d, Y') }}</td>
                            <td><x-ui.badge :tone="$statusTone[$invoice->status] ?? 'neutral'">{{ ucfirst($invoice->status) }}</x-ui.badge></td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.finance.show-invoice', $invoice) }}" class="btn btn-ghost btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('admin.finance.edit-invoice', $invoice) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.finance.destroy-invoice', $invoice) }}" onsubmit="return confirm('Delete this invoice?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-file-invoice" title="No invoices yet" message="Create your first invoice to start billing students." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-slot name="footer">{{ $invoices->links() }}</x-slot>
    </x-ui.card>
</x-app-layout>
