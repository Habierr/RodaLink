<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · {{ config('app.name', 'RodaLink') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/rodalink.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
</head>
<body>
<div class="d-flex rl-shell">
    <nav class="rl-sidebar" aria-label="Admin menu">
        <div class="mb-4">
            <a href="{{ route('admin.dashboard') }}" class="d-block bg-white rounded-3 p-2">
                <img src="{{ asset('images/logo.png') }}" alt="RodaLink" class="img-fluid d-block mx-auto" style="max-height: 90px">
            </a>
            <div class="small text-center mt-2" style="color: #C5CBA8">Admin panel</div>
        </div>

        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}" href="{{ route('admin.cars.index') }}">Manage cars</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">Manage bookings</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">Customers</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">My profile</a>
            </li>
        </ul>

        <div class="rl-logout">
            <div class="small px-2 mb-2" style="color: #C5CBA8">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">Log out</button>
            </form>
        </div>
    </nav>

    <main class="rl-main">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
</body>
</html>