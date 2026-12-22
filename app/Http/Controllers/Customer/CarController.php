<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CarController extends Controller
{
    /** Browse cars: filter by dates (hide cars already booked) and by type */
    public function index(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'start' => ['nullable', 'date', 'after_or_equal:today'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
            'type' => ['nullable', 'in:' . implode(',', Car::TYPES)],
            'transmission' => ['nullable', 'in:' . implode(',', Car::TRANSMISSIONS)],
        ], [
            'start.after_or_equal' => 'The pick-up date cannot be in the past.',
            'end.after_or_equal' => 'The return date must be on or after the pick-up date.',
        ]);

        // Wrong dates: clear the search and show the error
        if ($validator->fails()) {
            return redirect()->route('cars.index')->withErrors($validator);
        }

        $start = $request->query('start');
        $end = $request->query('end');
        $type = $request->query('type');
        $transmission = $request->query('transmission');

        // Available cars, minus the ones with an active booking that overlaps the chosen dates
        $base = Car::available()
            ->when($transmission, fn ($query) => $query->where('transmission', $transmission))
            ->when($start && $end, function ($query) use ($start, $end) {
                $query->whereDoesntHave('bookings', function ($b) use ($start, $end) {
                    $b->whereIn('status', Booking::ACTIVE_STATUSES)
                        ->where('start_date', '<=', $end)
                        ->where('end_date', '>=', $start);
                });
            });

        // Count per type for the filter buttons
        $typeCounts = (clone $base)->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');

        $cars = $base->when($type, fn ($query) => $query->where('type', $type))
            ->orderBy('daily_rate')
            ->get();

        return view('customer.cars.index', compact('cars', 'typeCounts', 'start', 'end', 'type', 'transmission'));
    }
}