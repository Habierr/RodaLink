@extends($user->isAdmin() ? 'layouts.admin' : 'layouts.customer')

@section('title', 'My profile')

@section('content')
<h1 class="h3 fw-semibold mb-1">My profile</h1>
<p class="text-secondary">
    {{ $user->isAdmin() ? 'Update your account details and password.' : 'Keep your details up to date. Our staff check them before approving your booking.' }}
</p>

@if (! $user->isAdmin() && ! $user->hasCompleteProfile())
    <div class="alert alert-warning">Your profile is not complete. Please fill in all details and upload your IC and licence before making a booking.</div>
@endif

<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="rl-card p-4">
            @csrf
            @method('PUT')

            <div class="rl-section-title mb-2">{{ $user->isAdmin() ? 'Account details' : 'Personal details' }}</div>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label for="name" class="form-label">{{ $user->isAdmin() ? 'Name' : 'Full name (as per IC)' }} *</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Contact number{{ $user->isAdmin() ? '' : ' *' }}</label>
                    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="012-3456789" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                @unless ($user->isAdmin())
                    <div class="col-md-6">
                        <label for="ic_number" class="form-label">IC number *</label>
                        <input id="ic_number" name="ic_number" value="{{ old('ic_number', $user->ic_number) }}" placeholder="010203-14-5678" class="form-control @error('ic_number') is-invalid @enderror">
                        @error('ic_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label">Address *</label>
                        <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endunless
            </div>

            @unless ($user->isAdmin())
                <div class="rl-section-title mb-2">Emergency contact</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="emergency_contact_name" class="form-label">Name and relationship *</label>
                        <input id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}" class="form-control @error('emergency_contact_name') is-invalid @enderror">
                        @error('emergency_contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="emergency_contact_phone" class="form-label">Contact number *</label>
                        <input id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}" placeholder="019-8765432" class="form-control @error('emergency_contact_phone') is-invalid @enderror">
                        @error('emergency_contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="rl-section-title mb-2">Documents</div>
                <div class="row g-4 mb-4">
                    @foreach (['ic' => ['ic_image', 'IC (front)'], 'license' => ['license_image', 'Driving licence']] as $type => [$field, $label])
                        <div class="col-md-6">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            @if ($user->{$field})
                                @if (Str::endsWith($user->{$field}, '.pdf'))
                                    <div class="mb-2"><a href="{{ route('documents.show', [$user, $type]) }}" target="_blank">View current {{ strtolower($label) }} (PDF)</a></div>
                                @else
                                    <a href="{{ route('documents.show', [$user, $type]) }}" target="_blank" class="d-block mb-2">
                                        <img src="{{ route('documents.show', [$user, $type]) }}" alt="Current {{ strtolower($label) }}" class="rl-doc">
                                    </a>
                                @endif
                            @else
                                <div class="small text-danger mb-2">Not uploaded yet</div>
                            @endif
                            <input type="file" id="{{ $field }}" name="{{ $field }}" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error($field) is-invalid @enderror">
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">{{ $user->{$field} ? 'Choose a file only if you want to replace it.' : 'JPG, PNG or PDF, max 2 MB' }}</div>
                        </div>
                    @endforeach
                </div>
            @endunless

            <div class="d-flex justify-content-end border-top pt-3">
                <button type="submit" class="btn btn-primary">Save profile</button>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <form method="POST" action="{{ route('profile.password') }}" class="rl-card p-4">
            @csrf
            @method('PUT')
            <h2 class="h5 fw-semibold mb-3">Change password</h2>
            <div class="mb-3">
                <label for="current_password" class="form-label">Current password</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password" class="form-control @error('current_password') is-invalid @enderror">
                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">New password</label>
                <input id="new_password" type="password" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">At least 8 characters</div>
            </div>
            <div class="mb-3">
                <label for="new_password_confirmation" class="form-label">Confirm new password</label>
                <input id="new_password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
            </div>
            <button type="submit" class="btn btn-outline-primary w-100">Change password</button>
        </form>
    </div>
</div>
@endsection