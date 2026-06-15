<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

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

public function store(Request $request)
{
    Post::create([
        'title' => $request->title,
        'body' => $request->body,
        'author' => $request->author,
    ]);
    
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

public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);
    $post->update([
        'title' => $request->title,
        'body' => $request->body,
        'author' => $request->author,
    ]);
    
    return redirect('/posts');
}
}