<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth; //  import Auth facade

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Use Auth facade to make it type-safe
        Post::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'body' => $request->body,
        ]);

        return redirect()->route('home')->with('success', 'Post created successfully!');
    }

    public function edit(Post $post)
    {
        $this->authorizePost($post);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorizePost($post);

        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $post->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'body' => $request->body,
        ]);

        return redirect()->route('home')->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        $this->authorizePost($post);
        $post->delete();

        return redirect()->route('home')->with('success', 'Post deleted successfully!');
    }

    /**
     * Ownership check helper
     */
    private function authorizePost(Post $post): void
    {
        $userId = Auth::id(); //  safer, type-aware

        if (!$userId || $post->user_id !== $userId) {
            abort(403, 'Unauthorized action.');
        }
    }
}
