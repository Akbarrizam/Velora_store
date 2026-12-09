<x-filament-widgets::widget>
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05); height: 100%; display: flex; flex-direction: column; justify-content: space-between; gap: 1.25rem;">
        <div>
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;">
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">
                        Ringkasan Pesanan
                    </h3>
                    <p style="font-size: 0.9rem; color: #64748b; margin: 0.2rem 0 0 0;">
                        Total {{ number_format($totalOrders, 0, ',', '.') }} transaksi tercatat
                    </p>
                </div>
                <div style="width: 42px; height: 42px; border-radius: 12px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z"/>
                    </svg>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.95rem;">
                @foreach ($statuses as $item)
                    @php
                        $percentage = $totalOrders > 0 ? round(($item['count'] / $totalOrders) * 100) : 0;
                    @endphp
                    <div>
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.35rem;">
                            <span style="font-size: 0.95rem; font-weight: 600; color: #334155;">
                                {{ $item['label'] }}
                            </span>
                            <span style="font-size: 0.85rem; font-weight: 700; background: {{ $item['bg'] }}; color: {{ $item['text'] }}; padding: 2px 10px; border-radius: 9999px;">
                                {{ $item['count'] }} ({{ $percentage }}%)
                            </span>
                        </div>
                        <div style="width: 100%; height: 8px; border-radius: 9999px; background: #f1f5f9; overflow: hidden;">
                            <div style="width: {{ $percentage }}%; height: 100%; border-radius: 9999px; background: {{ $item['color'] }}; transition: width 0.4s ease;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="{{ $ordersUrl }}" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 0.7rem 1rem; border-radius: 0.875rem; background: #f8fafc; border: 1px solid #e2e8f0; color: #4f46e5; font-size: 0.95rem; font-weight: 700; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#eef2ff'; this.style.borderColor='#c7d2fe';" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0';">
            <span>Buka Manajemen Pesanan</span>
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
            </svg>
        </a>
    </div>
</x-filament-widgets::widget>
