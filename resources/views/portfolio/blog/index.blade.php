<x-layouts.public title="Journal - Derrick">
    <section class="bg-stone-100 py-16 dark:bg-stone-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Journal" title="Catatan sederhana tentang project, desain tampilan, dan proses pengerjaan." />
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($posts as $post)
                    <article class="overflow-hidden rounded-md border border-stone-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-white/[0.06]">
                        <img src="{{ $post->cover_url ?: 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $post->title }}" class="h-48 w-full object-cover">
                        <div class="p-6">
                            <p class="text-sm font-bold text-teal-700 dark:text-teal-300">{{ optional($post->published_at)->format('M d, Y') }}</p>
                            <h2 class="mt-2 text-2xl font-black"><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h2>
                            <p class="mt-3 line-clamp-3 text-sm leading-6 text-stone-600 dark:text-stone-300">{{ $post->excerpt }}</p>
                        </div>
                    </article>
                @empty
                    <p class="rounded-md border border-stone-200 bg-white p-6 dark:border-white/10 dark:bg-white/[0.06]">Belum ada tulisan yang dipublikasikan.</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        </div>
    </section>
</x-layouts.public>
