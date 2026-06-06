{{-- @extends('layouts.app')

@section('content') --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head> 
</body>
</html>
<div class="container">
    <h2>Create New Post</h2>
    <div class="form-container" style="border: 1px solid white; padding:20px; background-color:aliceblue; border-radius:25px; ">
    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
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
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea id="myeditor" name="content" class="form-control" rows="5"></textarea>
        </div>
        
     <select name="category_id" id="category_id" class="form-select" required>
  <option value="">-- Choose Category --</option>
  @foreach($categories as $category)
    <option value="{{ $category->id }}">
      {{ $category->name }}
    </option>
  @endforeach
</select>
@error('category_id') <div class="text-danger">{{ $message }}</div> @enderror



        <div class="mb-3">
            <label>Upload Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Publish</button>
        @if (session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    @if ($errors->any())
        <script>
            alert("Error! Your post was NOT saved. Please check your input fields.");
        </script>
    @endif
    </form>
    </div>
</div>
{{-- text-editor=content --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/8.1.2/tinymce.min.js" referrerpolicy="origin"></script>
 <script type="text/javascript">
     tinymce.init({
       selector: '#myeditor',   // Target your textarea
       height:'300px',
       license_key: 'gpl', 
       plugins: 'lists link image code',
       toolbar: 'undo redo | styles | bold italic underline | bullist numlist | link image | code'
     });
    </script>

<body>
{{-- @endsection --}}
