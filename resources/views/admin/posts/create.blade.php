@extends('layouts.app')

@section('title', 'Create post')

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h1 class="h4 mb-1">New post</h1>
            <p class="text-muted mb-0">Slug URLs and relationships are handled automatically once you save.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>We hit some validation issues:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.posts.store') }}">
                @include('admin.posts._form')
            </form>
        </div>
    </div>
@endsection
