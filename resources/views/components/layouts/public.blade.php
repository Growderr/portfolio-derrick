<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Portfolio Derrick' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 antialiased">
    <header class="fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-zinc-950/85 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}#home" class="flex items-center gap-3 font-semibold">
                <span class="grid h-10 w-10 place-items-center rounded-md bg-emerald-400 text-sm font-black text-zinc-950">DR</span>
                <span>Derrick Portfolio</span>
            </a>
            <div class="hidden items-center gap-7 text-sm text-zinc-300 md:flex">
                <a class="hover:text-white" href="#home">Home</a>
                <a class="hover:text-white" href="#skills">Skills</a>
                <a class="hover:text-white" href="#projects">Projects</a>
                <a class="hover:text-white" href="#contact">Contact</a>
                <a class="rounded-md border border-white/15 px-3 py-2 hover:border-emerald-300 hover:text-white" href="{{ route('login') }}">Admin</a>
            </div>
            <a class="rounded-md bg-emerald-400 px-3 py-2 text-sm font-semibold text-zinc-950 md:hidden" href="{{ route('login') }}">Login</a>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>
</body>
</html>
