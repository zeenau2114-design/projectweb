<?php

namespace App\Filament\Widgets;

use App\Models\Car;
use App\Models\Rental;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Mobil Tersedia', Car::where('status', 'available')->count()),
            Stat::make('Mobil Disewa', Car::where('status', 'rented')->count()),
            Stat::make('Total Pelanggan', User::count()),
            Stat::make('Total Transaksi', Rental::count()),
        ];
    }
}
