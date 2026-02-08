<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $seo = $seo ?? [];
        $pageTitle = $seo['title'] ?? trim($__env->yieldContent('title', config('app.name', 'Blogify')));
        $description = $seo['description'] ?? config('app.description');
        $canonical = $seo['canonical'] ?? url()->current();
        $image = $seo['image'] ?? (config('app.meta_image') ?: asset('images/icon.png'));
        $type = $seo['type'] ?? 'website';
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="application-name" content="{{ config('app.name', 'Blogify') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:site_name" content="{{ config('app.name', 'Blogify') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    @stack('meta')
    <link rel="icon" href="{{ asset('images/icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" referrerpolicy="no-referrer">
    <style>
        :root {
            --navy: #122341;
            --indigo: #2b2f6c;
            --muted: #6c757d;
            --bg: #f5f7fb;
            --card: #ffffff;
            --shadow: 0 20px 60px rgba(18, 35, 65, 0.16);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: #111827;
        }

        a { text-decoration: none; }

        .navbar-blog {
            background: #ffffff;
            box-shadow: 0 1px 0 rgba(0,0,0,0.05);
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3244b2, #5c4dfa);
        }

        .brand-logo {
            display: inline-block;
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .hero-banner {
            background: linear-gradient(135deg, #dde6ff, #afc8ff);
            border-radius: 18px;
            min-height: 220px;
            box-shadow: var(--shadow);
        }

        .article-card {
            background: var(--card);
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: var(--shadow);
        }

        .sidebar-card {
            background: var(--card);
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: var(--shadow);
        }

        .meta-text { color: var(--muted); font-size: 0.95rem; }
        .tag { color: var(--indigo); font-weight: 600; }
        .btn-primary { background: #2b2f6c; border-color: #2b2f6c; }
        .btn-primary:hover { background: #202650; border-color: #202650; }

        .site-footer {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--muted);
        }
        .footer-icons { display: flex; justify-content: center; gap: 0.75rem; margin-bottom: 0.75rem; }
        .footer-icons a { color: var(--indigo); width: 38px; height: 38px; border: 1px solid #e5e7eb; border-radius: 50%; display: grid; place-items: center; }
    </style>
</head>
<body>
    @php
        $user = auth()->user();
        $isAdmin = ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) || session('admin_token_valid');
    @endphp

    <nav class="navbar navbar-expand-lg navbar-light navbar-blog py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <img src="{{ asset('images/icon.png') }}" alt="Blogify logo" class="brand-logo">
                <span>Blogify</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home', ['category' => request('category')]) }}">Browse</a></li>
                    @if($isAdmin)
                        <li class="nav-item"><a class="nav-link fw-semibold text-primary" href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @endif
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary ms-lg-2" href="{{ route('register') }}">Sign up</a></li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ auth()->user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                @if($isAdmin)
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button class="dropdown-item" type="submit">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 my-lg-5">
        @if (session('status'))
            <div class="alert alert-success mb-4" role="alert">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-icons">
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
            <a href="#"><i class="fa-brands fa-pinterest-p"></i></a>
        </div>
        <div style="font-family: 'Playfair Display', serif; letter-spacing: 0.05em;">Copyright {{ date('Y') }} Blogify Theme</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
