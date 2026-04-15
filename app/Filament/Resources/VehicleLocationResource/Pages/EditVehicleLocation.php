<?php

namespace App\Filament\Resources\VehicleLocationResource\Pages;

use App\Filament\Resources\VehicleLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVehicleLocation extends EditRecord
{
    protected static string $resource = VehicleLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
