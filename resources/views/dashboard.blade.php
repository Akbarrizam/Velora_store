<x-storefront-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8 font-medium">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
            <span>/</span>
            <span class="text-gray-950 font-bold">Dashboard Pelanggan</span>
        </nav>

        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-indigo-900 via-violet-900 to-indigo-950 text-white rounded-3xl p-8 sm:p-10 mb-10 shadow-md relative overflow-hidden flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="relative z-10 max-w-xl">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-white/20 text-white border border-white/25 mb-3">
                    Member Velora
                </span>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white leading-tight">
                    Halo, {{ auth()->user()->name }}! 👋
                </h1>
                <p class="text-sm sm:text-base text-indigo-100 mt-2 leading-relaxed">
                    Selamat datang di akun Velora Anda. Di sini Anda dapat memantau pesanan, melihat riwayat transaksi, dan mengelola profil akun.
                </p>
            </div>

            <div class="relative z-10 flex flex-wrap gap-3">
                <a
                    href="{{ route('orders.index') }}"
                    class="px-6 py-3 bg-white text-indigo-950 hover:bg-indigo-50 font-black text-sm rounded-2xl shadow-sm active:scale-95 transition-all flex items-center gap-2"
                >
                    <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Pesanan Saya</span>
                </a>
                <a
                    href="{{ route('home') }}"
                    class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-sm rounded-2xl border border-white/20 active:scale-95 transition-all"
                >
                    Belanja Lagi
                </a>
            </div>

            <!-- Background Decoration -->
            <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
        </div>

        <!-- Quick Summary Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
            <!-- Stat 1: Total Orders -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Total Pesanan</span>
                    <span class="text-3xl font-black text-gray-950 mt-1 block">{{ $totalOrders ?? 0 }}</span>
                    <a href="{{ route('orders.index') }}" class="text-xs font-bold text-indigo-600 hover:underline mt-1 inline-block">Lihat Semua &rarr;</a>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
            </div>

            <!-- Stat 2: Active Orders -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Pesanan Berjalan</span>
                    <span class="text-3xl font-black text-indigo-600 mt-1 block">{{ $pendingOrders ?? 0 }}</span>
                    <span class="text-xs text-gray-500 mt-1 block">Perlu diproses / dikirim</span>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Stat 3: Quick Settings Link -->
            <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Pengaturan Akun</span>
                    <span class="text-base font-bold text-gray-950 mt-1 block">{{ auth()->user()->email }}</span>
                    <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-indigo-600 hover:underline mt-1 inline-block">Edit Profil & Password &rarr;</a>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7 0 3.75 3.75 0 017 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Recent Orders Section -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-xs mb-10">
            <div class="flex items-center justify-between pb-6 border-b border-gray-100 mb-6">
                <div>
                    <h2 class="text-xl font-black text-gray-950">Pesanan Terbaru</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">3 pesanan terakhir yang Anda lakukan di Velora</p>
                </div>
                @if (($recentOrders ?? collect())->count() > 0)
                    <a href="{{ route('orders.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">
                        Lihat Semua Pesanan &rarr;
                    </a>
                @endif
            </div>

            @if (($recentOrders ?? collect())->count() > 0)
                <div class="space-y-4">
                    @foreach ($recentOrders as $order)
                        <div class="p-4 sm:p-5 rounded-2xl border border-gray-200 hover:border-gray-300 transition-all flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-3">
                                    <span class="font-black text-gray-950 text-base">{{ $order->order_number }}</span>
                                    <span class="text-xs text-gray-400">•</span>
                                    <span class="text-xs text-gray-500">{{ $order->created_at->format('d M Y') }}</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $order->items->count() }} macam barang • Kurir: <strong class="text-gray-700">{{ $order->shipping_method }}</strong>
                                </p>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-3 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                                <div class="text-left sm:text-right">
                                    <span class="text-xs font-black uppercase tracking-wider block {{ in_array($order->status, ['completed', 'delivered'], true) ? 'text-emerald-600' : ($order->status === 'cancelled' ? 'text-red-600' : 'text-amber-600') }}">
                                        {{ $order->status_label }}
                                    </span>
                                    <span class="text-base font-black text-indigo-700 block mt-0.5">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>

                                <a
                                    href="{{ route('orders.show', $order->order_number) }}"
                                    class="px-4 py-2 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white font-bold text-xs rounded-xl transition"
                                >
                                    Rincian
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-sm text-gray-500 mb-4">Belum ada riwayat pesanan.</p>
                    <a href="{{ route('home') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-bold text-xs rounded-xl hover:bg-indigo-700 transition">
                        Mulai Belanja Sekarang
                    </a>
                </div>
            @endif
        </div>

    </div>
</x-storefront-layout>
