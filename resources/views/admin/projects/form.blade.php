@php
    $techStack = old('tech_stack', implode(', ', $project->tech_stack ?? []));
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Judul Project</span>
        <input name="title" value="{{ old('title', $project->title) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500" required>
        @error('title') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Slug</span>
        <input name="slug" value="{{ old('slug', $project->slug) }}" placeholder="otomatis jika kosong" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500">
        @error('slug') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block md:col-span-2">
        <span class="text-sm font-bold text-zinc-700">Deskripsi</span>
        <textarea name="description" rows="5" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500" required>{{ old('description', $project->description) }}</textarea>
        @error('description') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block md:col-span-2">
        <span class="text-sm font-bold text-zinc-700">Tech Stack</span>
        <input name="tech_stack" value="{{ $techStack }}" placeholder="Laravel, Tailwind, MySQL" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500">
        @error('tech_stack') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Demo URL</span>
        <input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500">
        @error('demo_url') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Repository URL</span>
        <input type="url" name="repo_url" value="{{ old('repo_url', $project->repo_url) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500">
        @error('repo_url') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block md:col-span-2">
        <span class="text-sm font-bold text-zinc-700">Image URL</span>
        <input type="url" name="image_url" value="{{ old('image_url', $project->image_url) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500">
        @error('image_url') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Urutan</span>
        <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500" required>
        @error('sort_order') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="flex items-center gap-3 pt-7">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured ?? true)) class="h-5 w-5 rounded border-zinc-300">
        <span class="text-sm font-bold text-zinc-700">Tampilkan di website</span>
    </label>
</div>
<div class="mt-6 flex flex-wrap gap-3">
    <button class="rounded-md bg-emerald-500 px-5 py-3 font-bold text-white hover:bg-emerald-600">Simpan</button>
    <a href="{{ route('admin.projects.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 font-bold text-zinc-700 hover:border-zinc-500">Batal</a>
</div>
