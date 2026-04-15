<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VehicleLocation;
use App\Models\RadiusMap;
use App\Models\MasterRute;

class GeofenceController extends Controller
{
    public function index()
    {
        // Get latest locations per vehicle
        $vehicles = VehicleLocation::latestPerVehicle()->get();
        $radiusMaps = RadiusMap::all();
        $masterRutes = MasterRute::all()->groupBy('outlet_id');

        $vehicleData = [];

        // Check if today is weekend
        $isTodayWeekend = now()->isWeekend();

        foreach ($vehicles as $vehicle) {
            $isInside = false;
            $matchedGeofence = null;
            $deliveryType = null;
            $isValidSchedule = null;
            $distanceToGeofence = null;

            foreach ($radiusMaps as $geofence) {
                if (!$geofence->latitude || !$geofence->longitude) {
                    continue;
                }

                $distance = $this->haversineGreatCircleDistance(
                    $vehicle->latitude,
                    $vehicle->longitude,
                    $geofence->latitude,
                    $geofence->longitude
                );

                
                if ($distance <= $geofence->radius) {
                    $isInside = true;
                    $matchedGeofence = $geofence;
                    $distanceToGeofence = round($distance, 2);

                    // Melakukan mapping ke master_rutes melalui site (site ke outlet_id)
                    if (isset($masterRutes[$geofence->site])) {
                        $schedules = $masterRutes[$geofence->site];
                        $foundValid = false;
                        
                        foreach ($schedules as $schedule) {
                            $type = strtolower($schedule->type_delivery);
                            
                            // Check if this schedule matches today
                            $isThisScheduleValid = false;
                            if ($type === 'weekend') {
                                $isThisScheduleValid = $isTodayWeekend;
                            } elseif ($type === 'weekday') {
                                $isThisScheduleValid = !$isTodayWeekend;
                            } else {
                                $isThisScheduleValid = true;
                            }

                            // If we find a valid schedule for today
                            if ($isThisScheduleValid) {
                                $deliveryType = $schedule->type_delivery;
                                $isValidSchedule = true;
                                $foundValid = true;
                                break;
                            }
                        }

                        if (!$foundValid && $schedules->isNotEmpty()) {
                            $deliveryType = $schedules->first()->type_delivery;
                            $isValidSchedule = false;
                        }

                    } else {

                        $deliveryType = null;
                        $isValidSchedule = null;
                    }
                    
                    break;
                }
            }

            $vehicleData[] = [
                'vehicle_id' => $vehicle->vehicle_id,
                'alias' => $vehicle->alias,
                'latitude' => $vehicle->latitude,
                'longitude' => $vehicle->longitude,
                'gps_time' => $vehicle->gps_time ? $vehicle->gps_time->format('Y-m-d H:i:s') : null,
                'is_inside' => $isInside,
                'geofence_site' => $matchedGeofence ? $matchedGeofence->site : null,
                'geofence_desc' => $matchedGeofence ? $matchedGeofence->site_description : null,
                'distance_meters' => $distanceToGeofence,
                'delivery_type' => $deliveryType,
                'is_valid_schedule' => $isValidSchedule,
                'speed' => $vehicle->speed
            ];
        }

        return view('geofence.index', compact('vehicleData', 'radiusMaps'));
    }

    private function haversineGreatCircleDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000)
    {
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        return $angle * $earthRadius;
    }
}
