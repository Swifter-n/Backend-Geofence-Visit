<?php

namespace App\Filament\Resources\VehicleMobileResource\Pages;

use App\Filament\Resources\VehicleMobileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVehicleMobile extends EditRecord
{
    protected static string $resource = VehicleMobileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
