<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

use App\Http\Requests\PostRequest;

use Illuminate\Support\Facades\Gate;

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
    auth()->user()->posts()->create([
        ...$request->validated(),
        'author' => auth()->user()->name,
    ]);
    return redirect('/posts');
}

public function edit($id)
{
    $post = Post::findOrFail($id);
    Gate::authorize('update', $post);
    return view('edit', compact('post'));
}

public function update(PostRequest $request, $id)
{
    $post = Post::findOrFail($id);
    Gate::authorize('update', $post);
    $post->update($request->validated());
    return redirect('/posts');
}

public function destroy($id)
{
    $post = Post::findOrFail($id);
    Gate::authorize('delete', $post);
    $post->delete();
    return redirect('/posts');
}
}