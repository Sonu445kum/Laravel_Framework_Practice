@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-12 px-4">

    <!-- Page Heading -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8">
        <h1 class="text-4xl font-extrabold text-purple-700 mb-4 md:mb-0 animate-pulse">All Posts</h1>
        <a href="{{ route('posts.create') }}" 
           class="bg-gradient-to-r from-pink-500 via-purple-600 to-indigo-500 text-white px-6 py-3 rounded-full shadow-xl hover:from-pink-600 hover:via-purple-700 hover:to-indigo-600 transition duration-300 transform hover:-translate-y-1 hover:scale-105">
            + Create New Post
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-200 border-l-4 border-green-600 text-green-900 rounded-lg shadow-md animate-pulse">
            {{ session('success') }}
        </div>
    @endif

    <!-- Posts Listing -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($posts as $post)
            <div class="bg-gradient-to-br from-purple-100 via-pink-100 to-yellow-100 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 p-6 flex flex-col justify-between transform hover:-translate-y-2 hover:scale-105">
                <div>
                    <h2 class="text-2xl font-bold text-indigo-800 mb-2">{{ $post->title }}</h2>
                    <p class="text-purple-700 mb-3">{{ Str::limit($post->body, 180) }}</p>
                    <small class="text-indigo-500">By User #{{ $post->user_id }} | {{ $post->created_at->format('d M Y') }}</small>
                </div>

                @if(auth()->id() == $post->user_id)
                    <div class="mt-4 flex space-x-3">
                        <a href="{{ route('posts.edit', $post) }}" 
                           class="bg-yellow-400 text-white px-5 py-2 rounded-full hover:bg-yellow-500 shadow-md transition duration-300 transform hover:-translate-y-1 hover:scale-105">
                            Edit
                        </a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-5 py-2 rounded-full hover:bg-red-600 shadow-md transition duration-300 transform hover:-translate-y-1 hover:scale-105">
                                Delete
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-purple-700 col-span-full text-center text-lg animate-pulse">No posts found. Create your first post!</p>
        @endforelse
    </div>
</div>
@endsection
