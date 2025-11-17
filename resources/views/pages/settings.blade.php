@extends('layout')
@section('title', 'Settings Page')
@section('headtitle', 'Settings')
@section('description', 'Manage your settings here.')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h4 class="mb-0">Blog Settings</h4>
                </div>

                <div class="card-body p-4">
                    <form>
                        @csrf
                        <!-- Blog Name -->
                        <div class="mb-3">
                            <label for="blog_name" class="form-label fw-semibold">Blog Name</label>
                            <input type="text" name="blog_name" id="blog_name" class="form-control"
                                   value="{{ old('blog_name', 'My Awesome Blog') }}" required>
                        </div>

                        <!-- Blog Description -->
                        <div class="mb-3">
                            <label for="blog_description" class="form-label fw-semibold">Blog Description</label>
                            <textarea name="blog_description" id="blog_description" class="form-control" rows="3">{{ old('blog_description', 'Write about your blog here...') }}</textarea>
                        </div>

                        <!-- Posts per page -->
                        <div class="mb-3">
                            <label for="posts_per_page" class="form-label fw-semibold">Posts per Page</label>
                            <input type="number" name="posts_per_page" id="posts_per_page" class="form-control" min="1" max="20"
                                   value="{{ old('posts_per_page', 5) }}">
                        </div>

                        <!-- Theme -->
                        <div class="mb-3">
                            <label for="theme" class="form-label fw-semibold">Theme</label>
                            <select name="theme" id="theme" class="form-select">
                                <option value="light" selected>Light</option>
                                <option value="dark">Dark</option>
                                <option value="blue">Blue</option>
                            </select>
                        </div>

                        <!-- Save Button -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save"></i> Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

