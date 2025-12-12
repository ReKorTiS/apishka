<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = ['Lamborghini', 'Kia', 'Mercedes'];
        return response()->json([
            'message' => 'Car list',
            'data' => ['cars' => $cars],
            'error' => false,
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        $car = $request->input('name');

        return response()->json([
            'message' => "Car created successfully",
            'data' => ['car' => $car],
        ], 201);
    }

    public function show($car)
    {
        return response()->json([
            'message' => 'Car found successfully',
            'data' => ['car' => $car],
        ], 200);
    }

    public function update(Request $request, $car)
    {
        return response()->json([
            'message' => "$car updated successfully",
        ], 200);
    }

    public function destroy($car)
    {
        return response()->json([
            'message' => "$car deleted successfully",
        ], 200);
    }
}
