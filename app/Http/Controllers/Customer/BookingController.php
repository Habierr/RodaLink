<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiptRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    /** My bookings */
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()
            ->with(['car', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    /** Booking form for one car */
    public function create(Request $request, Car $car)
    {
        abort_if($car->status !== 'available', 404);

        return view('customer.bookings.create', [
            'car' => $car,
            'start' => $request->query('start'),
            'end' => $request->query('end'),
        ]);
    }

    /** Save the booking and its payment record */
    public function store(StoreBookingRequest $request, Car $car)
    {
        $data = $request->validated();
        $days = Booking::countDays($data['start_date'], $data['end_date']);
        $total = $days * $car->daily_rate;

        $booking = DB::transaction(function () use ($request, $data, $car, $days, $total) {
            $booking = $request->user()->bookings()->create([
                'car_id' => $car->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_days' => $days,
                'total_price' => $total,
                'note' => $data['note'] ?? null,
            ]);

            $payment = [
                'method' => $data['payment_method'],
                'amount' => $total,
                'status' => 'unpaid',
            ];

            // Receipt uploaded together with the booking
            if ($data['payment_method'] === 'online_transfer' && $request->hasFile('receipt')) {
                $payment['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
                $payment['status'] = 'pending_verification';
            }

            $booking->payment()->create($payment);

            return $booking;
        });

        $message = "Booking #{$booking->id} submitted and is now Pending.";
        if ($booking->payment->method === 'online_transfer' && $booking->payment->status === 'unpaid') {
            $message .= ' Upload your payment receipt so the admin can verify it.';
        }

        return redirect()->route('bookings.index')->with('success', $message);
    }

    /** Customer can cancel only their own pending booking */
    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! $booking->canBeCancelled()) {
            return back()->with('error', 'Only pending bookings can be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        if ($booking->payment && $booking->payment->status === 'paid') {
            $booking->payment->update(['status' => 'refunded']);
        }

        return back()->with('success', "Booking #{$booking->id} cancelled.");
    }

    /** Upload receipt page */
    public function receipt(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if (! $this->canUploadReceipt($booking)) {
            return redirect()->route('bookings.index')->with('error', 'This booking does not need a receipt upload.');
        }

        $booking->load(['car', 'payment']);

        return view('customer.bookings.receipt', compact('booking'));
    }

    public function storeReceipt(ReceiptRequest $request, Booking $booking)
    {
        if (! $this->canUploadReceipt($booking)) {
            return redirect()->route('bookings.index')->with('error', 'This booking does not need a receipt upload.');
        }

        $payment = $booking->payment;

        // Replace an older receipt if the customer uploads again
        if ($payment->receipt_path) {
            Storage::disk('public')->delete($payment->receipt_path);
        }

        $payment->update([
            'reference' => $request->reference,
            'receipt_path' => $request->file('receipt')->store('receipts', 'public'),
            'status' => 'pending_verification',
        ]);

        return redirect()->route('bookings.index')
            ->with('success', "Receipt for booking #{$booking->id} uploaded. Payment is now Pending verification.");
    }

    private function canUploadReceipt(Booking $booking): bool
    {
        return $booking->status === 'pending'
            && $booking->payment
            && $booking->payment->method === 'online_transfer'
            && in_array($booking->payment->status, ['unpaid', 'pending_verification']);
    }
}