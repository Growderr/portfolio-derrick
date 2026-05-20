<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin Portfolio' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-100 text-zinc-950 antialiased">
    <div class="min-h-screen">
        <aside class="fixed inset-y-0 left-0 hidden w-64 border-r border-zinc-200 bg-white p-5 lg:block">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-black">
                <span class="grid h-10 w-10 place-items-center rounded-md bg-emerald-400 text-zinc-950">DR</span>
                <span>Admin Panel</span>
            </a>
            <nav class="mt-8 grid gap-2 text-sm font-semibold text-zinc-600">
                <a class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950" href="{{ route('admin.skills.index') }}">Skills</a>
                <a class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950" href="{{ route('admin.projects.index') }}">Projects</a>
                <a class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950" href="{{ route('admin.messages.index') }}">Messages</a>
                <a class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950" href="{{ route('home') }}" target="_blank">Lihat Website</a>
            </nav>
        </aside>

        <div class="lg:pl-64">
            <header class="sticky top-0 z-30 border-b border-zinc-200 bg-white/90 px-4 py-4 backdrop-blur sm:px-6">
                <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-zinc-500">Portfolio Admin</p>
                        <h1 class="text-xl font-black">{{ $heading ?? 'Dashboard' }}</h1>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="rounded-md border border-zinc-200 px-4 py-2 text-sm font-semibold hover:border-rose-300 hover:text-rose-700">Logout</button>
                    </form>
                </div>
                <nav class="mt-4 flex gap-2 overflow-x-auto text-sm font-semibold text-zinc-600 lg:hidden">
                    <a class="rounded-md bg-zinc-100 px-3 py-2" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="rounded-md bg-zinc-100 px-3 py-2" href="{{ route('admin.skills.index') }}">Skills</a>
                    <a class="rounded-md bg-zinc-100 px-3 py-2" href="{{ route('admin.projects.index') }}">Projects</a>
                    <a class="rounded-md bg-zinc-100 px-3 py-2" href="{{ route('admin.messages.index') }}">Messages</a>
                </nav>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
                @if (session('status'))
                    <div class="mb-6 rounded-md bg-emerald-100 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('status') }}</div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
