<x-app-layout>
    <x-ui.page-header
        title="Edit timetable entry"
        subtitle="Update the schedule details."
        icon="fa-calendar-week"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('timetable.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>

    <div class="max-w-3xl">
        <x-ui.card title="Entry details" icon="fa-calendar-week">
            <form method="POST" action="{{ route('timetable.update', $timetable) }}" class="space-y-5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="class_id" class="field-label">Class *</label>
                        <select id="class_id" name="class_id" required class="field-select">
                            @foreach ($classes as $c)
                                <option value="{{ $c->id }}" @selected(old('class_id', $timetable->class_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('class_id')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="course_id" class="field-label">Course</label>
                        <select id="course_id" name="course_id" class="field-select">
                            <option value="">None</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}" @selected(old('course_id', $timetable->course_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('course_id')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="day_of_week" class="field-label">Day *</label>
                        <select id="day_of_week" name="day_of_week" required class="field-select">
                            @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
                                <option value="{{ $d }}" @selected(old('day_of_week', $timetable->day_of_week) == $d)>{{ $d }}</option>
                            @endforeach
                        </select>
                        @error('day_of_week')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <x-ui.input name="room" label="Room" :value="old('room', $timetable->room)" />
                    <x-ui.input name="start_time" type="time" label="Start time" :value="old('start_time', \Illuminate\Support\Str::of($timetable->start_time)->limit(5, ''))" required />
                    <x-ui.input name="end_time" type="time" label="End time" :value="old('end_time', \Illuminate\Support\Str::of($timetable->end_time)->limit(5, ''))" required />
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                    <x-ui.button :href="route('timetable.index')" variant="secondary">Cancel</x-ui.button>
                    <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Update entry</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>
