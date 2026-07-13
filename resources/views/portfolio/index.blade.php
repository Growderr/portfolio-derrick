<x-layouts.public title="{{ $profile->name }} - Portfolio" description="{{ $profile->headline }}">
    <section class="relative overflow-hidden bg-stone-100 dark:bg-stone-950">
        <div class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="fade-in">
                <p class="inline-flex rounded-md border border-teal-200 bg-white px-3 py-1 text-sm font-bold text-teal-700 shadow-sm dark:border-teal-300/20 dark:bg-white/10 dark:text-teal-200">{{ $profile->availability }}</p>
                @php
                    $nameParts = explode(' ', $profile->name);
                    $firstLineName = implode(' ', array_slice($nameParts, 0, 2));
                    $secondLineName = implode(' ', array_slice($nameParts, 2));
                @endphp
                <h1 class="mt-6 max-w-3xl text-6xl font-black tracking-tight text-stone-950 dark:text-white sm:text-7xl lg:text-8xl">
                    {{ $firstLineName }}
                    @if ($secondLineName)
                        <span class="block">{{ $secondLineName }}</span>
                    @endif
                </h1>
                <p class="mt-5 max-w-2xl text-xl font-bold text-teal-700 dark:text-teal-300">Front-End & UI/UX</p>
                <p class="mt-4 max-w-2xl text-base leading-7 text-stone-600 dark:text-stone-300">Pelajar SMKN 2 Banjarmasin jurusan Pengembangan Perangkat Lunak dan Gim. Portfolio ini berisi project, dokumentasi, dan beberapa catatan seputar tampilan web yang saya kerjakan.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('projects.index') }}" class="rounded-md bg-teal-600 px-5 py-3 font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-teal-700">Lihat proyek</a>
                    <a href="{{ route('contact') }}" class="rounded-md border border-stone-300 bg-white px-5 py-3 font-bold text-stone-800 shadow-sm transition hover:-translate-y-0.5 hover:border-teal-300 dark:border-white/10 dark:bg-white/10 dark:text-white">Hubungi saya</a>
                </div>
            </div>

            <div class="fade-in relative">
                <div class="mx-auto max-w-md rounded-md border border-stone-200 bg-white p-4 shadow-xl dark:border-white/10 dark:bg-white/[0.07]">
                    <img src="{{ $profile->avatar_url ?: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=80' }}" alt="Foto profil {{ $profile->name }}" class="aspect-[4/5] w-full rounded-md object-cover object-center">
                    <div class="mt-4 rounded-md bg-stone-50 p-4 dark:bg-white/5">
                        <p class="text-sm font-bold text-teal-700 dark:text-teal-300"></p>
                        <p class="mt-1 text-sm leading-6 text-stone-600 dark:text-stone-300">Saya Derrick, pelajar SMKN 2 Banjarmasin yang tertarik di bidang Front-End dan UI/UX Design.</p>
                    </div>
                    <div class="grid gap-3 pt-4 sm:grid-cols-3">
                        <div class="rounded-md bg-teal-50 p-4 dark:bg-teal-300/10">
                            <p class="text-2xl font-black">{{ $projects->count() }}+</p>
                            <p class="text-sm text-stone-500 dark:text-stone-300">Project</p>
                        </div>
                        <div class="rounded-md bg-amber-50 p-4 dark:bg-amber-300/10">
                            <p class="text-2xl font-black">{{ $skills->count() }}</p>
                            <p class="text-sm text-stone-500 dark:text-stone-300">Tools</p>
                        </div>
                        <div class="rounded-md bg-rose-50 p-4 dark:bg-rose-300/10">
                            <p class="text-2xl font-black">{{ $certificates->count() }}</p>
                            <p class="text-sm text-stone-500 dark:text-stone-300">Pencapaian</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-20 dark:bg-stone-900">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Project" title="Beberapa project yang saya buat sebagai dokumentasi dan latihan tampilan web." />
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($projects as $project)
                    <x-project-card :project="$project" />
                @empty
                    <p class="rounded-md border border-stone-200 bg-stone-50 p-6 text-stone-600 dark:border-white/10 dark:bg-white/5 dark:text-stone-300">Project sedang disiapkan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-stone-50 py-20 dark:bg-stone-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Pendekatan" title="Saya fokus membuat tampilan yang sederhana, jelas, dan tidak berlebihan." />
            <div class="grid gap-5 md:grid-cols-3">
                @foreach (['Mulai dari kebutuhan' => 'Saya memahami dulu informasi apa yang perlu ditampilkan sebelum membuat layout.', 'Tampilan rapi' => 'Saya memperhatikan jarak, warna, typography, dan struktur halaman agar nyaman dilihat.', 'Interaksi sederhana' => 'Animasi dan transisi dibuat ringan supaya halaman terasa hidup tanpa terlihat ramai.'] as $title => $copy)
                    <article class="rounded-md border border-stone-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                        <h3 class="text-xl font-black">{{ $title }}</h3>
                        <p class="mt-3 leading-7 text-stone-600 dark:text-stone-300">{{ $copy }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-20 dark:bg-stone-900">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Proses" title="Hal yang saya perhatikan saat membuat tampilan web." />
            <div class="grid gap-5 md:grid-cols-3">
                @foreach (['Memahami kebutuhan' => 'Saya memahami dulu informasi apa yang perlu ditampilkan sebelum menyusun desain atau struktur HTML.', 'Rapi dan konsisten' => 'Saya menjaga spacing, warna, typography, dan komponen agar tampilan terlihat nyaman dilihat.', 'Mudah digunakan' => 'Saya berusaha membuat halaman yang jelas, sederhana, dan tidak membingungkan saat dibuka.'] as $title => $copy)
                    <article class="rounded-md border border-stone-200 bg-stone-50 p-6 shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                        <h3 class="text-xl font-black">{{ $title }}</h3>
                        <p class="mt-3 leading-7 text-stone-600 dark:text-stone-300">{{ $copy }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
