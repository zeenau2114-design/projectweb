<?php

namespace App\Filament\Resources\FilamentBrands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FilamentBrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Merek')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Merek')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                            ]),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi tentang merek ini')
                            ->rows(3),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('website')
                                    ->label('Website')
                                    ->url()
                                    ->placeholder('https://example.com'),
                                FileUpload::make('logo_path')
                                    ->label('Logo Merek')
                                    ->image()
                                    ->directory('brands')
                                    ->visibility('public')
                                    ->maxSize(5120),
                            ]),
                    ]),
            ]);
    }
}
