<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VehicleMobile;
use App\Models\GeofenceVisit;
use App\Models\RadiusMap;
use App\Models\MasterRute;
use Carbon\Carbon;

class VehicleMobileController extends Controller
{
    public function checkIn(Request $request)
    {
        $data = $this->validateInput($request);
        $data['gps_time'] = $request->gps_time ? Carbon::parse($request->gps_time) : now();
        $data['entry_time'] = $data['gps_time'];
        
        $data['user_id'] = $request->user() ? $request->user()->id : null;
        
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('bongkar_photos', 'public');
                $photoPaths[] = $path;
            }
        }
        $data['photos'] = !empty($photoPaths) ? $photoPaths : null;

        $mobile = VehicleMobile::create($data);

        return $this->processVisit($mobile, 'in');
    }

    public function checkOut(Request $request)
    {
        $data = $this->validateInput($request);
        $data['gps_time'] = $request->gps_time ? Carbon::parse($request->gps_time) : now();
        $data['exit_time'] = $data['gps_time'];

        $mobile = VehicleMobile::create($data);

        return $this->processVisit($mobile, 'out');
    }

    private function validateInput(Request $request)
    {
        return $request->validate([
            'vehicle_id' => 'required',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'outlet_site_id' => 'required',
            'vehicle_alias' => 'nullable',
            'rute_id' => 'nullable',
            'outlet_name' => 'nullable',
            'delivery_type' => 'nullable',
            'entry_temp' => 'nullable|numeric',
            'exit_temp' => 'nullable|numeric',
            'photos' => 'nullable|array',
            'photos.*' => 'image|max:10240',
        ]);
    }

    private function processVisit(VehicleMobile $mobile, $type)
    {
        $geofence = RadiusMap::where('site', $mobile->outlet_site_id)->first();
        if (!$geofence || !$geofence->latitude || !$geofence->longitude) {
            return response()->json(['error' => 'Geofence target site not found'], 404);
        }

        $distance = $this->haversineGreatCircleDistance(
            $mobile->latitude,
            $mobile->longitude,
            $geofence->latitude,
            $geofence->longitude
        );

        $isInside = $distance <= $geofence->radius;

        if (!$isInside) {
             return response()->json(['error' => 'You are outside the geofence radius'], 400);
        }

        $masterRutes = MasterRute::where('outlet_id', $mobile->outlet_site_id)->get();
        $isTodayWeekend = now()->isWeekend();
        
        $deliveryType = $mobile->delivery_type;
        $isValidSchedule = 0;
        $ruteId = $mobile->rute_id ?? '-';

        if ($masterRutes->isNotEmpty()) {
             $foundValid = false;
             foreach ($masterRutes as $schedule) {
                 $sType = strtolower($schedule->type_delivery);
                 $isThisScheduleValid = ($sType === 'weekend' && $isTodayWeekend) || 
                                        ($sType === 'weekday' && !$isTodayWeekend) || 
                                        ($sType !== 'weekend' && $sType !== 'weekday');
                                        
                 if ($isThisScheduleValid) {
                     $deliveryType = $schedule->type_delivery;
                     $isValidSchedule = 1;
                     $ruteId = $schedule->rute_id;
                     $foundValid = true;
                     break;
                 }
             }

             if (!$foundValid) {
                  $firstSchedule = $masterRutes->first();
                  $deliveryType = $firstSchedule->type_delivery;
                  $ruteId = $firstSchedule->rute_id;
                  $isValidSchedule = 0;
             }
        }

        $visit = GeofenceVisit::where('vehicle_id', $mobile->vehicle_id)
                    ->where('outlet_site_id', $mobile->outlet_site_id)
                    ->where('status', 'Masih di outlet')
                    ->first();
                    
        if ($type === 'in') {
             if (!$visit) {
                 $visit = GeofenceVisit::create([
                     'vehicle_id' => $mobile->vehicle_id,
                     'vehicle_alias' => $mobile->vehicle_alias ?? '-',
                     'rute_id' => $ruteId,
                     'gps_time' => $mobile->gps_time,
                     'outlet_site_id' => $mobile->outlet_site_id,
                     'outlet_name' => $geofence->site_description,
                     'delivery_type' => $deliveryType,
                     'is_valid_schedule' => $isValidSchedule,
                     'entry_time' => $mobile->entry_time,
                     'exit_time' => $mobile->entry_time,
                     'entry_temp' => $mobile->entry_temp ?? 0,
                     'exit_temp' => $mobile->entry_temp ?? 0,
                     'entry_dist_m' => round($distance, 2),
                     'min_dist_m' => round($distance, 2),
                     'duration_min' => 0,
                     'status' => 'Masih di outlet',
                     'is_mobile' => true,
                 ]);
             } else {
                 return response()->json(['message' => 'Already checked in', 'data' => $visit]);
             }
             return response()->json(['message' => 'Check in successful', 'data' => $visit]);
        } else {
             if ($visit) {
                  $exitTime = Carbon::parse($mobile->exit_time);
                  $entryTime = Carbon::parse($visit->entry_time);
                  $duration = (int) $entryTime->diffInMinutes($exitTime);
                  
                  $minDist = min($visit->min_dist_m, round($distance, 2));

                  $visit->update([
                      'exit_time' => $exitTime,
                      'exit_temp' => $mobile->exit_temp ?? $visit->exit_temp,
                      'min_dist_m' => $minDist,
                      'duration_min' => $duration,
                      'status' => 'Sudah keluar',
                      'is_mobile' => true
                  ]);
                  return response()->json(['message' => 'Check out successful', 'data' => $visit]);
             }

             return response()->json(['error' => 'No active visit found for this checkout'], 400);
        }
    }

    private function haversineGreatCircleDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000)
    {
        $latFrom = deg2rad((float)$latitudeFrom);
        $lonFrom = deg2rad((float)$longitudeFrom);
        $latTo = deg2rad((float)$latitudeTo);
        $lonTo = deg2rad((float)$longitudeTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
            
        return $angle * $earthRadius;
    }
}
