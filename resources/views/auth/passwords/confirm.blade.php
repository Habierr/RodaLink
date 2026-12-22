@extends('layouts.auth')

@section('title', 'Confirm password')

@section('content')
<h2 class="h5 fw-semibold text-center mb-1">Confirm your password</h2>
<p class="small text-secondary text-center mb-4">Please enter your password before you continue.</p>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
    <div class="mb-3">
        <label for="password" class="form-label small fw-medium">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password" autofocus class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Confirm</button>
</form>

@if (Route::has('password.request'))
    <p class="text-center small mt-3 mb-0"><a href="{{ route('password.request') }}">Forgot your password?</a></p>
@endif
@endsection