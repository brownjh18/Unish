<x-app-layout>
    <x-ui.page-header
        title="School fees"
        subtitle="Set fee structures and generate invoices for students."
        icon="fa-money-check-dollar"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.index')" variant="secondary" icon="fa-arrow-left" size="sm">Finance</x-ui.button>
        <x-ui.button :href="route('admin.finance.fees.create')" variant="primary" icon="fa-plus" size="sm">Set fee</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="Fee structures" :subtitle="$fees->count().' fee(s) configured'" icon="fa-list" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Fee</th>
                        <th>Amount</th>
                        <th>Applies to</th>
                        <th>Due date</th>
                        <th>Status</th>
                        <th>Invoices</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fees as $fee)
                        <tr>
                            <td>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $fee->name }}</p>
                                <p class="max-w-[16rem] truncate text-[11px] text-slate-400">
                                    {{ $fee->term ? $fee->term : 'Term -' }}{{ $fee->academic_year ? ' ? '.$fee->academic_year : '' }}
                                    {{ $fee->description ? ' ? '.$fee->description : '' }}
                                </p>
                            </td>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">${{ number_format($fee->amount, 2) }}</td>
                            <td class="text-xs text-slate-500">{{ $fee->schoolClass?->name ?? 'All students' }}</td>
                            <td class="text-xs text-slate-500">{{ $fee->due_date?->format('M d, Y') ?? '-' }}</td>
                            <td>
                                <x-ui.badge :tone="$fee->is_active ? 'success' : 'neutral'" dot>{{ $fee->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
                            </td>
                            <td class="text-sm text-slate-600 dark:text-neutral-300">{{ $fee->invoices_count }}</td>
                            <td class="text-right">
                                <div class="flex justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.finance.fees.generate', $fee) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Generate invoices for students missing this fee">
                                            <i class="fas fa-file-circle-plus"></i> Generate
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.finance.fees.edit', $fee) }}" class="btn btn-secondary btn-sm"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('admin.finance.fees.destroy', $fee) }}" onsubmit="return confirm('Delete this fee structure? Existing invoices will remain.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><x-ui.empty-state icon="fa-money-check-dollar" title="No school fees set" message="Create a fee structure to bill students and track payments." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
