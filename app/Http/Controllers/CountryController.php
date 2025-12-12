<?php

namespace App\Http\Controllers;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = ['Russia', 'Japan', 'France'];
        return response()->json([
            'message' => 'Country list',
            'data' => ['countries' => $countries],
            'error' => false
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        $country = $request->input('name');

        return response()->json([
            'message' => "Country created successfully",
            'data' => ['country' => $country]
        ], 201);
    }

    public function show($country)
    {
        return response()->json([
            'message' => 'Country found successfully',
            'data' => ['country' => $country]
        ], 200);
    }

    public function update(Request $request, $country)
    {
        return response()->json([
            'message' => "$country updated successfully"
        ], 200);
    }

    public function destroy($country)
    {
        return response()->json([
            'message' => "$country deleted successfully"
        ], 200);
    }
}
