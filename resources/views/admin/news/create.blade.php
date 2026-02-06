@extends('layouts.admin')

@section('title', 'Create News')

@section('content')
<form action="{{ route('admin.news.store') }}" method="POST">
    @csrf
    <div style="display:flex; flex-direction:column; gap:1rem; max-width:720px;">
        <label>Title<input type="text" name="title" required class="input-premium" value="{{ old('title') }}"></label>
        <label>Body<textarea name="body" rows="8" required class="input-premium">{{ old('body') }}</textarea></label>
        <label>Image URL (optional)<input type="url" name="image" class="input-premium" value="{{ old('image') }}"></label>
        <label>Publish at (optional)<input type="datetime-local" name="published_at" class="input-premium" value="{{ old('published_at') }}"></label>
        <div style="display:flex; gap:1rem;">
            <button class="btn" style="background:var(--accent-gradient); color:white;">Publish</button>
            <a href="{{ route('admin.news.index') }}" class="btn" style="background:transparent; border:1px solid var(--border); color:var(--text);">Cancel</a>
        </div>
    </div>
</form>
@endsection