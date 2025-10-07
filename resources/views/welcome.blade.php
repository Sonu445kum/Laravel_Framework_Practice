<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog App</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-100 via-pink-100 to-yellow-100 text-gray-800 font-sans">

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-purple-500 via-pink-500 to-indigo-600 shadow-lg p-4 flex justify-between items-center sticky top-0 z-50">
        <div class="text-2xl font-extrabold text-white hover:text-yellow-300 transition duration-300">BlogApp</div>
        <div class="space-x-4">
            @auth
                <span class="text-white font-medium">Hi, {{ auth()->user()->name }}</span>
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="px-4 py-2 bg-black text-white rounded-full shadow-lg hover:bg-gray-800 transition">
                   Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 bg-black text-white rounded-full shadow-lg hover:bg-gray-800 transition">Login</a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-black text-white rounded-full shadow-lg hover:bg-gray-800 transition">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-gradient-to-r from-pink-400 via-purple-500 to-indigo-600 text-white p-16 text-center rounded-b-3xl shadow-lg">
        <h1 class="text-5xl font-extrabold mb-4 animate-pulse">Welcome to BlogApp</h1>
        <p class="text-xl mb-6">Create, edit, and manage your blog posts easily!</p>
        @auth
            <a href="{{ route('posts.create') }}"
               class="inline-block bg-black text-white px-8 py-4 rounded-full font-semibold shadow-2xl hover:bg-gray-800 hover:scale-105 transform transition duration-300">
               Create New Post
            </a>
        @endauth
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto mt-12 px-4">
        <h2 class="text-4xl font-bold mb-8 text-purple-700 border-b-4 border-pink-500 pb-2">Latest Posts</h2>
        
        @forelse ($posts ?? [] as $post)
            <div class="bg-gradient-to-br from-purple-200 via-pink-200 to-yellow-200 p-6 rounded-2xl shadow-xl mb-8 hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
                <h3 class="text-2xl font-bold text-purple-800">{{ $post->title }}</h3>
                <p class="text-gray-700 text-sm mt-1">By <span class="font-medium text-purple-600">{{ $post->user->name ?? 'Unknown' }}</span> | {{ $post->created_at->diffForHumans() }}</p>
                <p class="mt-3 text-gray-800">{{ Str::limit($post->body, 180) }}</p>
                
                @auth
                    @if ($post->user_id === auth()->id())
                        <div class="mt-4 flex space-x-4">
                            <a href="{{ route('posts.edit', $post) }}" class="px-4 py-2 bg-yellow-400 text-white rounded-full shadow-lg hover:bg-yellow-500 hover:scale-105 transform transition duration-300">Edit</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-full shadow-lg hover:bg-red-600 hover:scale-105 transform transition duration-300">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        @empty
            <p class="text-purple-700 text-center text-lg mt-8">No posts yet. Create one to get started!</p>
        @endforelse
    </main>

    <!-- Footer -->
    <footer class="mt-12 py-6 text-center text-white bg-gradient-to-r from-purple-500 via-pink-500 to-indigo-600 rounded-t-3xl shadow-inner">
        &copy; {{ date('Y') }} BlogApp. All rights reserved.
    </footer>

</body>
</html>
