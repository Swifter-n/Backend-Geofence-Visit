<?php

namespace App\Filament\Resources\MasterRuteResource\Pages;

use App\Filament\Resources\MasterRuteResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use EightyNine\ExcelImport\ExcelImportAction;
use Illuminate\Support\Collection;

class ListMasterRutes extends ListRecords
{
    protected static string $resource = MasterRuteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExcelImportAction::make()
                ->color("primary")
                ->label("Upload Master Rute")
                ->sampleExcel(
                    sampleData: [
                        ['rute_id' => 'T001', 'outlet_id' => '001', 'outlet_desc' => 'Outlet A', 'type_delivery' => 'weekday'],
                        ['rute_id' => 'T002', 'outlet_id' => '002', 'outlet_desc' => 'Outlet B', 'type_delivery' => 'weekend'],
                    ],
                    fileName: 'template_master_rute.xlsx',
                    sampleButtonLabel: 'Download Template',
                    customiseActionUsing: fn ($action) => $action->color('success')->icon('heroicon-m-arrow-down-tray')
                )
                ->processCollectionUsing(function (string $modelClass, Collection $collection) {
                    foreach ($collection as $row) {
                        $data = $row->toArray();
                        if (isset($data['outlet_id']) && $data['outlet_id']) {
                            $modelClass::updateOrCreate(
                                [
                                    'rute_id' => $data['rute_id'] ?? null,
                                    'outlet_id' => $data['outlet_id']
                                ],
                                $data
                            );
                        }
                    }
                    return $collection;
                }),
            Actions\CreateAction::make(),
        ];
    }
}
