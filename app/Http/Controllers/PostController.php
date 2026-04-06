<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
// use Illuminate\Foundation\Auth\Access\AuthorizesRequest;

class PostController extends Controller
{
    // use AuthorizesRequests;

    // public function _construct()
    // {
    //     $this->authorizeResource(Post::class, 'post');
    // }
    
    public function index()
    {
        $posts = Post::with('user')
           ->latest()
           ->paginate(10);
        return view('posts.index', compact('posts'));
    }

public function store(Request $request)
{
    $request->validate([
            'title' => 'required',
            'content' => 'required',
    ]);


    Post::create([
        'title' => $request->title,
        'content' => $request->content,
        'user_id' => auth()->id(),

    ]);

    return redirect()->route('posts.index')->with('success', 'Post created successfully.');
}


public function update(Request $request, Post $post)
{
    $request->validate([
        'title' => 'required',
        'content' => 'required',
    ]);
    
    $post->update($request->only('title', 'content'));

    return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
}

 
public function destroy(Post $post)
{
    $post->delete();
    return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    
}
}
