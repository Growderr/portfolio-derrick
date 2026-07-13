<x-layouts.admin title="Edit Post" heading="Edit Post">
    <div class="rounded-md border border-stone-200 bg-white p-6">
        <form action="{{ route('admin.blog.update', $post) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.blog.form')</form>
        <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" class="mt-4" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE') <button class="text-sm font-bold text-rose-700">Delete post</button></form>
    </div>
</x-layouts.admin>
