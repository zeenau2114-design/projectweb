<?php

namespace App\Filament\Resources\FilamentColors\Pages;

use App\Filament\Resources\FilamentColors\FilamentColorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFilamentColors extends ListRecords
{
    protected static string $resource = FilamentColorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
