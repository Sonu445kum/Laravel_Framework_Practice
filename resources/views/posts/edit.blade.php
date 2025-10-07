@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}">
            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Body</label>
            <textarea name="body" class="form-control" rows="5">{{ old('body', $post->body) }}</textarea>
            @error('body') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button class="btn btn-success">Update Post</button>
    </form>
</div>
@endsection
