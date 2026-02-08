@csrf
@if ($post->exists)
    @method('PUT')
@endif

<div class="mb-3">
    <label class="form-label" for="title">Title</label>
    <input class="form-control" id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required>
    <div class="form-text">Catchy, specific titles perform best.</div>
</div>

<div class="mb-3">
    <label class="form-label" for="slug">Slug</label>
    <input class="form-control" id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" required>
    <div class="form-text">Used in URLs. Keep it short and readable.</div>
</div>

<div class="mb-3">
    <label class="form-label" for="image_url">Image URL</label>
    <input class="form-control" id="image_url" name="image_url" type="url" value="{{ old('image_url', $post->image_url) }}" placeholder="https://images.example.com/cover.jpg">
</div>

<div class="mb-3">
    <label class="form-label" for="category_id">Category</label>
    <select class="form-select" id="category_id" name="category_id" required>
        <option value="">Select a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label" for="excerpt">Excerpt</label>
    <textarea class="form-control" id="excerpt" name="excerpt" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
    <div class="form-text">Short summary shown on listings and social previews.</div>
</div>

<div class="mb-3">
    <label class="form-label" for="body">Body</label>
    <textarea class="form-control" id="body" name="body" rows="8" required>{{ old('body', $post->body) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label" for="published_at">Publish at</label>
    <input class="form-control" id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}">
</div>

<div class="d-flex gap-2">
    <button class="btn btn-primary" type="submit">Save post</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.posts.index') }}">Cancel</a>
</div>
