<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $totalCars = Car::count();
        $availableCars = Car::where('status', 'available')->count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $totalUsers = User::count();

        $recentBookings = Booking::with('car', 'user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'availableCars',
            'totalBookings',
            'pendingBookings',
            'totalUsers',
            'recentBookings'
        ));
    }

    public function cars()
    {
        $cars = Car::all();
        return view('admin.cars', compact('cars'));
    }

    public function storeCar(Request $request)
    {
        $request->validate([
            'car_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric',
            'transmission' => 'required|string',
            'seats' => 'required|integer',
            'fuel_type' => 'required|string',
            'image' => 'nullable|image',
            'description' => 'nullable|string',
        ]);

        $carData = $request->except('image');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
            $carData['image'] = $imagePath;
        }

        Car::create($carData);

        return redirect()->back()->with('success', 'Car added successfully!');
    }

    public function updateCar(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $request->validate([
            'car_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric',
            'transmission' => 'required|string',
            'status' => 'required|string',
            'seats' => 'required|integer',
            'fuel_type' => 'required|string',
            'image' => 'nullable|image',
            'description' => 'nullable|string',
        ]);

        $carData = $request->except('image');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
            $carData['image'] = $imagePath;
        }

        $car->update($carData);

        return redirect()->back()->with('success', 'Car updated successfully!');
    }

    public function deleteCar($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return redirect()->back()->with('success', 'Car deleted successfully!');
    }

    public function bookings()
    {
        $bookings = Booking::with('car', 'user')->orderBy('created_at', 'desc')->get();
        return view('admin.bookings', compact('bookings'));
    }

    public function approveBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'approved';
        $booking->car->status = 'reserved';
        $booking->save();
        $booking->car->save();

        return redirect()->back()->with('success', 'Booking approved!');
    }

    public function rejectBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'rejected';
        $booking->save();

        return redirect()->back()->with('success', 'Booking rejected!');
    }

    public function completeBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'completed';
        $booking->car->status = 'available';
        $booking->save();
        $booking->car->save();

        return redirect()->back()->with('success', 'Booking completed!');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }
}
