@extends('layouts.admin')

@section('title', 'Edit News')

@section('content')
<form action="{{ route('admin.news.update', $news) }}" method="POST">
    @csrf
    @method('PUT')
    <div style="display:flex; flex-direction:column; gap:1rem; max-width:720px;">
        <label>Title<input type="text" name="title" required class="input-premium" value="{{ old('title', $news->title) }}"></label>
        <label>Body<textarea name="body" rows="8" required class="input-premium">{{ old('body', $news->body) }}</textarea></label>
        <label>Image URL (optional)<input type="url" name="image" class="input-premium" value="{{ old('image', $news->image) }}"></label>
        <label>Publish at (optional)<input type="datetime-local" name="published_at" class="input-premium" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}"></label>
        <div style="display:flex; gap:1rem;">
            <button class="btn" style="background:var(--accent-gradient); color:white;">Save</button>
            <a href="{{ route('admin.news.index') }}" class="btn" style="background:transparent; border:1px solid var(--border); color:var(--text);">Cancel</a>
        </div>
    </div>
</form>
@endsection