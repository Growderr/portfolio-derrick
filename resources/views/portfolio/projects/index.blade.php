<x-layouts.public title="Projects - Derrick">
    <section class="bg-stone-100 py-16 dark:bg-stone-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <x-section-heading eyebrow="Projects" title="Kumpulan project, dokumentasi, dan hasil latihan tampilan web." copy="Beberapa project ini menunjukkan proses belajar saya dalam menyusun layout, merapikan tampilan, dan membuat halaman yang mudah dipahami." />
            <div class="mb-8 flex flex-wrap gap-2 text-sm font-bold">
                <a class="rounded-md px-3 py-2 {{ !$activeCategory && !$activeTechnology ? 'bg-teal-600 text-white' : 'bg-white text-stone-700 dark:bg-white/10 dark:text-stone-200' }}" href="{{ route('projects.index') }}">Semua</a>
                @foreach ($categories as $category)
                    <a class="rounded-md px-3 py-2 {{ $activeCategory === $category ? 'bg-teal-600 text-white' : 'bg-white text-stone-700 dark:bg-white/10 dark:text-stone-200' }}" href="{{ route('projects.index', ['category' => $category]) }}">{{ $category }}</a>
                @endforeach
                @foreach ($technologies as $technology)
                    <a class="rounded-md px-3 py-2 {{ $activeTechnology === $technology ? 'bg-teal-600 text-white' : 'bg-white text-stone-700 dark:bg-white/10 dark:text-stone-200' }}" href="{{ route('projects.index', ['technology' => $technology]) }}">{{ $technology }}</a>
                @endforeach
            </div>
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($projects as $project)
                    <x-project-card :project="$project" />
                @empty
                    <p class="rounded-md border border-stone-200 bg-white p-6 dark:border-white/10 dark:bg-white/[0.06]">Belum ada proyek yang sesuai dengan filter ini.</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $projects->links() }}</div>
        </div>
    </section>
</x-layouts.public>
