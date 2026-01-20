@extends('layout')
@section('title', 'User Settings Page')
@section('headtitle', 'User Settings')
@section('description', 'Manage all your users here.')
@section('content')
<div class="container mt-5">

    <div class="card shadow-sm rounded-3 p-4">
        <form action="{{route('user.store')}}" method="POST">

            @csrf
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

            <!-- Buttons -->
            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
<br>
<br>
    <ul>
        @if(isset($users) && $users->count())
        @foreach($users as $user)
            <div class="card">
                <div class="card-header">
                   <h5 class="card-title">{{ $user->name}}</h5>
                </div>
                <div class="card-body">
                    {{-- // TODO: i am creating form to show list of users in user page blade, now i am changing the code like posts. --}}
                    <p class="card-text">{{ $user->email }}</p>
                    <div class="text-end">
                        {{-- // TODO: i have to change the posts.edit to users.edit and also the destroy route --}}
                     {{-- <a href="{{ route('posts.edit', $user->id) }}" class="btn btn-primary">Edit</a> --}}
                    {{-- <form action="{{ route('posts.destroy', $user->id) }}" method="POST" style="display:inline;"> --}}
                        @csrf
                        @method('DELETE')
                    <button type="submit" class="btn btn-danger">remove</button>
                    </form>
                    </div>
                </div>
            </div>
            <br>
        @endforeach
        @else
    <p>No users found.</p>
@endif
@endsection
