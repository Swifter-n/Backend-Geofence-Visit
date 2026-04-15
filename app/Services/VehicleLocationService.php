<?php

namespace App\Services;

use App\Repositories\Contracts\ApiLogRepositoryInterface;
use App\Repositories\Contracts\VehicleLocationRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class VehicleLocationService
{
    public function __construct(
        protected VehicleLocationRepositoryInterface $vehicleLocationRepository,
        protected ApiLogRepositoryInterface $apiFetchLogRepository,
        protected SolofleetApiService $solofleetApiService
    ) {}

    /**
     * Fetch and store vehicle locations from API
     */
    public function fetchAndStoreLocations(): array
    {
        $startTime = microtime(true);
        $fetchTime = now();

        Log::info('Starting vehicle location fetch and store process');

        // Fetch data from API
        $apiData = $this->solofleetApiService->fetchVehicleData();

        if (empty($apiData)) {
            Log::warning('No data received from Solofleet API');

            $this->apiFetchLogRepository->create([
                'fetch_time' => $fetchTime,
                'total_records' => 0,
                'success_count' => 0,
                'failed_count' => 0,
                'status' => 'failed',
                'error_message' => 'No data received from API',
                'execution_time' => microtime(true) - $startTime,
            ]);

            return [
                'success' => false,
                'message' => 'No data received from API',
                'total' => 0,
                'stored' => 0,
                'duplicate' => 0,
                'failed' => 0,
            ];
        }

        // Store to database
        $results = $this->vehicleLocationRepository->storeBatch($apiData);

        $executionTime = microtime(true) - $startTime;

        $status = $results['failed'] > 0 ? 'partial' : 'success';

        $this->apiFetchLogRepository->create([
            'fetch_time' => $fetchTime,
            'total_records' => $results['total'],
            'success_count' => $results['success'],
            'failed_count' => $results['failed'],
            'status' => $status,
            'error_message' => $results['failed'] > 0 
                ? "Failed to store {$results['failed']} records" 
                : null,
            'execution_time' => $executionTime,
        ]);

        Log::info('Vehicle location fetch completed', [
            'total' => $results['total'],
            'success' => $results['success'],
            'duplicate' => $results['duplicate'],
            'failed' => $results['failed'],
            'execution_time' => round($executionTime, 3) . 's',
        ]);

        return [
            'success' => true,
            'message' => "Successfully stored {$results['success']} vehicle locations",
            'total' => $results['total'],
            'stored' => $results['success'],
            'duplicate' => $results['duplicate'],
            'failed' => $results['failed'],
            'execution_time' => round($executionTime, 3),
        ];
    }

    /**
     * Get latest locations for all vehicles
     */
    public function getLatestLocations(): Collection
    {
        return $this->vehicleLocationRepository->getLatestLocations();
    }

    /**
     * Get locations by vehicle ID
     */
    public function getLocationsByVehicle(string $vehicleId, ?int $limit = null): Collection
    {
        return $this->vehicleLocationRepository->getByVehicle($vehicleId, $limit);
    }

    /**
     * Get locations within date range
     */
    public function getLocationsByDateRange(string $startDate, string $endDate): Collection
    {
        return $this->vehicleLocationRepository->getByDateRange($startDate, $endDate);
    }

    /**
     * Get vehicle location
     */
    public function getStatistics(): array
    {
        $latestLocations = $this->getLatestLocations();

        return [
            'total_vehicles' => $latestLocations->count(),
            'vehicles_online' => $latestLocations->where('engine_status', 'On')->count(),
            'vehicles_offline' => $latestLocations->where('engine_status', 'Off')->count(),
            'latest_update' => $latestLocations->max('gps_time'),
        ];
    }

    /**
     * Clean old records
     */
    public function cleanOldRecords(int $days = 90): int
    {
        Log::info("Cleaning records older than {$days} days");

        $deletedCount = $this->vehicleLocationRepository->deleteOldRecords($days);

        Log::info("Deleted {$deletedCount} old records");

        return $deletedCount;
    }
}