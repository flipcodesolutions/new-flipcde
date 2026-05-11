@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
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

    <!-- Users Table -->
    <div class="content-card">
        <h2>Users</h2>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>Admin</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jane Smith</td>
                        <td>jane@example.com</td>
                        <td>Editor</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Robert Johnson</td>
                        <td>robert@example.com</td>
                        <td>User</td>
                        <td><span class="badge badge-danger">Inactive</span></td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Emily Wilson</td>
                        <td>emily@example.com</td>
                        <td>User</td>
                        <td><span class="badge badge-success">Active</span></td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Michael Brown</td>
                        <td>michael@example.com</td>
                        <td>Editor</td>
                        <td><span class="badge badge-warning">Pending</span></td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Contact Messages Table -->
    <div class="content-card">
        <h2>Contact Messages</h2>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>James Wilson</td>
                        <td>james@example.com</td>
                        <td>I would like to discuss a potential project...</td>
                        <td>Sep 25, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Sarah Johnson</td>
                        <td>sarah@example.com</td>
                        <td>Thank you for your excellent service...</td>
                        <td>Sep 24, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>David Miller</td>
                        <td>david@example.com</td>
                        <td>I have a question about your pricing...</td>
                        <td>Sep 22, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Lisa Brown</td>
                        <td>lisa@example.com</td>
                        <td>Could you provide more information about...</td>
                        <td>Sep 20, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Newsletter Table -->
    <div class="content-card">
        <h2>Newsletter Subscribers</h2>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>subscriber1@example.com</td>
                        <td>Sep 27, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>subscriber2@example.com</td>
                        <td>Sep 26, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>subscriber3@example.com</td>
                        <td>Sep 25, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>subscriber4@example.com</td>
                        <td>Sep 24, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>subscriber5@example.com</td>
                        <td>Sep 23, 2025</td>
                        <td>
                            <a href="#" class="btn-sm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary -->
    <div class="content-card">
        <h2>Summary</h2>
        <div class="row">
            <div class="col">
                <p>Total Users: <strong>5</strong></p>
                <p>Active Users: <strong>3</strong></p>
                <p>Inactive Users: <strong>1</strong></p>
                <p>Pending Users: <strong>1</strong></p>
            </div>
        </div>
    </div>
@endsection
