<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/posts">📝 Laravel Blog</a>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm" style="max-width: 700px; margin: auto;">
            <div class="card-body">
                <h2 class="card-title">{{ $post->title }}</h2>
                <p class="card-text">{{ $post->body }}</p>
                <small class="text-muted">By: {{ $post->author }}</small>
                <hr>
                <a href="/posts/{{ $post->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <a href="/posts" class="btn btn-secondary btn-sm">Back</a>
            </div>
        </div>
    </div>
</body>
</html>