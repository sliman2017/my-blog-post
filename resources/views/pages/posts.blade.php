@extends('layout')
@section('title', 'Posts Page')
@section('headtitle', 'Posts')
@section('description', 'Manage your blog posts here.')
@section('content')

<div class="container mt-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Create New Blog Post</h4>
                </div>

                <div class="card-body">
                    <form action="{{ isset($editMode) ? route('posts.update', $post->id) : route('posts.store') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- user id for testing /here it must be gotten auto from user session. -->
                        <div class="mb-3">
                            <label for="user_id" class="form-label">User ID</label>
                            <input
                                type="number"
                                name="user_id"
                                id="user_id"
                                class="form-control @error('user_id') is-invalid @enderror"
                                placeholder="Enter your user_id"
                                value="{{ isset($editMode) ? $post->user_id : old('user_id') }}"
                                required
                            >
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Post Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Post Title</label>
                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="Enter your post title"
                                value="{{ isset($editMode) ? $post->title : old('title') }}"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Post Content -->
                        <div class="mb-3">
                            <label for="content" class="form-label">Post Content</label>
                            <textarea
                                name="content"
                                id="content"
                                rows="6"
                                class="form-control @error('content') is-invalid @enderror"
                                placeholder="Write your blog content here..."
                                required
                            >{{ isset($editMode) ? $post->content : old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(isset($editMode))
                            <!-- Update Button -->
                        <div class="text-end">
                            <p style="color: rgb(0, 45, 128);">{{ session('success') }}</p>
                            <button type="submit" style="color: blue" class="btn btn-outline-primary px-4">
                                Update Post
                            </button>
                        </div>
                        @else
                            <!-- Publish Button -->
                        <div class="text-end">
                            <p style="color: green;">{{ session('success') }}</p>
                            <button type="submit" class="btn btn-success px-4">
                                Publish Post
                            </button>
                        </div>
                        @endif
                    </form>
                </div>
        </div>
</div>

<br>
<br>
    <ul>
        @foreach($posts as $post)
            <div class="card">
                <div class="card-header">
                   <h5 class="card-title">{{ $post->title}}</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $post->content }}</p>
                    <div class="text-end">
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                    <button type="submit" class="btn btn-danger">remove</button>
                    </form>
                    </div>
                </div>
            </div>
            <br>
        @endforeach
@endsection
