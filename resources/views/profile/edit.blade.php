@extends('layouts.public')

@section('title', 'Your Profile')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="sidebar-card p-4 h-100">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <div class="meta-text">{{ $user->email }}</div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="meta-text">Website</div>
                    <div class="fw-semibold">{{ $user->website ?: 'Add your site' }}</div>
                </div>
                <div>
                    <div class="meta-text">Bio</div>
                    <p class="mb-0">{{ $user->bio ?: 'Tell readers about yourself.' }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="article-card p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
                    <div>
                        <p class="meta-text mb-1">Profile</p>
                        <h3 class="fw-bold mb-0">Update your details</h3>
                    </div>
                    <a class="btn btn-secondary" href="{{ route('home') }}">Back to feed</a>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-2">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="name">Name</label>
                        <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="website">Website</label>
                        <input id="website" name="website" type="url" class="form-control @error('website') is-invalid @enderror" value="{{ old('website', $user->website) }}" placeholder="https://example.com">
                        @error('website')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="bio">Bio</label>
                        <textarea id="bio" name="bio" rows="4" class="form-control @error('bio') is-invalid @enderror" placeholder="Share your expertise and interests.">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-primary" type="submit">Save profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
