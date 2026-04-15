<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\VehicleLocation;
use App\Models\RadiusMap;
use App\Models\MasterRute;
use App\Models\GeofenceVisit;
use Carbon\Carbon;

class ProcessGeofenceVisits extends Command
{
    protected $signature = 'app:process-geofence';

    private const LAST_PROCESSED_ID_KEY = 'last_processed_vehicle_location_id';

    public function handle()
    {
        $this->info('Starting Geofence Validation Process...');

        $lastProcessedId = cache()->get(self::LAST_PROCESSED_ID_KEY, 0);

        $locations = VehicleLocation::where('id', '>', $lastProcessedId)
                        ->orderBy('id', 'asc')
                        ->limit(5000)
                        ->get();

        if ($locations->isEmpty()) {
            $this->info('No new locations to process.');
            return 0;
        }

        $this->info("Found {$locations->count()} locations to process.");

        $radiusMaps = RadiusMap::all();
        $masterRutes = MasterRute::all()->groupBy('outlet_id');
        $isTodayWeekend = now()->isWeekend();

        $processedCount = 0;
        $highestIdProcessed = $lastProcessedId;

        // Group by vehicle_id to handle active per vehicle
        $locationsByVehicle = $locations->groupBy('vehicle_id');

        foreach ($locationsByVehicle as $vehicleId => $vehicleLocations) {
            foreach ($vehicleLocations as $loc) {
                if ($loc->id > $highestIdProcessed) {
                    $highestIdProcessed = $loc->id;
                }

                foreach ($radiusMaps as $geofence) {
                    if (!$geofence->latitude || !$geofence->longitude) {
                        continue;
                    }

                    $distance = $this->haversineGreatCircleDistance(
                        $loc->latitude,
                        $loc->longitude,
                        $geofence->latitude,
                        $geofence->longitude
                    );

                    $isInside = $distance <= $geofence->radius;
                    $site = $geofence->site;

                    $activeVisit = GeofenceVisit::where('vehicle_id', $vehicleId)
                                        ->where('outlet_site_id', $site)
                                        ->where('status', 'Masih di outlet')
                                        ->first();

                    if ($isInside) {
                        if (!$activeVisit) {
                            $deliveryType = null;
                            $isValidSchedule = 0;
                            $ruteId = '-';

                            $schedules = null;
                            if (isset($masterRutes[$site])) {
                                $schedules = $masterRutes[$site];
                            }

                            if ($schedules) {
                                $foundValid = false;
                                
                                foreach ($schedules as $schedule) {
                                    $type = strtolower($schedule->type_delivery);
                                    
                                    $isThisScheduleValid = false;
                                    if ($type === 'weekend') {
                                        $isThisScheduleValid = $isTodayWeekend;
                                    } elseif ($type === 'weekday') {
                                        $isThisScheduleValid = !$isTodayWeekend;
                                    } else {
                                        $isThisScheduleValid = true;
                                    }

                                    if ($isThisScheduleValid) {
                                        $deliveryType = $schedule->type_delivery;
                                        $isValidSchedule = 1;
                                        $ruteId = $schedule->rute_id;
                                        $foundValid = true;
                                        break;
                                    }
                                }

                                if (!$foundValid && $schedules->isNotEmpty()) {
                                    $firstSchedule = $schedules->first();
                                    $deliveryType = $firstSchedule->type_delivery;
                                    $ruteId = $firstSchedule->rute_id;
                                    $isValidSchedule = 0;
                                }
                            }
                            $entryTimeStr = $loc->gps_time ? Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s') : null;

                            $existingVisitQuery = GeofenceVisit::where('vehicle_id', $loc->vehicle_id ?? '-')
                            ->where('outlet_site_id', $site);
                                
                            if ($entryTimeStr) {
                                $existingVisitQuery->where('entry_time', $entryTimeStr);
                            } else {
                                $existingVisitQuery->whereNull('entry_time');
                            }
                            if(!$existingVisitQuery->exists()) {
                            GeofenceVisit::create([
                                'vehicle_id' => $loc->vehicle_id ?? '-',
                                'vehicle_alias' => $loc->alias ?? '-',
                                'rute_id' => $ruteId,
                                'gps_time' => $loc->gps_time ? Carbon::parse($loc->gps_time) : null,
                                'outlet_site_id' => $site,
                                'outlet_name' => $geofence->site_description,
                                'delivery_type' => $deliveryType,
                                'is_valid_schedule' => $isValidSchedule,
                                // 'entry_time' => $loc->gps_time ? Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s') : null,
                                // 'exit_time' => $loc->gps_time ? Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s') : null,'
                                'entry_time' => $entryTimeStr,
                                'exit_time'=> $entryTimeStr,
                                'entry_temp' => $loc->temperature1 ?? 0,
                                'exit_temp' => $loc->temperature1 ?? 0,
                                'entry_dist_m' => round($distance, 2),
                                'min_dist_m' => round($distance, 2),
                                'duration_min' => 0,
                                'status' => 'Masih di outlet'
                            ]);
                            }
                        } else {
                            $updateData = [
                                'exit_time' => Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s'),
                                'exit_temp' => $loc->temperature1 ?? 0,
                            ];

                            if ($distance < $activeVisit->min_dist_m) {
                                $updateData['min_dist_m'] = round($distance, 2);
                            }

                            $exitTime = Carbon::parse($updateData['exit_time']);
                            $entryTime = Carbon::parse($activeVisit->entry_time);
                            $updateData['duration_min'] = (int) $entryTime->diffInMinutes($exitTime);

                            $activeVisit->update($updateData);
                        }
                    } else {
                        if ($activeVisit) {
                            $updateData = [
                                'exit_time' => Carbon::parse($loc->gps_time)->format('Y-m-d H:i:s'),
                                'exit_temp' => $loc->temperature1 ?? 0,
                                'status' => 'Sudah keluar'
                            ];

                            $exitTime = Carbon::parse($updateData['exit_time']);
                            $entryTime = Carbon::parse($activeVisit->entry_time);
                            $updateData['duration_min'] = (int) $entryTime->diffInMinutes($exitTime);

                            $activeVisit->update($updateData);
                        }
                    }
                } 
                $processedCount++;
            } 
        } 

        cache()->put(self::LAST_PROCESSED_ID_KEY, $highestIdProcessed);

        $this->info("Completed processing {$processedCount} locations. Last ID: {$highestIdProcessed}");
        
        return Command::SUCCESS;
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
