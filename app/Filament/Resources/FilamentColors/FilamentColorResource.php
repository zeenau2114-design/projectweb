<?php

namespace App\Filament\Resources\FilamentColors;

use App\Filament\Resources\FilamentColors\Pages\CreateFilamentColor;
use App\Filament\Resources\FilamentColors\Pages\EditFilamentColor;
use App\Filament\Resources\FilamentColors\Pages\ListFilamentColors;
use App\Filament\Resources\FilamentColors\Schemas\FilamentColorForm;
use App\Filament\Resources\FilamentColors\Tables\FilamentColorsTable;
use App\Models\FilamentColor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FilamentColorResource extends Resource
{
    protected static ?string $model = FilamentColor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FilamentColorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FilamentColorsTable::configure($table);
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
            'index' => ListFilamentColors::route('/'),
            'create' => CreateFilamentColor::route('/create'),
            'edit' => EditFilamentColor::route('/{record}/edit'),
        ];
    }
}
