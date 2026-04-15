<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleMobileResource\Pages;
use App\Filament\Resources\VehicleMobileResource\RelationManagers;
use App\Models\VehicleMobile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehicleMobileResource extends Resource
{
    protected static ?string $model = VehicleMobile::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('vehicle_id')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('vehicle_alias')
                    ->maxLength(255),
                Forms\Components\TextInput::make('rute_id')
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('gps_time'),
                Forms\Components\TextInput::make('outlet_site_id')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('outlet_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('delivery_type')
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('entry_time'),
                Forms\Components\DateTimePicker::make('exit_time'),
                Forms\Components\TextInput::make('entry_temp')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('exit_temp')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('vehicle_id')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('vehicle_alias')
                    ->maxLength(255),
                Forms\Components\TextInput::make('rute_id')
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('gps_time'),
                Forms\Components\TextInput::make('outlet_site_id')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('outlet_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('delivery_type')
                    ->maxLength(255),
                Forms\Components\DateTimePicker::make('entry_time'),
                Forms\Components\DateTimePicker::make('exit_time'),
                Forms\Components\TextInput::make('entry_temp')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('exit_temp')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('latitude')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('longitude')
                    ->required()
                    ->numeric(),
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->nullable(),
                Forms\Components\FileUpload::make('photos')
                    ->multiple()
                    ->directory('bongkar_photos'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('vehicle_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle_alias')
                    ->searchable(),
                Tables\Columns\TextColumn::make('rute_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('gps_time')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('outlet_site_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('outlet_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('delivery_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('entry_time')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('exit_time')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('entry_temp')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('exit_temp')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('longitude')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('photos')
                    ->stacked(),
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
            'index' => Pages\ListVehicleMobiles::route('/'),
            'create' => Pages\CreateVehicleMobile::route('/create'),
            'edit' => Pages\EditVehicleMobile::route('/{record}/edit'),
        ];
    }
}
