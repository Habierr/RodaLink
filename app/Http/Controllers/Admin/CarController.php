<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CarRequest;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    /** READ: list cars with search, type and status filters */
    public function index(Request $request)
    {
        $cars = Car::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('brand', 'like', "%{$q}%")
                        ->orWhere('model', 'like', "%{$q}%")
                        ->orWhere('plate_number', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('transmission'), fn ($query) => $query->where('transmission', $request->transmission))
            ->latest()
            ->paginate(10);

        $cars->appends($request->query());

        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create', ['car' => new Car()]);
    }

    /** CREATE */
    public function store(CarRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('cars', 'public');
        }

        $car = Car::create($data);

        return redirect()->route('admin.cars.index')
            ->with('success', "Car \"{$car->name} ({$car->plate_number})\" added successfully.");
    }

    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    /** UPDATE */
    public function update(CarRequest $request, Car $car)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($car->image) {
                Storage::disk('public')->delete($car->image);
            }
            $data['image'] = $request->file('image')->store('cars', 'public');
        }

        $car->update($data);

        return redirect()->route('admin.cars.index')
            ->with('success', "Car \"{$car->name} ({$car->plate_number})\" updated successfully.");
    }

    /** DELETE: blocked when the car already has bookings */
    public function destroy(Car $car)
    {
        if ($car->bookings()->exists()) {
            return back()->with('error', "Cannot delete {$car->name} because it already has bookings. Set its status to Maintenance instead.");
        }

        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();

        return redirect()->route('admin.cars.index')
            ->with('success', "Car \"{$car->name}\" deleted.");
    }
}