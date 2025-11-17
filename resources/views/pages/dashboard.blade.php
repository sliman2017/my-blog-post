@extends('layout')
@section('title', 'Dashboard Page')
@section('headtitle', 'Dashboard')
@section('description', 'Welcome to your dashboard. Here you can see all data about your posts, users, and settings.')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Posts</h5>
                        <p class="card-text display-4">{{ $totalPosts }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection