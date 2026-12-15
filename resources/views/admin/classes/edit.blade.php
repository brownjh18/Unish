<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$class->name"
        subtitle="Update class details, reassign the class teacher and manage streams."
        icon="fa-pen-to-square"
        eyebrow="School workspace"
    >
        <x-ui.button :href="route('admin.classes.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to classes</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <x-ui.card title="Class details" icon="fa-layer-group">
                <form method="POST" action="{{ route('admin.classes.update', $class) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input name="name" label="Class name" :value="$class->name" required />
                    <x-ui.textarea name="description" label="Description" :value="$class->description" :rows="4" />
                    <x-ui.select name="teacher_id" label="Class teacher" :options="$teachers->pluck('name', 'id')->all()" :selected="$class->teacher_id" required />

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('admin.classes.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            <x-ui.card title="Class streams" subtitle="Split this class into sections such as {{ $class->name }}-A or {{ $class->name }}-B." icon="fa-code-branch">
                <form method="POST" action="{{ route('admin.classes.streams.store', $class) }}" class="flex flex-col gap-2 sm:flex-row">
                    @csrf
                    <input name="name" value="{{ old('name') }}" required
                           class="field-input flex-1" placeholder="e.g. {{ $class->name }}-A or Blue Stream">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add stream</button>
                </form>

                <div class="mt-4 space-y-2">
                    @forelse ($class->streams as $stream)
                        <div class="flex flex-col gap-2 rounded-xl border border-slate-200 p-3 sm:flex-row sm:items-center dark:border-neutral-700">
                            <form method="POST" action="{{ route('admin.classes.streams.update', [$class, $stream]) }}" class="flex flex-1 gap-2">
                                @csrf
                                @method('PUT')
                                <input name="name" value="{{ $stream->name }}" required class="field-input flex-1 !py-2 text-sm">
                                <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-check"></i> Rename</button>
                            </form>
                            <form method="POST" action="{{ route('admin.classes.streams.destroy', [$class, $stream]) }}" onsubmit="return confirm('Delete this stream? Students remain in the class but lose the stream assignment.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm text-rose-600 dark:text-rose-400"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </div>
                    @empty
                        <x-ui.empty-state icon="fa-code-branch" title="No streams yet" message="Add a stream above to break this class into sections." />
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        <x-ui.card title="Class snapshot" icon="fa-circle-info">
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                    <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Students</span>
                    <x-ui.badge tone="accent">{{ $class->students()->count() }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                    <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Courses</span>
                    <x-ui.badge tone="violet">{{ $class->courses()->count() }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3 dark:bg-neutral-800/60">
                    <span class="text-sm font-medium text-slate-600 dark:text-neutral-300">Streams</span>
                    <x-ui.badge tone="info">{{ $class->streams->count() }}</x-ui.badge>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
