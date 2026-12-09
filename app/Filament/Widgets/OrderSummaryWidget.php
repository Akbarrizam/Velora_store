<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Widgets\Widget;

class OrderSummaryWidget extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 4,
    ];

    /**
     * @var view-string
     */
    protected string $view = 'filament.widgets.order-summary-widget';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $totalOrders = Order::query()->count();

        $counts = Order::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statuses = [
            [
                'label' => 'Menunggu Pembayaran',
                'count' => (int) ($counts['pending'] ?? 0),
                'color' => '#f59e0b',
                'bg' => '#fef3c7',
                'text' => '#b45309',
            ],
            [
                'label' => 'Sedang Diproses',
                'count' => (int) ($counts['processing'] ?? 0),
                'color' => '#3b82f6',
                'bg' => '#dbeafe',
                'text' => '#1d4ed8',
            ],
            [
                'label' => 'Dalam Pengiriman',
                'count' => (int) ($counts['shipped'] ?? 0),
                'color' => '#6366f1',
                'bg' => '#e0e7ff',
                'text' => '#4338ca',
            ],
            [
                'label' => 'Selesai / Terkirim',
                'count' => (int) (($counts['completed'] ?? 0) + ($counts['delivered'] ?? 0)),
                'color' => '#10b981',
                'bg' => '#d1fae5',
                'text' => '#047857',
            ],
            [
                'label' => 'Dibatalkan',
                'count' => (int) ($counts['cancelled'] ?? 0),
                'color' => '#f43f5e',
                'bg' => '#ffe4e6',
                'text' => '#be123c',
            ],
        ];

        return [
            'totalOrders' => $totalOrders,
            'statuses' => $statuses,
            'ordersUrl' => OrderResource::getUrl('index'),
        ];
    }
}
