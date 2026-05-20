<x-layouts.admin title="Edit Project" heading="Edit Project">
    <div class="rounded-lg border border-zinc-200 bg-white p-6">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.projects.form')
        </form>
    </div>
</x-layouts.admin>
