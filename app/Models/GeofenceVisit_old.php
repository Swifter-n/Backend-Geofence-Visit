<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;
use Carbon\Carbon;
use App\Models\VehicleLocation;
use App\Models\RadiusMap;
use App\Models\MasterRute;

// class GeofenceVisitOLD extends Model
// {
//     use Sushi;

//     protected $schema = [
//         'vehicle_id' => 'string',
//         'vehicle_alias' => 'string',
//         'rute_id' => 'string',
//         'gps_time' => 'datetime',
//         'outlet_site_id' => 'string',
//         'outlet_name' => 'string',
//         'delivery_type' => 'string',
//         'is_valid_schedule' => 'boolean',
//         'entry_time' => 'datetime',
//         'exit_time' => 'datetime',
//         'entry_temp' => 'decimal',
//         'exit_temp' => 'decimal',
//         'entry_dist_m' => 'decimal',
//         'min_dist_m' => 'decimal',
//         'duration_min' => 'integer',
//         'status' => 'string',
//     ];

//     public function getRows()
//     {
//         $query = VehicleLocation::orderBy('gps_time', 'asc');
        
//         $vehicles = $query->get()->groupBy('vehicle_id');
//         $radiusMaps = RadiusMap::all();
//         $masterRutes = MasterRute::all()->groupBy('outlet_id');
        
//         $isTodayWeekend = now()->isWeekend();

//         $calculatedVisits = [];

//         foreach ($vehicles as $vId => $locations) {
//             $activeVisits = []; 

//             foreach ($locations as $loc) {
//                 foreach ($radiusMaps as $geofence) {
//                     if (!$geofence->latitude || !$geofence->longitude) {
//                         continue;
//                     }

//                     $distance = $this->haversineGreatCircleDistance(
//                         $loc->latitude,
//                         $loc->longitude,
//                         $geofence->latitude,
//                         $geofence->longitude
//                     );

//                     $isInside = $distance <= $geofence->radius;
//                     $site = $geofence->site;

//                     if ($isInside) {
//                         if (!isset($activeVisits[$site])) {
//                             $deliveryType = null;
//                             $isValidSchedule = 0;
//                             $ruteId = '-';

//                             $schedules = null;
//                             if (isset($masterRutes[$site])) {
//                                 $schedules = $masterRutes[$site];
//                             }

//                             if ($schedules) {
//                                 $foundValid = false;
                                
//                                 foreach ($schedules as $schedule) {
//                                     $type = strtolower($schedule->type_delivery);
                                    
//                                     $isThisScheduleValid = false;
//                                     if ($type === 'weekend') {
//                                         $isThisScheduleValid = $isTodayWeekend;
//                                     } elseif ($type === 'weekday') {
//                                         $isThisScheduleValid = !$isTodayWeekend;
//                                     } else {
//                                         $isThisScheduleValid = true;
//                                     }

//                                     if ($isThisScheduleValid) {
//                                         $deliveryType = $schedule->type_delivery;
//                                         $isValidSchedule = 1;
//                                         $ruteId = $schedule->rute_id;
//                                         $foundValid = true;
//                                         break;
//                                     }
//                                 }

//                                 if (!$foundValid && $schedules->isNotEmpty()) {
//                                     $firstSchedule = $schedules->first();
//                                     $deliveryType = $firstSchedule->type_delivery;
//                                     $ruteId = $firstSchedule->rute_id;
//                                     $isValidSchedule = 0;
//                                 }
//                             }

//                             $activeVisits[$site] = [
//                                 'vehicle_id' => $loc->vehicle_id ?? '-',
//                                 'vehicle_alias' => $loc->alias ?? '-',
//                                 'rute_id' => $ruteId,
//                                 'gps_time' => $loc->gps_time ? Carbon::parse($loc->gps_time)->translatedFormat('d F Y') : null,
//                                 'outlet_site_id' => $site,
//                                 'outlet_name' => $geofence->site_description,
//                                 'delivery_type' => $deliveryType,
//                                 'is_valid_schedule' => $isValidSchedule,
//                                 'entry_time' => $loc->gps_time ? Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s') : null,
//                                 'exit_time' => $loc->gps_time ? Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s') : null,
//                                 'entry_temp' => $loc->temperature1 ?? 0,
//                                 'exit_temp' => $loc->temperature1 ?? 0,
//                                 'entry_dist_m' => round($distance, 2),
//                                 'min_dist_m' => round($distance, 2),
//                                 'duration_min' => 0,
//                                 'status' => 'Masih di outlet'
//                             ];
//                         } else {
//                             $activeVisits[$site]['exit_time'] = Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s');
//                             $activeVisits[$site]['exit_temp'] = $loc->temperature1 ?? 0;
//                             if ($distance < $activeVisits[$site]['min_dist_m']) {
//                                 $activeVisits[$site]['min_dist_m'] = round($distance, 2);
//                             }
//                         }
//                     } else {
//                         if (isset($activeVisits[$site])) {
//                             $visit = $activeVisits[$site];
                            
//                             $visit['exit_time'] = Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s');
//                             $visit['exit_temp'] = $loc->temperature1 ?? 0;

//                             $exitTime = Carbon::parse($visit['exit_time']);
//                             $entryTime = Carbon::parse($visit['entry_time']);
                            
//                             $visit['duration_min'] = $entryTime->diffInMinutes($exitTime);
//                             $visit['status'] = 'Sudah keluar';
                            
//                             $calculatedVisits[] = $visit;
                            
//                             unset($activeVisits[$site]);
//                         }
//                     }
//                 }
//             }

//             foreach ($activeVisits as $site => $visit) {
//                  $exitTime = Carbon::parse($visit['exit_time']);
//                  $entryTime = Carbon::parse($visit['entry_time']);
//                  $visit['duration_min'] = $entryTime->diffInMinutes($exitTime);
//                  $calculatedVisits[] = $visit;
//             }
//         }

        
//         if (empty($calculatedVisits)) {
//             return [[
//                 'vehicle_id' => '0',
//                 'vehicle_alias' => '0',
//                 'rute_id' => '0',
//                 'gps_time' => now()->format('Y-m-d H:i:s'),
//                 'outlet_site_id' => '0',
//                 'outlet_name' => '0',
//                 'delivery_type' => null,
//                 'is_valid_schedule' => 0,
//                 'entry_time' => now()->format('Y-m-d H:i:s'),
//                 'exit_time' => now()->format('Y-m-d H:i:s'),
//                 'entry_temp' => 0,
//                 'exit_temp' => 0,
//                 'entry_dist_m' => 0,
//                 'min_dist_m' => 0,
//                 'duration_min' => 0,
//                 'status' => '0',
//             ]];
//         }

//         return $calculatedVisits;
//     }

//     private function haversineGreatCircleDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000)
//     {
//         $latFrom = deg2rad($latitudeFrom);
//         $lonFrom = deg2rad($longitudeFrom);
//         $latTo = deg2rad($latitudeTo);
//         $lonTo = deg2rad($longitudeTo);

//         $latDelta = $latTo - $latFrom;
//         $lonDelta = $lonTo - $lonFrom;

//         $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
//             cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
//         return $angle * $earthRadius;
//     }
// }
