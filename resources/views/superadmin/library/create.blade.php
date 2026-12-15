<x-app-layout>
    <x-ui.page-header title="Upload global resource" subtitle="Choose which school level can access this resource." icon="fa-upload" eyebrow="Superadmin">
        <x-ui.button :href="route('superadmin.library.index')" variant="secondary" icon="fa-arrow-left" size="sm">Back</x-ui.button>
    </x-ui.page-header>
    <x-ui.card title="Resource details" icon="fa-folder-open">
        <form method="POST" action="{{ route('superadmin.library.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <x-ui.input name="title" label="Title" :value="old('title')" required />
            <div><label class="field-label">Target school level <span class="text-rose-500">*</span></label><select name="target_school_level" class="field-select" required><option value="">Select level</option><option value="primary" @selected(old('target_school_level')==='primary')>Primary</option><option value="primary_international" @selected(old('target_school_level')==='primary_international')>Primary (International)</option><option value="secondary" @selected(old('target_school_level')==='secondary')>Secondary</option><option value="secondary_international" @selected(old('target_school_level')==='secondary_international')>Secondary (International)</option><option value="tertiary" @selected(old('target_school_level')==='tertiary')>Tertiary</option><option value="all" @selected(old('target_school_level')==='all')>All levels</option></select>@error('target_school_level')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div>
                <label class="field-label">Category <span class="text-rose-500">*</span></label>
                <select name="category" class="field-select" required>
                    <option value="">Select category</option>
                @php $__cat = old('category'); $__opts = ['Notes','Textbook','Past Paper','Worksheet','Presentation','Video','Audio','Syllabus','Reference','Other']; @endphp
                @if($__cat && !in_array($__cat, $__opts))
                    <option value="{{ $__cat }}" selected>{{ $__cat }}</option>
                @endif
                <option value="Notes" @selected((old('category'))==="Notes")>Notes</option>
                <option value="Textbook" @selected((old('category'))==="Textbook")>Textbook</option>
                <option value="Past Paper" @selected((old('category'))==="Past Paper")>Past Paper</option>
                <option value="Worksheet" @selected((old('category'))==="Worksheet")>Worksheet</option>
                <option value="Presentation" @selected((old('category'))==="Presentation")>Presentation</option>
                <option value="Video" @selected((old('category'))==="Video")>Video</option>
                <option value="Audio" @selected((old('category'))==="Audio")>Audio</option>
                <option value="Syllabus" @selected((old('category'))==="Syllabus")>Syllabus</option>
                <option value="Reference" @selected((old('category'))==="Reference")>Reference</option>
                <option value="Other" @selected((old('category'))==="Other")>Other</option>
                </select>
                @error('category')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <x-ui.textarea name="description" label="Description" :value="old('description')" :rows="4" />
            <div><label class="field-label">File <span class="text-rose-500">*</span></label><input name="file" type="file" required class="field-input !py-2 text-sm" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.csv,.mp4,.webm,.mov,.avi,.mkv,.mp3,.wav,.jpg,.jpeg,.png,.gif,.webp"><p class="mt-1.5 text-xs text-slate-400">PDF, Word, Excel, PowerPoint, text, images, audio, or video. Max 50 MB.</p>@error('file')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 dark:border-neutral-800"><x-ui.button :href="route('superadmin.library.index')" variant="secondary">Cancel</x-ui.button><x-ui.button type="submit" variant="primary" icon="fa-upload">Upload</x-ui.button></div>
        </form>
    </x-ui.card>
</x-app-layout>
