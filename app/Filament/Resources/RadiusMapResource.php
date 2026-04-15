<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RadiusMapResource\Pages;
use App\Filament\Resources\RadiusMapResource\RelationManagers;
use App\Models\RadiusMap;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;

class RadiusMapResource extends Resource
{
    protected static ?string $model = RadiusMap::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('site')->required(),
                TextInput::make('site_description')->required(),
                TextInput::make('radius')->required(),
                TextInput::make('latitude')->required(),
                TextInput::make('longitude')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('site')->searchable()
                    ->sortable(),
                TextColumn::make('site_description')->searchable()
                    ->sortable(),
                TextColumn::make('radius')->searchable()
                    ->sortable(),
                TextColumn::make('latitude')->searchable()
                    ->sortable(),
                TextColumn::make('longitude')->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                ExportAction::make()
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
            'index' => Pages\ListRadiusMaps::route('/'),
            'create' => Pages\CreateRadiusMap::route('/create'),
            'edit' => Pages\EditRadiusMap::route('/{record}/edit'),
        ];
    }
}
