{{-- Shared by create and edit. $car is a new Car on create, the existing car on edit. --}}
<div class="row g-3">
    <div class="col-md-4">
        <label for="brand" class="form-label">Brand *</label>
        <input id="brand" name="brand" value="{{ old('brand', $car->brand) }}" class="form-control @error('brand') is-invalid @enderror">
        @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="model" class="form-label">Model *</label>
        <input id="model" name="model" value="{{ old('model', $car->model) }}" class="form-control @error('model') is-invalid @enderror">
        @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="plate_number" class="form-label">Plate number *</label>
        <input id="plate_number" name="plate_number" value="{{ old('plate_number', $car->plate_number) }}" class="form-control text-uppercase @error('plate_number') is-invalid @enderror" placeholder="e.g. VBN 4521">
        @error('plate_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="type" class="form-label">Type *</label>
        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
            <option value="">Choose type</option>
            @foreach (\App\Models\Car::TYPES as $type)
                <option value="{{ $type }}" @selected(old('type', $car->type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="seats" class="form-label">Seats *</label>
        <input id="seats" name="seats" type="number" min="2" max="15" value="{{ old('seats', $car->seats ?? 5) }}" class="form-control @error('seats') is-invalid @enderror">
        @error('seats')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="daily_rate" class="form-label">Daily rate (RM) *</label>
        <input id="daily_rate" name="daily_rate" type="number" step="0.01" value="{{ old('daily_rate', $car->daily_rate) }}" class="form-control @error('daily_rate') is-invalid @enderror">
        @error('daily_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="transmission" class="form-label">Transmission *</label>
        <select id="transmission" name="transmission" class="form-select @error('transmission') is-invalid @enderror">
            @foreach (\App\Models\Car::TRANSMISSIONS as $t)
                <option value="{{ $t }}" @selected(old('transmission', $car->transmission ?? 'Automatic') === $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('transmission')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="status" class="form-label">Status *</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\Car::STATUSES as $s)
                <option value="{{ $s }}" @selected(old('status', $car->status ?? 'available') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="image" class="form-label">Car photo</label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png" class="form-control @error('image') is-invalid @enderror">
        <div class="form-text">JPG or PNG, max 2 MB{{ $car->exists ? '. Leave empty to keep the current photo.' : '' }}</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @if ($car->image)
        <div class="col-12">
            <img src="{{ asset('storage/' . $car->image) }}" alt="Current photo of {{ $car->name }}" style="width: 160px; height: 100px; object-fit: cover; border-radius: 8px">
        </div>
    @endif
</div>