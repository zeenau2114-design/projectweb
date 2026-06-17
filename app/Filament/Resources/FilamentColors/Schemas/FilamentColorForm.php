<?php

namespace App\Filament\Resources\FilamentColors\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FilamentColorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Warna')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Warna')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->placeholder('Contoh: Putih'),
                                ColorPicker::make('hex_code')
                                    ->label('Kode Warna')
                                    ->required()
                                    ->format('hex'),
                            ]),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi tentang warna ini')
                            ->rows(3),
                    ]),
            ]);
    }
}
