@extends('layouts.app')

@section('content')

<style>

/* Container */
.container {
    max-width: 700px;
    margin: auto;
    padding: 60px 20px;
}

/* Card */
.form-card {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

body.dark .form-card {
    background: #1f2933;
    color: white;
}

/* Inputs */
.input {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: 1px solid #ccc;
}

body.dark .input {
    background: #374151;
    color: white;
    border: none;
}

/* Button */
.submit-btn {
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    font-weight: bold;
    color: white;
    background: linear-gradient(135deg, #f97316, #dc2626);
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    transform: scale(1.05);
}

/* Back */
.back-link {
    text-decoration: none;
    color: #555;
}

body.dark .back-link {
    color: #ccc;
}

/* Row */
.form-group {
    margin-bottom: 15px;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
}

</style>

<div class="container">

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
        @csrf

        <!-- Title -->
        <div class="form-group">
            <input type="text" name="title" class="input"
                placeholder="Enter post title...">
        </div>

        <!-- Content -->
        <div class="form-group">
            <textarea name="content" rows="6" class="input"
                placeholder="Write your content..."></textarea>
        </div>

        <!-- Category -->
        <div class="form-group">
            <select name="category_id" class="input">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Status -->
        <div class="form-group">
            <select name="status" class="input">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>

        <!-- Image -->
        <div class="form-group">
            <input type="file" name="image" class="input">
        </div>

        <!-- Actions -->
        <div class="form-actions">

            <a href="{{ route('posts.index') }}" class="back-link">
                ← Back
            </a>

            <button class="submit-btn">
                🚀 Publish Post
            </button>

        </div>

    </form>

</div>

@endsection