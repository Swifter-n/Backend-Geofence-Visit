<?php

namespace App\Filament\Resources\RadiusMapResource\Pages;

use App\Filament\Resources\RadiusMapResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use EightyNine\ExcelImport\ExcelImportAction;
use Illuminate\Support\Collection;

class ListRadiusMaps extends ListRecords
{
    protected static string $resource = RadiusMapResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExcelImportAction::make()
                ->color("primary")
                ->label("Upload Radius Map")
                ->sampleExcel(
                    sampleData: [
                        ['site' => '001', 'site_description' => 'Outlet A', 'radius' => 50, 'latitude' => -6.200000, 'longitude' => 106.816666],
                        ['site' => '002', 'site_description' => 'Outlet B', 'radius' => 100, 'latitude' => -6.300000, 'longitude' => 106.916666],
                    ],
                    fileName: 'template_radius_map.xlsx',
                    sampleButtonLabel: 'Download Template',
                    customiseActionUsing: fn ($action) => $action->color('success')->icon('heroicon-m-arrow-down-tray')
                )
                ->processCollectionUsing(function (string $modelClass, Collection $collection) {
                    foreach ($collection as $row) {
                        $data = $row->toArray();
                        if (isset($data['site']) && $data['site']) {
                            $modelClass::updateOrCreate(
                                ['site' => $data['site']],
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
