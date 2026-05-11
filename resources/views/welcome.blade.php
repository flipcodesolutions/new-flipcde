<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name'))</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Navbar toggler button */
        .navbar-toggler {
            border: none;
            outline: none;
            padding: 0.25rem 0.75rem;
            background-color: #0d6efd;
            border-radius: 5px;
            transition: 0.3s;
        }

        .navbar-toggler:hover {
            background-color: #084298;
        }

        .navbar-toggler-icon {
            background-image: none;
            width: 1.5rem;
            height: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .navbar-toggler-icon::before,
        .navbar-toggler-icon::after,
        .navbar-toggler-icon div {
            content: '';
            position: absolute;
            width: 100%;
            height: 3px;
            background-color: white;
            left: 0;
            transition: 0.3s;
        }

        .navbar-toggler-icon::before {
            top: 0;
        }

        .navbar-toggler-icon div {
            top: 50%;
            transform: translateY(-50%);
        }

        .navbar-toggler-icon::after {
            bottom: 0;
        }

        .navbar-toggler:not(.collapsed) .navbar-toggler-icon::before {
            transform: rotate(45deg);
            top: 50%;
        }

        .navbar-toggler:not(.collapsed) .navbar-toggler-icon div {
            opacity: 0;
        }

        .navbar-toggler:not(.collapsed) .navbar-toggler-icon::after {
            transform: rotate(-45deg);
            bottom: 50%;
        }

        /* Login/Register buttons */
        .navbar-nav .nav-link {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            background-color: #0d6efd;
            color: white !important;
            transition: 0.3s;
            text-align: center;
        }

        .navbar-nav .nav-link:hover {
            background-color: #084298;
            color: white !important;
        }

        /* Desktop: inline buttons with horizontal spacing */
        @media (min-width: 992px) {
            .navbar-nav .nav-link {
                margin: 0 0.3rem;
                width: auto;
            }
        }

        /* Mobile: stacked full-width buttons */
        @media (max-width: 991px) {
            .navbar-nav .nav-link {
                width: 100%;
                margin: 0.2rem 0;
            }
        }

        /* Optional: dropdown arrow spacing */
        .dropdown-toggle::after {
            margin-left: 0.5rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ url('/') }}">
                {{ config('app.name', 'Flipcode') }}
            </a>

            <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon">
                    <div></div>
                </span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDrop" role="button"
                                data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#"
                                        onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @includeWhen(session('status'), 'partials.status')
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
