@props(['project'])

<article class="group overflow-hidden rounded-md border border-stone-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.06]">
    <a href="{{ route('projects.show', $project) }}" class="block">
        <img
            src="{{ $project->image_url ?: 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1000&q=80' }}"
            alt="{{ $project->title }} preview"
            class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
        >
    </a>
    <div class="p-6">
        <p class="text-sm font-semibold text-teal-700 dark:text-teal-300">{{ $project->category ?? 'Project' }}</p>
        <h3 class="mt-2 text-2xl font-black tracking-tight">
            <a href="{{ route('projects.show', $project) }}" class="hover:text-teal-700 dark:hover:text-teal-200">{{ $project->title }}</a>
        </h3>
        <p class="mt-3 line-clamp-3 text-sm leading-6 text-stone-600 dark:text-stone-300">{{ $project->summary ?: $project->description }}</p>
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach (($project->tech_stack ?? []) as $technology)
                <span class="rounded-md bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800 dark:bg-amber-300/15 dark:text-amber-100">{{ $technology }}</span>
            @endforeach
        </div>
    </div>
</article>
