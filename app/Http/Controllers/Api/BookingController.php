<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /** GET /api/bookings: the logged-in customer's bookings */
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with(['car', 'payment'])->latest()->get();

        return BookingResource::collection($bookings);
    }

    /** POST /api/bookings: create a booking (customer token required) */
    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'customer', 403, 'Only customers can make bookings.');

        $data = $request->validate([
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'payment_method' => ['required', Rule::in(['cash', 'online_transfer'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if (! $request->user()->hasCompleteProfile()) {
            throw ValidationException::withMessages(['profile' => 'Please complete your profile (IC, licence and contact details) before booking.']);
        }

        $car = Car::findOrFail($data['car_id']);

        if ($car->status !== 'available') {
            throw ValidationException::withMessages(['car_id' => 'This car is under maintenance and cannot be booked right now.']);
        }

        if (! $car->isFreeBetween($data['start_date'], $data['end_date'])) {
            throw ValidationException::withMessages(['start_date' => 'This car is not available for the selected dates. Please choose other dates.']);
        }

        $days = Booking::countDays($data['start_date'], $data['end_date']);
        $total = $days * $car->daily_rate;

        $booking = DB::transaction(function () use ($request, $data, $car, $days, $total) {
            $booking = $request->user()->bookings()->create([
                'car_id' => $car->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_days' => $days,
                'total_price' => $total,
                'status' => 'pending',
                'note' => $data['note'] ?? null,
            ]);

            $booking->payment()->create([
                'method' => $data['payment_method'],
                'amount' => $total,
                'status' => 'unpaid',
            ]);

            return $booking;
        });

        return (new BookingResource($booking->load(['car', 'payment'])))
            ->additional(['message' => 'Booking created and is now pending.'])
            ->response()
            ->setStatusCode(201);
    }
}