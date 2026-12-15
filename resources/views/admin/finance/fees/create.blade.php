<x-app-layout>
    <x-ui.page-header
        title="Set school fee"
        subtitle="Define a fee and optionally generate invoices for applicable students."
        icon="fa-money-check-dollar"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.fees.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Fee details" icon="fa-file-invoice-dollar">
                <form method="POST" action="{{ route('admin.finance.fees.store') }}" class="space-y-5">
                    @csrf
                    <x-ui.input name="name" label="Fee name" :value="old('name')" required placeholder="e.g. Term 1 Tuition" />
                    <x-ui.textarea name="description" label="Description" :value="old('description')" rows="3" placeholder="Optional details for students" />

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="amount" type="number" step="0.01" min="0" label="Amount" :value="old('amount')" required />
                        <x-ui.input name="due_date" type="date" label="Due date" :value="old('due_date')" />
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        <div>
                            <label for="class_id" class="field-label">Applies to</label>
                            <select id="class_id" name="class_id" class="field-select">
                                <option value="">All students</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-ui.input name="academic_year" label="Academic year" :value="old('academic_year')" placeholder="e.g. 2026" />
                        <x-ui.input name="term" label="Term" :value="old('term')" placeholder="e.g. Term 1" />
                    </div>

                    <div class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4 dark:border-neutral-700 sm:flex-row sm:items-center sm:justify-between">
                        <label class="flex items-center gap-2.5 text-sm text-slate-700 dark:text-neutral-200">
                            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-indigo-600" @checked(old('is_active', true))>
                            Active fee
                        </label>
                        <label class="flex items-center gap-2.5 text-sm text-slate-700 dark:text-neutral-200">
                            <input type="checkbox" name="generate_invoices" value="1" class="rounded border-slate-300 text-indigo-600" @checked(old('generate_invoices', true))>
                            Generate invoices for applicable students now
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.finance.fees.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-check">Save fee</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="How it works" icon="fa-lightbulb">
            <ul class="space-y-3 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Set the amount and due date for a fee.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Apply to all students or a specific class.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Generated invoices appear on each student's Fees page.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Paid/due status updates as payments are recorded.</li>
            </ul>
        </x-ui.card>
    </div>
</x-app-layout>
