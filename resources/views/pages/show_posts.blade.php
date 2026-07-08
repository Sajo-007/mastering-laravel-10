@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-secondary">Post Details</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th class="bg-light">Title</th>
                        <td>{{ $post->title }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Content</th>
                        <td>{{ $post->content }}</td>
                    </tr>
                </table>
                <div class="d-flex justify-content-end mt-3">
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection