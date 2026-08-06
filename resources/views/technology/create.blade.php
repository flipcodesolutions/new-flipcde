@extends('layouts.dashboard')

@section('title', 'Add New Technology')

@section('content')
    <div class="content-card">
        <div class="view-header">
            <h2>Add New Technology</h2>
        </div>

        <form action="{{ route('technology.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control"
                            placeholder="Enter technology title">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" name="image" id="image">
                    </div>
                </div>
            </div>
            <div class="form-col">
                <div class="form-group">
                    <label for="detail">Details</label>
                    <textarea id="detail" name="detail" class="form-control rich-editor" placeholder="Enter technology details">{{ old('detail') }}</textarea>
                    @error('detail')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
@endsection
