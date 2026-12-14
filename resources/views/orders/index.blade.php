<x-storefront-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8 font-medium">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Akun Saya</a>
            <span>/</span>
            <span class="text-gray-950 font-bold">Daftar Pesanan</span>
        </nav>

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Pesanan Saya</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">Pantau seluruh riwayat transaksi dan status pengiriman barang pesanan Anda.</p>
            </div>
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white font-bold text-sm rounded-xl transition duration-200 self-start sm:self-auto"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Belanja Lagi</span>
            </a>
        </div>

        <!-- Filter Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-6 scrollbar-none border-b border-gray-200">
            <a
                href="{{ route('orders.index') }}"
                class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition-all flex items-center gap-2 {{ $currentStatus === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}"
            >
                <span>Semua Pesanan</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $currentStatus === 'all' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">
                    {{ $counts['all'] }}
                </span>
            </a>

            <a
                href="{{ route('orders.index', ['status' => 'pending']) }}"
                class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition-all flex items-center gap-2 {{ $currentStatus === 'pending' ? 'bg-amber-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}"
            >
                <span>Menunggu Pembayaran</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $currentStatus === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $counts['pending'] }}
                </span>
            </a>

            <a
                href="{{ route('orders.index', ['status' => 'processing']) }}"
                class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition-all flex items-center gap-2 {{ $currentStatus === 'processing' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}"
            >
                <span>Sedang Diproses</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $currentStatus === 'processing' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800' }}">
                    {{ $counts['processing'] }}
                </span>
            </a>

            <a
                href="{{ route('orders.index', ['status' => 'shipped']) }}"
                class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition-all flex items-center gap-2 {{ $currentStatus === 'shipped' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}"
            >
                <span>Dalam Pengiriman</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $currentStatus === 'shipped' ? 'bg-white/20 text-white' : 'bg-indigo-100 text-indigo-800' }}">
                    {{ $counts['shipped'] }}
                </span>
            </a>

            <a
                href="{{ route('orders.index', ['status' => 'completed']) }}"
                class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition-all flex items-center gap-2 {{ $currentStatus === 'completed' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}"
            >
                <span>Pesanan Selesai</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $currentStatus === 'completed' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $counts['completed'] }}
                </span>
            </a>

            <a
                href="{{ route('orders.index', ['status' => 'cancelled']) }}"
                class="px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap transition-all flex items-center gap-2 {{ $currentStatus === 'cancelled' ? 'bg-red-600 text-white shadow-xs' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}"
            >
                <span>Dibatalkan</span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $currentStatus === 'cancelled' ? 'bg-white/20 text-white' : 'bg-red-100 text-red-800' }}">
                    {{ $counts['cancelled'] }}
                </span>
            </a>
        </div>

        <!-- Orders List -->
        @if ($orders->count() > 0)
            <div class="space-y-6">
                @foreach ($orders as $order)
                    <div class="bg-white rounded-3xl border border-gray-200 overflow-hidden shadow-xs hover:border-gray-300 transition-all">
                        <!-- Order Card Header -->
                        <div class="p-5 sm:p-6 bg-gray-50/70 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-black text-gray-950 text-base sm:text-lg tracking-wide">{{ $order->order_number }}</span>
                                <span class="text-gray-300">|</span>
                                <span class="text-xs text-gray-500 font-medium">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                <span class="text-gray-300">|</span>
                                <span class="text-xs font-bold text-gray-700">{{ $order->shipping_method }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <!-- Status Badge -->
                                @if ($order->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-200">
                                        Menunggu Pembayaran
                                    </span>
                                @elseif ($order->status === 'processing')
                                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-blue-100 text-blue-900 border border-blue-200">
                                        Sedang Diproses
                                    </span>
                                @elseif ($order->status === 'shipped')
                                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-100 text-indigo-900 border border-indigo-200">
                                        Sedang Dikirim
                                    </span>
                                @elseif (in_array($order->status, ['completed', 'delivered'], true))
                                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-100 text-emerald-900 border border-emerald-200">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-red-100 text-red-900 border border-red-200">
                                        Dibatalkan
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Order Items Preview -->
                        <div class="p-5 sm:p-6 divide-y divide-gray-100">
                            @foreach ($order->items as $item)
                                <div class="py-3 flex items-center justify-between gap-4 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 rounded-2xl bg-gray-50 border border-gray-200 overflow-hidden flex items-center justify-center shrink-0">
                                            @if ($item->product?->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900 text-base">{{ $item->product_name }}</h3>
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $item->quantity }} barang x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <span class="font-black text-gray-950 text-base shrink-0">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Card Footer -->
                        <div class="p-5 sm:p-6 bg-gray-50/40 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <span class="text-xs text-gray-500 block">Total Tagihan (termasuk ongkir):</span>
                                <span class="text-xl sm:text-2xl font-black text-indigo-700 block">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3">
                                <a
                                    href="{{ route('orders.show', $order->order_number) }}"
                                    class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold text-sm rounded-xl shadow-xs transition-all flex items-center gap-1.5"
                                >
                                    <span>Rincian & Lacak Pesanan</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20 bg-white rounded-3xl border border-gray-200 max-w-lg mx-auto p-10 shadow-xs">
                <div class="w-20 h-20 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h3 class="text-xl font-black text-gray-950 mb-2">Belum Ada Pesanan</h3>
                <p class="text-sm text-gray-500 mb-8 max-w-sm mx-auto">
                    @if ($currentStatus !== 'all')
                        Tidak ditemukan pesanan dengan status "{{ ucfirst($currentStatus) }}".
                    @else
                        Anda belum pernah membuat pesanan di Velora. Yuk temukan produk impianmu!
                    @endif
                </p>
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center px-7 py-3.5 bg-indigo-600 text-white rounded-2xl text-sm font-black hover:bg-indigo-700 active:scale-95 shadow-md transition-all"
                >
                    Mulai Belanja Sekarang
                </a>
            </div>
        @endif

    </div>
</x-storefront-layout>
