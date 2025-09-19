<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        // Require auth for everything *except* index and show
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index()
    {
        $posts = Post::latest()->paginate(6);
        return view('posts.index', ['posts' => $posts]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'max:255'],
            'body'  => ['required'],
            'image' => ['nullable', 'file', 'max:5000', 'mimes:png,jpg,webp']
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = Storage::disk('public')->put('post_images', $request->image);
        }

        Auth::user()->posts()->create([
            'title' => $request->title,
            'body'  => $request->body,
            'image' => $path
        ]);

        return back()->with('success', 'Your post was created.');
    }

    public function show(Post $post)
    {
        return view('posts.show', ['post' => $post]);
    }

    public function edit(Post $post)
    {
        Gate::authorize('modify', $post);
        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('modify', $post);

        $request->validate([
            'title' => ['required', 'max:255'],
            'body'  => ['required'],
            'image' => ['nullable', 'file',  'mimes:png,jpg,webp']
        ]);

        $path = $post->image ?? null;

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $path = Storage::disk('public')->put('post_images', $request->image);
        }

        $post->update([
            'title' => $request->title,
            'body'  => $request->body,
            'image' => $path
        ]);

        return redirect()->route('dashboard')->with('success', 'Your post was updated.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('modify', $post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('delete', 'Your post was deleted.');
    }
}
