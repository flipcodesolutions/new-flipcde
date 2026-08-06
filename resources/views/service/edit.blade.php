@extends('layouts.dashboard')

@section('title', 'Update Service')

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
            <h2>Update Sevice</h2>
            <a href="{{ route('service.index') }}" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
        <form action="{{ route('service.update', $services->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control"
                            value="{{ $services->title }}">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" name="image" id="image">
                        @if ($services->image)
                            <img src="{{ asset($services->image) }}"
                                style="width: 100px; height: 100px; border-radius: 5px;" alt="services Image">
                        @else
                            <img src="{{ asset('service/default.png') }}"
                                style="width: 100px; height: 100px; border-radius: 5px;" alt="services Image">
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-col">
                <div class="form-group">
                    <div class="form-col" style="flex: 1; min-width: 1000px; max-width: 1280px;">
                        <label for="detail">Details</label>
                        <textarea id="detail" name="detail" class="form-control rich-editor" rows="10">{!! old('detail', $services->detail) !!}</textarea>
                        @error('detail')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
@endsection
