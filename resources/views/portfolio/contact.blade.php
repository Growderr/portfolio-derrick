<x-layouts.public title="Contact - Derrick">
    <section class="bg-stone-100 py-16 dark:bg-stone-950">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-teal-700 dark:text-teal-300">Kontak</p>
                <h1 class="mt-4 text-5xl font-black tracking-tight">Mari terhubung dan bertukar cerita.</h1>
                <p class="mt-6 leading-8 text-stone-600 dark:text-stone-300">Saya senang berdiskusi tentang tampilan web, desain sederhana, project sekolah, atau ide kecil yang bisa dikembangkan menjadi halaman yang rapi dan nyaman digunakan.</p>
                <div class="mt-8 space-y-3 text-stone-600 dark:text-stone-300">
                    <p><strong>Email:</strong> <a class="font-semibold text-teal-700 hover:text-teal-900 dark:text-teal-300 dark:hover:text-teal-100" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></p>
                    <p><strong>Lokasi:</strong> {{ $profile->location }}</p>
                    <p><strong>Status:</strong> {{ $profile->availability }}</p>
                </div>
            </div>
            <form action="{{ route('contact.store') }}" method="POST" class="rounded-md border border-stone-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-white/[0.06]">
                @csrf
                @if (session('status'))
                    <div class="mb-5 rounded-md bg-teal-100 px-4 py-3 text-sm font-bold text-teal-900">{{ session('status') }}</div>
                @endif
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block"><span class="text-sm font-bold">Nama</span><input name="name" value="{{ old('name') }}" class="mt-2 w-full rounded-md border border-stone-200 bg-white px-4 py-3 outline-none focus:border-teal-400 dark:border-white/10 dark:bg-stone-950" required>@error('name')<span class="text-sm text-rose-600">{{ $message }}</span>@enderror</label>
                    <label class="block"><span class="text-sm font-bold">Email</span><input type="email" name="email" value="{{ old('email') }}" class="mt-2 w-full rounded-md border border-stone-200 bg-white px-4 py-3 outline-none focus:border-teal-400 dark:border-white/10 dark:bg-stone-950" required>@error('email')<span class="text-sm text-rose-600">{{ $message }}</span>@enderror</label>
                </div>
                <label class="mt-4 block"><span class="text-sm font-bold">Subjek</span><input name="subject" value="{{ old('subject') }}" class="mt-2 w-full rounded-md border border-stone-200 bg-white px-4 py-3 outline-none focus:border-teal-400 dark:border-white/10 dark:bg-stone-950">@error('subject')<span class="text-sm text-rose-600">{{ $message }}</span>@enderror</label>
                <label class="mt-4 block"><span class="text-sm font-bold">Pesan</span><textarea name="message" rows="6" class="mt-2 w-full rounded-md border border-stone-200 bg-white px-4 py-3 outline-none focus:border-teal-400 dark:border-white/10 dark:bg-stone-950" required>{{ old('message') }}</textarea>@error('message')<span class="text-sm text-rose-600">{{ $message }}</span>@enderror</label>
                <button class="mt-5 w-full rounded-md bg-teal-600 px-5 py-3 font-black text-white transition hover:-translate-y-0.5 hover:bg-teal-700">Kirim pesan</button>
            </form>
        </div>
    </section>
</x-layouts.public>
