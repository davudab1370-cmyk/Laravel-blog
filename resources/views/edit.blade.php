<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/posts">📝 Laravel Blog</a>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm" style="max-width: 600px; margin: auto;">
            <div class="card-body">
                <h3 class="mb-4">Edit Post</h3>
                
                <form method="POST" action="/posts/{{ $post->id }}/update">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}">
                           @error('title')
                                 <div class="text-danger">{{ $message }}</div>
                           @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Body</label>
                        <textarea name="body" class="form-control" rows="5">{{ old('body', $post->body) }}</textarea>
                             @error('body')
                                 <div class="text-danger">{{ $message }}</div>
                             @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" value="{{ old('author', $post->author) }}">
                             @error('author')
                                  <div class="text-danger">{{ $message }}</div>
                             @enderror
                    </div>
                    <button type="submit" class="btn btn-warning">Update Post</button>
                    <a href="/posts" class="btn btn-secondary">Cancel</a>
                </form>

                <hr>
                <form method="POST" action="/posts/{{ $post->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete Post</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>