@extends('layouts.app')

@section('content')

<style>

/* Container */
.container {
    max-width: 800px;
    margin: auto;
    padding: 60px 20px;
}

/* Back */
.back-link {
    text-decoration: none;
    color: #f97316;
    font-size: 14px;
}

.back-link:hover {
    text-decoration: underline;
}

/* Card */
.blog-card {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

body.dark .blog-card {
    background: #1f2933;
    color: white;
}

/* Title */
.blog-title {
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 10px;
}

/* Meta */
.blog-meta {
    display: flex;
    gap: 10px;
    font-size: 13px;
    margin-bottom: 20px;
    color: gray;
}

/* Category */
.category {
    background: #ffe4d6;
    padding: 4px 10px;
    border-radius: 20px;
}

body.dark .category {
    background: #374151;
}

/* Image */
.blog-img img {
    width: 100%;
    border-radius: 12px;
    margin-bottom: 20px;
}

/* Content */
.blog-content {
    line-height: 1.8;
    color: #444;
    white-space: pre-line;
}

body.dark .blog-content {
    color: #ddd;
}

/* Footer */
.footer {
    margin-top: 30px;
    border-top: 1px solid #ddd;
    padding-top: 15px;
    display: flex;
    justify-content: space-between;
}

body.dark .footer {
    border-color: #444;
}

/* Button */
.share-btn {
    padding: 8px 16px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    background: linear-gradient(135deg, #f97316, #dc2626);
    transition: 0.3s;
}

.share-btn:hover {
    transform: scale(1.05);
}

</style>

<div class="container">

    <!-- Back -->
    <a href="{{ route('blog.index') }}" class="back-link">
        ← Back to Blog
    </a>

    <!-- Card -->
    <div class="blog-card">

        <!-- Title -->
        <div class="blog-title">
            {{ $post->title }}
        </div>

        <!-- Meta -->
        <div class="blog-meta">
            <span class="category">
                {{ $post->category->name ?? 'No Category' }}
            </span>

            <span>
                {{ $post->created_at->format('d M Y') }}
            </span>
        </div>

        <!-- Image -->
        @if($post->image)
        <div class="blog-img">
            <img src="{{ asset('storage/' . $post->image) }}">
        </div>
        @endif

        <!-- Content -->
        <div class="blog-content">
            {{ $post->content }}
        </div>

        <!-- Footer -->
        <div class="footer">

            <a href="{{ route('blog.index') }}" class="back-link">
                ← More Articles
            </a>

            <a href="#" class="share-btn">
                🚀 Share
            </a>

        </div>

    </div>

</div>

@endsection