<?php

namespace App\Filament\Resources\Filaments\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FilamentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar')
                    ->description('Data identitas filament')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Filament')
                                    ->required()
                                    ->placeholder('Contoh: PLA White'),
                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->placeholder('Contoh: FIL-PLA-001'),
                            ]),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi lengkap tentang filament ini')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Kategori & Atribut')
                    ->description('Pilih kategori, merek, dan warna')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Kategori')
                                    ->relationship('category', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                Select::make('brand_id')
                                    ->label('Merek')
                                    ->relationship('brand', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                Select::make('color_id')
                                    ->label('Warna')
                                    ->relationship('color', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                            ]),
                    ]),

                Section::make('Harga & Stok')
                    ->description('Kelola harga dan inventaris')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('price')
                                    ->label('Harga')
                                    ->required()
                                    ->numeric()
                                    ->step(0.01)
                                    ->prefix('Rp'),
                                TextInput::make('stock_quantity')
                                    ->label('Jumlah Stok')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                TextInput::make('minimum_stock')
                                    ->label('Stok Minimum')
                                    ->required()
                                    ->numeric()
                                    ->default(10)
                                    ->helperText('Akan menampilkan notifikasi jika stok di bawah nilai ini'),
                            ]),
                    ]),

                Section::make('Spesifikasi Teknis')
                    ->description('Detail teknis filament')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('weight')
                                    ->label('Berat')
                                    ->required()
                                    ->placeholder('Contoh: 1kg, 250g')
                                    ->helperText('Masukkan berat dengan satuan (kg/g)'),
                                TextInput::make('diameter')
                                    ->label('Diameter (mm)')
                                    ->required()
                                    ->numeric()
                                    ->step(0.01)
                                    ->placeholder('Contoh: 1.75'),
                                TextInput::make('print_temp_min')
                                    ->label('Suhu Cetak Minimum (°C)')
                                    ->required()
                                    ->numeric()
                                    ->placeholder('Contoh: 200'),
                                TextInput::make('print_temp_max')
                                    ->label('Suhu Cetak Maksimum (°C)')
                                    ->required()
                                    ->numeric()
                                    ->placeholder('Contoh: 220'),
                                TextInput::make('bed_temp')
                                    ->label('Suhu Bed (°C)')
                                    ->required()
                                    ->numeric()
                                    ->placeholder('Contoh: 60'),
                            ]),
                    ]),

                Section::make('Foto & Status')
                    ->description('Upload gambar dan atur status')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Foto Produk')
                            ->image()
                            ->directory('filaments')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->helperText('Ukuran maksimal 5MB. Format: JPG, PNG'),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Aktif',
                                'inactive' => 'Tidak Aktif',
                                'discontinued' => 'Dihentikan'
                            ])
                            ->default('active')
                            ->required(),
                    ]),
            ]);
    }
}

