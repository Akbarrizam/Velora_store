<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class RevenueBarChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 8,
    ];

    protected ?string $heading = 'Statistik Keuangan & Pendapatan Bersih';

    protected ?string $description = 'Perbandingan bulanan Keuntungan, Kerugian, dan Pendapatan Bersih Tahun Ini.';

    protected ?string $maxHeight = '340px';

    public function mount(): void
    {
        $this->filter ??= (string) now()->year;

        parent::mount();
    }

    protected function getType(): string
    {
        return 'bar';
    }

    /**
     * @return array<string, string>|null
     */
    protected function getFilters(): ?array
    {
        $currentYear = now()->year;

        return [
            (string) $currentYear => "Tahun {$currentYear}",
            (string) ($currentYear - 1) => 'Tahun '.($currentYear - 1),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $selectedYear = (int) ($this->filter ?: now()->year);

        $orders = Order::query()
            ->whereYear('created_at', $selectedYear)
            ->get(['total_amount', 'status', 'payment_status', 'created_at']);

        $profitPerMonth = array_fill(1, 12, 0);
        $lossPerMonth = array_fill(1, 12, 0);
        $netPerMonth = array_fill(1, 12, 0);

        foreach ($orders as $order) {
            $month = (int) $order->created_at->month;

            if ($order->status === 'cancelled' || $order->payment_status === 'refunded') {
                $lossPerMonth[$month] += (int) $order->total_amount;
            } elseif ($order->payment_status === 'paid') {
                $profitPerMonth[$month] += (int) $order->total_amount;
            }
        }

        for ($month = 1; $month <= 12; $month++) {
            $netPerMonth[$month] = $profitPerMonth[$month] - $lossPerMonth[$month];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Keuntungan (Rp)',
                    'data' => array_values($profitPerMonth),
                    'backgroundColor' => 'rgba(16, 185, 129, 0.85)',
                    'borderColor' => '#10b981',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Kerugian (Rp)',
                    'data' => array_values($lossPerMonth),
                    'backgroundColor' => 'rgba(244, 63, 94, 0.85)',
                    'borderColor' => '#f43f5e',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Pendapatan Bersih (Rp)',
                    'data' => array_values($netPerMonth),
                    'backgroundColor' => 'rgba(79, 70, 229, 0.88)',
                    'borderColor' => '#4f46e5',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function getOptions(): ?array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(148, 163, 184, 0.15)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}
