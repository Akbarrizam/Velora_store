<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinancialStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int|array|null
    {
        return [
            'default' => 1,
            'sm' => 2,
            'xl' => 4,
        ];
    }

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $currentYear = now()->year;

        $paidOrders = Order::query()
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');

        $lossOrders = Order::query()
            ->where(function ($query): void {
                $query->where('status', 'cancelled')
                    ->orWhere('payment_status', 'refunded');
            });

        $totalProfit = (int) (clone $paidOrders)->sum('total_amount');
        $paidCount = (clone $paidOrders)->count();

        $totalLoss = (int) (clone $lossOrders)->sum('total_amount');
        $lossCount = (clone $lossOrders)->count();

        $yearProfit = (int) (clone $paidOrders)->whereYear('created_at', $currentYear)->sum('total_amount');
        $yearLoss = (int) (clone $lossOrders)->whereYear('created_at', $currentYear)->sum('total_amount');
        $netYearIncome = $yearProfit - $yearLoss;

        $activeProductsCount = Product::query()->where('is_active', true)->count();
        $lowStockCount = Product::query()->where('stock', '<=', 5)->count();

        return [
            Stat::make('Keuntungan', $this->formatRupiah($totalProfit))
                ->description("{$paidCount} pesanan lunas & berhasil")
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp)
                ->color('success')
                ->chart([12, 18, 15, 24, 22, 30, 35]),

            Stat::make('Kerugian', $this->formatRupiah($totalLoss))
                ->description("{$lossCount} pesanan batal / refund")
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingDown)
                ->color('danger')
                ->chart([8, 6, 9, 5, 4, 3, 2]),

            Stat::make("Pendapatan Tahun {$currentYear} (Bersih)", $this->formatRupiah($netYearIncome))
                ->description('Keuntungan dikurangi kerugian tahun ini')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('primary')
                ->chart([10, 14, 18, 21, 25, 28, 34]),

            Stat::make('Produk Aktif', number_format($activeProductsCount, 0, ',', '.').' Item')
                ->description($lowStockCount > 0 ? "{$lowStockCount} produk stok menipis (<= 5)" : 'Semua stok produk aman')
                ->descriptionIcon(Heroicon::OutlinedCube)
                ->color($lowStockCount > 0 ? 'warning' : 'info'),
        ];
    }

    private function formatRupiah(int $amount): string
    {
        $prefix = $amount < 0 ? '-Rp ' : 'Rp ';

        return $prefix.number_format(abs($amount), 0, ',', '.');
    }
}
