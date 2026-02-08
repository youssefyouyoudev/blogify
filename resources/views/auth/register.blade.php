@extends('layouts.public')

@section('title', 'Register — Blogify')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="article-card p-4 p-lg-5">
                <h2 class="fw-bold mb-1">Create your account</h2>
                <p class="meta-text mb-4">Join the community and start reading.</p>

                <form method="POST" action="{{ route('register') }}" class="mb-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="name">Name</label>
                        <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="email">Email</label>
                        <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required>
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
                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="password_confirmation">Confirm Password</label>
                        <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Sign up</button>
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
                    Already have an account?
                    <a class="fw-semibold" href="{{ route('login') }}">Login</a>
                </div>
            </div>
        </div>
    </div>
@endsection
