@extends('layouts.auth')

@section('title', 'Register')
@section('card_class', 'rl-auth-wide')

@section('content')
<p class="text-center small text-secondary">All fields are required. Your IC and licence are kept private and only checked by our staff before your booking is approved.</p>

@if ($errors->any())
    <div class="alert alert-danger small" role="alert">Please fix the {{ $errors->count() }} {{ Str::plural('error', $errors->count()) }} below.</div>
@endif

<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    @csrf

    <div class="rl-section-title mb-2">Personal details</div>
    <div class="row g-3 mb-4">
        <div class="col-12">
            <label for="name" class="form-label small fw-medium">Full name (as per IC)</label>
            <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="ic_number" class="form-label small fw-medium">IC number</label>
            <input id="ic_number" name="ic_number" value="{{ old('ic_number') }}" required placeholder="010203-14-5678" class="form-control @error('ic_number') is-invalid @enderror">
            @error('ic_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label small fw-medium">Contact number</label>
            <input id="phone" name="phone" value="{{ old('phone') }}" required placeholder="012-3456789" autocomplete="tel" class="form-control @error('phone') is-invalid @enderror">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label for="address" class="form-label small fw-medium">Address</label>
            <textarea id="address" name="address" rows="2" required autocomplete="street-address" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="rl-section-title mb-2">Emergency contact</div>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label for="emergency_contact_name" class="form-label small fw-medium">Name and relationship</label>
            <input id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" required placeholder="e.g. Ahmad (father)" class="form-control @error('emergency_contact_name') is-invalid @enderror">
            @error('emergency_contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="emergency_contact_phone" class="form-label small fw-medium">Contact number</label>
            <input id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" required placeholder="019-8765432" class="form-control @error('emergency_contact_phone') is-invalid @enderror">
            @error('emergency_contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="rl-section-title mb-2">Documents</div>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label for="ic_image" class="form-label small fw-medium">IC (front)</label>
            <input type="file" id="ic_image" name="ic_image" required accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('ic_image') is-invalid @enderror">
            @error('ic_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="license_image" class="form-label small fw-medium">Driving licence</label>
            <input type="file" id="license_image" name="license_image" required accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('license_image') is-invalid @enderror">
            @error('license_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 form-text mt-1">JPG, PNG or PDF, max 2 MB each</div>
    </div>

    <div class="rl-section-title mb-2">Account</div>
    <div class="row g-3 mb-4">
        <div class="col-12">
            <label for="email" class="form-label small fw-medium">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="password" class="form-label small fw-medium">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">At least 8 characters</div>
        </div>
        <div class="col-md-6">
            <label for="password-confirm" class="form-label small fw-medium">Confirm password</label>
            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">Create account</button>
</form>

<p class="text-center small text-secondary mt-3 mb-0">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
@endsection