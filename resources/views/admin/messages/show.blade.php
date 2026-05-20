<x-layouts.admin title="Detail Pesan" heading="Detail Pesan">
    <article class="rounded-lg border border-zinc-200 bg-white p-6">
        <div class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-5 md:flex-row md:items-start">
            <div>
                <p class="text-sm font-semibold text-zinc-500">Dari</p>
                <h2 class="mt-1 text-2xl font-black">{{ $message->name }}</h2>
                <a href="mailto:{{ $message->email }}" class="mt-1 inline-block text-sm font-semibold text-emerald-700 hover:text-emerald-900">{{ $message->email }}</a>
            </div>
            <p class="text-sm text-zinc-500">{{ $message->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="py-6">
            <p class="text-sm font-semibold text-zinc-500">Subject</p>
            <h3 class="mt-1 text-xl font-bold">{{ $message->subject ?: 'Tanpa subject' }}</h3>
            <p class="mt-5 whitespace-pre-line leading-8 text-zinc-700">{{ $message->message }}</p>
        </div>
        <div class="flex flex-wrap gap-3 border-t border-zinc-200 pt-5">
            <a href="{{ route('admin.messages.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 font-bold text-zinc-700 hover:border-zinc-500">Kembali</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button class="rounded-md bg-rose-600 px-5 py-3 font-bold text-white hover:bg-rose-700">Hapus Pesan</button>
            </form>
        </div>
    </article>
</x-layouts.admin>
