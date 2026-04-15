<?php

namespace App\Filament\Resources\RadiusMapResource\Pages;

use App\Filament\Resources\RadiusMapResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRadiusMap extends EditRecord
{
    protected static string $resource = RadiusMapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
