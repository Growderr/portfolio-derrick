<x-layouts.admin title="Dashboard Admin" heading="Dashboard">
    <div class="grid gap-4 md:grid-cols-3 xl:grid-cols-6">
        @foreach (['Skills' => $skillCount, 'Projects' => $projectCount, 'Certificates' => $certificateCount, 'Posts' => $postCount, 'Messages' => $messageCount, 'Unread' => $unreadMessages] as $label => $value)
            <div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-semibold text-stone-500">{{ $label }}</p>
                <p class="mt-2 text-4xl font-black {{ $label === 'Unread' ? 'text-rose-700' : '' }}">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-8 rounded-md border border-stone-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-stone-200 p-5">
            <h2 class="text-lg font-black">Latest messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">View all</a>
        </div>
        <div class="divide-y divide-stone-100">
            @forelse ($latestMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="block p-5 hover:bg-stone-50">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="font-bold">{{ $message->name }} <span class="font-normal text-stone-500">({{ $message->email }})</span></p>
                        <span class="text-sm text-stone-500">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-2 line-clamp-2 text-sm text-stone-600">{{ $message->message }}</p>
                </a>
            @empty
                <p class="p-5 text-stone-500">No messages yet.</p>
            @endforelse
        </div>
    </section>
</x-layouts.admin>
