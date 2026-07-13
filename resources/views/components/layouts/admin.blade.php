<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin Portfolio' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-950 antialiased">
    <div class="min-h-screen">
        <aside class="fixed inset-y-0 left-0 hidden w-64 border-r border-stone-200 bg-white p-5 lg:block">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-black">
                <span class="grid h-10 w-10 place-items-center rounded-md bg-teal-500 text-white">DR</span>
                <span>Admin Panel</span>
            </a>
            <nav class="mt-8 grid gap-2 text-sm font-semibold text-stone-600">
                @foreach ([
                    'Dashboard' => route('admin.dashboard'),
                    'Profile' => route('admin.profile.edit'),
                    'Skills' => route('admin.skills.index'),
                    'Projects' => route('admin.projects.index'),
                    'Certificates' => route('admin.certificates.index'),
                    'Journal' => route('admin.blog.index'),
                    'Messages' => route('admin.messages.index'),
                ] as $label => $url)
                    <a class="rounded-md px-3 py-2 hover:bg-stone-100 hover:text-stone-950" href="{{ $url }}">{{ $label }}</a>
                @endforeach
                <a class="rounded-md px-3 py-2 hover:bg-stone-100 hover:text-stone-950" href="{{ route('home') }}" target="_blank">View Website</a>
            </nav>
        </aside>

        <div class="lg:pl-64">
            <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/90 px-4 py-4 backdrop-blur sm:px-6">
                <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-stone-500">Portfolio Admin</p>
                        <h1 class="text-xl font-black">{{ $heading ?? 'Dashboard' }}</h1>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="rounded-md border border-stone-200 px-4 py-2 text-sm font-semibold hover:border-rose-300 hover:text-rose-700">Logout</button>
                    </form>
                </div>
                <nav class="mt-4 flex gap-2 overflow-x-auto text-sm font-semibold text-stone-600 lg:hidden">
                    @foreach ([
                        'Dashboard' => route('admin.dashboard'),
                        'Profile' => route('admin.profile.edit'),
                        'Skills' => route('admin.skills.index'),
                        'Projects' => route('admin.projects.index'),
                        'Certificates' => route('admin.certificates.index'),
                        'Journal' => route('admin.blog.index'),
                        'Messages' => route('admin.messages.index'),
                    ] as $label => $url)
                        <a class="rounded-md bg-stone-100 px-3 py-2" href="{{ $url }}">{{ $label }}</a>
                    @endforeach
                </nav>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
                @if (session('status'))
                    <div class="mb-6 rounded-md bg-teal-100 px-4 py-3 text-sm font-semibold text-teal-800">{{ session('status') }}</div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
