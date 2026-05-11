@extends('layouts.dashboard')

@section('title', 'Add New Project')

@section('content')
    <div class="content-card">
        <div class="view-header">
            <h2>Add New Project</h2>
        </div>
        <form action="{{ route('projects.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('project.partials.fields', ['project' => null])
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
@endsection
