@extends('layouts.admin')

@section('title', 'Manage bookings')

@section('content')
<h1 class="h3 fw-semibold mb-1">Manage bookings</h1>
<p class="text-secondary mb-3">Verify payments, approve or reject requests, and mark cars as returned</p>

<ul class="nav nav-pills gap-2 mb-3">
    @foreach ($tabs as $key => [$label, $count])
        <li class="nav-item">
            <a class="nav-link rounded-pill small {{ $tab === $key ? 'active' : '' }}" href="{{ route('admin.bookings.index', ['status' => $key]) }}">{{ $label }} ({{ $count }})</a>
        </li>
    @endforeach
</ul>

<div class="rl-card p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-secondary">
                <tr><th>#</th><th>Customer</th><th>Car</th><th>Pick-up → return</th><th>Total</th><th>Status</th><th>Payment</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse ($bookings as $booking)
                @php $payment = $booking->payment; @endphp
                <tr>
                    <td class="text-secondary">{{ $booking->id }}</td>
                    <td><a href="{{ route('admin.customers.show', $booking->user) }}" class="fw-medium">{{ $booking->user->name }}</a><div class="small text-secondary">{{ $booking->user->phone }}</div></td>
                    <td>{{ $booking->car->name }}</td>
                    <td class="text-nowrap">{{ $booking->start_date->format('d M') }} → {{ $booking->end_date->format('d M Y') }}<div class="small text-secondary">{{ $booking->total_days }} {{ Str::plural('day', $booking->total_days) }}</div></td>
                    <td class="text-nowrap">RM {{ number_format($booking->total_price, 2) }}</td>
                    <td>@include('partials.booking-status', ['status' => $booking->status])</td>
                    <td>
                        <div class="small text-secondary">{{ $payment?->method === 'cash' ? 'Cash at pick-up' : 'Online transfer' }}</div>
                        @include('partials.payment-status', ['payment' => $payment])
                        @if ($payment?->receipt_path)
                            <div><a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank" class="small">View receipt</a></div>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($payment?->status === 'pending_verification')
                                <form method="POST" action="{{ route('admin.bookings.verify-payment', $booking) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-primary text-nowrap">Verify payment</button>
                                </form>
                            @endif

                            @if ($booking->status === 'pending')
                                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success" @disabled(! $payment?->allowsApproval()) title="{{ $payment?->allowsApproval() ? '' : 'Verify payment first' }}">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" onsubmit="return confirm('Reject booking #{{ $booking->id }}?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Reject</button>
                                </form>
                            @elseif ($booking->status === 'approved')
                                <form method="POST" action="{{ route('admin.bookings.return', $booking) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-secondary text-nowrap">Mark as returned</button>
                                </form>
                            @else
                                <span class="text-secondary small">—</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">No bookings in this list.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-3">{{ $bookings->links() }}</div>
</div>

<p class="small text-secondary mt-3 mb-0">Online transfer bookings can only be approved after the receipt is verified. Cash bookings can be approved straight away.</p>
@endsection