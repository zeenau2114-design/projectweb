<?php

namespace App\Filament\Widgets;

use App\Models\Filament;
use Filament\Widgets\ChartWidget;

class StockStatusChart extends ChartWidget
{
    protected ?string $heading = 'Status Stok Filament';
    protected ?string $maxContentWidth = '2xl';

    protected function getData(): array
    {
        $filaments = Filament::select('name', 'stock_quantity', 'minimum_stock')
            ->orderBy('stock_quantity', 'desc')
            ->limit(15)
            ->get();

        return [
            'labels' => $filaments->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Stok Tersedia',
                    'data' => $filaments->pluck('stock_quantity')->toArray(),
                    'backgroundColor' => '#10b981',
                    'borderColor' => '#059669',
                ],
                [
                    'label' => 'Stok Minimum',
                    'data' => $filaments->pluck('minimum_stock')->toArray(),
                    'backgroundColor' => '#ef4444',
                    'borderColor' => '#dc2626',
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
