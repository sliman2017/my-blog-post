@extends('layout')
@section('title', 'User Settings Page')
@section('headtitle', 'User Settings')
@section('description', 'Manage all your users here.')
@section('content')
<div class="container mt-5">

    <div class="card shadow-sm rounded-3 p-4">
        <form>
            @csrf

            <!-- Profile Picture -->
            <div class="text-center mb-4">
                <img 
                     alt="Profile Picture" 
                     class="rounded-circle" width="120" height="120">
                <div class="mt-2">
                    <input type="file" name="profile_photo" class="form-control mt-2" style="max-width: 300px; margin: 0 auto;">
                </div>
            </div>

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ old('name') }}" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email</label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="{{ old('email') }}" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label fw-bold">New Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Leave empty to keep current">
            </div>

            <!-- Bio -->
            <div class="mb-3">
                <label for="bio" class="form-label fw-bold">Bio</label>
                <textarea name="bio" id="bio" class="form-control" rows="3" 
                          placeholder="Write something about yourself...">{{ old('bio') }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
