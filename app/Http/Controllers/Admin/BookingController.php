<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('status', 'all');

        $bookings = Booking::with(['user', 'car', 'payment'])
            ->when($tab === 'closed', fn ($q) => $q->whereIn('status', ['rejected', 'cancelled']))
            ->when(in_array($tab, ['pending', 'approved', 'returned']), fn ($q) => $q->where('status', $tab))
            ->latest()
            ->paginate(10)
            ->appends(['status' => $tab]);

        $counts = Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $tabs = [
            'all' => ['All', $counts->sum()],
            'pending' => ['Pending', $counts['pending'] ?? 0],
            'approved' => ['Approved', $counts['approved'] ?? 0],
            'returned' => ['Returned', $counts['returned'] ?? 0],
            'closed' => ['Rejected / cancelled', ($counts['rejected'] ?? 0) + ($counts['cancelled'] ?? 0)],
        ];

        return view('admin.bookings.index', compact('bookings', 'tabs', 'tab'));
    }

    /** Online transfer: admin checks the receipt and marks it paid */
    public function verifyPayment(Booking $booking)
    {
        $payment = $booking->payment;

        if (! $payment || $payment->status !== 'pending_verification') {
            return back()->with('error', "Booking #{$booking->id} has no receipt waiting for verification.");
        }

        $payment->update(['status' => 'paid', 'paid_at' => now()]);

        return back()->with('success', "Payment for booking #{$booking->id} verified.");
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', "Only pending bookings can be approved.");
        }

        if (! $booking->payment || ! $booking->payment->allowsApproval()) {
            return back()->with('error', "Verify the payment for booking #{$booking->id} before approving it.");
        }

        $booking->update(['status' => 'approved']);

        return back()->with('success', "Booking #{$booking->id} approved.");
    }

    public function reject(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', "Only pending bookings can be rejected.");
        }

        $booking->update(['status' => 'rejected']);

        if ($booking->payment && $booking->payment->status === 'paid') {
            $booking->payment->update(['status' => 'refunded']);
        }

        return back()->with('success', "Booking #{$booking->id} rejected.");
    }

    public function markReturned(Booking $booking)
    {
        if ($booking->status !== 'approved') {
            return back()->with('error', "Only approved bookings can be marked as returned.");
        }

        $booking->update(['status' => 'returned']);

        // Cash is collected at pick-up, so it is paid by the time the car comes back
        if ($booking->payment && $booking->payment->method === 'cash' && $booking->payment->status === 'unpaid') {
            $booking->payment->update(['status' => 'paid', 'paid_at' => now()]);
        }

        return back()->with('success', "Booking #{$booking->id} marked as returned.");
    }
}