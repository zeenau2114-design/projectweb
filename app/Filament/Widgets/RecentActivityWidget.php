<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use Filament\Widgets\TableWidget as BaseTableWidget;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Database\Eloquent\Builder;

class RecentActivityWidget extends BaseTableWidget
{
    protected static ?string $heading = 'Aktivitas Terakhir';
    protected static ?int $sort = 2;
    protected static ?string $maxContentWidth = 'full';

    public function getTableQuery(): Builder
    {
        return ActivityLog::query()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('user.name')
                ->label('Pengguna')
                ->searchable(),
            TextColumn::make('action')
                ->label('Aksi')
                ->badge()
                ->colors([
                    'primary' => 'created',
                    'info' => 'updated',
                    'warning' => 'viewed',
                    'danger' => 'deleted',
                ]),
            TextColumn::make('model_type')
                ->label('Model'),
            TextColumn::make('description')
                ->label('Keterangan')
                ->limit(50),
            TextColumn::make('created_at')
                ->label('Waktu')
                ->dateTime()
                ->sortable(),
        ];
    }
}
