<x-layouts.admin title="Add Post" heading="Add Post">
    <div class="rounded-md border border-stone-200 bg-white p-6"><form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">@csrf @include('admin.blog.form')</form></div>
</x-layouts.admin>
