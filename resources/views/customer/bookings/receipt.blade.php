@extends('layouts.customer')

@section('title', 'Upload receipt')

@section('content')
<a href="{{ route('bookings.index') }}" class="small text-decoration-none">← Back to my bookings</a>
<h1 class="h3 fw-semibold mt-2 mb-1">Upload payment receipt</h1>
<p class="text-secondary">Booking #{{ $booking->id }} · {{ $booking->car->name }}</p>

<div class="row g-4 align-items-start">
    <div class="col-lg-5">
        <section class="rl-card p-4">
            <h2 class="h5 fw-semibold mb-3">Payment summary</h2>
            <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Car</span><span>{{ $booking->car->name }} ({{ $booking->car->plate_number }})</span></div>
            <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Dates</span><span>{{ $booking->start_date->format('d M') }} → {{ $booking->end_date->format('d M Y') }}</span></div>
            <div class="d-flex justify-content-between small mb-2"><span class="text-secondary">Days × rate</span><span>{{ $booking->total_days }} × RM {{ number_format($booking->car->daily_rate, 2) }}</span></div>
            <div class="d-flex justify-content-between border-top pt-2 fs-5 fw-semibold"><span>Amount to pay</span><span>RM {{ number_format($booking->total_price, 2) }}</span></div>

            <div class="p-3 rounded-3 small mt-3" style="background: var(--rl-bg)">
                <div class="fw-medium">Transfer to</div>
                <div>RodaLink Sdn Bhd</div>
                <div>Maybank · 5123 4567 8901</div>
                <div class="text-secondary">Use booking #{{ $booking->id }} as the payment reference</div>
            </div>

            <div class="small mt-3">Payment status: @include('partials.payment-status', ['payment' => $booking->payment])</div>
        </section>
    </div>

    <div class="col-lg-7">
        <form method="POST" action="{{ route('bookings.receipt.store', $booking) }}" enctype="multipart/form-data" class="rl-card p-4">
            @csrf
            <h2 class="h5 fw-semibold mb-3">Receipt details</h2>

            <div class="mb-3">
                <label for="reference" class="form-label">Transaction reference *</label>
                <input id="reference" name="reference" value="{{ old('reference', $booking->payment->reference) }}" class="form-control @error('reference') is-invalid @enderror" placeholder="e.g. FT2612120931">
                @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="receipt" class="form-label">Receipt file *</label>
                <input type="file" id="receipt" name="receipt" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('receipt') is-invalid @enderror">
                @error('receipt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">JPG, PNG or PDF, max 2 MB</div>
            </div>

            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Submit receipt</button>
            </div>
            <p class="small text-secondary mt-3 mb-0">After you submit, the payment status changes to Pending verification. The admin checks the receipt, then approves the booking.</p>
        </form>
    </div>
</div>
@endsection