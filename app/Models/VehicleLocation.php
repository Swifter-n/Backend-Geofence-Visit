<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'alias',
        'gps_time',
        'latitude',
        'longitude',
        'speed',
        'course',
        'street_name',
        'sub_district',
        'district',
        'city',
        'province',
        'engine_status',
        'ip4_compressor',
        'temperature1',
        'temperature2',
        'rolling_hour_temp1',
        'rolling_hour_temp2',
        'rolling_hour_min_temp12',
        'odo_km',
        'odo_hm',
        'current_zone_name',
        'today_km',
        'current_shipment',
        'eta_dt',
        'raw_data',
    ];

    protected $casts = [
        'gps_time' => 'datetime',
        'eta_dt' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'temperature1' => 'decimal:2',
        'temperature2' => 'decimal:2',
        'rolling_hour_temp1' => 'decimal:2',
        'rolling_hour_temp2' => 'decimal:2',
        'rolling_hour_min_temp12' => 'decimal:2',
        'odo_km' => 'decimal:2',
        'odo_hm' => 'decimal:2',
        'today_km' => 'decimal:2',
        'speed' => 'integer',
        'course' => 'integer',
        'raw_data' => 'array',
    ];

    /**
     * untuk filter by vehicle
     */
    public function scopeByVehicle($query, string $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

    /**
     * untuk filter by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('gps_time', [$startDate, $endDate]);
    }

    /**
     * untuk get latest location per vehicle
     */
    public function scopeLatestPerVehicle($query)
    {
        return $query->whereIn('id', function ($subQuery) {
            $subQuery->selectRaw('MAX(id)')
                ->from('vehicle_locations')
                ->groupBy('vehicle_id');
        });
    }

    /**
     * Get coordinates
     */
    public function getCoordinates(): array
    {
        return [
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
        ];
    }

    /**
     * Format location
     */
    public function getFullLocationAttribute(): string
    {
        $parts = array_filter([
            $this->street_name,
            $this->sub_district,
            $this->district,
            $this->city,
            $this->province,
        ]);

        return implode(', ', $parts);
    }

}
