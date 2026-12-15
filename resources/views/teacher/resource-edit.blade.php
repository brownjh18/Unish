<x-app-layout>
    <x-ui.page-header
        :title="'Edit '.$resource->title"
        subtitle="Update the resource details. Upload a new file by creating a new resource if needed."
        icon="fa-pen-to-square"
        eyebrow="Teaching workspace"
    >
        <x-ui.button :href="route('teacher.resources.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back to resources</x-ui.button>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Resource details" icon="fa-folder-open">
                <form method="POST" action="{{ route('teacher.resources.update', $resource) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-ui.input name="title" label="Title" :value="$resource->title" required />
                            <div>
                                <label class="field-label">Category <span class="text-rose-500">*</span></label>
                                <select name="category" class="field-select" required>
                                    <option value="">Select category</option>
                                @php $__cat = old('category', $resource->category); $__opts = ['Notes','Textbook','Past Paper','Worksheet','Presentation','Video','Audio','Syllabus','Reference','Other']; @endphp
                                @if($__cat && !in_array($__cat, $__opts))
                                    <option value="{{ $__cat }}" selected>{{ $__cat }}</option>
                                @endif
                                <option value="Notes" @selected((old('category', $resource->category))==="Notes")>Notes</option>
                                <option value="Textbook" @selected((old('category', $resource->category))==="Textbook")>Textbook</option>
                                <option value="Past Paper" @selected((old('category', $resource->category))==="Past Paper")>Past Paper</option>
                                <option value="Worksheet" @selected((old('category', $resource->category))==="Worksheet")>Worksheet</option>
                                <option value="Presentation" @selected((old('category', $resource->category))==="Presentation")>Presentation</option>
                                <option value="Video" @selected((old('category', $resource->category))==="Video")>Video</option>
                                <option value="Audio" @selected((old('category', $resource->category))==="Audio")>Audio</option>
                                <option value="Syllabus" @selected((old('category', $resource->category))==="Syllabus")>Syllabus</option>
                                <option value="Reference" @selected((old('category', $resource->category))==="Reference")>Reference</option>
                                <option value="Other" @selected((old('category', $resource->category))==="Other")>Other</option>
                                </select>
                                @error('category')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                    <x-ui.textarea name="description" label="Description" :value="$resource->description" :rows="4" />

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800">
                        <x-ui.button :href="route('teacher.resources.index')" variant="secondary">Cancel</x-ui.button>
                        <x-ui.button type="submit" variant="primary" icon="fa-floppy-disk">Save changes</x-ui.button>
                    </div>
                </form>
            </x-ui.card>
        </div>

        <x-ui.card title="Resource snapshot" icon="fa-circle-info">
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Category</span>
                    <x-ui.badge tone="accent">{{ $resource->category ?: 'Uncategorised' }}</x-ui.badge>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Type</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $resource->file_type ?: '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-slate-500 dark:text-neutral-400">Uploaded</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $resource->created_at?->format('M d, Y') }}</span>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
