<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::where('status', 'available')->get();
        return view('cars.index', compact('cars'));
    }

    public function show($id)
    {
        $car = Car::findOrFail($id);
        return view('cars.show', compact('car'));
    }

    public function search(Request $request)
    {
        $query = Car::where('status', 'available');

        if ($request->brand) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->transmission) {
            $query->where('transmission', $request->transmission);
        }

        $cars = $query->get();
        return view('cars.index', compact('cars'));
    }
}
