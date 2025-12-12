<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CountryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/', function () {
    return "welcome";
});

Route::apiResource('/cars', CarController::class);

Route::apiResource('/countries', CountryController::class);




