<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Artisan;
use Filament\Notifications\Notification;
use App\Models\GeofenceVisit;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use Illuminate\Support\Facades\DB;

class GeofenceVisitReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'Geofence Visit Report';
    protected static ?string $title = 'Geofence Visit Report';
    protected static ?string $slug = '';

    protected static string $view = 'filament.pages.geofence-visit-report';

    public function getMaxContentWidth(): MaxWidth|string|null
    {
        return MaxWidth::Full;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                GeofenceVisit::query()->whereIn('id', function ($query) {
                    $query->selectRaw('MAX(id)')
                        ->from('geofence_visits')
                        ->groupBy('vehicle_alias', 'outlet_site_id', DB::raw('DATE(entry_time)'));
                })
            )
            ->poll('60s')
            ->columns([
                TextColumn::make('vehicle_id')
                    ->label('Vehicle ID')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('vehicle_alias')
                    ->label('Vehicle Alias')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('rute_id')
                    ->label('Rute ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('gps_time')
                    ->label('GPS Time')
                    ->date('d F Y')
                    ->sortable(),
                TextColumn::make('outlet_site_id')
                    ->label('Outlet Site ID')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('outlet_name')
                    ->label('Outlet Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('delivery_type')
                    ->label('Delivery Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color('warning')
                    ->sortable(),
                TextColumn::make('entry_time')
                    ->label('Entry Time')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('exit_time')
                    ->label('Exit Time')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('entry_temp')
                    ->label('Entry Temp')
                    ->sortable(),
                TextColumn::make('exit_temp')
                    ->label('Exit Temp')
                    ->sortable(),
                TextColumn::make('entry_dist_m')
                    ->label('Entry Dist (m)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('min_dist_m')
                    ->label('Min Dist (m)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('duration_min')
                    ->label('Duration (Min)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Masih di outlet' => 'success',
                        'Sudah keluar' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Masih di outlet' => 'Masih di outlet',
                        'Sudah keluar' => 'Sudah keluar',
                    ]),
                SelectFilter::make(name: 'vehicle_alias')
                ->options(fn () => GeofenceVisit::query()->pluck('vehicle_alias', 'vehicle_alias')->unique()->filter()->toArray())
                ->label('Vehicle Alias') 
                ->placeholder('Select a Vehicle Alias'),
                SelectFilter::make(name: 'rute_id')
                ->options(fn () => GeofenceVisit::query()->pluck('rute_id', 'rute_id')->unique()->filter()->toArray())
                ->label('Rute ID') 
                ->placeholder('Select a Rute ID'),
                Filter::make('gps_time')
                ->form([
                    DatePicker::make('gps_from'),
                    DatePicker::make('gps_to'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['gps_from'],
                            fn (Builder $query, $date): Builder => $query->whereDate('gps_time', '>=', $date),
                        )
                        ->when(
                            $data['gps_to'],
                            fn (Builder $query, $date): Builder => $query->whereDate('gps_time', '<=', $date),
                        );
                })
                ->indicateUsing(function (array $data): array {
                    $indicators = [];
                    if ($data['gps_from'] ?? null) {
                        $indicators['gps_from'] = 'GPS Time from ' . Carbon::parse($data['gps_from'])->toFormattedDateString();
                    }
                    if ($data['gps_to'] ?? null) {
                        $indicators['gps_to'] = 'GPS Time to ' . Carbon::parse($data['gps_to'])->toFormattedDateString();
                    }
                    return $indicators;
                }),
                SelectFilter::make('delivery_type')
                    ->options([
                        'weekend' => 'Weekend',
                        'weekday' => 'Weekday',
                    ]),
            ])
            ->headerActions([
                ExportAction::make()
            ])
            ->defaultSort('entry_time', 'desc')
            ->striped();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncData')
                ->label('Sync Master Data')
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Sinkronisasi Master Data')
                ->modalDescription('Proses ini akan memperbarui data Delivery Type dan Rute ID pada riwayat kunjungan berdasarkan setting Master Rute terbaru. Lanjutkan?')
                ->modalSubmitActionLabel('Ya, Sinkronisasi')
                ->action(function () {
                    try {
                        Artisan::call('geofence:sync-master');
                        
                        Notification::make()
                            ->title('Sinkronisasi Berhasil')
                            ->body('Data Master Rute berhasil disinkronisasi ke riwayat kunjungan.')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Sinkronisasi Gagal')
                            ->body('Terjadi kesalahan: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
