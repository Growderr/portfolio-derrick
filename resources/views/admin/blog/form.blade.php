@php $tags = old('tags', implode(', ', $post->tags ?? [])); @endphp
<div class="grid gap-5 md:grid-cols-2">
    @foreach ([['title','Title','text',true],['slug','Slug','text',false],['category','Category','text',false],['published_at','Published at','datetime-local',false],['sort_order','Order','number',true]] as [$name,$label,$type,$required])
        <label><span class="text-sm font-bold text-stone-700">{{ $label }}</span><input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $name === 'published_at' && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : ($post->$name ?? ($name === 'sort_order' ? 0 : ''))) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500" @required($required)>@error($name)<span class="text-sm text-rose-600">{{ $message }}</span>@enderror</label>
    @endforeach
    <label><span class="text-sm font-bold text-stone-700">Tags</span><input name="tags" value="{{ $tags }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3"></label>
    <label><span class="text-sm font-bold text-stone-700">Cover URL</span><input type="url" name="cover_url" value="{{ old('cover_url', $post->cover_url) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3"></label>
    <label><span class="text-sm font-bold text-stone-700">Upload cover</span><input type="file" name="cover" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3"></label>
    <label class="md:col-span-2"><span class="text-sm font-bold text-stone-700">Excerpt</span><textarea name="excerpt" rows="3" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3">{{ old('excerpt', $post->excerpt) }}</textarea></label>
    <label class="md:col-span-2"><span class="text-sm font-bold text-stone-700">Body (Markdown)</span><textarea name="body" rows="12" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 font-mono text-sm" required>{{ old('body', $post->body) }}</textarea></label>
    <label class="flex items-center gap-3"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published ?? true))> <span class="font-bold">Published</span></label>
</div>
<div class="mt-6 flex gap-3"><button class="rounded-md bg-teal-600 px-5 py-3 font-bold text-white">Save</button><a href="{{ route('admin.blog.index') }}" class="rounded-md border border-stone-300 px-5 py-3 font-bold">Cancel</a></div>
