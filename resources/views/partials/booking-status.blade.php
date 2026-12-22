@php
    $classes = [
        'pending' => 'text-bg-warning',
        'approved' => 'text-bg-success',
        'returned' => 'text-bg-secondary',
        'rejected' => 'text-bg-danger',
        'cancelled' => 'text-bg-secondary',
    ];
@endphp
<span class="badge rounded-pill {{ $classes[$status] ?? 'text-bg-light' }}">{{ ucfirst($status) }}</span>