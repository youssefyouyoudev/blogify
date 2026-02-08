@extends('layouts.app')

@section('title', 'Edit category — '.$category->name)

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h1 class="h4 mb-1">Edit: {{ $category->name }}</h1>
            <p class="text-muted mb-0">Slug binding keeps URLs tidy.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Validation issues:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @include('admin.categories._form')
            </form>
        </div>
    </div>
@endsection
