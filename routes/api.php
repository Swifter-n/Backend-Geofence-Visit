<?php

use App\Http\Controllers\Api\MasterDataMobileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserMasterController;
use App\Http\Controllers\Api\VehicleMasterController;
use App\Http\Controllers\Api\VehicleMobileController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function() {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('users', UserMasterController::class);
    Route::apiResource('vehicles', VehicleMasterController::class);

    Route::post('/mobile/check-in', [VehicleMobileController::class, 'checkIn']);
    Route::post('/mobile/check-out', [VehicleMobileController::class, 'checkOut']);
    Route::get('/mobile/master-outlets', [MasterDataMobileController::class, 'getMasterOutlets']);
});
