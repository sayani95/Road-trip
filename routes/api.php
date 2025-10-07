<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoadTripController;

Route::apiResource('roadtrips', RoadTripController::class)->parameters([
    'roadtrips' => 'roadTrip'
]);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
