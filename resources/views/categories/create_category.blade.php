<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Blogify::Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
   </head>
   <body class="bg-light">
        <nav class="navbar navbar-expand-md bg-white shadow-lg bsb-navbar bsb-navbar-hover bsb-navbar-caret">
            <div class="container">
                <a class="navbar-brand" href="#">
                   <strong>Blogify:Admin</strong>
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
                <div class="offcanvas-body">
                    @php
    $categories = \App\Models\Category::all();
   @endphp
                    <ul class="navbar-nav justify-content-end flex-grow-1">
                          {{-- add-category --}}
                        <a class="nav-link" href="{{ route('categories.show_categories') }}" id="accountDropdown" aria-expanded="false">Categories</a>
                    
                         {{-- categories --}}

@php $categories = \App\Models\Category::all(); @endphp

<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#!" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
    Post Categories
  </a>

  <ul class="dropdown-menu border-0 shadow bsb-zoomIn" aria-labelledby="accountDropdown">
    <li>
      <a class="dropdown-item {{ empty(request()->query('category_id')) ? 'active' : '' }}"
         href="{{ route('admin.dashboard') }}">
         All Categories
      </a>
    </li>

    @foreach($categories as $cat)
      <li>
        <a class="dropdown-item {{ request()->query('category_id') == $cat->id ? 'active' : '' }}"
           href="{{ route('admin.dashboard', ['category_id' => $cat->id]) }}">
           {{ $cat->name }}
        </a>
      </li>
    @endforeach
  </ul>
</li>

            
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#!" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Hello,{{ Auth::guard('admin')->user()->name }}</a>
                            <ul class="dropdown-menu border-0 shadow bsb-zoomIn" aria-labelledby="accountDropdown">                          
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.logout') }}">Logout</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
                </div>
            </div>
        </nav>

        <br>
 <body class="bg-light">
        <section class=" p-3 p-md-4 p-xl-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-9 col-lg-7 col-xl-6 col-xxl-5">
                        <div class="card border border-light-subtle rounded-4">
                            <div class="card-body p-3 p-md-4 p-xl-5">
                                <div class="row">
                                    <form action="{{ route('categories.store') }}" method="post">
                                       @csrf

                                      @if(Session::has('success'))
                                          <div class="alert alert-success">{{ Session::get('success') }}</div>
                                        @endif
                                        @if(Session::has('error'))
                                          <div class="alert alert-danger">{{ Session::get('error') }}</div>
                                        @endif

                                      <div class="row gy-3 overflow-hidden">
                                        <div class="col-12"><h3>Add New Categories</h3></div>
                                         <div class="col-12">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" name="name" id="name" placeholder="Add category" required>
                                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                                <label for="text" class="form-label">Category</label>
                                            </div>
                                         </div>
                                         <div class="col-12">
                                            <div class="d-grid">
                                                <button class="btn bsb-btn-xl btn-primary py-3" type="submit">Add category</button>
                                            </div>
                                         </div>
                                         <a href="{{ route('categories.show_categories') }}">Back</a>
                                      </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

    </body>
</html>