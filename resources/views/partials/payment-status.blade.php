@php
    // $payment can be null for old data
    if (! $payment) {
        [$label, $class] = ['No payment', 'text-bg-light'];
    } elseif ($payment->method === 'cash' && $payment->status === 'unpaid') {
        [$label, $class] = ['Pay at pick-up', 'rl-badge-olive'];
    } else {
        [$label, $class] = match ($payment->status) {
            'unpaid' => ['Unpaid', 'text-bg-danger'],
            'pending_verification' => ['Pending verification', 'text-bg-warning'],
            'paid' => ['Paid', 'text-bg-success'],
            'refunded' => ['Refunded', 'text-bg-secondary'],
            default => [$payment->status, 'text-bg-light'],
        };
    }
@endphp
<span class="badge rounded-pill {{ $class }}">{{ $label }}</span>