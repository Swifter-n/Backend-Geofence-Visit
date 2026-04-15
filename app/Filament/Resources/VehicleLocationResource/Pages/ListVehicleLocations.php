<?php

namespace App\Filament\Resources\VehicleLocationResource\Pages;

use App\Filament\Resources\VehicleLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;


class ListVehicleLocations extends ListRecords
{
    protected static string $resource = VehicleLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
