<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Transaksi')
                    ->description('Detail utama transaksi')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('transaction_number')
                                    ->label('Nomor Transaksi')
                                    ->disabled()
                                    ->dehydrated(false),
                                Select::make('user_id')
                                    ->label('Pengguna')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                                Select::make('type')
                                    ->label('Jenis Transaksi')
                                    ->options([
                                        'purchase' => 'Pembelian',
                                        'usage' => 'Penggunaan',
                                        'return' => 'Pengembalian'
                                    ])
                                    ->default('purchase')
                                    ->required(),
                            ]),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('total_amount')
                                    ->label('Total Jumlah')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled(),
                                Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'pending' => 'Menunggu',
                                        'completed' => 'Selesai',
                                        'cancelled' => 'Dibatalkan'
                                    ])
                                    ->default('pending')
                                    ->required(),
                            ]),
                    ]),

                Section::make('Deskripsi & Bukti')
                    ->description('Detail tambahan transaksi')
                    ->schema([
                        Textarea::make('description')
                            ->label('Keterangan')
                            ->placeholder('Tambahkan catatan untuk transaksi ini')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('proof_image_path')
                            ->label('Bukti Transaksi')
                            ->image()
                            ->directory('transactions')
                            ->visibility('public')
                            ->maxSize(5120),
                    ]),
            ]);
    }
}
