<?php

namespace App\Filament\Resources\FilamentCategories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FilamentCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('Contoh: PLA'),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('pla'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi tentang kategori ini')
                            ->rows(3),
                        FileUpload::make('image_path')
                            ->label('Foto Kategori')
                            ->image()
                            ->directory('categories')
                            ->visibility('public')
                            ->maxSize(5120),
                    ]),
            ]);
    }
}
