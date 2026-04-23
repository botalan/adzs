<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        $post = Post::limit(5)->get();
        return view('posts.index', ['posts' => $post]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|unique:posts|max:255',
            'content' => 'required',
        ]);
        Post::create($data);
        return redirect()->route('posts.index');
    }

    public function show(Post $post)
    {
        // $post = Post::find($id);
        return view('posts.show', ['post' => $post]);
    }

    public function edit(Post $post)
    {
        // $post = Post::find($id);
        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post)
    {
        // $post = Post::find($id);

        $data = [
            'title' => $request->title,
            'content' => $request->content
        ];

        $post->update($data);

        return redirect('/posts');
    }

    public function destroy(Post $post)
    {
        // $post = Post::find($id);
        $post->delete();
        return redirect('/posts');
    }
    
    public function status(Request $request, Post $post)
    {
        $data = $request->validate([
            'status' => 'required|in:draft,published,archived',
        ]);

        $post->update([
            'status' => $data['status']
        ]);

        return redirect()->route('posts.show', $post->id);
    }
}
