@extends('layouts.admin')

@section('title', 'Edit car')

@section('content')
<a href="{{ route('admin.cars.index') }}" class="small text-decoration-none">← Back to cars</a>
<h1 class="h3 fw-semibold mt-2 mb-3">Edit {{ $car->name }}</h1>

<form method="POST" action="{{ route('admin.cars.update', $car) }}" enctype="multipart/form-data" class="rl-card p-4">
    @csrf
    @method('PUT')
    @include('admin.cars._form')
    <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
        <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Update car</button>
    </div>
</form>
@endsection