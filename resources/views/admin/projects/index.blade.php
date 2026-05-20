<x-layouts.admin title="Admin Projects" heading="Projects">
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-zinc-600">Kelola project yang tampil di section Projects.</p>
        <a href="{{ route('admin.projects.create') }}" class="rounded-md bg-emerald-500 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-600">Tambah Project</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-left text-zinc-600">
                    <tr>
                        <th class="px-5 py-3 font-bold">Project</th>
                        <th class="px-5 py-3 font-bold">Tech Stack</th>
                        <th class="px-5 py-3 font-bold">Tampil</th>
                        <th class="px-5 py-3 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($projects as $project)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $project->title }}</p>
                                <p class="mt-1 max-w-md line-clamp-2 text-zinc-600">{{ $project->description }}</p>
                            </td>
                            <td class="px-5 py-4 text-zinc-600">{{ implode(', ', $project->tech_stack ?? []) ?: '-' }}</td>
                            <td class="px-5 py-4">{{ $project->is_featured ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="rounded-md border border-zinc-200 px-3 py-2 font-semibold hover:border-emerald-300 hover:text-emerald-700">Edit</a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus project ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md border border-zinc-200 px-3 py-2 font-semibold hover:border-rose-300 hover:text-rose-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-zinc-500">Belum ada project.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $projects->links() }}</div>
</x-layouts.admin>
