@extends('layouts.app')

@section('content')

<style>
/* Container */
.container {
    max-width: 1000px;
    margin: auto;
    padding: 60px 20px;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

/* Button */
.add-btn {
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    font-weight: bold;
    background: linear-gradient(135deg, #f97316, #dc2626);
    transition: 0.3s;
}

.add-btn:hover {
    transform: scale(1.05);
}

/* Cards */
.post-card {
    display: flex;
    background: rgba(255,255,255,0.95);
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    transition: 0.3s;
}

body.dark .post-card {
    background: #1f2933;
}

.post-card:hover {
    transform: translateY(-5px);
}

/* Image */
.post-img {
    width: 30%;
}

.post-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Content */
.post-content {
    padding: 20px;
    width: 100%;
}

/* Title */
.post-title {
    font-size: 20px;
    font-weight: bold;
}

/* Category */
.post-category {
    font-size: 13px;
    color: gray;
}

/* Description */
.post-text {
    margin-top: 10px;
    color: #555;
}

body.dark .post-text {
    color: #ccc;
}

/* Bottom */
.post-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
}

/* Status */
.status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.published {
    background: #d1fae5;
    color: #065f46;
}

.draft {
    background: #fef3c7;
    color: #92400e;
}

/* Buttons */
.actions a {
    padding: 6px 10px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 12px;
    margin-left: 8px;
}

.edit-btn {
    background: #dbeafe;
    color: #1e40af;
}

.delete-btn {
    background: #fee2e2;
    color: #991b1b;
}
</style>

<div class="container">

    <!-- Header -->
    <div class="header">
        <h2>📝 All Posts</h2>

        <a href="{{ route('posts.create') }}" class="add-btn">
            + Add New Post
        </a>
    </div>

    <!-- Posts -->
    @foreach($posts as $post)
    <div class="post-card">

        <!-- Image -->
        @if($post->image)
        <div class="post-img">
            <img src="{{ asset('storage/' . $post->image) }}">
        </div>
        @endif

        <!-- Content -->
        <div class="post-content">

            <div>
                <div class="post-title">{{ $post->title }}</div>

                <div class="post-category">
                    {{ $post->category->name ?? 'No Category' }}
                </div>

                <div class="post-text">
                    {{ Str::limit($post->content, 120) }}
                </div>
            </div>

            <div class="post-bottom">

                <!-- Status -->
                <span class="status {{ $post->status == 'published' ? 'published' : 'draft' }}">
                    {{ ucfirst($post->status) }}
                </span>

                <!-- Actions -->
                <div class="actions">
                    <a href="{{ route('posts.edit', $post->id) }}" class="edit-btn">Edit</a>

                    <a href="{{ route('posts.delete', $post->id) }}"
                       onclick="return confirm('Are you sure?')"
                       class="delete-btn">
                        Delete
                    </a>
                </div>

            </div>

        </div>

    </div>
    @endforeach

</div>

@endsection