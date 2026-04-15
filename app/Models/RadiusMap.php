<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RadiusMap extends Model
{
    use HasFactory;

    protected $fillable = [
        "site",
        "site_description",
        "radius",
        "latitude",
        "longitude",
    ];

    public function masterRute()
    {
        return $this->hasOne(MasterRute::class, 'outlet_id', 'site');
    }

}
