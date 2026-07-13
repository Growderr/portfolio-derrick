<x-layouts.admin title="Edit Project" heading="Edit Project">
    <div class="rounded-md border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.projects.form')
        </form>
    </div>

    <section class="mt-8 rounded-md border border-stone-200 bg-white p-6">
        <div class="mb-5">
            <h2 class="text-xl font-black">Dokumentasi PLK / Galeri Project</h2>
            <p class="mt-1 text-sm text-stone-500">Tambahkan foto kegiatan, suasana tempat PLK, atau dokumentasi proses. Cukup pilih foto yang rapi dan aman ditampilkan.</p>
        </div>

        <form action="{{ route('admin.projects.images.store', $project) }}" method="POST" enctype="multipart/form-data" class="grid gap-4 rounded-md bg-stone-50 p-4 md:grid-cols-2">
            @csrf
            <label>
                <span class="text-sm font-bold text-stone-700">Upload foto</span>
                <input type="file" name="image" class="mt-2 w-full rounded-md border border-stone-300 bg-white px-4 py-3">
                @error('image') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
            </label>
            <label>
                <span class="text-sm font-bold text-stone-700">Atau URL gambar</span>
                <input type="url" name="image_url" class="mt-2 w-full rounded-md border border-stone-300 bg-white px-4 py-3" placeholder="https://...">
                @error('image_url') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
            </label>
            <label>
                <span class="text-sm font-bold text-stone-700">Caption singkat</span>
                <input name="caption" class="mt-2 w-full rounded-md border border-stone-300 bg-white px-4 py-3" placeholder="Contoh: Dokumentasi kegiatan PLK di ruang kerja">
                @error('caption') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
            </label>
            <label>
                <span class="text-sm font-bold text-stone-700">Urutan</span>
                <input type="number" name="sort_order" value="0" min="0" class="mt-2 w-full rounded-md border border-stone-300 bg-white px-4 py-3">
                @error('sort_order') <span class="text-sm text-rose-600">{{ $message }}</span> @enderror
            </label>
            <div class="md:col-span-2">
                <button class="rounded-md bg-teal-600 px-5 py-3 font-bold text-white hover:bg-teal-700">Tambah foto dokumentasi</button>
            </div>
        </form>

        <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($project->images as $image)
                <article class="overflow-hidden rounded-md border border-stone-200 bg-white">
                    <img src="{{ $image->image_url }}" alt="{{ $image->caption ?: 'Dokumentasi project' }}" class="aspect-[4/3] w-full object-cover">
                    <div class="p-4">
                        <p class="text-sm text-stone-600">{{ $image->caption ?: 'Tanpa caption' }}</p>
                        <form action="{{ route('admin.projects.images.destroy', [$project, $image]) }}" method="POST" class="mt-3" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm font-bold text-rose-700">Hapus foto</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="rounded-md border border-dashed border-stone-300 p-5 text-sm text-stone-500 md:col-span-2 lg:col-span-3">Belum ada foto dokumentasi untuk project ini.</p>
            @endforelse
        </div>
    </section>
</x-layouts.admin>
