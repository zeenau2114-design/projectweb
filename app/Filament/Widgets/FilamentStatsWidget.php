<?php

namespace App\Filament\Widgets;

use App\Models\Filament;
use App\Models\FilamentCategory;
use App\Models\Transaction;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FilamentStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        // Count total users
        $totalUsers = User::count();
        $usersTrend = User::whereDate('created_at', '>=', now()->subDays(30))->count();

        // Count total filaments
        $totalFilaments = Filament::count();
        $filamentsTrend = Filament::whereDate('created_at', '>=', now()->subDays(30))->count();

        // Count total categories
        $totalCategories = FilamentCategory::count();

        // Count total transactions
        $totalTransactions = Transaction::count();
        $transactionsTrend = Transaction::whereDate('created_at', '>=', now()->subDays(30))->count();

        // Calculate total stock
        $totalStock = Filament::sum('stock_quantity') ?? 0;

        // Count low stock items
        $lowStockCount = Filament::whereRaw('stock_quantity <= minimum_stock')->count();

        // Calculate total transaction amount
        $totalAmount = Transaction::where('status', 'completed')->sum('total_amount') ?? 0;

        return [
            Stat::make('Total Pengguna', $totalUsers)
                ->description($usersTrend . ' pengguna baru bulan ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary')
                ->icon('heroicon-m-users'),

            Stat::make('Total Filament', $totalFilaments)
                ->description($filamentsTrend . ' produk ditambahkan bulan ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-m-cube'),

            Stat::make('Total Kategori', $totalCategories)
                ->description('Kategori produk tersedia')
                ->color('info')
                ->icon('heroicon-m-list-bullet'),

            Stat::make('Total Transaksi', $totalTransactions)
                ->description($transactionsTrend . ' transaksi bulan ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('warning')
                ->icon('heroicon-m-banknotes'),

            Stat::make('Total Stok', $totalStock . ' unit')
                ->description('Jumlah seluruh stok')
                ->color('secondary')
                ->icon('heroicon-m-archive-box'),

            Stat::make('Stok Rendah', $lowStockCount)
                ->description('Produk dengan stok hampir habis')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'success')
                ->icon('heroicon-m-bell-alert'),

            Stat::make('Nilai Transaksi', 'Rp' . number_format($totalAmount, 0, ',', '.'))
                ->description('Total transaksi selesai')
                ->color('primary')
                ->icon('heroicon-m-currency-dollar'),
        ];
    }
}
