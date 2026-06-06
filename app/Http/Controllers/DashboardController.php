<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //this method will show dashboard page for user
    // public function index(){
    //     $posts = Post::latest()->get();
    //   return view('dashboard', compact('posts'));
    // }

   public function index(Request $request)
    {
        // all categories for dropdown
        $categories = Category::all();

        // get category filter from query string ?category_id=2
        $categoryId = $request->query('category_id');

        // if a category id is present, filter; otherwise show all
        $query = Post::query()->with('category'); // eager load

        if ($categoryId) {
            if ($categoryId === 'uncategorized') {
            $query->whereNull('category_id');
        } else {
            $query->where('category_id', $categoryId);
        }
        }

        // you can use ->paginate(12) instead of get() if needed
        $posts = $query->latest()->get();
        //$posts = $query->latest()->paginate(6);
        return view('dashboard', compact('posts', 'categories', 'categoryId'));
    }


    public function show($id)
{
    $post = Post::findOrFail($id);
    return view('show', compact('post'));
}
}
