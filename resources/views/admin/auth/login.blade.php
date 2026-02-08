@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
    <div class="card shadow-sm" style="max-width:520px; margin:0 auto;">
        <div class="card-body">
            <h1 class="h4 mb-2">Admin login</h1>
            <p class="text-muted mb-3">Enter the admin password to access the newsroom dashboard.</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="d-flex flex-column gap-3">
                @csrf
                <div>
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" required placeholder="Admin password">
                </div>
                <button class="btn btn-primary" type="submit">Sign in</button>
            </form>
        </div>
    </div>
@endsection
