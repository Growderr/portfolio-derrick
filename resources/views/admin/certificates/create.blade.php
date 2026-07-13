<x-layouts.admin title="Add Certificate" heading="Add Certificate">
    <div class="rounded-md border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.certificates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.certificates.form')
        </form>
    </div>
</x-layouts.admin>
