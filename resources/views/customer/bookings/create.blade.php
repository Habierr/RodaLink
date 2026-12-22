@extends('layouts.customer')

@section('title', 'Book ' . $car->name)

@section('content')
<a href="{{ route('cars.index') }}" class="small text-decoration-none">← Back to cars</a>
<h1 class="h3 fw-semibold mt-2 mb-3">Book {{ $car->name }}</h1>

<div class="row g-4 align-items-start">
    <div class="col-lg-5">
        <section class="rl-card overflow-hidden">
            @if ($car->image)
                <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="rl-car-img" style="height: 240px">
            @else
                <div class="rl-car-img" style="height: 240px">No photo</div>
            @endif
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h5 fw-semibold mb-0">{{ $car->name }}</h2>
                    <span class="badge rounded-pill rl-badge-olive">{{ $car->type }}</span>
                </div>
                <div class="row small g-2">
                    <div class="col-6"><div class="text-secondary">Plate no.</div>{{ $car->plate_number }}</div>
                    <div class="col-6"><div class="text-secondary">Seats</div>{{ $car->seats }}</div>
                    <div class="col-6"><div class="text-secondary">Transmission</div>{{ $car->transmission }}</div>
                    <div class="col-6"><div class="text-secondary">Daily rate</div>RM {{ number_format($car->daily_rate, 2) }}</div>
                </div>
            </div>
        </section>
    </div>

    <div class="col-lg-7">
        <form method="POST" action="{{ route('bookings.store', $car) }}" enctype="multipart/form-data" class="rl-card p-4" id="bookingForm" data-rate="{{ $car->daily_rate }}">
            @csrf
            <h2 class="h5 fw-semibold mb-3">Booking details</h2>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="start_date" class="form-label">Pick-up date *</label>
                    <input type="date" id="start_date" name="start_date" min="{{ now()->toDateString() }}" value="{{ old('start_date', $start) }}" class="form-control @error('start_date') is-invalid @enderror">
                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label for="end_date" class="form-label">Return date *</label>
                    <input type="date" id="end_date" name="end_date" min="{{ now()->toDateString() }}" value="{{ old('end_date', $end) }}" class="form-control @error('end_date') is-invalid @enderror">
                    @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="note" class="form-label">Note (optional)</label>
                <textarea id="note" name="note" rows="2" class="form-control @error('note') is-invalid @enderror" placeholder="e.g. Pick up at 9 am">{{ old('note') }}</textarea>
                @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <fieldset class="mb-3">
                <legend class="form-label fs-6">Payment method *</legend>
                <label class="rl-pay-option d-flex gap-3 mb-2">
                    <input class="form-check-input mt-1" type="radio" name="payment_method" value="cash" @checked(old('payment_method') === 'cash')>
                    <span>
                        <span class="d-block fw-medium">Cash at pick-up</span>
                        <span class="d-block small text-secondary">Pay the full amount at the counter when you collect the car</span>
                    </span>
                </label>
                <label class="rl-pay-option d-flex gap-3">
                    <input class="form-check-input mt-1" type="radio" name="payment_method" value="online_transfer" @checked(old('payment_method', 'online_transfer') === 'online_transfer')>
                    <span class="flex-fill">
                        <span class="d-block fw-medium">Online transfer (upload receipt)</span>
                        <span class="d-block small text-secondary">Transfer to: RodaLink Sdn Bhd · Maybank · 5123 4567 8901</span>
                        <span class="d-block mt-2">
                            <span class="form-label small mb-1 d-block">Payment receipt</span>
                            <input type="file" id="receipt" name="receipt" aria-label="Payment receipt" accept=".jpg,.jpeg,.png,.pdf" class="form-control form-control-sm @error('receipt') is-invalid @enderror">
                            @error('receipt')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                            <span class="form-text d-block">JPG, PNG or PDF, max 2 MB. You can also upload it later from My bookings.</span>
                        </span>
                    </span>
                </label>
                @error('payment_method')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </fieldset>

            <div class="p-3 rounded-3 mb-3" style="background: var(--rl-bg)">
                <div class="d-flex justify-content-between"><span class="text-secondary">Daily rate</span><span>RM {{ number_format($car->daily_rate, 2) }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-secondary">Number of days</span><span id="days">–</span></div>
                <div class="d-flex justify-content-between border-top mt-2 pt-2 fs-5 fw-semibold"><span>Total</span><span id="total">–</span></div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">Confirm booking</button>
            <p class="small text-secondary mt-3 mb-0">The return date must be on or after the pick-up date, the pick-up date cannot be in the past, and the dates cannot overlap another booking for this car. New bookings start as Pending until the admin approves.</p>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Live preview of days and total. The server calculates the real total again on submit.
    (function () {
        const rate = parseFloat(document.getElementById('bookingForm').dataset.rate);
        const start = document.getElementById('start_date');
        const end = document.getElementById('end_date');
        const daysEl = document.getElementById('days');
        const totalEl = document.getElementById('total');

        function update() {
            if (!start.value || !end.value || end.value < start.value) {
                daysEl.textContent = '–';
                totalEl.textContent = '–';
                return;
            }
            const days = Math.round((new Date(end.value) - new Date(start.value)) / 86400000) + 1;
            daysEl.textContent = days;
            totalEl.textContent = 'RM ' + (days * rate).toFixed(2);
        }

        start.addEventListener('change', update);
        end.addEventListener('change', update);
        update();
    })();
</script>
@endpush