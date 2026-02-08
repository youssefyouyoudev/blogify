@csrf
@if ($category->exists)
    @method('PUT')
@endif

<div class="mb-3">
    <label class="form-label" for="name">Name</label>
    <input class="form-control" id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required>
</div>

<div class="mb-3">
    <label class="form-label" for="slug">Slug</label>
    <input class="form-control" id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}" required>
</div>

<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
</div>

<div class="d-flex gap-2">
    <button class="btn btn-primary" type="submit">Save category</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Cancel</a>
</div>
