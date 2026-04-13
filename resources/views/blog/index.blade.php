@extends('layouts.app')

@section('content')

<style>

/* Container */
.container {
    max-width: 1000px;
    margin: auto;
    padding: 60px 20px;
}

/* Title */
.page-title {
    text-align: center;
    font-size: 32px;
    margin-bottom: 30px;
}

/* Search Bar */
.search-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}

.search-bar input,
.search-bar select {
    padding: 12px;
    border-radius: 10px;
    border: none;
    width: 100%;
}

.search-btn {
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    color: white;
    background: linear-gradient(135deg, #f97316, #dc2626);
    cursor: pointer;
    transition: 0.3s;
}

.search-btn:hover {
    transform: scale(1.05);
}

/* Card */
.blog-card {
    display: flex;
    background: rgba(255,255,255,0.95);
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    transition: 0.3s;
}

body.dark .blog-card {
    background: #1f2933;
    color: white;
}

.blog-card:hover {
    transform: translateY(-5px);
}

/* Image */
.blog-img {
    width: 30%;
}

.blog-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Content */
.blog-content {
    padding: 20px;
    width: 100%;
}

/* Title */
.blog-title {
    font-size: 20px;
    font-weight: bold;
}

.blog-title a {
    text-decoration: none;
    color: inherit;
}

/* Category */
.blog-category {
    font-size: 13px;
    color: gray;
}

/* Text */
.blog-text {
    margin-top: 10px;
    color: #555;
}

body.dark .blog-text {
    color: #ccc;
}

/* Read more */
.read-more {
    margin-top: 15px;
    display: inline-block;
    color: #f97316;
    font-weight: bold;
    text-decoration: none;
}

.read-more:hover {
    text-decoration: underline;
}

</style>

<div class="container">

    <h2 class="page-title">🔥 Explore Blogs</h2>

    <!-- Search -->
    <form method="GET" action="/blog" class="search-bar">

        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Search posts...">

        <select name="category">
            <option value="">All</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button class="search-btn">Search</button>

    </form>

    <!-- Posts -->
    @foreach($posts as $post)
    <div class="blog-card">

        <!-- Image -->
        @if($post->image)
        <div class="blog-img">
            <img src="{{ asset('storage/' . $post->image) }}">
        </div>
        @endif

        <!-- Content -->
        <div class="blog-content">

            <div class="blog-title">
                <a href="/blog/{{ $post->slug }}">
                    {{ $post->title }}
                </a>
            </div>

            <div class="blog-category">
                {{ $post->category->name ?? 'No Category' }}
            </div>

            <div class="blog-text">
                {{ Str::limit($post->content, 120) }}
            </div>

            <a href="/blog/{{ $post->slug }}" class="read-more">
                Read more →
            </a>

        </div>

    </div>
    @endforeach

</div>

@endsection