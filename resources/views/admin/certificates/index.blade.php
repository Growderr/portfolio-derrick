<x-layouts.admin title="Certificates" heading="Certificates">
    <div class="mb-5 flex justify-end"><a href="{{ route('admin.certificates.create') }}" class="rounded-md bg-teal-600 px-4 py-2 font-bold text-white">Add certificate</a></div>
    <div class="overflow-hidden rounded-md border border-stone-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-stone-50 text-stone-500"><tr><th class="p-4">Title</th><th class="p-4">Issuer</th><th class="p-4">Issued</th><th class="p-4"></th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($certificates as $certificate)
                    <tr><td class="p-4 font-bold">{{ $certificate->title }}</td><td class="p-4">{{ $certificate->issuer }}</td><td class="p-4">{{ optional($certificate->issued_at)->format('Y-m-d') }}</td><td class="p-4 text-right"><a class="font-bold text-teal-700" href="{{ route('admin.certificates.edit', $certificate) }}">Edit</a></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $certificates->links() }}</div>
</x-layouts.admin>
