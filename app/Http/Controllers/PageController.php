<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

use App\Http\Requests\PostRequest;

class PageController extends Controller
{
    public function about()
    {
        $name = 'Davoud Abdollahi';
        $job = 'Junior Web Developer';
        $city = 'Karlsruhe';
        
        return view('about', compact('name', 'job', 'city'));
    }

    public function index()
    {
         $posts = Post::all();
         return view('posts', compact('posts'));
    }

    public function show($id)
    {
         $post = Post::findOrFail($id);
         return view('show', compact('post'));
    }

    public function create()
{
    return view('create');
}

public function store(PostRequest $request)
{
    auth()->user()->posts()->create($request->validated());
    return redirect('/posts');
}

public function edit($id)
{
    $post = Post::findOrFail($id);
    return view('edit', compact('post'));
}

public function destroy($id)
{
    Post::findOrFail($id)->delete();
    return redirect('/posts');
}

public function update(PostRequest $request, $id)
{
    $post = Post::findOrFail($id);
    $post->update($request->validated());
    return redirect('/posts');
}
}