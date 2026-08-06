<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    {{-- <title>Admin Panel - Dashboard</title> --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="admin-container">
        <!-- Sidebar -->
        @include('layouts.sidebar')
        <!-- End of Sidebar -->

        <!-- Main Content -->
        <div class="main-content">
            @include('layouts.navbar')

            <div class="main-content-inner">
                <!-- Summary Cards -->
                @yield('content')
            </div>
            <!-- End of main-content-inner -->
        </div>
    </div>

    {{-- <script src="{{ asset('js/script.js') }}"></script> --}}
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.0/tinymce.min.js"></script>
    <script src="{{ asset('js/admin-rich-editor.js') }}"></script>
</body>

</html>
