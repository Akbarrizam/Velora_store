<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Order;
use Filament\Widgets\Widget;

class VeloraOverviewWidget extends Widget
{
    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    /**
     * @var view-string
     */
    protected string $view = 'filament.widgets.velora-overview-widget';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $pendingOrdersCount = Order::query()
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        return [
            'adminName' => auth('admin')->user()?->name ?? 'Admin Velora',
            'todayLabel' => now()->translatedFormat('l, d F Y'),
            'pendingOrdersCount' => $pendingOrdersCount,
            'ordersUrl' => OrderResource::getUrl('index'),
            'createProductUrl' => ProductResource::getUrl('create'),
            'storeUrl' => route('home'),
        ];
    }
}
