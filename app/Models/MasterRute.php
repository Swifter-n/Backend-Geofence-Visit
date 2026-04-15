<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;

class MasterRute extends Model
{
    use HasFactory;

    protected $fillable = [
        'rute_id',
        'outlet_id',
        'outlet_desc',
        'type_delivery',
        ];

    public function radiusMap()
    {
        return $this->belongsTo(RadiusMap::class, 'site', 'outlet_id');
    }

}


