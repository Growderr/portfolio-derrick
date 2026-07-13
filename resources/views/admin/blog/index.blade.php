<x-layouts.admin title="Journal" heading="Journal">
    <div class="mb-5 flex justify-end"><a href="{{ route('admin.blog.create') }}" class="rounded-md bg-teal-600 px-4 py-2 font-bold text-white">Add post</a></div>
    <div class="overflow-hidden rounded-md border border-stone-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-stone-50 text-stone-500"><tr><th class="p-4">Title</th><th class="p-4">Status</th><th class="p-4">Published</th><th class="p-4"></th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($posts as $post)
                    <tr><td class="p-4 font-bold">{{ $post->title }}</td><td class="p-4">{{ $post->is_published ? 'Published' : 'Draft' }}</td><td class="p-4">{{ optional($post->published_at)->format('Y-m-d') }}</td><td class="p-4 text-right"><a class="font-bold text-teal-700" href="{{ route('admin.blog.edit', $post) }}">Edit</a></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $posts->links() }}</div>
</x-layouts.admin>
