@extends('layouts.public')

@section('title', 'Login — Blogify')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="article-card p-4 p-lg-5">
                <h2 class="fw-bold mb-1">Welcome back</h2>
                <p class="meta-text mb-4">Sign in to continue.</p>

                <form method="POST" action="{{ route('login') }}" class="mb-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email</label>
                        <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password">Password</label>
                        <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <div class="text-center meta-text mb-3">or continue with</div>
                <div class="d-grid gap-2 mb-3">
                    <a class="btn btn-outline-secondary" href="{{ route('social.redirect', 'google') }}">
                        <i class="fa-brands fa-google me-2"></i> Continue with Google
                    </a>
                    <a class="btn btn-outline-secondary" href="{{ route('social.redirect', 'facebook') }}">
                        <i class="fa-brands fa-facebook-f me-2"></i> Continue with Facebook
                    </a>
                </div>

                <div class="text-center meta-text">
                    Don't have an account?
                    <a class="fw-semibold" href="{{ route('register') }}">Sign up</a>
                </div>
            </div>
        </div>
    </div>
@endsection
