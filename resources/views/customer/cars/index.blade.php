@extends('layouts.customer')

@section('title', 'Browse cars')

@section('content')
<h1 class="h3 fw-semibold mb-1">Find a car</h1>
<p class="text-secondary">Choose your dates to see which cars are free</p>

<form method="GET" action="{{ route('cars.index') }}" class="rl-card p-3 mb-3">
    @if ($type)
        <input type="hidden" name="type" value="{{ $type }}">
    @endif
    @if ($transmission)
        <input type="hidden" name="transmission" value="{{ $transmission }}">
    @endif
    <div class="row g-3 align-items-end">
        <div class="col-6 col-md-4">
            <label for="start" class="form-label small fw-medium">Pick-up date</label>
            <input type="date" id="start" name="start" value="{{ $start }}" min="{{ now()->toDateString() }}" class="form-control @error('start') is-invalid @enderror">
            @error('start')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-6 col-md-4">
            <label for="end" class="form-label small fw-medium">Return date</label>
            <input type="date" id="end" name="end" value="{{ $end }}" min="{{ now()->toDateString() }}" class="form-control @error('end') is-invalid @enderror">
            @error('end')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-4 d-grid d-md-flex gap-2">
            <button type="submit" class="btn btn-primary flex-md-fill">Search</button>
            @if ($start || $end || $type || $transmission)
                <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </div>
</form>

{{-- Car type filter --}}
<div class="d-flex flex-wrap align-items-center gap-2 mb-3" role="group" aria-label="Filter by car type">
    <span class="small fw-medium me-1">Car type:</span>
    <a href="{{ route('cars.index', array_filter(['start' => $start, 'end' => $end, 'transmission' => $transmission])) }}"
       class="btn btn-sm rounded-pill {{ $type ? 'btn-outline-secondary' : 'btn-primary' }}">All ({{ $typeCounts->sum() }})</a>
    @foreach (\App\Models\Car::TYPES as $t)
        <a href="{{ route('cars.index', array_filter(['start' => $start, 'end' => $end, 'type' => $t, 'transmission' => $transmission])) }}"
           class="btn btn-sm rounded-pill {{ $type === $t ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $t }} ({{ $typeCounts[$t] ?? 0 }})</a>
    @endforeach
</div>

{{-- Transmission filter --}}
<div class="d-flex flex-wrap align-items-center gap-2 mb-3" role="group" aria-label="Filter by transmission">
    <span class="small fw-medium me-1">Transmission:</span>
    <a href="{{ route('cars.index', array_filter(['start' => $start, 'end' => $end, 'type' => $type])) }}"
       class="btn btn-sm rounded-pill {{ $transmission ? 'btn-outline-secondary' : 'btn-primary' }}">All</a>
    @foreach (\App\Models\Car::TRANSMISSIONS as $tr)
        <a href="{{ route('cars.index', array_filter(['start' => $start, 'end' => $end, 'type' => $type, 'transmission' => $tr])) }}"
           class="btn btn-sm rounded-pill {{ $transmission === $tr ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $tr }}</a>
    @endforeach
</div>

<p class="small text-secondary">
    {{ $cars->count() }} {{ Str::plural('car', $cars->count()) }} available
    @if ($start && $end)
        for {{ \Carbon\Carbon::parse($start)->format('d M') }} – {{ \Carbon\Carbon::parse($end)->format('d M Y') }}
    @endif
</p>

<div class="row g-3">
    @forelse ($cars as $car)
        <div class="col-12 col-sm-6 col-lg-4">
            <article class="rl-card h-100 overflow-hidden d-flex flex-column">
                @if ($car->image)
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="rl-car-img">
                @else
                    <div class="rl-car-img">No photo</div>
                @endif
                <div class="p-3 d-flex flex-column gap-2 flex-fill">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h2 class="h6 fw-semibold mb-0">{{ $car->name }}</h2>
                        <span class="badge rounded-pill rl-badge-olive">{{ $car->type }}</span>
                    </div>
                    <div class="small text-secondary">{{ $car->seats }} seats · {{ $car->transmission }} · {{ $car->plate_number }}</div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-auto">
                        <div><span class="fs-5 fw-semibold">RM {{ number_format($car->daily_rate, 0) }}</span><span class="small text-secondary"> / day</span></div>
                        <a href="{{ route('bookings.create', array_filter(['car' => $car->id, 'start' => $start, 'end' => $end])) }}" class="btn btn-primary btn-sm">Book now</a>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="rl-card p-4 text-center text-secondary">No cars available for this search. Try other dates or another car type.</div>
        </div>
    @endforelse
</div>
@endsection