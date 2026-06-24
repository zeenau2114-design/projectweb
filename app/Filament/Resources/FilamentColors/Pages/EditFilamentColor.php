<?php

namespace App\Filament\Resources\FilamentColors\Pages;

use App\Filament\Resources\FilamentColors\FilamentColorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFilamentColor extends EditRecord
{
    protected static string $resource = FilamentColorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
