<?php

use App\Http\Controllers\API\CourierController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['status' => 'Ok.'], 200);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('couriers', CourierController::class);

Route::post('couriers/{courier}/image', [CourierController::class, 'uploadImage']);
Route::delete('couriers/{courier}/image', [CourierController::class, 'deleteImage']);
