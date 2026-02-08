<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Blogify'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" referrerpolicy="no-referrer">
    <style>
        body { font-family: 'Inter', 'Segoe UI', sans-serif; background: #f8f9fa; }
        .card { border-radius: 14px; box-shadow: 0 12px 30px rgba(17, 24, 39, 0.08); }
        .muted { color: #6c757d; }
        .table-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; }
        .brand-mark {
            display: inline-block;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: radial-gradient(circle at 30% 30%, #7c6cf4, #4b46e5 45%, #1f1c3a 100%);
            box-shadow: 0 8px 18px rgba(79, 70, 229, 0.25);
        }

        .brand-logo {
            display: inline-block;
            width: 32px;
            height: 32px;
            object-fit: contain;
        }
    </style>
</head>
<body>
    @php
        $user = auth()->user();
        $isAdmin = ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) || session('admin_token_valid');
    @endphp

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Blogify logo" class="brand-logo">
                <span>Blogify</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    @if($isAdmin)
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.posts.index') }}">Posts</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories.index') }}">Categories</a></li>
                    @endif
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ $isAdmin ? route('admin.logout') : route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.login') }}">Admin Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary ms-lg-1" href="{{ route('register') }}">Sign up</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @if (session('status'))
            <div class="alert alert-success" role="alert">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted py-4">
        <img src="{{ asset('images/logo.png') }}" alt="Blogify logo" class="brand-logo align-middle">
        <span class="ms-2 align-middle">Blogify · {{ date('Y') }}</span>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
