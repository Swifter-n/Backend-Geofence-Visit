<?php

namespace App\Filament\Resources\MasterRuteResource\Pages;

use App\Filament\Resources\MasterRuteResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMasterRute extends EditRecord
{
    protected static string $resource = MasterRuteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
