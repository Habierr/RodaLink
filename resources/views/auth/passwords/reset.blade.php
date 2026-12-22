@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
<h2 class="h5 fw-semibold text-center mb-1">Set a new password</h2>
<p class="small text-secondary text-center mb-4">Choose a password with at least 8 characters.</p>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-3">
        <label for="email" class="form-label small fw-medium">Email</label>
        <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="password" class="form-label small fw-medium">New password</label>
        <input id="password" type="password" name="password" required autocomplete="new-password" autofocus class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label for="password-confirm" class="form-label small fw-medium">Confirm new password</label>
        <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Reset password</button>
</form>

<p class="text-center small text-secondary mt-3 mb-0"><a href="{{ route('login') }}">← Back to log in</a></p>
@endsection