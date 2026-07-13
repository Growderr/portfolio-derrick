<x-layouts.admin title="Edit Certificate" heading="Edit Certificate">
    <div class="rounded-md border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.certificates.update', $certificate) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.certificates.form')
        </form>
        <form action="{{ route('admin.certificates.destroy', $certificate) }}" method="POST" class="mt-4" onsubmit="return confirm('Delete this certificate?')">
            @csrf
            @method('DELETE')
            <button class="text-sm font-bold text-rose-700">Delete certificate</button>
        </form>
    </div>
</x-layouts.admin>
