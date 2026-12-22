<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_cars' => Car::count(),
            'available_cars' => Car::available()->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'awaiting_payment' => Payment::where('status', 'pending_verification')->count(),
        ];

        $latestBookings = Booking::with(['user', 'car', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestBookings'));
    }
}