<x-app-layout>
    <x-ui.page-header
        title="Edit school fee"
        subtitle="Update the fee structure. Existing invoices keep their own amounts."
        icon="fa-money-check-dollar"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.fees.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Fee details" icon="fa-file-invoice-dollar">
                <form method="POST" action="{{ route('admin.finance.fees.update', $schoolFee) }}" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <x-ui.input name="name" label="Fee name" :value="old('name', $schoolFee->name)" required />
                    <x-ui.textarea name="description" label="Description" :value="old('description', $schoolFee->description)" rows="3" />

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="amount" type="number" step="0.01" min="0" label="Amount" :value="old('amount', $schoolFee->amount)" required />
                        <x-ui.input name="due_date" type="date" label="Due date" :value="old('due_date', optional($schoolFee->due_date)->format('Y-m-d'))" />
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div>
                            <label for="class_id" class="field-label">Applies to</label>
                            <select id="class_id" name="class_id" class="field-select">
                                <option value="">All students</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id', $schoolFee->class_id) == $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-ui.input name="academic_year" label="Academic year" :value="old('academic_year', $schoolFee->academic_year)" />
                        <x-ui.input name="term" label="Term" :value="old('term', $schoolFee->term)" />
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-slate-700 dark:text-neutral-200">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-indigo-600" @checked(old('is_active', $schoolFee->is_active))>
                        Active fee
                    </label>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.finance.fees.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-check">Update fee</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Invoice status" icon="fa-receipt">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Invoices generated</dt><dd class="font-semibold text-slate-900 dark:text-white">{{ $schoolFee->invoices()->count() }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Paid</dt><dd class="font-semibold text-emerald-600">{{ $schoolFee->invoices()->where('status', 'paid')->count() }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Pending/overdue</dt><dd class="font-semibold text-amber-600">{{ $schoolFee->invoices()->whereIn('status', ['pending','unpaid','overdue'])->count() }}</dd></div>
            </dl>
            <form method="POST" action="{{ route('admin.finance.fees.generate', $schoolFee) }}" class="mt-4">
                @csrf
                <x-ui.button type="submit" variant="secondary" icon="fa-file-circle-plus" class="w-full">Generate missing invoices</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>
