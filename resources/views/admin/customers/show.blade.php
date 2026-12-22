@extends('layouts.admin')

@section('title', $customer->name)

@section('content')
<a href="{{ url()->previous() }}" class="small text-decoration-none">← Back</a>
<div class="d-flex flex-wrap align-items-center gap-2 mt-2 mb-3">
    <h1 class="h3 fw-semibold mb-0">{{ $customer->name }}</h1>
    @if ($customer->hasCompleteProfile())
        <span class="badge rounded-pill text-bg-success">Profile complete</span>
    @else
        <span class="badge rounded-pill text-bg-warning">Profile incomplete</span>
    @endif
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <section class="rl-card p-4 h-100">
            <div class="rl-section-title mb-3">Customer details</div>
            <dl class="row small mb-0">
                <dt class="col-5 text-secondary fw-normal">Full name</dt><dd class="col-7">{{ $customer->name }}</dd>
                <dt class="col-5 text-secondary fw-normal">IC number</dt><dd class="col-7">{{ $customer->ic_number ?? '—' }}</dd>
                <dt class="col-5 text-secondary fw-normal">Email</dt><dd class="col-7">{{ $customer->email }}</dd>
                <dt class="col-5 text-secondary fw-normal">Contact number</dt><dd class="col-7">{{ $customer->phone ?? '—' }}</dd>
                <dt class="col-5 text-secondary fw-normal">Address</dt><dd class="col-7">{{ $customer->address ?? '—' }}</dd>
                <dt class="col-5 text-secondary fw-normal">Emergency contact</dt><dd class="col-7">{{ $customer->emergency_contact_name ?? '—' }}<br>{{ $customer->emergency_contact_phone }}</dd>
                <dt class="col-5 text-secondary fw-normal">Registered</dt><dd class="col-7 mb-0">{{ $customer->created_at->format('d M Y') }}</dd>
            </dl>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="rl-card p-4 h-100">
            <div class="rl-section-title mb-3">Documents</div>
            <div class="row g-3">
                @foreach (['ic' => ['ic_image', 'IC (front)'], 'license' => ['license_image', 'Driving licence']] as $type => [$field, $label])
                    <div class="col-sm-6">
                        <div class="small fw-medium mb-2">{{ $label }}</div>
                        @if (! $customer->{$field})
                            <div class="small text-danger">Not uploaded</div>
                        @elseif (Str::endsWith($customer->{$field}, '.pdf'))
                            <a href="{{ route('documents.show', [$customer, $type]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Open PDF</a>
                        @else
                            <a href="{{ route('documents.show', [$customer, $type]) }}" target="_blank">
                                <img src="{{ route('documents.show', [$customer, $type]) }}" alt="{{ $label }} of {{ $customer->name }}" class="rl-doc">
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
            <p class="small text-secondary mt-3 mb-0">Click a document to open it in full size. Check that the name and IC number match the details on the left.</p>
        </section>
    </div>
</div>

<section class="rl-card p-3">
    <h2 class="h5 fw-semibold mb-2">Booking history</h2>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-secondary">
                <tr><th>#</th><th>Car</th><th>Dates</th><th>Total</th><th>Status</th><th>Payment</th></tr>
            </thead>
            <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td class="text-secondary">{{ $booking->id }}</td>
                    <td>{{ $booking->car->name }}</td>
                    <td>{{ $booking->start_date->format('d M') }} → {{ $booking->end_date->format('d M Y') }}</td>
                    <td>RM {{ number_format($booking->total_price, 2) }}</td>
                    <td>@include('partials.booking-status', ['status' => $booking->status])</td>
                    <td>@include('partials.payment-status', ['payment' => $booking->payment])</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No bookings yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection