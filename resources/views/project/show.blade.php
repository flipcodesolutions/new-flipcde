@extends('layouts.dashboard')

@section('title', 'View Project')

@section('content')
    <div class="content-card">
        <div class="view-header">
            <h2>Project Details</h2>
            <a href="{{ route('projects.index') }}" class="btn">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="blog-profile">
            <div class="profile-header">
                <div class="profile-avatar">
                    @if ($projects->image)
                        <img src="{{ asset($projects->image) }}" alt="Project Image"
                            style="width:80px; height:80px; border-radius: 4px; object-fit: cover;">
                    @else
                        <i class="fas fa-blog" style="font-size: 80px; color: var(--secondary-color);"></i>
                    @endif
                </div>
                <div class="profile-info">
                    <h3>{{ $projects->title }}</h3>
                    <p>
                        <span class="badge badge-info">Status:
                            {{ $projects->status === 'inactive' ? 'Inactive' : 'Active' }}</span>
                    </p>
                    <p>Created: {{ $projects->created_at?->format('F d, Y') ?? '—' }}</p>
                </div>
            </div>

            <div class="profile-details">
                @if ($projects->detail)
                    <div class="detail-row">
                        <div class="detail-label">Detail:</div>
                        <div class="detail-value">{!! $projects->detail !!}</div>
                    </div>
                @endif
                @if ($projects->detail_mobile)
                    <div class="detail-row">
                        <div class="detail-label">Detail (mobile):</div>
                        <div class="detail-value">{!! $projects->detail_mobile !!}</div>
                    </div>
                @endif
                @if ($projects->detail_seo)
                    <div class="detail-row">
                        <div class="detail-label">Detail (SEO):</div>
                        <div class="detail-value">{!! $projects->detail_seo !!}</div>
                    </div>
                @endif
                @if ($projects->detail_social_media)
                    <div class="detail-row">
                        <div class="detail-label">Detail (social):</div>
                        <div class="detail-value">{!! $projects->detail_social_media !!}</div>
                    </div>
                @endif
                @if ($projects->platform)
                    <div class="detail-row">
                        <div class="detail-label">Platform:</div>
                        <div class="detail-value">{{ $projects->platformLabel() }}</div>
                    </div>
                @endif
            </div>
            <div class="profile-actions d-flex gap-2">
                <a href="{{ route('projects.edit', $projects->id) }}" class="btn btn-outline-primary btn-sm text-center"
                    style="display:inline-flex; align-items:center; justify-content:center;">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('projects.delete', $projects->id) }}" method="POST"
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
                e.preventDefault();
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
                        form.submit();
                    }
                });
            });
        });
    });
</script>
