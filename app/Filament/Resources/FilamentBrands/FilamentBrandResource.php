<?php

namespace App\Filament\Resources\FilamentBrands;

use App\Filament\Resources\FilamentBrands\Pages\CreateFilamentBrand;
use App\Filament\Resources\FilamentBrands\Pages\EditFilamentBrand;
use App\Filament\Resources\FilamentBrands\Pages\ListFilamentBrands;
use App\Filament\Resources\FilamentBrands\Schemas\FilamentBrandForm;
use App\Filament\Resources\FilamentBrands\Tables\FilamentBrandsTable;
use App\Models\FilamentBrand;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FilamentBrandResource extends Resource
{
    protected static ?string $model = FilamentBrand::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FilamentBrandForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FilamentBrandsTable::configure($table);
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
            'index' => ListFilamentBrands::route('/'),
            'create' => CreateFilamentBrand::route('/create'),
            'edit' => EditFilamentBrand::route('/{record}/edit'),
        ];
    }
}
