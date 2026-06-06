<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Blogify</title>
      <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css">
   </head>
   <body class="bg-light">
        <nav class="navbar navbar-expand-md bg-white shadow-lg bsb-navbar bsb-navbar-hover bsb-navbar-caret">
            <div class="container">
                <a class="navbar-brand" href="#">
                   <strong>Blogify</strong>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z" />
                </svg>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
               
                <ul class="navbar-nav justify-content-end flex-grow-1">
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="{{ route('account.dashboard') }}" id="accountDropdown" role="button">Post</a>
                        </li>
                        
@php $categories = \App\Models\Category::all(); @endphp

<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#!" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
    Post Categories
  </a>

  <ul class="dropdown-menu border-0 shadow bsb-zoomIn" aria-labelledby="accountDropdown">
    <li>
      <a class="dropdown-item {{ empty(request()->query('category_id')) ? 'active' : '' }}"
         href="{{ route('account.dashboard') }}">
         All Categories
      </a>
    </li>

     {{-- Uncategorized --}}
    <li>
      <a class="dropdown-item {{ request()->query('category_id') === 'uncategorized' ? 'active' : '' }}"
         href="{{ route('account.dashboard', ['category_id' => 'uncategorized']) }}">
         Uncategorized
      </a>
    </li>

    @foreach($categories as $cat)
      <li>
        <a class="dropdown-item {{ request()->query('category_id') == $cat->id ? 'active' : '' }}"
           href="{{ route('account.dashboard', ['category_id' => $cat->id]) }}">
           {{ $cat->name }}
        </a>
      </li>
    @endforeach
  </ul>
</li>


                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#!" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Hello,{{ Auth:: user()->name}}</a>
                            <ul class="dropdown-menu border-0 shadow bsb-zoomIn" aria-labelledby="accountDropdown">                          
                                <li>
                                    <a class="dropdown-item" href="{{ route('account.logout') }}">Logout</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
                </div>
            </div>
        </nav>
      <br><br>
<div class="container">
    <h1 class="mb-4">All Blog Posts</h1>

    {{-- Success message after storing post --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

   
    <div class="row">
    
        @foreach($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="Post Image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p>{{ Str::limit($post->content, 100) }}</p>
                        <h6 class="card-title">Category : {{ $post->categories }}</h6>
                        <a href="{{ route('show', $post->id) }}" class="btn btn-outline-primary btn-sm">Read More</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
   </body>
</html>