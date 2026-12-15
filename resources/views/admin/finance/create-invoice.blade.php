<x-app-layout>
    <x-ui.page-header
        title="Create invoice"
        subtitle="Bill a student for fees, trips or any other school charge."
        icon="fa-file-invoice-dollar"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.finance.invoices')" variant="secondary" icon="fa-arrow-left" size="sm">Invoices</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Invoice details" icon="fa-file-invoice">
                <form method="POST" action="{{ route('admin.finance.store-invoice') }}" class="space-y-5"
                      x-data="{ items: [{ description: '', amount: '' }], get total() { return this.items.reduce((sum, item) => sum + (parseFloat(item.amount) || 0), 0); } }">
                    @csrf

                    <x-ui.select name="student_id" label="Student" :options="$students->pluck('name', 'id')->all()" :selected="old('student_id')" required />
                    <x-ui.input name="description" label="Description" :value="old('description')" required placeholder="e.g. Term 1 tuition" />
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.input name="amount" type="number" step="0.01" min="0" label="Total amount" :value="old('amount')" required hint="You can itemise below; the total must match." />
                        <x-ui.input name="due_date" type="date" label="Due date" :value="old('due_date')" required />
                    </div>

                    <div class="rounded-xl border border-slate-200 p-4 dark:border-neutral-700">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Line items <span class="font-normal text-slate-400">(optional)</span></p>
                            <button type="button" class="btn btn-secondary btn-sm" @click="items.push({ description: '', amount: '' })">
                                <i class="fas fa-plus"></i> Add item
                            </button>
                        </div>
                        <div class="space-y-2">
                            <template x-for="(item, index) in items" :key="index">
                                <div class="flex flex-col gap-2 sm:flex-row">
                                    <input type="text" :name="`items[${index}][description]`" x-model="item.description" placeholder="Item description" class="field-input flex-1 !py-2 text-sm">
                                    <input type="number" step="0.01" min="0" :name="`items[${index}][amount]`" x-model="item.amount" placeholder="Amount" class="field-input !w-full !py-2 text-sm sm:!w-32">
                                    <button type="button" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" @click="items.splice(index, 1)" x-show="items.length > 1"><i class="fas fa-xmark"></i></button>
                                </div>
                            </template>
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3 text-sm dark:border-neutral-800">
                            <span class="font-semibold text-slate-600 dark:text-neutral-300">Item total</span>
                            <span class="font-bold text-slate-900 dark:text-white" x-text="'$' + total.toFixed(2)"></span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.finance.invoices')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-paper-plane">Create invoice</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Billing tips" icon="fa-lightbulb">
            <ul class="space-y-3 text-sm leading-relaxed text-slate-600 dark:text-neutral-300">
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Use line items to break down what the student is paying for.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Set a due date so reminders can be sent automatically.</li>
                <li class="flex gap-2.5"><i class="fas fa-check mt-1 text-xs text-emerald-500"></i> Record payments from the invoice page once received.</li>
            </ul>
        </x-ui.card>
    </div>
</x-app-layout>
