<?php

namespace App\Repositories\Contracts;

use App\Models\VehicleLocation;
use Illuminate\Support\Collection;

interface VehicleLocationRepositoryInterface
{
    /**
     * Store single vehicle location
     */
    public function store(array $data): ?VehicleLocation;

    /**
     * Store multiple vehicle locations
     */
    public function storeBatch(array $locations): array;

    /**
     * Check if location already exists
     */
    public function exists(string $vehicleId, string $gpsTime): bool;

    /**
     * Get latest locations for all vehicles
     */
    public function getLatestLocations(): Collection;

    /**
     * Get locations by vehicle ID
     */
    public function getByVehicle(string $vehicleId, ?int $limit = null): Collection;

    /**
     * Get locations within date range
     */
    public function getByDateRange(string $startDate, string $endDate): Collection;

    /**
     * Get location count by vehicle
     */
    public function getCountByVehicle(string $vehicleId): int;

    /**
     * Delete old records (specified days)
     */
    public function deleteOldRecords(int $days): int;
}
