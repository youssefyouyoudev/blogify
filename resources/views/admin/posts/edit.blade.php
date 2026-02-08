@extends('layouts.app')

@section('title', 'Edit post — '.$post->title)

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h1 class="h4 mb-1">Edit: {{ $post->title }}</h1>
                <p class="text-muted mb-0">Route model binding uses the slug {{ $post->slug }}.</p>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('posts.show', $post) }}" target="_blank">Preview</a>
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
            <form method="POST" action="{{ route('admin.posts.update', $post) }}">
                @include('admin.posts._form')
            </form>
        </div>
    </div>
@endsection
