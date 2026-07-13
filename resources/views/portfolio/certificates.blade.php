<x-layouts.public title="Certificates - Derrick">
    <section class="bg-stone-100 py-16 dark:bg-stone-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Certificates" title="Milestone, kursus, dan pencapaian kecil yang layak disimpan." />
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($certificates as $certificate)
                    <article class="rounded-md border border-stone-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                        <img src="{{ $certificate->image_url ?: 'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $certificate->title }}" class="aspect-[4/3] w-full rounded-md object-cover">
                        <p class="mt-5 text-sm font-bold text-teal-700 dark:text-teal-300">{{ $certificate->issuer }}</p>
                        <h2 class="mt-2 text-xl font-black">{{ $certificate->title }}</h2>
                        <p class="mt-2 text-sm text-stone-500 dark:text-stone-300">{{ optional($certificate->issued_at)->format('F Y') }}</p>
                        <button data-certificate-open="certificate-{{ $certificate->id }}" class="mt-5 rounded-md bg-stone-950 px-4 py-2 text-sm font-bold text-white dark:bg-teal-400 dark:text-stone-950" type="button">Lihat preview</button>
                    </article>
                    <dialog id="certificate-{{ $certificate->id }}" class="w-full max-w-3xl rounded-md border-0 bg-white p-0 text-stone-950 shadow-2xl backdrop:bg-stone-950/70 dark:bg-stone-900 dark:text-white">
                        <div class="p-4">
                            <img src="{{ $certificate->image_url ?: 'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $certificate->title }}" class="max-h-[70vh] w-full rounded-md object-contain">
                            <div class="mt-4 flex items-start justify-between gap-4">
                                <div><h3 class="text-2xl font-black">{{ $certificate->title }}</h3><p class="mt-1 text-stone-600 dark:text-stone-300">{{ $certificate->description }}</p></div>
                                <button data-certificate-close class="rounded-md border border-stone-200 px-3 py-2 font-bold dark:border-white/10" type="button">Tutup</button>
                            </div>
                        </div>
                    </dialog>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
