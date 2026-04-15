<?php

namespace App\Filament\Resources\VehicleMobileResource\Pages;

use App\Filament\Resources\VehicleMobileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVehicleMobiles extends ListRecords
{
    protected static string $resource = VehicleMobileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
