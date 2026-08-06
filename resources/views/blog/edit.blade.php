@extends('layouts.dashboard')

@section('title', 'Update Blog')

@section('content')
    @if (session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
    <div class="content-card">
        <div class="view-header">
            <h2>Update Blog</h2>
            <a href="{{ route('blog.index') }}" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
        <form action="{{ route('blog.update', $blogs->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control"
                            value="{{ $blogs->title }}">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" name="image" id="image">
                        @if ($blogs->image)
                            <img src="{{ asset($blogs->image) }}" alt="Blog Image" width="100">
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-col">
                <div class="form-group">
                    <label for="detail">Details</label>
                    <textarea id="detail" name="detail" class="form-control rich-editor" rows="10">{!! old('detail', $blogs->detail) !!}</textarea>
                </div>
                @error('detail')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
@endsection
