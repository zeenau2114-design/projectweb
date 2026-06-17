<?php

namespace App\Filament\Resources\FilamentCategories\Pages;

use App\Filament\Resources\FilamentCategories\FilamentCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFilamentCategory extends EditRecord
{
    protected static string $resource = FilamentCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
