<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\GeofenceVisit;
use App\Models\MasterRute;
use App\Models\RadiusMap;
use App\Models\VehicleLocation;

class SyncGeofenceMasterData extends Command
{
    protected $signature = 'geofence:sync-master';

    public function handle()
    {
        $this->info('Starting Master Data Sync');

        $masterRutes = MasterRute::all()->groupBy('outlet_id');
        $radiusMaps = RadiusMap::all()->keyBy('site');
        
        $visits = GeofenceVisit::all();
        $updatedCount = 0;

        foreach ($visits as $visit) {
            $site = $visit->outlet_site_id;
            
            $isTodayWeekend = $visit->entry_time->isWeekend();
            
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

            $hasChanges = false;
            if ($visit->rute_id !== $ruteId) { $visit->rute_id = $ruteId; $hasChanges = true; }
            if ($visit->delivery_type !== $deliveryType) { $visit->delivery_type = $deliveryType; $hasChanges = true; }
            if ($visit->is_valid_schedule !== (bool)$isValidSchedule) { $visit->is_valid_schedule = $isValidSchedule; $hasChanges = true; }

            if (isset($radiusMaps[$site])) {
                $siteDescription = $radiusMaps[$site]->site_description;
                if ($visit->outlet_name !== $siteDescription) {
                    $visit->outlet_name = $siteDescription;
                    $hasChanges = true;
                }
            }
            
            if ($hasChanges) {
                $visit->save();
                $updatedCount++;
            }
        }

        $this->info("Completed Master Data Sync. Successfully updated {$updatedCount} visit records.");
        return Command::SUCCESS;
    }
}
