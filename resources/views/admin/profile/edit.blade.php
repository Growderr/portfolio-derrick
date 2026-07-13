@php
    $socialLinks = old('social_links', collect($profile->social_links ?? [])->map(fn ($url, $label) => $label.' | '.$url)->implode("\n"));
    $experience = old('experience', collect($profile->experience ?? [])->map(fn ($item) => ($item['period'] ?? '').' | '.($item['role'] ?? '').' | '.($item['place'] ?? '').' | '.($item['summary'] ?? ''))->implode("\n"));
    $techStack = old('tech_stack', implode(', ', $profile->tech_stack ?? []));
@endphp

<x-layouts.admin title="Profile" heading="Profile Information">
    <div class="rounded-md border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ([['name','Name','text'],['headline','Headline','text'],['tagline','Tagline','text'],['email','Email','email'],['location','Location','text'],['availability','Availability','text'],['avatar_url','Foto profil URL','url']] as [$name,$label,$type])
                    <label class="{{ in_array($name, ['headline','tagline']) ? 'md:col-span-2' : '' }}">
                        <span class="text-sm font-bold text-stone-700">{{ $label }}</span>
                        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $profile->$name) }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 outline-none focus:border-teal-500">
                        @error($name)<span class="text-sm text-rose-600">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                <div>
                    <span class="text-sm font-bold text-stone-700">Upload foto profil</span>
                    @if ($profile->avatar_url)
                        <img src="{{ $profile->avatar_url }}" alt="Foto profil saat ini" class="mt-2 aspect-[4/5] w-32 rounded-md object-cover">
                    @endif
                    <input type="file" name="avatar" accept="image/*" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3">
                    <span class="mt-1 block text-xs text-stone-500">Pakai foto muka yang rapi. Format portrait lebih bagus.</span>
                    @error('avatar')<span class="text-sm text-rose-600">{{ $message }}</span>@enderror
                </div>
                <label><span class="text-sm font-bold text-stone-700">Tech stack</span><input name="tech_stack" value="{{ $techStack }}" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3"></label>
                <label class="md:col-span-2"><span class="text-sm font-bold text-stone-700">Story</span><textarea name="story" rows="6" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3">{{ old('story', $profile->story) }}</textarea></label>
                <label class="md:col-span-2"><span class="text-sm font-bold text-stone-700">Approach</span><textarea name="approach" rows="4" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3">{{ old('approach', $profile->approach) }}</textarea></label>
                <label class="md:col-span-2"><span class="text-sm font-bold text-stone-700">Social links</span><textarea name="social_links" rows="4" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 font-mono text-sm" placeholder="GitHub | https://github.com/">{{ $socialLinks }}</textarea></label>
                <label class="md:col-span-2"><span class="text-sm font-bold text-stone-700">Experience timeline</span><textarea name="experience" rows="5" class="mt-2 w-full rounded-md border border-stone-300 px-4 py-3 font-mono text-sm" placeholder="2024 - Now | Role | Place | Summary">{{ $experience }}</textarea></label>
            </div>
            <button class="mt-6 rounded-md bg-teal-600 px-5 py-3 font-bold text-white">Save profile</button>
        </form>
    </div>
</x-layouts.admin>
