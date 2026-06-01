<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create($carId)
    {
        $car = Car::findOrFail($carId);
        return view('booking.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'pickup_date' => 'required|date|after:today',
            'return_date' => 'required|date|after:pickup_date',
            'payment_method' => 'required|string',
            'car_id' => 'required|exists:cars,id',
        ]);

        $car = Car::findOrFail($request->car_id);

        $booking = Booking::create([
            'user_id' => Auth::id() ?? null,
            'car_id' => $request->car_id,
            'full_name' => $request->full_name,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'pickup_date' => $request->pickup_date,
            'return_date' => $request->return_date,
            'payment_method' => $request->payment_method,
            'total_amount' => $car->price * ($request->pickup_date->diffInDays($request->return_date) + 1),
            'status' => 'pending',
        ]);

        return redirect()->route('booking.confirmation', $booking->id)
            ->with('success', 'Booking submitted successfully!');
    }

    public function confirmation($id)
    {
        $booking = Booking::with('car')->findOrFail($id);
        return view('booking.confirmation', compact('booking'));
    }

    public function myBookings()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $bookings = Auth::user()->bookings()->with('car')->get();
        return view('booking.my-bookings', compact('bookings'));
    }
}
