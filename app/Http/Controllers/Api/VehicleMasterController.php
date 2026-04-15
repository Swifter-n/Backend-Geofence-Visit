<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleMasterController extends Controller
{
    public function index()
    {
        return response()->json(Vehicle::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|unique:vehicles',
            'vehicle_alias' => 'required',
            'vehicle_type' => 'required',
        ]);

        $vehicle = Vehicle::create($request->all());

        return response()->json($vehicle, 201);
    }

    public function show(Vehicle $vehicle)
    {
        return response()->json($vehicle);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'vehicle_id' => 'required|unique:vehicles,vehicle_id,'.$vehicle->id,
            'vehicle_alias' => 'required',
            'vehicle_type' => 'required',
        ]);

        $vehicle->update($request->all());

        return response()->json($vehicle);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return response()->json(['message' => 'Vehicle deleted']);
    }
}
