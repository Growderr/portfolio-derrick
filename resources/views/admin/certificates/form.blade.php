<div class="grid gap-5 md:grid-cols-2">
    @foreach ([['title','Title','text',true],['issuer','Issuer','text',true],['slug','Slug','text',false],['issued_at','Issued at','date',false],['credential_url','Credential URL','url',false],['sort_order','Order','number',true]] as [$name,$label,$type,$required])
        <label><span class="text-sm font-bold text-stone-700">{{ $label }}</span><input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $certificate->$name ?? ($name === 'sort_order' ? 0 : '')) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500" @required($required)>@error($name)<span class="text-sm text-rose-600">{{ $message }}</span>@enderror</label>
    @endforeach
    <label><span class="text-sm font-bold text-stone-700">Image URL</span><input type="url" name="image_url" value="{{ old('image_url', $certificate->image_url) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3"></label>
    <label><span class="text-sm font-bold text-stone-700">Upload image</span><input type="file" name="image" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3"></label>
    <label class="md:col-span-2"><span class="text-sm font-bold text-stone-700">Description</span><textarea name="description" rows="5" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3">{{ old('description', $certificate->description) }}</textarea></label>
    <label class="flex items-center gap-3"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $certificate->is_featured ?? true))> <span class="font-bold">Feature</span></label>
</div>
<div class="mt-6 flex gap-3"><button class="rounded-md bg-teal-600 px-5 py-3 font-bold text-white">Save</button><a href="{{ route('admin.certificates.index') }}" class="rounded-md border border-stone-300 px-5 py-3 font-bold">Cancel</a></div>
