<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'customer')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('ic_number', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->withCount('bookings')
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.customers.index', compact('customers'));
    }

    /** Full customer details + documents, so the admin can check them before approving */
    public function show(User $customer)
    {
        abort_if($customer->isAdmin(), 404);

        $bookings = $customer->bookings()->with(['car', 'payment'])->latest()->get();

        return view('admin.customers.show', compact('customer', 'bookings'));
    }
}