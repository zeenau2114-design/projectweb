<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),

                TextInput::make('phone')
                    ->label('Nomor HP')
                    ->required(),

                TextInput::make('email')
                    ->label('Email')
                    ->email(),

                TextInput::make('nik')
                    ->label('NIK KTP'),

                TextInput::make('sim_number')
                    ->label('Nomor SIM'),

                Textarea::make('address')
                    ->label('Alamat Lengkap'),
            ]);
    }
}