<x-layouts.public title="About {{ $profile->name }}">
    <section class="bg-stone-100 py-20 dark:bg-stone-950">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-teal-700 dark:text-teal-300">Tentang saya</p>
                <h1 class="mt-4 text-5xl font-black tracking-tight">Saya pelajar SMKN 2 Banjarmasin jurusan Pengembangan Perangkat Lunak dan Gim, dengan minat di Front-End dan UI/UX.</h1>
            </div>
            <div class="rounded-md border border-stone-200 bg-white p-7 shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                <p class="leading-8 text-stone-600 dark:text-stone-300">{{ $profile->story }}</p>
                <p class="mt-5 leading-8 text-stone-600 dark:text-stone-300">{{ $profile->approach }}</p>
            </div>
        </div>
    </section>

    <section class="bg-white py-20 dark:bg-stone-900">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Skills" title="Tools yang saya gunakan untuk membuat tampilan web." />
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($skills as $category => $items)
                    <article class="rounded-md border border-stone-200 bg-stone-50 p-6 dark:border-white/10 dark:bg-white/[0.06]">
                        <h2 class="text-xl font-black">{{ $category }}</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($items as $skill)
                                <div>
                                    <div class="flex justify-between text-sm font-bold"><span>{{ $skill->name }}</span><span>{{ $skill->proficiency }}%</span></div>
                                    <div class="mt-2 h-2 rounded-full bg-stone-200 dark:bg-white/10"><div class="h-full rounded-full bg-teal-500" style="width: {{ $skill->proficiency }}%"></div></div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-stone-50 py-20 dark:bg-stone-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Experience" title="Pengalaman sekolah, PLK, dan project yang pernah saya kerjakan." />
            <div class="space-y-4">
                @foreach (($profile->experience ?? []) as $item)
                    <article class="rounded-md border border-stone-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                        <p class="text-sm font-bold text-teal-700 dark:text-teal-300">{{ $item['period'] ?? '' }}</p>
                        <h3 class="mt-2 text-2xl font-black">{{ $item['role'] ?? '' }} <span class="text-stone-400">/ {{ $item['place'] ?? '' }}</span></h3>
                        <p class="mt-3 leading-7 text-stone-600 dark:text-stone-300">{{ $item['summary'] ?? '' }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
