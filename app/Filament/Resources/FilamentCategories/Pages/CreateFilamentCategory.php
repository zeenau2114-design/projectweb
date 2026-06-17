<?php

namespace App\Filament\Resources\FilamentCategories\Pages;

use App\Filament\Resources\FilamentCategories\FilamentCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFilamentCategory extends CreateRecord
{
    protected static string $resource = FilamentCategoryResource::class;
}
