<?php

namespace App\Filament\Resources\FilamentBrands\Pages;

use App\Filament\Resources\FilamentBrands\FilamentBrandResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFilamentBrand extends EditRecord
{
    protected static string $resource = FilamentBrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
