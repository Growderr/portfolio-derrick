<x-layouts.public title="Page not found">
    <section class="grid min-h-[70vh] place-items-center bg-stone-100 px-4 py-20 text-center dark:bg-stone-950">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-teal-700 dark:text-teal-300">404</p>
            <h1 class="mt-4 text-5xl font-black tracking-tight">Halaman ini tidak ditemukan.</h1>
            <p class="mx-auto mt-4 max-w-xl leading-7 text-stone-600 dark:text-stone-300">Link mungkin berubah, tapi karya dan informasi penting masih bisa ditemukan dari halaman utama.</p>
            <a href="{{ route('home') }}" class="mt-8 inline-flex rounded-md bg-teal-600 px-5 py-3 font-bold text-white">Kembali ke home</a>
        </div>
    </section>
</x-layouts.public>
