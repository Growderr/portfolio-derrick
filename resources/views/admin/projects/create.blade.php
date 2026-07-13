<x-layouts.admin title="Tambah Project" heading="Tambah Project">
    <div class="rounded-md border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.projects.form')
        </form>
    </div>
</x-layouts.admin>
