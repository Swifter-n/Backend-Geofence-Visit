<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeofenceController;

Route::get('/geofence', [GeofenceController::class, 'index'])->name('geofence.index');

Route::get('/', function () {
    return redirect('/geofence');
});
