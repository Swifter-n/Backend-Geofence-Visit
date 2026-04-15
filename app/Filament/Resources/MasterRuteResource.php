<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasterRuteResource\Pages;
use App\Filament\Resources\MasterRuteResource\RelationManagers;
use App\Models\MasterRute;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;

class MasterRuteResource extends Resource
{
    protected static ?string $model = MasterRute::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('rute_id')->required(),
                TextInput::make('outlet_id')->required(),
                TextInput::make('outlet_desc')->required(),
                Select::make('type_delivery')
                ->options([
                    'weekend' => 'Weekend',
                    'weekday' => 'Weekday',
                ])
                ->native(false)
                        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('rute_id')->searchable()
                    ->sortable(),
                TextColumn::make('outlet_id')->searchable()
                    ->sortable(),
                TextColumn::make('outlet_desc')->searchable()
                    ->sortable(),
                TextColumn::make(name: 'type_delivery')->searchable()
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
            'index' => Pages\ListMasterRutes::route('/'),
            'create' => Pages\CreateMasterRute::route('/create'),
            'edit' => Pages\EditMasterRute::route('/{record}/edit'),
        ];
    }
}
