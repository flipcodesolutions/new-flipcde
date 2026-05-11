@extends('layouts.dashboard')

@section('title', 'View Service')

@section('content')
    <div class="content-card">
        <div class="view-header">
            <h2>Service Details</h2>
            <a href="{{ route('service.index') }}" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="blog-profile">
            <div class="profile-header">
                <div class="profile-avatar">
                    @if ($services->image)
                        <img src="{{ asset($services->image) }}" alt="Blog Image"
                            style="width:80px; height:80px; border-radius: 4px;">
                    @else
                        <i class="fas fa-blog" style="font-size: 80px; color: var(--secondary-color);"></i>
                    @endif
                </div>
                <div class="profile-info">
                    <h3>{{ $services->title }}</h3>
                    <p><span class="badge badge-info">Slug: {{ $services->slug }}</span></p>
                    <p>Created: {{ $services->created_at->format('F d, Y') }}</p>
                </div>
            </div>

            <div class="profile-details">
                <div class="detail-row">
                    <div class="detail-label">Detail:</div>
                    <div class="detail-value">{!! $services->detail !!}</div>
                </div>
            </div>
            <div class="profile-actions d-flex gap-2">
                <!-- Edit Button -->
                <a href="{{ route('service.edit', $services->id) }}" class="btn btn-outline-primary btn-sm text-center"
                    style="display:inline-flex; align-items:center; justify-content:center;">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>

                <!-- Delete Button -->
                <form action="{{ route('service.delete', $services->id) }}" method="POST"
                    style="display:inline-flex; margin:0;" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.delete-form');

        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // stop default form submit
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // submit form if confirmed
                    }
                });
            });
        });
    });
</script>
