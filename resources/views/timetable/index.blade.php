<x-app-layout>
    <x-ui.page-header
        title="Timetable"
        subtitle="Class schedules and session times."
        icon="fa-calendar-week"
        eyebrow="School workspace"
    >
        @if (in_array(auth()->user()->role, ['admin', 'superadmin']))
            <x-ui.button :href="route('timetable.create')" variant="primary" icon="fa-plus" size="sm">Add entry</x-ui.button>
        @endif
    </x-ui.page-header>

    <x-ui.card title="Schedule" :subtitle="$timetables->count().' entries'" icon="fa-calendar-week" :padded="false">
        <div class="overflow-x-auto">
            <table class="table-premium">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Class</th>
                        <th>Course</th>
                        <th>Room</th>
                        @if (in_array(auth()->user()->role, ['admin', 'superadmin']))
                            <th class="text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($timetables as $t)
                        <tr>
                            <td class="text-sm font-semibold text-slate-900 dark:text-white">{{ $t->day_of_week }}</td>
                            <td class="text-xs text-slate-500">{{ \Illuminate\Support\Str::of($t->start_time)->limit(5, '') }} – {{ \Illuminate\Support\Str::of($t->end_time)->limit(5, '') }}</td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $t->class->name ?? 'N/A' }}</td>
                            <td class="text-xs text-slate-600 dark:text-neutral-300">{{ $t->course->name ?? '—' }}</td>
                            <td class="text-xs text-slate-500">{{ $t->room ?: '—' }}</td>
                            @if (in_array(auth()->user()->role, ['admin', 'superadmin']))
                                <td class="text-right">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('timetable.edit', $t) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('timetable.destroy', $t) }}" method="POST" class="inline" onsubmit="return confirm('Delete this entry?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ in_array(auth()->user()->role, ['admin','superadmin']) ? 6 : 5 }}"><x-ui.empty-state icon="fa-calendar-week" title="No timetable entries" message="Schedule entries will appear here once created." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>

