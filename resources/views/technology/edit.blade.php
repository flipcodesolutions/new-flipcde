@extends('layouts.dashboard')

@section('title', 'Update Technology')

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
            <h2>Update Technology</h2>
            <a href="{{ route('technology.index') }}" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
        <form action="{{ route('technology.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $technology->id }}">
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control"
                            value="{{ $technology->title }}">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" name="image" id="image">
                        @if ($technology->image)
                            <img src="{{ asset($technology->image) }}"
                                style="padding-top: 10px; width: 100px; height: 100px;" alt="technology Image">
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-col">
                <div class="form-group">
                    <label for="detail">Details</label>
                    <textarea id="detail" name="detail" class="form-control rich-editor">{!! old('detail', $technology->detail) !!}</textarea>
                    @error('detail')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
@endsection
