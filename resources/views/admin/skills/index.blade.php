<x-layouts.admin title="Admin Skills" heading="Skills">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-zinc-600">Kelola skill yang muncul di section Skills.</p>
        <a href="{{ route('admin.skills.create') }}" class="rounded-md bg-emerald-500 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-600">Tambah Skill</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-left text-zinc-600">
                    <tr>
                        <th class="px-5 py-3 font-bold">Nama</th>
                        <th class="px-5 py-3 font-bold">Kategori</th>
                        <th class="px-5 py-3 font-bold">Level</th>
                        <th class="px-5 py-3 font-bold">Tampil</th>
                        <th class="px-5 py-3 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($skills as $skill)
                        <tr>
                            <td class="px-5 py-4 font-semibold">{{ $skill->name }}</td>
                            <td class="px-5 py-4 text-zinc-600">{{ $skill->category ?? '-' }}</td>
                            <td class="px-5 py-4">{{ $skill->proficiency }}%</td>
                            <td class="px-5 py-4">{{ $skill->is_featured ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.skills.edit', $skill) }}" class="rounded-md border border-zinc-200 px-3 py-2 font-semibold hover:border-emerald-300 hover:text-emerald-700">Edit</a>
                                    <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Hapus skill ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md border border-zinc-200 px-3 py-2 font-semibold hover:border-rose-300 hover:text-rose-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-zinc-500">Belum ada skill.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $skills->links() }}</div>
</x-layouts.admin>
