<?php

namespace App\Repositories;

use App\Models\VehicleLocation;
use App\Repositories\Contracts\VehicleLocationRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VehicleLocationRepository implements VehicleLocationRepositoryInterface
{
    public function __construct(
        protected VehicleLocation $model
    ) {}


    public function store(array $data): ?VehicleLocation
    {
        try {
            // Check if already exists to prevent duplicate
            if ($this->exists($data['vehicle_id'], $data['gps_time'])) {
                Log::debug('Location already exists', [
                    'vehicle_id' => $data['vehicle_id'],
                    'gps_time' => $data['gps_time'],
                ]);
                return null;
            }

            return $this->model->create($data);
        } catch (\Exception $e) {
            Log::error('Error storing vehicle location', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            return null;
        }
    }

    /**
     * Store multiple vehicle locations in batch
     */
    public function storeBatch(array $locations): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'duplicate' => 0,
            'total' => count($locations),
        ];

        DB::transaction(function () use ($locations, &$results) {
            foreach ($locations as $locationData) {
                // Transform API data to database format
                $data = $this->transformApiData($locationData);

                // Check if exists
                if ($this->exists($data['vehicle_id'], $data['gps_time'])) {
                    $results['duplicate']++;
                    continue;
                }

                // Store
                $location = $this->store($data);

                if ($location) {
                    $results['success']++;
                } else {
                    $results['failed']++;
                }
            }
        });

        return $results;
    }

    protected function transformApiData(array $apiData): array
    {
        return [
            'vehicle_id' => $apiData['vehicleid'],
            'alias' => $apiData['alias'],
            'gps_time' => $apiData['gpstime'],
            'latitude' => $apiData['latitude'],
            'longitude' => $apiData['longtitude'],
            'speed' => $apiData['speed'],
            'course' => $apiData['course'],
            'street_name' => $apiData['streetName'] ?? null,
            'sub_district' => $apiData['subDistrict'] ?? null,
            'district' => $apiData['district'] ?? null,
            'city' => $apiData['city'] ?? null,
            'province' => $apiData['province'] ?? null,
            'engine_status' => $apiData['engineStatus'] ?? null,
            'ip4_compressor' => $apiData['iP4Compressor'] ?? null,
            'temperature1' => $apiData['temperature1'] ?? null,
            'temperature2' => $apiData['temperature2'] ?? null,
            'rolling_hour_temp1' => $apiData['rollinghourtemp1'] ?? null,
            'rolling_hour_temp2' => $apiData['rollinghourtemp2'] ?? null,
            'rolling_hour_min_temp12' => $apiData['rollinghourmintemp12'] ?? null,
            'odo_km' => $apiData['odokm'] ?? null,
            'odo_hm' => $apiData['odohm'] ?? null,
            'current_zone_name' => $apiData['currentzonename'] ?? null,
            'today_km' => $apiData['todaykm'] ?? null,
            'current_shipment' => $apiData['currentshipment'] ?? null,
            'eta_dt' => $apiData['eta_dt'] ?? null,
            'raw_data' => $apiData,
        ];
    }

    /**
     * Check if location already exists
     */
    public function exists(string $vehicleId, string $gpsTime): bool
    {
        return $this->model
            ->where('vehicle_id', $vehicleId)
            ->where('gps_time', $gpsTime)
            ->exists();
    }

    /**
     * Get latest locations for all vehicles
     */
    public function getLatestLocations(): Collection
    {
        return $this->model
            ->latestPerVehicle()
            ->orderBy('gps_time', 'desc')
            ->get();
    }

    /**
     * Get locations by vehicle ID
     */
    public function getByVehicle(string $vehicleId, ?int $limit = null): Collection
    {
        $query = $this->model
            ->byVehicle($vehicleId)
            ->orderBy('gps_time', 'desc');

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Get locations within date range
     */
    public function getByDateRange(string $startDate, string $endDate): Collection
    {
        return $this->model
            ->byDateRange($startDate, $endDate)
            ->orderBy('gps_time', 'desc')
            ->get();
    }

    /**
     * Get location count by vehicle
     */
    public function getCountByVehicle(string $vehicleId): int
    {
        return $this->model
            ->byVehicle($vehicleId)
            ->count();
    }

    /**
     * Delete old records (specified days)
     */
    public function deleteOldRecords(int $days): int
    {
        $cutoffDate = now()->subDays($days);

        return $this->model
            ->where('gps_time', '<', $cutoffDate)
            ->delete();
    }
}
