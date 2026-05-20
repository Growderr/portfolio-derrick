<x-layouts.public title="Login Admin">
    <section class="grid min-h-screen place-items-center bg-zinc-950 px-4 py-24">
        <div class="w-full max-w-md rounded-lg border border-white/10 bg-white/10 p-6 text-white shadow-2xl backdrop-blur">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 font-black">
                <span class="grid h-10 w-10 place-items-center rounded-md bg-emerald-400 text-zinc-950">DR</span>
                <span>Admin Login</span>
            </a>
            <p class="mt-4 text-sm leading-6 text-zinc-300">Masuk untuk mengelola skill, project, dan pesan contact.</p>
            <form action="{{ route('admin.login.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <label class="block">
                    <span class="text-sm font-semibold text-zinc-200">Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-2 w-full rounded-md border border-white/10 bg-zinc-950 px-4 py-3 outline-none focus:border-emerald-300" required autofocus>
                    @error('email') <span class="mt-1 block text-sm text-rose-300">{{ $message }}</span> @enderror
                </label>
                <label class="block">
                    <span class="text-sm font-semibold text-zinc-200">Password</span>
                    <input type="password" name="password" class="mt-2 w-full rounded-md border border-white/10 bg-zinc-950 px-4 py-3 outline-none focus:border-emerald-300" required>
                    @error('password') <span class="mt-1 block text-sm text-rose-300">{{ $message }}</span> @enderror
                </label>
                <label class="flex items-center gap-2 text-sm text-zinc-300">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-white/20 bg-zinc-950">
                    Ingat saya
                </label>
                <button class="w-full rounded-md bg-emerald-400 px-5 py-3 font-bold text-zinc-950 hover:bg-emerald-300">Login</button>
            </form>
        </div>
    </section>
</x-layouts.public>
