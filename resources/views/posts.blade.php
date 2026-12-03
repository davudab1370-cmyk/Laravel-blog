<!DOCTYPE html>
<html>
<head>
    <title>Laravel Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/posts">📝 Laravel Blog</a>
        <div>
            @auth
                <a href="/posts/create" class="btn btn-success btn-sm me-2">+ New Post</a>
                <form method="POST" action="/logout" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @else
                <a href="/login" class="btn btn-outline-light btn-sm me-2">Login</a>
                <a href="/register" class="btn btn-light btn-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>

    <div class="container">
        <h2 class="mb-4">All Posts</h2>
        
        @foreach($posts as $post)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="/posts/{{ $post->id }}" class="text-decoration-none">{{ $post->title }}</a>
                    </h5>
                    <p class="card-text">{{ $post->body }}</p>
                    <small class="text-muted">By: {{ $post->author }}</small>
                      <div class="mt-2">
                       @can('update', $post)
                       <a href="/posts/{{ $post->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                       @endcan
                       @can('delete', $post)
                          <form method="POST" action="/posts/{{ $post->id }}" style="display:inline">
                       @csrf
                       @method('DELETE')
                         <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                         </form>
                          @endcan
                        </div>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>