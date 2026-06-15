<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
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
                <h3 class="mb-4">Create New Post</h3>
                
                <form method="POST" action="/posts">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Body</label>
                        <textarea name="body" class="form-control" rows="5"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Create Post</button>
                    <a href="/posts" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body><!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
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
                <h3 class="mb-4">Create New Post</h3>
                
                <form method="POST" action="/posts">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Body</label>
                        <textarea name="body" class="form-control" rows="5"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Create Post</button>
                    <a href="/posts" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
</html>