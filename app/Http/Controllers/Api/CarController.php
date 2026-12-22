<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarResource;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    /** GET /api/cars: available cars, optional filters ?type=SUV&transmission=Manual&start=...&end=... */
    public function index(Request $request)
    {
        $data = $request->validate([
            'type' => ['nullable', Rule::in(Car::TYPES)],
            'transmission' => ['nullable', Rule::in(Car::TRANSMISSIONS)],
            'start' => ['nullable', 'required_with:end', 'date', 'after_or_equal:today'],
            'end' => ['nullable', 'required_with:start', 'date', 'after_or_equal:start'],
        ]);

        $cars = Car::available()
            ->when($data['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($data['transmission'] ?? null, fn ($q, $tr) => $q->where('transmission', $tr))
            ->when(isset($data['start'], $data['end']), function ($q) use ($data) {
                $q->whereDoesntHave('bookings', function ($b) use ($data) {
                    $b->whereIn('status', Booking::ACTIVE_STATUSES)
                        ->where('start_date', '<=', $data['end'])
                        ->where('end_date', '>=', $data['start']);
                });
            })
            ->orderBy('daily_rate')
            ->get();

        return CarResource::collection($cars)->additional([
            'meta' => [
                'count' => $cars->count(),
                'filters' => [
                    'type' => $data['type'] ?? null,
                    'transmission' => $data['transmission'] ?? null,
                    'start' => $data['start'] ?? null,
                    'end' => $data['end'] ?? null,
                ],
            ],
        ]);
    }

    /** GET /api/cars/{car}/availability?start=...&end=...: can this car be booked for these dates? */
    public function availability(Request $request, Car $car)
    {
        $data = $request->validate([
            'start' => ['required', 'date', 'after_or_equal:today'],
            'end' => ['required', 'date', 'after_or_equal:start'],
        ]);

        $reason = null;
        if ($car->status !== 'available') {
            $reason = 'Car is under maintenance.';
        } elseif (! $car->isFreeBetween($data['start'], $data['end'])) {
            $reason = 'Car is already booked for some or all of these dates.';
        }

        $days = Booking::countDays($data['start'], $data['end']);

        return response()->json([
            'car_id' => $car->id,
            'car' => $car->name,
            'start' => $data['start'],
            'end' => $data['end'],
            'available' => $reason === null,
            'reason' => $reason,
            'total_days' => $days,
            'estimated_total' => round($days * (float) $car->daily_rate, 2),
        ]);
    }
}