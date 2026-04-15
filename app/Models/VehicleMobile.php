<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleMobile extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'vehicle_alias',
        'rute_id',
        'gps_time',
        'outlet_site_id',
        'outlet_name',
        'delivery_type',
        'entry_time',
        'exit_time',
        'entry_temp',
        'exit_temp',
        'latitude',
        'longitude',
        'user_id',
        'photos',
    ];

    protected $casts = [
        'photos' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'vehicle_id');
    }
    
}