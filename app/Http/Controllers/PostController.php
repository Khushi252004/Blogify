<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    //
    public function create()
    {
        $categories = Category::all();
       return view('posts.create', compact('categories')); // this loads create.blade.php
    }
    public function store(Request $request)
   {
    $request->validate([
        'title'   => 'required|string|max:255|unique:posts,title',
        'content' => 'required',
        'category_id' => 'required|exists:categories,id',
        'image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
        // Custom messages
        'title.required' => 'Please enter a title for your note.',
        'title.unique' => 'You have already used this title. Try another name.',
        'title.max' => 'The title cannot exceed 255 characters.',
        'content.required' => 'Please enter some content for your note.',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('posts', 'public');
    }
     $category = \App\Models\Category::find($request->category_id);
    Post::create([
        'title'   => $request->title,
        'content' => $request->content,
        'category_id' => $request->category_id,
        'categories'=> $category ? $category->name : 'Uncategorized',
        'image'   => $imagePath,
        //'user_id' => Auth::id(),
        'user_id' =>Auth::id() ?? 1, 
    ]);

    return redirect()->route('admin.dashboard')->with('success', 'Post created successfully!');
}

public function show($id)
{
    //$post = Post::with('user')->findOrFail($id);
    // $posts = Post::all();
    $post = Post::findOrFail($id);
    
    return view('posts.show', compact('post'));
}


// Show edit form
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        return view('posts.edit',  compact('post', 'categories'));
    }

    // Update post
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
       
        $request->validate([
            'title' => 'required|unique:posts,title,' . $post->id,
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
             ], [
        // Custom messages
        'title.required' => 'Please enter a title for your post.',
        'title.unique' => 'You have already used this title. Try another name.',
        'title.max' => 'The title cannot exceed 255 characters.',
        'content.required' => 'Please enter some content for your note.',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            $path = $request->file('image')->store('posts', 'public');
            $post->image = $path;
        }
        $category = Category::find($request->category_id);

        $post->title = $request->title;
        $post->content = $request->content;
        $post->category_id = $request->category_id;
        $post->categories = $category ? $category->name : 'Uncategorized';
        $post->save();

        return redirect()->route('admin.dashboard')->with('success', 'Post updated successfully!');
    }


//delete post
public function delete($id)
{
    $post=Post::findOrFail($id);

    // Delete the image file if exists
    if ($post->image && file_exists(public_path('storage/' . $post->image))) {
        unlink(public_path('storage/' . $post->image));
    }
    $post->delete();
    return redirect()->route('admin.dashboard')->with('success', 'Post deleted successfully!');
}


//delete category
public function destroy($id)
{
    $category = Category::findOrFail($id);
    $category->delete();
    return redirect()->route('categories.show_categories')->with('success', 'Category deleted successfully.');
}



}
