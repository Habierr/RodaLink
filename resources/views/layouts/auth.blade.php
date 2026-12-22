<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Log in') · {{ config('app.name', 'RodaLink') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/rodalink.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
</head>
<body>
<main class="rl-auth">
    <div class="rl-auth-card @yield('card_class')">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="" class="img-fluid" style="max-width: 260px">
            <h1 class="visually-hidden">RodaLink – Car Rental Management System</h1>
        </div>
        @yield('content')
    </div>
</main>
</body>
</html>