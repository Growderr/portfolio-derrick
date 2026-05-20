<x-layouts.admin title="Tambah Skill" heading="Tambah Skill">
    <div class="rounded-lg border border-zinc-200 bg-white p-6">
        <form action="{{ route('admin.skills.store') }}" method="POST">
            @csrf
            @include('admin.skills.form')
        </form>
    </div>
</x-layouts.admin>
