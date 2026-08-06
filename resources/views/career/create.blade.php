@extends('layouts.dashboard')

@section('title', 'Add New Career')

@section('content')
    <div class="content-card">
        <div class="view-header">
            <h2>Add New Career</h2>
        </div>

        <form action="{{ route('career.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control"
                            placeholder="Enter career title">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-col">
                    <label for="detail">Details</label>
                    <textarea id="detail" name="detail" class="form-control rich-editor" placeholder="Enter career details">{{ old('detail') }}</textarea>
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
