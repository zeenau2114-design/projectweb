<?php

namespace App\Filament\Resources\FilamentCategories\Pages;

use App\Filament\Resources\FilamentCategories\FilamentCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFilamentCategories extends ListRecords
{
    protected static string $resource = FilamentCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
