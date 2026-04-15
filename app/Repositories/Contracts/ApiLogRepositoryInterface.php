<?php

namespace App\Repositories\Contracts;

use App\Models\ApiLog;
use Illuminate\Support\Collection;

interface ApiLogRepositoryInterface
{
    /**
     * Create new fetch log
     */
    public function create(array $data): ApiLog;

    /**
     * Get latest logs
     */
    public function getLatest(int $limit = 10): Collection;

    /**
     * Get logs by date
     */
    public function getByDate(string $date): Collection;

    /**
     * Get logs by status
     */
    public function getByStatus(string $status): Collection;

    /**
     * Get statistics
     */
    public function getStatistics(): array;
}
