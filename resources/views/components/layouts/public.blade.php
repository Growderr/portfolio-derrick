@php
    $siteProfile = \App\Models\Profile::main();
    $siteInitials = collect(explode(' ', $siteProfile->name))
        ->filter()
        ->take(2)
        ->map(fn (string $word) => substr($word, 0, 1))
        ->implode('');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Portfolio '.$siteProfile->name }}</title>
    <meta name="description" content="{{ $description ?? 'Personal portfolio '.$siteProfile->name.' untuk menampilkan project, skill, dan dokumentasi Front-End UI/UX.' }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-950 antialiased selection:bg-teal-200 selection:text-stone-950 dark:bg-stone-950 dark:text-stone-50">
    <div id="page-loader" class="fixed inset-0 z-[60] grid place-items-center bg-stone-50 transition-opacity duration-500 dark:bg-stone-950">
        <div class="h-12 w-12 rounded-md border-4 border-stone-200 border-t-teal-500 dark:border-stone-800 dark:border-t-teal-300"></div>
    </div>
    <div id="scroll-progress" class="fixed left-0 top-0 z-50 h-1 w-0 bg-teal-500"></div>

    <header class="fixed inset-x-0 top-0 z-40 border-b border-stone-200/70 bg-stone-50/85 backdrop-blur-xl dark:border-white/10 dark:bg-stone-950/80">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-semibold">
                <span class="grid h-10 w-10 place-items-center rounded-md bg-teal-500 text-sm font-black text-white shadow-sm">{{ $siteInitials ?: 'PF' }}</span>
                <span class="tracking-tight">{{ $siteProfile->name }}</span>
            </a>
            <div class="hidden items-center gap-6 text-sm font-semibold text-stone-600 dark:text-stone-300 md:flex">
                <a class="hover:text-teal-700 dark:hover:text-teal-200" href="{{ route('about') }}">About</a>
                <a class="hover:text-teal-700 dark:hover:text-teal-200" href="{{ route('projects.index') }}">Projects</a>
                <a class="hover:text-teal-700 dark:hover:text-teal-200" href="{{ route('contact') }}">Contact</a>
                <button data-theme-toggle class="rounded-md border border-stone-300 bg-white px-3 py-2 text-stone-800 shadow-sm transition hover:-translate-y-0.5 hover:border-teal-300 dark:border-white/10 dark:bg-stone-800 dark:text-stone-50 dark:hover:border-teal-300" type="button" aria-label="Toggle color theme">Mode Terang</button>
            </div>
            <div class="flex items-center gap-2 md:hidden">
                <button data-theme-toggle class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-semibold text-stone-800 dark:border-white/10 dark:bg-stone-800 dark:text-stone-50" type="button" aria-label="Toggle color theme">Mode Terang</button>
                <a class="rounded-md bg-teal-500 px-3 py-2 text-sm font-semibold text-white" href="{{ route('contact') }}">Contact</a>
            </div>
        </nav>
    </header>

    <main class="pt-20">
        {{ $slot }}
    </main>

    <footer class="border-t border-stone-200 bg-white py-10 text-sm text-stone-500 dark:border-white/10 dark:bg-stone-950 dark:text-stone-400">
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-4 px-4 sm:px-6 md:flex-row md:items-center">
            <p>Dibuat dengan Figma, HTML, CSS, dan perhatian pada tampilan yang rapi.</p>
            <div class="flex gap-4 font-semibold">
                <a class="hover:text-teal-700 dark:hover:text-teal-200" href="{{ route('projects.index') }}">Work</a>
                <a class="hover:text-teal-700 dark:hover:text-teal-200" href="{{ route('contact') }}">Say hello</a>
            </div>
        </div>
    </footer>

    <button id="back-to-top" class="fixed bottom-5 right-5 z-40 hidden h-11 rounded-md bg-stone-950 px-3 text-sm font-bold text-white shadow-lg transition hover:-translate-y-1 dark:bg-teal-400 dark:text-stone-950" type="button" aria-label="Back to top">Up</button>
</body>
</html>
