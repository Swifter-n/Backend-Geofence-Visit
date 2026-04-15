<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'vehicle_alias',
        'vehicle_type',
    ];
    
    public function vehicle_mobiles()
    {
        return $this->hasMany(VehicleMobile::class, 'vehicle_id', 'vehicle_id');
    }
}
