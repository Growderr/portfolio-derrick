@props(['eyebrow' => null, 'title', 'copy' => null])

<div {{ $attributes->merge(['class' => 'mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end']) }}>
    <div>
        @if ($eyebrow)
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-teal-700 dark:text-teal-300">{{ $eyebrow }}</p>
        @endif
        <h2 class="mt-3 max-w-3xl text-3xl font-black tracking-tight text-stone-950 dark:text-white sm:text-4xl">{{ $title }}</h2>
    </div>
    @if ($copy)
        <p class="max-w-xl leading-7 text-stone-600 dark:text-stone-300">{{ $copy }}</p>
    @endif
</div>
