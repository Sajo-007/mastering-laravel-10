@extends('layouts.app')

@section('content')
<div class="row d-flex align-items-center justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 text-center">
                <h5 class="mb-0 fw-bold text-secondary">Create Post</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('posts.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label text-center">Post Title</label>
                        <input type="text" class="form-control text-center @error('title') is-invalid @enderror"
                            id="title" name="title" value="{{ old('title') }}" maxlength="100">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label text-center">Post Content</label>
                        <textarea type="text" class="form-control text-center @error('content') is-invalid @enderror"
                            id="content" name="content">
                            {{ old('content') }}
                        </textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('posts.index') }}" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection