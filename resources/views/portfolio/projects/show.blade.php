<x-layouts.public title="{{ $project->title }} - Project">
    <article>
        <section class="bg-stone-100 py-16 dark:bg-stone-950">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <a href="{{ route('projects.index') }}" class="text-sm font-bold text-teal-700 dark:text-teal-300">&larr; Kembali ke projects</a>
                <div class="mt-8 grid gap-10 lg:grid-cols-[1fr_0.42fr]">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-teal-700 dark:text-teal-300">{{ $project->category ?? 'Project' }}</p>
                        <h1 class="mt-4 text-5xl font-black tracking-tight">{{ $project->title }}</h1>
                        <p class="mt-6 max-w-3xl text-lg leading-8 text-stone-600 dark:text-stone-300">{{ $project->description }}</p>
                    </div>
                    <aside class="rounded-md border border-stone-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                        @foreach (['Peran' => $project->role, 'Tahun' => $project->year, 'Kategori' => $project->category] as $label => $value)
                            @if ($value)
                                <div class="border-b border-stone-100 py-3 last:border-0 dark:border-white/10">
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-stone-400">{{ $label }}</p>
                                    <p class="mt-1 font-bold">{{ $value }}</p>
                                </div>
                            @endif
                        @endforeach
                    </aside>
                </div>
            </div>
        </section>

        <section class="bg-white py-16 dark:bg-stone-900">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <img src="{{ $project->image_url ?: 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1400&q=80' }}" alt="{{ $project->title }} screenshot" class="w-full rounded-md object-cover shadow-xl">
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach (($project->tech_stack ?? []) as $technology)
                        <span class="rounded-md bg-amber-100 px-3 py-1.5 text-sm font-bold text-amber-800 dark:bg-amber-300/15 dark:text-amber-100">{{ $technology }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($project->images->isNotEmpty())
            <section class="bg-stone-50 py-16 dark:bg-stone-950">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <x-section-heading
                        eyebrow="Dokumentasi"
                        title="Dokumentasi PLK dan proses pengerjaan."
                        copy="Beberapa foto ini ditambahkan sebagai bukti kegiatan dan cerita singkat selama project berjalan."
                    />
                    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($project->images as $image)
                            <figure class="overflow-hidden rounded-md border border-stone-200 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                                <img src="{{ $image->image_url }}" alt="{{ $image->caption ?: 'Dokumentasi '.$project->title }}" class="aspect-[4/3] w-full object-cover">
                                @if ($image->caption)
                                    <figcaption class="p-4 text-sm leading-6 text-stone-600 dark:text-stone-300">{{ $image->caption }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </article>
</x-layouts.public>
