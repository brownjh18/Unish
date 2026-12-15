@php
    $audienceTone = ['all' => 'accent', 'teachers' => 'violet', 'students' => 'success'];
@endphp

<x-app-layout>
    <x-ui.page-header
        title="Announcements"
        subtitle="Broadcast important updates to your school community."
        icon="fa-bullhorn"
        eyebrow="School workspace"
    />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <x-ui.card title="Published announcements" subtitle="{{ $announcements->total() }} total" icon="fa-bullhorn">
                <div class="space-y-3">
                    @forelse ($announcements as $announcement)
                        <article class="rounded-xl border border-slate-200 p-4 dark:border-neutral-700">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="font-display text-sm font-bold text-slate-900 dark:text-white">{{ $announcement->title }}</h3>
                                    <p class="mt-1 text-[11px] text-slate-400">
                                        {{ $announcement->author->name ?? 'School admin' }} · {{ $announcement->published_at?->format('M d, Y H:i') ?? $announcement->created_at?->format('M d, Y') }}
                                    </p>
                                </div>
                                <x-ui.badge :tone="$audienceTone[$announcement->audience] ?? 'neutral'">{{ $announcement->audience_label }}</x-ui.badge>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-neutral-300">{{ $announcement->body }}</p>
                            <div class="mt-3 flex justify-end">
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline dark:text-rose-400">Delete</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <x-ui.empty-state icon="fa-bullhorn" title="No announcements yet" message="Publish your first announcement using the form beside this list." />
                    @endforelse
                </div>
                <x-slot name="footer">
                    {{ $announcements->links() }}
                </x-slot>
            </x-ui.card>
        </div>

        <x-ui.card title="New announcement" subtitle="Visible immediately after publishing" icon="fa-plus">
            <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-4">
                @csrf
                <x-ui.input name="title" label="Title" required placeholder="e.g. End of term exams" />
                <x-ui.textarea name="body" label="Message" :rows="5" required placeholder="Write your announcement..." />
                <x-ui.select name="audience" label="Audience" :options="['all' => 'Everyone', 'teachers' => 'Teachers only', 'students' => 'Students only']" selected="all" :placeholder="null" />
                <x-ui.button type="submit" variant="primary" icon="fa-paper-plane" class="w-full">Publish announcement</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>
