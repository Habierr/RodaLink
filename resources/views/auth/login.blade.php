@extends('layouts.auth')

@section('title', 'Log in')

@section('content')
@if (session('status'))
    <div class="alert alert-success small">{{ session('status') }}</div>
@endif

@error('email')
    <div class="alert alert-danger small" role="alert">{{ $message }}</div>
@enderror

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label small fw-medium">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
               class="form-control @error('email') is-invalid @enderror">
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-medium">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex justify-content-between align-items-center small mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Remember me</label>
        </div>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Forgot password?</a>
        @endif
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">Log in</button>
</form>

@if (Route::has('register'))
    <p class="text-center small text-secondary mt-3 mb-0">No account yet? <a href="{{ route('register') }}">Register</a></p>
@endif
@endsection