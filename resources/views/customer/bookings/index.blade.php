@extends('layouts.customer')

@section('title', 'My bookings')

@section('content')
<h1 class="h3 fw-semibold mb-1">My bookings</h1>
<p class="text-secondary">Track your booking status. You can cancel a booking while it is still Pending.</p>

<div class="d-flex flex-column gap-3">
    @forelse ($bookings as $booking)
        @php $payment = $booking->payment; @endphp
        <article class="rl-card p-3 d-flex flex-wrap align-items-center gap-3">
            @if ($booking->car->image)
                <img src="{{ asset('storage/' . $booking->car->image) }}" alt="{{ $booking->car->name }}" style="width: 120px; height: 80px; object-fit: cover; border-radius: 8px">
            @else
                <div class="rl-car-img" style="width: 120px; height: 80px; border-radius: 8px">No photo</div>
            @endif

            <div class="flex-fill" style="min-width: 220px">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h2 class="h6 fw-semibold mb-0">{{ $booking->car->name }}</h2>
                    @include('partials.booking-status', ['status' => $booking->status])
                </div>
                <div class="small text-secondary">
                    Booking #{{ $booking->id }} · {{ $booking->start_date->format('d M') }} → {{ $booking->end_date->format('d M Y') }} · {{ $booking->total_days }} {{ Str::plural('day', $booking->total_days) }}
                </div>
                <div class="small mt-1 d-flex flex-wrap align-items-center gap-2">
                    <span class="text-secondary">Payment: {{ $payment?->method === 'cash' ? 'Cash at pick-up' : 'Online transfer' }}</span>
                    @include('partials.payment-status', ['payment' => $payment])
                </div>
            </div>

            <div class="d-flex flex-column align-items-end gap-2">
                <div class="fs-5 fw-semibold">RM {{ number_format($booking->total_price, 2) }}</div>
                <div class="d-flex gap-2">
                    @if ($booking->status === 'pending' && $payment?->method === 'online_transfer' && in_array($payment->status, ['unpaid', 'pending_verification']))
                        <a href="{{ route('bookings.receipt', $booking) }}" class="btn btn-sm {{ $payment->status === 'unpaid' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $payment->status === 'unpaid' ? 'Upload receipt' : 'Replace receipt' }}
                        </a>
                    @endif
                    @if ($booking->canBeCancelled())
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Cancel booking #{{ $booking->id }}?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Cancel booking</button>
                        </form>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="rl-card p-4 text-center text-secondary">
            You have no bookings yet. <a href="{{ route('cars.index') }}">Browse cars</a> to make one.
        </div>
    @endforelse
</div>

<div class="mt-3">{{ $bookings->links() }}</div>
@endsection