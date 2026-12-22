@extends('layouts.admin')

@section('title', 'Manage cars')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-1">Manage cars</h1>
        <p class="text-secondary mb-0">Add, view, edit and delete cars in the fleet</p>
    </div>
    <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">+ Add new car</a>
</div>

<form method="GET" action="{{ route('admin.cars.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
        <label for="q" class="visually-hidden">Search cars</label>
        <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by brand, model or plate…">
    </div>
    <div class="col-6 col-md-2">
        <label for="type" class="visually-hidden">Car type</label>
        <select id="type" name="type" class="form-select">
            <option value="">All types</option>
            @foreach (\App\Models\Car::TYPES as $type)
                <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-2">
        <label for="transmission" class="visually-hidden">Transmission</label>
        <select id="transmission" name="transmission" class="form-select">
            <option value="">All transmission</option>
            @foreach (\App\Models\Car::TRANSMISSIONS as $t)
                <option value="{{ $t }}" @selected(request('transmission') === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-2">
        <label for="status" class="visually-hidden">Status</label>
        <select id="status" name="status" class="form-select">
            <option value="">All status</option>
            <option value="available" @selected(request('status') === 'available')>Available</option>
            <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
        </select>
    </div>
    <div class="col-12 col-md-2 d-grid">
        <button type="submit" class="btn btn-outline-primary">Filter</button>
    </div>
</form>

<div class="rl-card p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-secondary">
                <tr><th>Photo</th><th>Car</th><th>Plate no.</th><th>Type</th><th>Daily rate</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse ($cars as $car)
                <tr>
                    <td>
                        @if ($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="rl-thumb">
                        @else
                            <div class="rl-thumb"></div>
                        @endif
                    </td>
                    <td class="fw-medium">{{ $car->name }}</td>
                    <td>{{ $car->plate_number }}</td>
                    <td>{{ $car->type }}</td>
                    <td>RM {{ number_format($car->daily_rate, 2) }}</td>
                    <td>
                        <span class="badge rounded-pill {{ $car->status === 'available' ? 'text-bg-success' : 'text-bg-warning' }}">{{ ucfirst($car->status) }}</span>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-2">
                            <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('admin.cars.destroy', $car) }}" onsubmit="return confirm('Delete {{ $car->name }} ({{ $car->plate_number }})?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">No cars found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3">
        <span class="small text-secondary">Showing {{ $cars->firstItem() ?? 0 }}–{{ $cars->lastItem() ?? 0 }} of {{ $cars->total() }} cars</span>
        {{ $cars->links() }}
    </div>
</div>
@endsection