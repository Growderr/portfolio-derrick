<x-layouts.public title="Portfolio Derrick">
    <section id="home" class="relative min-h-screen overflow-hidden pt-24">
        <img
            src="https://images.unsplash.com/photo-1498050108023-c5249f4df0852?auto=format&fit=crop&w=1800&q=80"
            alt="Meja kerja developer dengan laptop dan kode"
            class="absolute inset-0 h-full w-full object-cover opacity-35"
        >
        <div class="absolute inset-0 bg-zinc-950/70"></div>
        <div class="relative mx-auto grid min-h-[calc(100vh-6rem)] max-w-6xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
                <p class="mb-5 inline-flex rounded-md border border-emerald-300/35 bg-emerald-300/10 px-3 py-1 text-sm font-medium text-emerald-200">
                    Web Developer & UI Builder
                </p>
                <h1 class="max-w-3xl text-5xl font-black leading-tight text-white sm:text-6xl lg:text-7xl">
                    Derrick, pembuat website yang rapi, cepat, dan mudah dikelola.
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-zinc-300">
                    Saya membangun website, dashboard, dan aplikasi berbasis Laravel dengan fokus pada tampilan bersih, struktur kode jelas, dan pengalaman pengguna yang nyaman.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#projects" class="rounded-md bg-emerald-400 px-5 py-3 font-semibold text-zinc-950 hover:bg-emerald-300">Lihat Projects</a>
                    <a href="#contact" class="rounded-md border border-white/20 px-5 py-3 font-semibold text-white hover:border-amber-300 hover:text-amber-200">Hubungi Saya</a>
                </div>
            </div>
            <div class="grid gap-4 rounded-lg border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <span class="text-sm text-zinc-300">Status</span>
                    <span class="rounded-md bg-emerald-300 px-3 py-1 text-sm font-bold text-zinc-950">Available</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-md bg-zinc-950/65 p-4">
                        <p class="text-3xl font-black text-white">{{ $projects->count() }}</p>
                        <p class="mt-1 text-sm text-zinc-400">Featured Projects</p>
                    </div>
                    <div class="rounded-md bg-zinc-950/65 p-4">
                        <p class="text-3xl font-black text-white">{{ $skills->count() }}</p>
                        <p class="mt-1 text-sm text-zinc-400">Core Skills</p>
                    </div>
                </div>
                <p class="rounded-md bg-amber-300/15 p-4 text-sm leading-6 text-amber-100">
                    Portfolio ini terhubung dengan admin panel, jadi isi skill, project, dan pesan contact bisa dikelola langsung dari dashboard.
                </p>
            </div>
        </div>
    </section>

    <section id="skills" class="bg-zinc-50 py-20 text-zinc-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="font-semibold text-emerald-700">Skills</p>
                    <h2 class="mt-2 text-4xl font-black">Kemampuan utama</h2>
                </div>
                <p class="max-w-xl text-zinc-600">Daftar ini bisa kamu ubah dari admin panel, termasuk level kemampuan dan kategori.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($skills as $skill)
                    <article class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-xl font-bold">{{ $skill->name }}</h3>
                                <p class="text-sm text-zinc-500">{{ $skill->category ?? 'General' }}</p>
                            </div>
                            <span class="grid h-11 w-11 place-items-center rounded-md bg-rose-100 font-black text-rose-700">{{ $skill->icon ?: strtoupper(substr($skill->name, 0, 2)) }}</span>
                        </div>
                        <div class="mt-5 h-2 overflow-hidden rounded-full bg-zinc-100">
                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $skill->proficiency }}%"></div>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-zinc-700">{{ $skill->proficiency }}%</p>
                    </article>
                @empty
                    <p class="rounded-lg border border-zinc-200 bg-white p-6 text-zinc-600">Belum ada skill. Login admin untuk menambahkan data.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="projects" class="bg-white py-20 text-zinc-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="font-semibold text-rose-700">Projects</p>
                    <h2 class="mt-2 text-4xl font-black">Karya pilihan</h2>
                </div>
                <p class="max-w-xl text-zinc-600">Setiap project mendukung tech stack, link demo, repository, dan gambar cover dari dashboard.</p>
            </div>
            <div class="grid gap-5 lg:grid-cols-3">
                @forelse ($projects as $project)
                    <article class="overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50 shadow-sm">
                        <img
                            src="{{ $project->image_url ?: 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=900&q=80' }}"
                            alt="Preview {{ $project->title }}"
                            class="h-52 w-full object-cover"
                        >
                        <div class="p-5">
                            <h3 class="text-2xl font-black">{{ $project->title }}</h3>
                            <p class="mt-3 line-clamp-4 text-sm leading-6 text-zinc-600">{{ $project->description }}</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach (($project->tech_stack ?? []) as $technology)
                                    <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800">{{ $technology }}</span>
                                @endforeach
                            </div>
                            <div class="mt-5 flex flex-wrap gap-3 text-sm font-semibold">
                                @if ($project->demo_url)
                                    <a class="text-emerald-700 hover:text-emerald-900" href="{{ $project->demo_url }}" target="_blank" rel="noreferrer">Demo</a>
                                @endif
                                @if ($project->repo_url)
                                    <a class="text-zinc-700 hover:text-zinc-950" href="{{ $project->repo_url }}" target="_blank" rel="noreferrer">Repository</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="rounded-lg border border-zinc-200 bg-zinc-50 p-6 text-zinc-600">Belum ada project. Tambahkan dari admin panel.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="contact" class="bg-zinc-950 py-20 text-white">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="font-semibold text-emerald-300">Contact</p>
                <h2 class="mt-2 text-4xl font-black">Mari diskusikan project berikutnya.</h2>
                <p class="mt-5 leading-8 text-zinc-300">
                    Kirim pesan lewat form ini. Pesan akan tersimpan di dashboard admin agar mudah dibaca dan dikelola.
                </p>
                <div class="mt-8 space-y-3 text-zinc-300">
                    <p>Email: derrick@example.com</p>
                    <p>Lokasi: Indonesia</p>
                    <p>Stack favorit: Laravel, Tailwind, MySQL, Livewire</p>
                </div>
            </div>
            <form action="{{ route('contact.store') }}" method="POST" class="rounded-lg border border-white/10 bg-white/10 p-6 backdrop-blur">
                @csrf
                @if (session('status'))
                    <div class="mb-5 rounded-md bg-emerald-300 px-4 py-3 text-sm font-semibold text-zinc-950">{{ session('status') }}</div>
                @endif
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-semibold text-zinc-200">Nama</span>
                        <input name="name" value="{{ old('name') }}" class="mt-2 w-full rounded-md border border-white/10 bg-zinc-950 px-4 py-3 text-white outline-none focus:border-emerald-300" required>
                        @error('name') <span class="mt-1 block text-sm text-rose-300">{{ $message }}</span> @enderror
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-zinc-200">Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" class="mt-2 w-full rounded-md border border-white/10 bg-zinc-950 px-4 py-3 text-white outline-none focus:border-emerald-300" required>
                        @error('email') <span class="mt-1 block text-sm text-rose-300">{{ $message }}</span> @enderror
                    </label>
                </div>
                <label class="mt-4 block">
                    <span class="text-sm font-semibold text-zinc-200">Subject</span>
                    <input name="subject" value="{{ old('subject') }}" class="mt-2 w-full rounded-md border border-white/10 bg-zinc-950 px-4 py-3 text-white outline-none focus:border-emerald-300">
                    @error('subject') <span class="mt-1 block text-sm text-rose-300">{{ $message }}</span> @enderror
                </label>
                <label class="mt-4 block">
                    <span class="text-sm font-semibold text-zinc-200">Pesan</span>
                    <textarea name="message" rows="6" class="mt-2 w-full rounded-md border border-white/10 bg-zinc-950 px-4 py-3 text-white outline-none focus:border-emerald-300" required>{{ old('message') }}</textarea>
                    @error('message') <span class="mt-1 block text-sm text-rose-300">{{ $message }}</span> @enderror
                </label>
                <button class="mt-5 w-full rounded-md bg-emerald-400 px-5 py-3 font-bold text-zinc-950 hover:bg-emerald-300">Kirim Pesan</button>
            </form>
        </div>
    </section>
</x-layouts.public>
