
<div class="container">
    <h1 class="mb-4">All Blog Posts</h1>

    {{-- Success message after storing post --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-4">+ Create New Post</a>

    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="Post Image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($post->content, 100) }}</p>
                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
<h2>Posts in "{{ $category }}"</h2>

@foreach($posts as $post)
    <div class="post">
        <h3>{{ $post->title }}</h3>
        <p>{!! Str::limit($post->content, 200) !!}</p>
        <a href="{{ route('posts.show', $post->id) }}">Read More</a>
    </div>
@endforeach

<!-- Pagination links -->
<div class="mt-4">
    {{ $posts->links() }}
</div>

    {{-- Pagination --}}
    {{-- <div class="d-flex justify-content-center">
        {{ $posts->links() }}
    </div> --}}
</div>

