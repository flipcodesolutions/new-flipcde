@extends('layouts.dashboard')

@section('title', 'Projects')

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

    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-card-icon bg-primary">
                <i class="fas fa-blog"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number">42</div>
                <div class="stat-card-title">Total Blog</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon bg-success">
                <i class="fas fa-project-diagram"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number">24</div>
                <div class="stat-card-title">Total Project</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon bg-info">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number">156</div>
                <div class="stat-card-title">Total Contact View</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon bg-warning">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number">38</div>
                <div class="stat-card-title">Total Apply</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon bg-secondary">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number">215</div>
                <div class="stat-card-title">Total Newsletter</div>
            </div>
        </div>
    </div>
    <div class="content-card">
        <div class="mb-3" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="mb-0">All Projects</h2>
            <a class="btn btn-success" href="{{ route('projects.create') }}"
                style="padding: 4px 10px; font-size: 0.875rem; border-radius: 4px;">Add</a>

        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Platform</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>{{ $project->id }}</td>
                            <td>{{ $project->title }}</td>
                            <td>{{ $project->platform ? $project->platformLabel() : '—' }}</td>
                            <td>{{ $project->status === 'inactive' ? 'Inactive' : 'Active' }}</td>
                            <td>
                                <div style="display: flex; gap: 10px; align-items: center;">
                                    <a href="{{ route('projects.edit', $project->id) }}"><i class="fas fa-edit"></i></a>
                                    <a href="{{ route('projects.show', $project->id) }}"><i class="fas fa-eye"></i></a>
                                    <form action="{{ route('projects.delete', $project->id) }}" method="POST"
                                        style="display:inline;" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background:none; border:none; padding:0; cursor:pointer;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
