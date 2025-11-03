<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Blog Posts</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if($posts->isEmpty())
                    <p class="text-gray-500">No posts available.</p>
                @else
                    <ul class="list-disc pl-6">
                        @foreach ($posts as $post)
                            <li class="mb-4">
                                <h3 class="font-semibold text-lg">{{ $post->title }}</h3>
                                <p>{{ $post->body }}</p>
                                <p class="text-gray-500 text-sm">By: {{ $post->author }}</p>
                                <div class="mt-2">
                                    <a href="{{ route('posts.edit', $post) }}" class="text-blue-500 hover:underline">Edit</a>

                                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-500 hover:underline ml-2">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <a href="{{ route('posts.create') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Add New Post
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
