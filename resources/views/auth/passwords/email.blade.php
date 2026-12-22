@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
<h2 class="h5 fw-semibold text-center mb-1">Forgot your password?</h2>
<p class="small text-secondary text-center mb-4">Enter your email and we will send you a link to reset it.</p>

@if (session('status'))
    <div class="alert alert-success small" role="status">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label small fw-medium">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Send reset link</button>
</form>

<p class="text-center small text-secondary mt-3 mb-0"><a href="{{ route('login') }}">← Back to log in</a></p>
@endsection