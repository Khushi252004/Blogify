<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">
<div class="container mt-5">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">← Back to Posts</a>

    <div class="card shadow">
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="Post Image">
        @endif

        <div class="card-body">
            <h2 class="card-title">{{ $post->title }}</h2>
            <h4 class="card-title">Category : {{ $post->categories }}</h4>
            <p class="text-muted">Published on {{ $post->created_at->format('d M Y') }}</p>
            <hr>
            <p class="card-text">{!! html_entity_decode($post->content) !!}</p>
           
        </div>
    </div>
</div>
</body>
</html>
