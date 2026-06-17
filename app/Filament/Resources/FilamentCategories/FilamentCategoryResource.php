<?php

namespace App\Filament\Resources\FilamentCategories;

use App\Filament\Resources\FilamentCategories\Pages\CreateFilamentCategory;
use App\Filament\Resources\FilamentCategories\Pages\EditFilamentCategory;
use App\Filament\Resources\FilamentCategories\Pages\ListFilamentCategories;
use App\Filament\Resources\FilamentCategories\Schemas\FilamentCategoryForm;
use App\Filament\Resources\FilamentCategories\Tables\FilamentCategoriesTable;
use App\Models\FilamentCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FilamentCategoryResource extends Resource
{
    protected static ?string $model = FilamentCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FilamentCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FilamentCategoriesTable::configure($table);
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
            'index' => ListFilamentCategories::route('/'),
            'create' => CreateFilamentCategory::route('/create'),
            'edit' => EditFilamentCategory::route('/{record}/edit'),
        ];
    }
}
