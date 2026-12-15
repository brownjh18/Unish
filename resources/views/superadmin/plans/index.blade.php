<x-app-layout>
    <x-ui.page-header
        title="Subscription plans"
        subtitle="Set the plans and prices schools see during registration."
        icon="fa-tags"
        eyebrow="Superadmin workspace"
    >
        <x-ui.button :href="route('superadmin.plans.create')" variant="primary" icon="fa-plus" size="sm">Add plan</x-ui.button>
    </x-ui.page-header>

    <x-ui.card title="Plans" :subtitle="$plans->count().' plan(s)'" icon="fa-layer-group" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Price</th>
                        <th>Period</th>
                        <th>Features</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($plans as $plan)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $plan->name }}</p>
                                    @if($plan->popular)
                                        <x-ui.badge tone="info">Popular</x-ui.badge>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-400">{{ $plan->tagline ?: '—' }}</p>
                            </td>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">
                                {{ $plan->isPaid() ? ($plan->currency.' '.number_format($plan->price, 0)) : 'Free' }}
                            </td>
                            <td class="text-xs capitalize text-slate-500">{{ $plan->period }}</td>
                            <td class="text-xs text-slate-500">{{ count((array) $plan->features) }} feature(s)</td>
                            <td>
                                <x-ui.badge :tone="$plan->active ? 'success' : 'neutral'" dot>{{ $plan->active ? 'Active' : 'Hidden' }}</x-ui.badge>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('superadmin.plans.edit', $plan) }}" class="btn btn-ghost btn-sm" title="Edit"><i class="fas fa-pen"></i></a>
                                    <form method="POST" action="{{ route('superadmin.plans.destroy', $plan) }}" onsubmit="return confirm('Remove this plan? Schools already assigned keep their stored plan value.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-ui.empty-state icon="fa-tags" title="No plans yet" message="Create a plan so schools can choose one during registration." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
