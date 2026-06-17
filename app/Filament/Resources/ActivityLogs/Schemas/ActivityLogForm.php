<?php

namespace App\Filament\Resources\ActivityLogs\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ActivityLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Aktivitas')
                    ->description('Informasi audit trail')
                    ->schema([
                        TextInput::make('user.name')
                            ->label('Pengguna')
                            ->disabled(),
                        TextInput::make('action')
                            ->label('Aksi')
                            ->disabled(),
                        TextInput::make('model_type')
                            ->label('Model')
                            ->disabled(),
                        TextInput::make('model_id')
                            ->label('ID Model')
                            ->disabled(),
                        TextInput::make('ip_address')
                            ->label('Alamat IP')
                            ->disabled()
                            ->copyable(),
                        Textarea::make('user_agent')
                            ->label('User Agent')
                            ->disabled()
                            ->rows(2),
                    ]),

                Section::make('Informasi Perubahan')
                    ->schema([
                        Textarea::make('changes')
                            ->label('Perubahan Data')
                            ->disabled()
                            ->rows(4)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Keterangan')
                            ->disabled()
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
