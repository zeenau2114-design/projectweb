<?php

namespace App\Filament\Resources\FilamentBrands\Pages;

use App\Filament\Resources\FilamentBrands\FilamentBrandResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFilamentBrands extends ListRecords
{
    protected static string $resource = FilamentBrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
