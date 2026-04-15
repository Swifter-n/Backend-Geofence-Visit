<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\VehicleLocation;
use App\Models\RadiusMap;
use App\Models\MasterRute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeofenceVisit extends Model
{
    protected $fillable = [
        'vehicle_id',
        'vehicle_alias',
        'rute_id',
        'gps_time',
        'outlet_site_id',
        'outlet_name',
        'delivery_type',
        'is_valid_schedule',
        'entry_time',
        'exit_time',
        'entry_temp',
        'exit_temp',
        'entry_dist_m',
        'min_dist_m',
        'duration_min',
        'status',
        'is_mobile',
    ];

    protected $casts = [
        'gps_time' => 'datetime',
        'entry_time' => 'datetime',
        'exit_time' => 'datetime',
        'is_valid_schedule' => 'boolean',
        'entry_temp' => 'decimal:2',
        'exit_temp' => 'decimal:2',
        'entry_dist_m' => 'decimal:2',
        'min_dist_m' => 'decimal:2',
        'duration_min' => 'integer',
    ];

    public function vehicle_location(): BelongsTo {
        return $this->belongsTo(VehicleLocation::class);
    }
}
