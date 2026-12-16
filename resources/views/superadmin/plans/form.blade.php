<x-app-layout>
    <x-ui.page-header
        :title="$plan->exists ? 'Edit plan' : 'Create plan'"
        :subtitle="$plan->exists ? 'Update pricing and details shown during school registration.' : 'Add a subscription plan for school registration.'"
        icon="fa-tags"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.plans.index')" variant="secondary" icon="fa-arrow-left" size="sm">All plans</x-ui.button>
    </x-ui.page-header>

    <x-ui.card :title="$plan->exists ? 'Plan details' : 'New plan'" icon="fa-pen-to-square">
        <form method="POST" action="{{ $plan->exists ? route('superadmin.plans.update', $plan) : route('superadmin.plans.store') }}" class="space-y-5">
            @csrf
            @if($plan->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label class="field-label" for="name">Plan name</label>
                    <input id="name" name="name" type="text" class="field-input" value="{{ old('name', $plan->name) }}" required>
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="tagline">Tagline</label>
                    <input id="tagline" name="tagline" type="text" class="field-input" value="{{ old('tagline', $plan->tagline) }}" placeholder="Short description shown under the name">
                    @error('tagline')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="price">Price <span class="normal-case text-slate-400" id="price-hint">(per period)</span></label>
                    <input id="price" name="price" type="number" step="0.01" min="0" class="field-input" value="{{ old('price', $plan->price ?? 0) }}" required>
                    <p class="mt-1 text-[11px] text-slate-400">Use 0 for a free plan. For multi-year plans, enter the price per year.</p>
                    @error('price')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="currency">Currency</label>
                    <input id="currency" name="currency" type="text" class="field-input" value="{{ old('currency', $plan->currency ?: config('registration.currency', 'UGX')) }}" required>
                    @error('currency')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="period">Billing period</label>
                    <select id="period" name="period" class="field-select" required>
                        @foreach(\App\Models\Plan::periodOptions() as $value => $label)
                            <option value="{{ $value }}" @selected(old('period', $plan->period ?: 'monthly') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('period')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div id="max-years-wrap">
                    <label class="field-label" for="max_years">Maximum years (for “More than a year”)</label>
                    <input id="max_years" name="max_years" type="number" min="2" max="10" class="field-input" value="{{ old('max_years', $plan->max_years ?: 5) }}">
                    <p class="mt-1 text-[11px] text-slate-400">Schools will see options from 2 years up to this number.</p>
                    @error('max_years')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="sort_order">Display order</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="field-input" value="{{ old('sort_order', $plan->sort_order ?? 0) }}">
                    @error('sort_order')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div id="year-prices-wrap" class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 dark:border-neutral-800 dark:bg-neutral-950/40">
                <div class="mb-3">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Manual prices per duration (multi-year)</p>
                    <p class="mt-1 text-[11px] text-slate-500 dark:text-neutral-400">Set the total amount for each year option. Leave blank to auto-calculate as (price per year × years).</p>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @for ($y = 2; $y <= 10; $y++)
                        @php $existing = is_array($plan->year_prices ?? null) ? ($plan->year_prices[$y] ?? $plan->year_prices[(string)$y] ?? '') : ''; @endphp
                        <div class="year-price-row" data-year="{{ $y }}">
                            <label class="field-label" for="year_price_{{ $y }}">{{ $y }} years total</label>
                            <input id="year_price_{{ $y }}" name="year_prices[{{ $y }}]" type="number" step="0.01" min="0" class="field-input" value="{{ old('year_prices.'.$y, $existing) }}" placeholder="Auto">
                        </div>
                    @endfor
                </div>
            </div>
            <div>
                <label class="field-label" for="features_text">Features (one per line)</label>
                <textarea id="features_text" name="features_text" rows="7" class="field-input" placeholder="Up to 150 students&#10;Classes, streams and attendance&#10;Email support">{{ old('features_text', implode("\n", (array) ($plan->features ?? []))) }}</textarea>
                @error('features_text')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-wrap gap-6">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-neutral-200">
                    <input type="checkbox" name="popular" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" @checked(old('popular', $plan->popular))>
                    Mark as popular
                </label>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-neutral-200">
                    <input type="checkbox" name="active" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" @checked(old('active', $plan->exists ? $plan->active : true))>
                    Active (visible during registration)
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5 dark:border-neutral-800">
                <x-ui.button :href="route('superadmin.plans.index')" variant="secondary">Cancel</x-ui.button>
                <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">{{ $plan->exists ? 'Save changes' : 'Create plan' }}</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <script>
        (function () {
            var period = document.getElementById('period');
            var wrap = document.getElementById('max-years-wrap');
            var hint = document.getElementById('price-hint');
            var yearWrap = document.getElementById('year-prices-wrap');
            var maxYears = document.getElementById('max_years');
            function sync() {
                var v = period.value;
                var multi = v === 'multi_year';
                wrap.style.display = multi ? '' : 'none';
                yearWrap.style.display = multi ? '' : 'none';
                hint.textContent = v === 'monthly' ? '(per month)' : (v === 'annually' ? '(per year)' : '(per year, fallback for unset totals)');
                var max = parseInt(maxYears.value || '5', 10);
                if (isNaN(max) || max < 2) max = 2;
                document.querySelectorAll('.year-price-row').forEach(function (row) {
                    var y = parseInt(row.getAttribute('data-year'), 10);
                    row.style.display = (multi && y <= max) ? '' : 'none';
                });
            }
            period.addEventListener('change', sync);
            maxYears.addEventListener('input', sync);
            maxYears.addEventListener('change', sync);
            sync();
        })();
    </script>
</x-app-layout>
