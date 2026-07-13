@php
    $techStack = old('tech_stack', implode(', ', $project->tech_stack ?? []));
@endphp

<div class="grid gap-5 md:grid-cols-2">
    @foreach ([
        ['title', 'Title', 'text', true],
        ['slug', 'Slug', 'text', false],
        ['category', 'Category', 'text', false],
        ['status', 'Status', 'text', true],
        ['role', 'Role', 'text', false],
        ['client', 'Client', 'text', false],
        ['year', 'Year', 'text', false],
        ['sort_order', 'Order', 'number', true],
    ] as [$name, $label, $type, $required])
        <label class="block">
            <span class="text-sm font-bold text-stone-700">{{ $label }}</span>
            <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $name === 'status' ? ($project->$name ?: 'Published') : ($project->$name ?? ($name === 'sort_order' ? 0 : ''))) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500" @required($required)>
            @error($name) <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
        </label>
    @endforeach

    <label class="block md:col-span-2">
        <span class="text-sm font-bold text-stone-700">Short summary</span>
        <input name="summary" value="{{ old('summary', $project->summary) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500">
        @error('summary') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>

    <label class="block md:col-span-2">
        <span class="text-sm font-bold text-stone-700">Description</span>
        <textarea name="description" rows="6" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500" required>{{ old('description', $project->description) }}</textarea>
        @error('description') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>

    <label class="block md:col-span-2">
        <span class="text-sm font-bold text-stone-700">Tech stack</span>
        <input name="tech_stack" value="{{ $techStack }}" placeholder="Figma, HTML, CSS" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500">
        @error('tech_stack') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
    </label>

    <label class="block">
        <span class="text-sm font-bold text-stone-700">Demo URL</span>
        <input type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500">
    </label>
    <label class="block">
        <span class="text-sm font-bold text-stone-700">Repository URL</span>
        <input type="url" name="repo_url" value="{{ old('repo_url', $project->repo_url) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500">
    </label>
    <label class="block">
        <span class="text-sm font-bold text-stone-700">Image URL</span>
        <input type="url" name="image_url" value="{{ old('image_url', $project->image_url) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500">
    </label>
    <label class="block">
        <span class="text-sm font-bold text-stone-700">Upload image</span>
        <input type="file" name="image" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500">
    </label>
    <label class="flex items-center gap-3 pt-7">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured ?? true)) class="h-5 w-5 rounded border-stone-300">
        <span class="text-sm font-bold text-stone-700">Feature on website</span>
    </label>
</div>
<div class="mt-6 flex flex-wrap gap-3">
    <button class="rounded-md bg-teal-600 px-5 py-3 font-bold text-white hover:bg-teal-700">Save</button>
    <a href="{{ route('admin.projects.index') }}" class="rounded-md border border-stone-300 px-5 py-3 font-bold text-stone-700 hover:border-stone-500">Cancel</a>
</div>
