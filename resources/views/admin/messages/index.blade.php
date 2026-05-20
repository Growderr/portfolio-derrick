<x-layouts.admin title="Admin Messages" heading="Messages">
    <div class="mb-6">
        <p class="text-zinc-600">Pesan yang dikirim melalui form contact website.</p>
    </div>

    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white">
        <div class="divide-y divide-zinc-100">
            @forelse ($messages as $message)
                <div class="grid gap-4 p-5 md:grid-cols-[1fr_auto] md:items-center">
                    <a href="{{ route('admin.messages.show', $message) }}" class="block">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-black">{{ $message->name }}</p>
                            <span class="text-sm text-zinc-500">{{ $message->email }}</span>
                            @if (! $message->read_at)
                                <span class="rounded-md bg-rose-100 px-2 py-1 text-xs font-bold text-rose-700">Baru</span>
                            @endif
                        </div>
                        <p class="mt-1 font-semibold text-zinc-700">{{ $message->subject ?: 'Tanpa subject' }}</p>
                        <p class="mt-2 line-clamp-2 text-sm text-zinc-600">{{ $message->message }}</p>
                    </a>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.messages.show', $message) }}" class="rounded-md border border-zinc-200 px-3 py-2 text-sm font-semibold hover:border-emerald-300 hover:text-emerald-700">Baca</a>
                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-md border border-zinc-200 px-3 py-2 text-sm font-semibold hover:border-rose-300 hover:text-rose-700">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="p-8 text-center text-zinc-500">Belum ada pesan.</p>
            @endforelse
        </div>
    </div>

    <div class="mt-5">{{ $messages->links() }}</div>
</x-layouts.admin>
