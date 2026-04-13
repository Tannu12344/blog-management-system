<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // 👉 Show create form
    // 👉 Public blog list
public function publicIndex(Request $request)
{
    $query = Post::where('status', 'published');

    // 👉 Search
    if ($request->search) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // 👉 Filter by category
    if ($request->category) {
        $query->where('category_id', $request->category);
    }

    $posts = $query->latest()->get();
    $categories = \App\Models\Category::all();

    return view('blog.index', compact('posts', 'categories'));
}
// 👉 Single post page
public function show($slug)
{
    $post = Post::where('slug', $slug)->firstOrFail();
    return view('blog.show', compact('post'));
}
    public function create()
   {
    $categories = Category::all(); // get all categories
    return view('posts.create', compact('categories'));
   }

    // 👉 Store data in database (WITH IMAGE UPLOAD)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // 👉 Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        } else {
            $imagePath = null;
        }

        Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category_id' => $request->category_id,
            'content' => $request->content,
            'status' => $request->status,
            'user_id' => Auth::id(),
            'image' => $imagePath
        ]);

        return redirect('/posts');
    }

    // 👉 Show all posts
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    // 👉 Show edit form
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    // 👉 Update post (you can later add image update also)
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $post->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect('/posts');
    }

    // 👉 Delete post
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect('/posts');
    }
}