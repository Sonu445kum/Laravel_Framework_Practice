@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Body</label>
            <textarea name="body" class="form-control" rows="5">{{ old('body') }}</textarea>
            @error('body') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <button class="btn btn-primary">Create Post</button>
    </form>
</div>
@endsection
