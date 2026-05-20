<x-layouts.admin title="Dashboard Admin" heading="Dashboard">
    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-lg border border-zinc-200 bg-white p-5">
            <p class="text-sm font-semibold text-zinc-500">Skills</p>
            <p class="mt-2 text-4xl font-black">{{ $skillCount }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 bg-white p-5">
            <p class="text-sm font-semibold text-zinc-500">Projects</p>
            <p class="mt-2 text-4xl font-black">{{ $projectCount }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 bg-white p-5">
            <p class="text-sm font-semibold text-zinc-500">Messages</p>
            <p class="mt-2 text-4xl font-black">{{ $messageCount }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 bg-white p-5">
            <p class="text-sm font-semibold text-zinc-500">Unread</p>
            <p class="mt-2 text-4xl font-black text-rose-700">{{ $unreadMessages }}</p>
        </div>
    </div>

    <section class="mt-8 rounded-lg border border-zinc-200 bg-white">
        <div class="flex items-center justify-between border-b border-zinc-200 p-5">
            <h2 class="text-lg font-black">Pesan terbaru</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">Lihat semua</a>
        </div>
        <div class="divide-y divide-zinc-100">
            @forelse ($latestMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="block p-5 hover:bg-zinc-50">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="font-bold">{{ $message->name }} <span class="font-normal text-zinc-500">({{ $message->email }})</span></p>
                        <span class="text-sm text-zinc-500">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-2 line-clamp-2 text-sm text-zinc-600">{{ $message->message }}</p>
                </a>
            @empty
                <p class="p-5 text-zinc-500">Belum ada pesan.</p>
            @endforelse
        </div>
    </section>
</x-layouts.admin>
