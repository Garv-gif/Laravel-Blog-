<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Flash messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-medium mb-4">Welcome, {{ $user->name }}!</h3>
                <p class="mb-4">Your email: {{ $user->email }}</p>

                <h4 class="text-md font-semibold mb-2">Your Posts:</h4>

                @if($posts->isEmpty())
                    <p>You haven't created any posts yet.</p>
                @else
                    <ul class="list-disc pl-6">
                        @foreach($posts as $post)
                            <li class="mb-2">
                                <strong>{{ $post->title }}</strong> - {{ $post->body }}
                                <div class="inline-block ml-4">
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
                    Create New Post
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
