<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use App\Models\Category;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('welcome');
});


// 🔥 DASHBOARD (WITH STATS)
Route::get('/dashboard', function () {
    return view('dashboard', [
        'postCount' => Post::count(),
        'categoryCount' => Category::count(),
        'publishedCount' => Post::where('status', 'published')->count(),
        'draftCount' => Post::where('status', 'draft')->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');


// 👤 PROFILE ROUTES
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 📝 POST ROUTES (ADMIN)
Route::middleware(['auth'])->group(function () {

    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');

    Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');

    Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');

    Route::post('/posts/{id}/update', [PostController::class, 'update'])->name('posts.update');

    Route::get('/posts/{id}/delete', [PostController::class, 'destroy'])->name('posts.delete');
});


// 🌐 PUBLIC BLOG ROUTES
Route::get('/blog', [PostController::class, 'publicIndex'])->name('blog.index');

Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');


// 🔐 AUTH ROUTES
require __DIR__.'/auth.php';