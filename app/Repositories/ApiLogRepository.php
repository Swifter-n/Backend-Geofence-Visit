<?php

namespace App\Repositories;


use App\Models\ApiLog;
use App\Repositories\Contracts\ApiLogRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ApiLogRepository implements ApiLogRepositoryInterface
{
    public function __construct(
        protected ApiLog $model
    ) {}

    /**
     * Create new fetch log
     */
    public function create(array $data): ApiLog
    {
        return $this->model->create($data);
    }

    /**
     * Get latest logs
     */
    public function getLatest(int $limit = 10): Collection
    {
        return $this->model
            ->orderBy('fetch_time', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get logs by date
     */
    public function getByDate(string $date): Collection
    {
        return $this->model
            ->byDate($date)
            ->orderBy('fetch_time', 'desc')
            ->get();
    }

    /**
     * Get logs by status
     */
    public function getByStatus(string $status): Collection
    {
        return $this->model
            ->byStatus($status)
            ->orderBy('fetch_time', 'desc')
            ->get();
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        $stats = $this->model
            ->select([
                DB::raw('COUNT(*) as total_fetches'),
                DB::raw('SUM(success_count) as total_success'),
                DB::raw('SUM(failed_count) as total_failed'),
                DB::raw('SUM(total_records) as total_records'),
                DB::raw('AVG(execution_time) as avg_execution_time'),
                DB::raw('MAX(execution_time) as max_execution_time'),
                DB::raw('MIN(execution_time) as min_execution_time'),
            ])
            ->first();

        return [
            'total_fetches' => $stats->total_fetches ?? 0,
            'total_success' => $stats->total_success ?? 0,
            'total_failed' => $stats->total_failed ?? 0,
            'total_records' => $stats->total_records ?? 0,
            'avg_execution_time' => round($stats->avg_execution_time ?? 0, 3),
            'max_execution_time' => round($stats->max_execution_time ?? 0, 3),
            'min_execution_time' => round($stats->min_execution_time ?? 0, 3),
            'success_rate' => $stats->total_records > 0 
                ? round(($stats->total_success / $stats->total_records) * 100, 2) 
                : 0,
        ];
    }
}
