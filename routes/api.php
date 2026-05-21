<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CourierController;

Route::apiResource('couriers', CourierController::class);

Route::post('couriers/{courier}/image', [CourierController::class, 'uploadImage'])
    ->name('couriers.upload-image');
