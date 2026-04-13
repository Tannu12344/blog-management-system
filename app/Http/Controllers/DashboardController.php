<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
        'postCount' => Post::count(),
        'categoryCount' => Category::count(),
        'publishedCount' => Post::where('status', 'published')->count(),
        'draftCount' => Post::where('status', 'draft')->count(),
    ]);
    }
}