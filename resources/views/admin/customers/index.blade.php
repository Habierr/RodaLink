@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
<h1 class="h3 fw-semibold mb-1">Customers</h1>
<p class="text-secondary">Check customer details and documents</p>

<form method="GET" action="{{ route('admin.customers.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-8">
        <label for="q" class="visually-hidden">Search customers</label>
        <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name, email, IC or phone…">
    </div>
    <div class="col-12 col-md-2 d-grid">
        <button type="submit" class="btn btn-outline-primary">Search</button>
    </div>
</form>

<div class="rl-card p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-secondary">
                <tr><th>Name</th><th>IC number</th><th>Contact</th><th>Bookings</th><th>Profile</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td class="fw-medium">{{ $customer->name }}<div class="small text-secondary">{{ $customer->email }}</div></td>
                    <td>{{ $customer->ic_number ?? '—' }}</td>
                    <td>{{ $customer->phone ?? '—' }}</td>
                    <td>{{ $customer->bookings_count }}</td>
                    <td>
                        @if ($customer->hasCompleteProfile())
                            <span class="badge rounded-pill text-bg-success">Complete</span>
                        @else
                            <span class="badge rounded-pill text-bg-warning">Incomplete</span>
                        @endif
                    </td>
                    <td class="text-end"><a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No customers found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pt-3">{{ $customers->links() }}</div>
</div>
@endsection