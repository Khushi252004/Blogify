<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">← Back to Dashboard</a>

    <div class="card shadow p-4">
        <h2>Edit Post</h2>
        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" value="{{ $post->title }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Content</label>
                <textarea id="myeditor" name="content" class="form-control" rows="5" required>{{ $post->content }}</textarea>
            </div>
            
            <div class="mb-3">
    <label>Categories</label>
    <select name="category_id" id="category_id" class="form-select" required>
        <option value="">-- Choose Category --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" 
                {{ $post->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>


            <div class="mb-3">
                <label>Image</label><br>
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" width="150" class="mb-2">
                @endif
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Update Post</button>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/8.1.2/tinymce.min.js" referrerpolicy="origin"></script>
 <script type="text/javascript">
     tinymce.init({
       selector: '#myeditor',   // Target your textarea
       height:'300px',
       license_key: 'gpl', 
       plugins: 'lists link image code',
       toolbar: 'undo redo | styles | bold italic underline | bullist numlist | link image | code'
    //    save_onsavecallback: function () {
    //    var content = tinymce.activeEditor.getContent();
    //    console.log(content);}
     });
    </script>
</body>
</html>
