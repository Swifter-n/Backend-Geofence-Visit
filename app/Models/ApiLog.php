<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'fetch_time',
        'total_records',
        'success_count',
        'failed_count',
        'status',
        'error_message',
        'execution_time',
    ];

    protected $casts = [
        'fetch_time' => 'datetime',
        'total_records' => 'integer',
        'success_count' => 'integer',
        'failed_count' => 'integer',
        'execution_time' => 'decimal:3',
    ];

    /**
     * Scope untuk filter by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter by date
     */
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('fetch_time', $date);
    }

    /**
     * Get success rate
     */
    public function getSuccessRateAttribute(): float
    {
        if ($this->total_records == 0) {
            return 0;
        }

        return round(($this->success_count / $this->total_records) * 100, 2);
    }
}
