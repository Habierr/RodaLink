<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cars') · {{ config('app.name', 'RodaLink') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/rodalink.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
</head>
<body>
<nav class="navbar navbar-expand-md rl-topbar" aria-label="Customer menu">
    <div class="container">
        <a class="navbar-brand py-0" href="{{ route('cars.index') }}">
            <img src="{{ asset('images/logo.png') }}" alt="RodaLink" style="height: 52px; width: auto">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#customerNav" aria-controls="customerNav" aria-expanded="false" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="customerNav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cars.*', 'bookings.create') ? 'active' : '' }}" href="{{ route('cars.index') }}">Browse cars</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('bookings.index', 'bookings.receipt') ? 'active' : '' }}" href="{{ route('bookings.index') }}">My bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">My profile</a>
                </li>
                <li class="nav-item"><span class="nav-link text-secondary">Hi, {{ Str::words(auth()->user()->name, 1, "") }}</span></li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Log out</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @include('partials.flash')
    @yield('content')
</main>

@stack('scripts')
</body>
</html>