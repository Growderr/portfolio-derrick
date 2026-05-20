<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Nama Skill</span>
        <input name="name" value="{{ old('name', $skill->name) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500" required>
        @error('name') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Kategori</span>
        <input name="category" value="{{ old('category', $skill->category) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500">
        @error('category') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Level Kemampuan</span>
        <input type="number" min="1" max="100" name="proficiency" value="{{ old('proficiency', $skill->proficiency ?? 80) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500" required>
        @error('proficiency') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Icon / Inisial</span>
        <input name="icon" value="{{ old('icon', $skill->icon) }}" placeholder="PHP" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500">
        @error('icon') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span class="text-sm font-bold text-zinc-700">Urutan</span>
        <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $skill->sort_order ?? 0) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 outline-none focus:border-emerald-500" required>
        @error('sort_order') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>
    <label class="flex items-center gap-3 pt-7">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $skill->is_featured ?? true)) class="h-5 w-5 rounded border-zinc-300">
        <span class="text-sm font-bold text-zinc-700">Tampilkan di website</span>
    </label>
</div>
<div class="mt-6 flex flex-wrap gap-3">
    <button class="rounded-md bg-emerald-500 px-5 py-3 font-bold text-white hover:bg-emerald-600">Simpan</button>
    <a href="{{ route('admin.skills.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 font-bold text-zinc-700 hover:border-zinc-500">Batal</a>
</div>
