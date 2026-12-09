<x-filament-widgets::widget>
    <div style="position: relative; overflow: hidden; border-radius: 1.25rem; background: linear-gradient(135deg, #4f46e5 0%, #6d28d9 52%, #9333ea 100%); padding: clamp(1.15rem, 3vw, 1.75rem) clamp(1.15rem, 3vw, 2rem); color: #ffffff; box-shadow: 0 20px 35px -12px rgba(79, 70, 229, 0.35);">
        <!-- Subtle ambient glow circles -->
        <div style="position: absolute; top: -40px; right: -40px; width: 220px; height: 220px; border-radius: 9999px; background: radial-gradient(circle, rgba(255,255,255,0.22) 0%, transparent 70%); pointer-events: none;"></div>
        <div style="position: absolute; bottom: -60px; left: 30%; width: 260px; height: 260px; border-radius: 9999px; background: radial-gradient(circle, rgba(56,189,248,0.2) 0%, transparent 70%); pointer-events: none;"></div>

        <div style="position: relative; z-index: 1; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem;">
            <!-- Left: Greeting & Store Status -->
            <div style="display: flex; flex-direction: column; gap: 0.45rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                    <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.18); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.25); padding: 4px 12px; border-radius: 9999px; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.02em;">
                        <span style="width: 8px; height: 8px; border-radius: 9999px; background: #34d399; display: inline-block;"></span>
                        Velora Store Aktif
                    </span>
                    <span style="font-size: 0.875rem; color: rgba(255, 255, 255, 0.85); font-weight: 500;">
                        {{ $todayLabel }}
                    </span>
                </div>

                <h2 style="font-size: clamp(1.25rem, 3.2vw, 1.65rem); font-weight: 800; letter-spacing: -0.02em; line-height: 1.25; margin: 0; color: #ffffff;">
                    Selamat Datang kembali, {{ $adminName }}!
                </h2>
                <p style="font-size: 0.95rem; color: rgba(238, 242, 255, 0.92); margin: 0;">
                    @if ($pendingOrdersCount > 0)
                        Ada <strong style="color: #fde047;">{{ $pendingOrdersCount }} pesanan</strong> yang menunggu proses atau konfirmasi pembayaran.
                    @else
                        Semua pesanan saat ini sudah tertangani dengan baik. Pantau performa toko Anda di bawah ini.
                    @endif
                </p>
            </div>

            <!-- Right: Quick Actions -->
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                <a href="{{ $createProductUrl }}" style="display: inline-flex; align-items: center; gap: 8px; background: #ffffff; color: #4f46e5; font-weight: 700; font-size: 0.925rem; padding: 0.65rem 1.15rem; border-radius: 0.875rem; text-decoration: none; box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.2); transition: transform 0.2s;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Tambah Produk</span>
                </a>

                <a href="{{ $ordersUrl }}" style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.3); color: #ffffff; font-weight: 700; font-size: 0.925rem; padding: 0.65rem 1.15rem; border-radius: 0.875rem; text-decoration: none; backdrop-filter: blur(8px); transition: background 0.2s;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                    </svg>
                    <span>Kelola Pesanan</span>
                    @if ($pendingOrdersCount > 0)
                        <span style="background: #fde047; color: #1e1b4b; font-size: 0.75rem; font-weight: 800; padding: 1px 7px; border-radius: 9999px;">
                            {{ $pendingOrdersCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ $storeUrl }}" target="_blank" style="display: inline-flex; align-items: center; gap: 7px; background: rgba(15, 23, 42, 0.22); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff; font-weight: 600; font-size: 0.925rem; padding: 0.65rem 1.05rem; border-radius: 0.875rem; text-decoration: none; transition: background 0.2s;">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                    <span>Lihat Toko</span>
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
