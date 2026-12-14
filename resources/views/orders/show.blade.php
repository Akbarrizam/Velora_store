<x-storefront-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8 font-medium">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
            <span>/</span>
            @auth
                <a href="{{ route('orders.index') }}" class="hover:text-indigo-600 transition">Pesanan Saya</a>
                <span>/</span>
            @else
                <a href="{{ route('orders.track') }}" class="hover:text-indigo-600 transition">Pelacakan Pesanan</a>
                <span>/</span>
            @endauth
            <span class="text-gray-950 font-bold">Rincian {{ $order->order_number }}</span>
        </nav>

        <!-- Header Billboard -->
        <div class="bg-gradient-to-r from-indigo-900 via-violet-900 to-indigo-950 text-white rounded-3xl p-6 sm:p-8 mb-8 shadow-md">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-indigo-300 uppercase tracking-wider block">Detail & Pelacakan Pesanan</span>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white mt-1">{{ $order->order_number }}</h1>
                    <p class="text-xs sm:text-sm text-indigo-200 mt-1">Dipesan pada {{ $order->created_at->format('d F Y, H:i') }} WIB</p>
                </div>

                <div class="flex items-center gap-2">
                    @if ($order->status === 'pending')
                        <span class="px-4 py-2 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider bg-amber-400 text-amber-950 shadow-xs">
                            Menunggu Pembayaran
                        </span>
                    @elseif ($order->status === 'processing')
                        <span class="px-4 py-2 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider bg-blue-400 text-blue-950 shadow-xs">
                            Sedang Diproses Penjual
                        </span>
                    @elseif ($order->status === 'shipped')
                        <span class="px-4 py-2 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider bg-indigo-300 text-indigo-950 shadow-xs">
                            Sedang Dalam Pengiriman
                        </span>
                    @elseif (in_array($order->status, ['completed', 'delivered'], true))
                        <span class="px-4 py-2 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider bg-emerald-400 text-emerald-950 shadow-xs">
                            Pesanan Selesai
                        </span>
                    @else
                        <span class="px-4 py-2 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider bg-red-400 text-red-950 shadow-xs">
                            Pesanan Dibatalkan
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Visual Tracking Stepper -->
        @if ($order->status !== 'cancelled')
            <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 mb-8 shadow-xs">
                <h2 class="text-lg font-black text-gray-950 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.948c0-.621-.504-1.125-1.125-1.125H5.25A1.125 1.125 0 004.125 6.625v1.375"/>
                    </svg>
                    <span>Status Pelacakan Pengiriman</span>
                </h2>

                @php
                    $stages = [
                        'created' => [
                            'label' => 'Pesanan Dibuat',
                            'desc' => $order->created_at->format('d M H:i'),
                            'active' => true,
                        ],
                        'paid' => [
                            'label' => 'Pembayaran',
                            'desc' => $order->payment_status === 'paid' ? 'Terverifikasi' : 'Menunggu Bayar',
                            'active' => $order->payment_status === 'paid' || in_array($order->status, ['processing', 'shipped', 'completed', 'delivered']),
                        ],
                        'processing' => [
                            'label' => 'Diproses Penjual',
                            'desc' => in_array($order->status, ['processing', 'shipped', 'completed', 'delivered']) ? 'Dikemas & Siap Kirim' : 'Menunggu Proses',
                            'active' => in_array($order->status, ['processing', 'shipped', 'completed', 'delivered']),
                        ],
                        'shipped' => [
                            'label' => 'Dalam Pengiriman',
                            'desc' => in_array($order->status, ['shipped', 'completed', 'delivered']) ? ($order->tracking_number ? 'Resi: ' . $order->tracking_number : 'Kurir Berangkat') : 'Menunggu Kurir',
                            'active' => in_array($order->status, ['shipped', 'completed', 'delivered']),
                        ],
                        'completed' => [
                            'label' => 'Pesanan Tiba',
                            'desc' => in_array($order->status, ['completed', 'delivered'], true) ? 'Diterima Pembeli' : 'Estimasi Sesuai Kurir',
                            'active' => in_array($order->status, ['completed', 'delivered'], true),
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-5 gap-4 relative">
                    @foreach ($stages as $key => $stage)
                        <div class="flex sm:flex-col items-center sm:text-center gap-4 sm:gap-2 relative z-10">
                            <!-- Indicator Circle -->
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold text-sm shrink-0 transition-all {{ $stage['active'] ? 'bg-indigo-600 text-white shadow-md ring-4 ring-indigo-100' : 'bg-gray-100 text-gray-400' }}">
                                @if ($stage['active'])
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                    </svg>
                                @else
                                    <span>{{ $loop->iteration }}</span>
                                @endif
                            </div>

                            <div>
                                <h4 class="font-bold text-sm {{ $stage['active'] ? 'text-gray-950 font-black' : 'text-gray-400' }}">
                                    {{ $stage['label'] }}
                                </h4>
                                <p class="text-xs {{ $stage['active'] ? 'text-indigo-600 font-semibold' : 'text-gray-400' }}">
                                    {{ $stage['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Details Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start mb-8">

            <!-- Left 2 Cols: Items & Shipping -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Ordered Items -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-xs">
                    <h3 class="text-lg font-black text-gray-950 pb-4 border-b border-gray-100 mb-4 flex items-center justify-between">
                        <span>Rincian Barang yang Dipesan</span>
                        <span class="text-xs font-bold text-indigo-700 bg-indigo-50 px-3 py-1 rounded-full">
                            {{ $order->items->count() }} Macam Produk
                        </span>
                    </h3>

                    <div class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <div class="py-4 flex items-center justify-between gap-4 first:pt-0 last:pb-0">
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
                                        <h4 class="font-bold text-gray-950 text-base">{{ $item->product_name }}</h4>
                                        <p class="text-xs text-gray-500 mt-1">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <span class="font-black text-gray-950 text-base shrink-0">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Shipping Address & Courier Details -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-xs">
                    <h3 class="text-lg font-black text-gray-950 pb-4 border-b border-gray-100 mb-4">
                        Informasi Pengiriman
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm text-gray-700">
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Alamat Penerima</span>
                            <p class="font-black text-gray-950 text-base">{{ $order->customer_name }}</p>
                            <p class="text-gray-500 font-medium">{{ $order->customer_phone }}</p>
                            <p class="text-gray-500 mt-2 leading-relaxed">{{ $order->shipping_address }}</p>
                            <p class="text-gray-500">{{ $order->shipping_city }} {{ $order->shipping_postal_code ? '- ' . $order->shipping_postal_code : '' }}</p>
                            @if ($order->notes)
                                <div class="mt-3 p-3 bg-gray-50 rounded-xl text-xs text-gray-600">
                                    <strong class="font-bold text-gray-800">Catatan:</strong> {{ $order->notes }}
                                </div>
                            @endif
                        </div>

                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Kurir & Ekspedisi</span>
                            <p class="font-black text-indigo-700 text-base">{{ $order->shipping_method }}</p>
                            <p class="text-xs text-gray-500 mt-1">Biaya Kirim: <strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong></p>

                            <div class="mt-4 p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200/80">
                                <span class="text-xs font-bold text-indigo-900 block">Nomor Resi Pengiriman (AWB):</span>
                                @if ($order->tracking_number)
                                    <p class="text-lg font-black text-indigo-950 tracking-wider mt-1">{{ $order->tracking_number }}</p>
                                    <span class="text-[11px] text-indigo-700 block mt-0.5">Dapat dicek melalui situs resmi kurir</span>
                                @else
                                    <p class="text-sm font-semibold text-gray-500 italic mt-1">Resi akan otomatis terbit saat paket diserahkan ke kurir.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Payment & Price Summary -->
            <div class="space-y-8">

                <!-- Payment Details -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-7 shadow-xs">
                    <h3 class="text-base font-black text-gray-950 pb-3 border-b border-gray-100 mb-4">
                        Status Pembayaran
                    </h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">Metode Bayar:</span>
                            <span class="text-sm font-bold text-gray-900">{{ $order->payment_method_label }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">Status Tagihan:</span>
                            @if ($order->payment_status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">
                                    Lunas
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-black uppercase tracking-wider bg-amber-100 text-amber-900">
                                    Belum Dibayar
                                </span>
                            @endif
                        </div>

                        @if ($order->payment_status !== 'paid' && $order->payment_method === 'manual_bank_transfer')
                            <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl text-xs text-amber-900 space-y-2">
                                <p class="font-bold text-sm">Rekening Tujuan Transfer:</p>
                                <p><strong>BCA:</strong> 8271-9920-112</p>
                                <p><strong>Mandiri:</strong> 137-00-1928374-1</p>
                                <p class="text-[11px] text-amber-800 pt-1 border-t border-amber-200">a.n. PT Velora Retail Nusantara</p>
                            </div>
                        @endif

                        @if (session('proof_success'))
                            <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs font-semibold text-emerald-900 flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ session('proof_success') }}</span>
                            </div>
                        @endif

                        @if ($order->payment_proof)
                            <div class="p-4 bg-indigo-50/70 border border-indigo-200 rounded-2xl space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-indigo-950">Bukti Pembayaran Terunggah</span>
                                    @if ($order->payment_status === 'paid')
                                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">Terverifikasi</span>
                                    @else
                                        <span class="text-[11px] font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-full">Menunggu Verifikasi</span>
                                    @endif
                                </div>
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="block rounded-xl overflow-hidden border border-indigo-200 bg-white group">
                                    <img
                                        src="{{ asset('storage/' . $order->payment_proof) }}"
                                        alt="Bukti Pembayaran {{ $order->order_number }}"
                                        class="w-full max-h-56 object-contain bg-gray-50 group-hover:scale-102 transition-transform duration-200"
                                    >
                                </a>
                                @if ($order->payment_proof_uploaded_at)
                                    <p class="text-[11px] text-indigo-700">
                                        Diunggah {{ $order->payment_proof_uploaded_at->format('d M Y, H:i') }} WIB &bull; Klik gambar untuk memperbesar
                                    </p>
                                @endif
                            </div>
                        @endif

                        @if ($order->payment_status !== 'paid' && $order->status !== 'cancelled')
                            <form
                                action="{{ route('orders.upload-proof', $order->order_number) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                x-data="{ previewUrl: null, fileName: '' }"
                                class="pt-3 border-t border-gray-100 space-y-3"
                            >
                                @csrf
                                @guest
                                    <input type="hidden" name="customer_email" value="{{ $order->customer_email }}">
                                @endguest

                                <div>
                                    <label for="payment_proof" class="block text-xs font-bold text-gray-800 mb-1.5">
                                        {{ $order->payment_proof ? 'Ganti Bukti Pembayaran' : 'Unggah Bukti Pembayaran (Transfer / QRIS)' }}
                                    </label>
                                    <label
                                        for="payment_proof"
                                        class="flex flex-col items-center justify-center w-full p-4 border-2 border-dashed border-gray-300 hover:border-indigo-500 rounded-2xl bg-gray-50 hover:bg-indigo-50/40 cursor-pointer transition text-center"
                                    >
                                        <svg class="w-7 h-7 text-indigo-500 mb-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                        </svg>
                                        <span class="text-xs font-bold text-gray-700" x-text="fileName || 'Pilih foto struk / screenshot transfer'"></span>
                                        <span class="text-[11px] text-gray-400 mt-0.5">JPG, PNG, WEBP (Maks. 3 MB)</span>
                                        <input
                                            id="payment_proof"
                                            type="file"
                                            name="payment_proof"
                                            accept="image/jpeg,image/png,image/webp"
                                            required
                                            class="hidden"
                                            @change="
                                                const file = $event.target.files[0];
                                                if (file) {
                                                    fileName = file.name;
                                                    previewUrl = URL.createObjectURL(file);
                                                }
                                            "
                                        >
                                    </label>
                                    @error('payment_proof')
                                        <p class="text-xs font-bold text-red-600 mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div x-show="previewUrl" x-cloak class="rounded-xl overflow-hidden border border-gray-200 bg-gray-50 p-2">
                                    <img :src="previewUrl" alt="Preview Bukti Bayar" class="w-full max-h-44 object-contain rounded-lg">
                                </div>

                                <button
                                    type="submit"
                                    class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-extrabold text-xs sm:text-sm rounded-2xl shadow-sm transition-all"
                                >
                                    {{ $order->payment_proof ? 'Perbarui Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Price Summary -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-7 shadow-xs">
                    <h3 class="text-base font-black text-gray-950 pb-3 border-b border-gray-100 mb-4">
                        Rincian Tagihan
                    </h3>

                    <div class="space-y-3 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Diskon Kupon {{ $order->coupon_code ? "({$order->coupon_code})" : '' }}</span>
                                <span class="font-bold">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Biaya Kirim</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                            <span class="font-black text-gray-950 text-base">Total Akhir</span>
                            <span class="text-2xl font-black text-indigo-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Back Actions -->
                <div class="space-y-3">
                    @auth
                        <a
                            href="{{ route('orders.index') }}"
                            class="w-full py-3.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-sm rounded-2xl active:scale-95 transition-all text-center block"
                        >
                            &larr; Kembali ke Pesanan Saya
                        </a>
                    @else
                        <a
                            href="{{ route('orders.track') }}"
                            class="w-full py-3.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-sm rounded-2xl active:scale-95 transition-all text-center block"
                        >
                            &larr; Lacak Pesanan Lain
                        </a>
                    @endauth

                    <a
                        href="{{ route('home') }}"
                        class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-2xl active:scale-95 shadow-md transition-all text-center block"
                    >
                        Belanja Produk Lain di Velora
                    </a>
                </div>

            </div>

        </div>

    </div>
</x-storefront-layout>
