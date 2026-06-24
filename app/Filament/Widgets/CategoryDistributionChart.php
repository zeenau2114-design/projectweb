<?php

namespace App\Filament\Widgets;

use App\Models\Filament;
use Filament\Widgets\ChartWidget;

class CategoryDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Produk per Kategori';
    protected ?string $maxContentWidth = '2xl';

    protected function getData(): array
    {
        $categories = Filament::select('category_id')
            ->with('category:id,name')
            ->groupBy('category_id')
            ->selectRaw('category_id, COUNT(*) as count')
            ->orderBy('count', 'desc')
            ->get();

        $labels = [];
        $data = [];
        $backgroundColor = [
            '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
            '#ec4899', '#06b6d4', '#14b8a6', '#f97316', '#6366f1'
        ];

        $index = 0;
        foreach ($categories as $category) {
            if ($category->category) {
                $labels[] = $category->category->name;
                $data[] = $category->count;
            }
            $index++;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => array_slice($backgroundColor, 0, count($data)),
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
