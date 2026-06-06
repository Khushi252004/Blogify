<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     // Display all categories
    public function show()
    {
        // $categories = Category::latest()->get();
        // return view('categories.show_categories', compact('categories'));
        $categories = Category::all();
        return view('categories.show_categories', compact('categories'));
    }

    //create category
    public function create()
    {
       return view('categories.create_category'); 
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:categories,name',
    ]);

    // Check manually (optional, extra safety)
    if (Category::where('name', $request->name)->exists()) {
        return redirect()->back()->with('error', 'This category already exists.');
    }

    // Create only once
    $category = Category::create($request->only('name'));

    // Redirect to the correct route
    return redirect()->route('categories.show_categories', $category->id)
        ->with('success', 'Category added successfully.');
 }


  public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit_category', compact('category'));
    }

    // Update category
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
        ]);

        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->save();

        return redirect()->route('categories.show_categories')
            ->with('success', 'Category updated successfully!');
    }


//  //delete category
    public function destroy($id){
        // $category = Category::findOrFail($id);
        // $category->delete();

        $category = Category::findOrFail($id);

    // Find all posts in this category
    $posts = \App\Models\Post::where('category_id', $id)->get();

    // Reassign each post to "Uncategorized"
    foreach ($posts as $post) {
        $post->update([
            'category_id' => null, // remove the foreign key
            'categories' => 'Uncategorized', // update text field
        ]);
    }

    // Now safely delete the category
    $category->delete();

        return redirect()->route('categories.show_categories')->with('success', 'Category deleted successfully! Related posts are now Uncategorized.');
    
}


}

