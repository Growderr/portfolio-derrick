<x-layouts.public title="{{ $post->title }} - Journal">
    <article class="bg-stone-50 py-16 dark:bg-stone-950">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <a href="{{ route('blog.index') }}" class="text-sm font-bold text-teal-700 dark:text-teal-300">← Kembali ke journal</a>
            <p class="mt-8 text-sm font-bold uppercase tracking-[0.18em] text-teal-700 dark:text-teal-300">{{ $post->category ?? 'Journal' }}</p>
            <h1 class="mt-4 text-5xl font-black tracking-tight">{{ $post->title }}</h1>
            <p class="mt-4 text-stone-500 dark:text-stone-300">{{ optional($post->published_at)->format('F d, Y') }}</p>
            <img src="{{ $post->cover_url ?: 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $post->title }}" class="mt-10 aspect-[16/9] w-full rounded-md object-cover shadow-lg">
            <div class="prose-portfolio mt-10 text-stone-950 dark:text-white">{!! $body !!}</div>
        </div>
    </article>
</x-layouts.public>
