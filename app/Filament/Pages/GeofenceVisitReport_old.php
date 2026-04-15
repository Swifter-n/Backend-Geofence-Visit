<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use App\Models\GeofenceVisit;

// class GeofenceVisitReportOLD extends Page implements HasTable
// {
//     use InteractsWithTable;

//     protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
//     protected static ?string $navigationLabel = 'Geofence Visit Report';
//     protected static ?string $title = 'Geofence Visit Report';
//     protected static ?string $slug = '';

//     protected static string $view = 'filament.pages.geofence-visit-report';

//     public function table(Table $table): Table
//     {
//         return $table
//             ->query(GeofenceVisit::query())
//             ->poll('60s')
//             ->columns([
//                 TextColumn::make('vehicle_id')
//                     ->label('Vehicle ID')
//                     ->searchable()
//                     ->sortable()
//                     ->badge(),
//                 TextColumn::make('vehicle_alias')
//                     ->label('Vehicle Alias')
//                     ->searchable()
//                     ->sortable(),
//                 TextColumn::make('rute_id')
//                     ->label('Rute ID')
//                     ->searchable()
//                     ->sortable(),
//                 TextColumn::make('gps_time')
//                     ->label('GPS Time')
//                     ->date('d F Y')
//                     ->sortable(),
//                 TextColumn::make('outlet_site_id')
//                     ->label('Outlet Site ID')
//                     ->searchable()
//                     ->sortable(),
//                 TextColumn::make('outlet_name')
//                     ->label('Outlet Name')
//                     ->searchable()
//                     ->sortable(),
//                 TextColumn::make('delivery_type')
//                     ->label('Delivery Type')
//                     ->badge()
//                     ->formatStateUsing(fn (string $state): string => strtoupper($state))
//                     ->color('warning')
//                     ->sortable(),
//                 TextColumn::make('entry_time')
//                     ->label('Entry Time')
//                     ->dateTime()
//                     ->sortable(),
//                 TextColumn::make('exit_time')
//                     ->label('Exit Time')
//                     ->dateTime()
//                     ->sortable(),
//                 TextColumn::make('entry_temp')
//                     ->label('Entry Temp')
//                     ->sortable(),
//                 TextColumn::make('exit_temp')
//                     ->label('Exit Temp')
//                     ->sortable(),
//                 TextColumn::make('entry_dist_m')
//                     ->label('Entry Dist (m)')
//                     ->numeric()
//                     ->sortable(),
//                 TextColumn::make('min_dist_m')
//                     ->label('Min Dist (m)')
//                     ->numeric()
//                     ->sortable(),
//                 TextColumn::make('duration_min')
//                     ->label('Duration (Min)')
//                     ->numeric()
//                     ->sortable(),
//                 TextColumn::make('status')
//                     ->label('Status')
//                     ->badge()
//                     ->color(fn (string $state): string => match ($state) {
//                         'Masih di outlet' => 'success',
//                         'Sudah keluar' => 'info',
//                         default => 'gray',
//                     })
//                     ->sortable(),
//             ])
//             ->filters([
//                 SelectFilter::make('status')
//                     ->options([
//                         'Masih di outlet' => 'Masih di outlet',
//                         'Sudah keluar' => 'Sudah keluar',
//                     ]),
//                 SelectFilter::make('delivery_type')
//                     ->options([
//                         'weekend' => 'Weekend',
//                         'weekday' => 'Weekday',
//                     ]),
//             ])
//             ->defaultSort('entry_time', 'desc')
//             ->striped();
//     }
// }
