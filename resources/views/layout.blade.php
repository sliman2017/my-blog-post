<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; height: 100vh;">
        <h4 class="mb-4">My Blog</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link text-white">Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('posts.index') }}" class="nav-link text-white">Posts</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link text-white">Users</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('settings') }}" class="nav-link text-white">Settings</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4 overflow-auto" style="position: fixed; top: 0; bottom: 0; left: 250px; right: 0;">
        <h1>@yield('headtitle')</h1>
        <p>@yield('description')</p>
        <hr>
        @yield('content')
    </div>

</body>
</html>
