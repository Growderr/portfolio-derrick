<x-layouts.admin title="Edit Skill" heading="Edit Skill">
    <div class="rounded-lg border border-zinc-200 bg-white p-6">
        <form action="{{ route('admin.skills.update', $skill) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.skills.form')
        </form>
    </div>
</x-layouts.admin>
