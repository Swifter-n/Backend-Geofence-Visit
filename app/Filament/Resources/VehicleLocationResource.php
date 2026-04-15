<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleLocationResource\Pages;
use App\Filament\Resources\VehicleLocationResource\RelationManagers;
use App\Models\VehicleLocation;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehicleLocationResource extends Resource
{
    protected static ?string $model = VehicleLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vehicle_id'),
                TextColumn::make('alias'),
                TextColumn::make('gps_time'),
                TextColumn::make('latitude'),
                TextColumn::make('longitude'),
                TextColumn::make('speed'),
                TextColumn::make('course'),
                TextColumn::make('street_name'),
                TextColumn::make('sub_district'),
                TextColumn::make('district'),
                TextColumn::make('city'),
                TextColumn::make('province'),
                TextColumn::make('engine_status'),
                TextColumn::make('ip4_compressor'),
                TextColumn::make('temperature1'),
                TextColumn::make('temperature2'),
                TextColumn::make('rolling_hour_temp1'),
                TextColumn::make('rolling_hour_temp2'),
                TextColumn::make('rolling_hour_min_temp12'),
                TextColumn::make('odo_km'),
                TextColumn::make('odo_hm'),
                TextColumn::make('current_zone_name'),
                TextColumn::make('today_km'),
                TextColumn::make('current_shipment'),
                TextColumn::make('eta_dt'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicleLocations::route('/'),
            'create' => Pages\CreateVehicleLocation::route('/create'),
            'edit' => Pages\EditVehicleLocation::route('/{record}/edit'),
        ];
    }
}
