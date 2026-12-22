@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-semibold mb-1">Dashboard</h1>
        <p class="text-secondary mb-0">Welcome back, {{ auth()->user()->name }}</p>
    </div>
    <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">+ Add new car</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="rl-card p-3 h-100"><div class="small text-secondary">Total cars</div><div class="rl-stat">{{ $stats['total_cars'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="rl-card p-3 h-100"><div class="small text-secondary">Available</div><div class="rl-stat">{{ $stats['available_cars'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="rl-card p-3 h-100"><div class="small text-secondary">Pending bookings</div><div class="rl-stat text-warning-emphasis">{{ $stats['pending_bookings'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="rl-card p-3 h-100"><div class="small text-secondary">Receipts to verify</div><div class="rl-stat text-warning-emphasis">{{ $stats['awaiting_payment'] }}</div></div>
    </div>
</div>

<div class="rl-card p-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 fw-semibold mb-0">Latest bookings</h2>
        <a href="{{ route('admin.bookings.index') }}" class="small">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-secondary">
                <tr><th>Customer</th><th>Car</th><th>Dates</th><th>Total</th><th>Status</th><th>Payment</th></tr>
            </thead>
            <tbody>
            @forelse ($latestBookings as $booking)
                <tr>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->car->name }}</td>
                    <td>{{ $booking->start_date->format('d M') }} – {{ $booking->end_date->format('d M') }}</td>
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
</div>
@endsection