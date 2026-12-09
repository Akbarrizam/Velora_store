<x-storefront-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
        x-data="{
            shippingCosts: {
                bebas_ongkir: 0,
                sicepat_kilat: 15000,
                jne_reguler: 12000
            },
            selectedShipping: '{{ old('shipping_method', 'bebas_ongkir') }}',
            baseSubtotal: {{ $subtotal }},
            couponInput: '{{ old('coupon_code', '') }}',
            appliedCouponCode: '',
            appliedCouponName: '',
            discountAmount: 0,
            couponMessage: '',
            couponError: false,
            applyingCoupon: false,
            get shippingCost() {
                return this.shippingCosts[this.selectedShipping] || 0;
            },
            get grandTotal() {
                return Math.max(0, this.baseSubtotal + this.shippingCost - this.discountAmount);
            },
            async applyCoupon() {
                const code = this.couponInput.trim();
                if (!code) {
                    this.couponError = true;
                    this.couponMessage = 'Masukkan kode promo terlebih dahulu.';
                    return;
                }
                this.applyingCoupon = true;
                this.couponError = false;
                this.couponMessage = '';
                try {
                    const response = await fetch('{{ route('checkout.apply-coupon') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ code })
                    });
                    const data = await response.json();
                    if (!response.ok || !data.valid) {
                        this.appliedCouponCode = '';
                        this.appliedCouponName = '';
                        this.discountAmount = 0;
                        this.couponError = true;
                        this.couponMessage = data.message || 'Kode kupon tidak valid.';
                    } else {
                        this.appliedCouponCode = data.code;
                        this.appliedCouponName = data.name || '';
                        this.discountAmount = Number(data.discount) || 0;
                        this.couponError = false;
                        this.couponMessage = data.message;
                    }
                } catch (e) {
                    this.couponError = true;
                    this.couponMessage = 'Gagal memeriksa kupon. Silakan coba lagi.';
                } finally {
                    this.applyingCoupon = false;
                }
            },
            removeCoupon() {
                this.couponInput = '';
                this.appliedCouponCode = '';
                this.appliedCouponName = '';
                this.discountAmount = 0;
                this.couponMessage = '';
                this.couponError = false;
            },
            formatRupiah(number) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
            }
        }"
    >

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8 font-medium">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-indigo-600 transition">Keranjang Belanja</a>
            <span>/</span>
            <span class="text-gray-950 font-bold">Checkout Pembayaran</span>
        </nav>

        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Checkout Pembayaran</h1>
            <p class="text-sm sm:text-base text-gray-500 mt-1">Lengkapi alamat pengiriman dan pilih metode pembayaran untuk menyelesaikan pesanan.</p>
        </div>

        @if ($errors->any())
            <div class="mb-8 p-5 bg-red-50 border border-red-200 rounded-2xl text-red-700">
                <div class="flex items-center gap-2 font-bold mb-2">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>Terdapat beberapa kesalahan input:</span>
                </div>
                <ul class="list-disc pl-7 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                <!-- Left Column: Checkout Forms (2 Columns on large screen) -->
                <div class="lg:col-span-2 space-y-8">

                    <!-- Section 1: Customer Info -->
                    <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-xs">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-black flex items-center justify-center text-sm">
                                1
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-gray-950">Informasi Penerima</h2>
                                <p class="text-xs text-gray-500">Data penerima untuk verifikasi dan konfirmasi pengiriman</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="sm:col-span-2">
                                <label for="customer_name" class="block text-sm font-bold text-gray-800 mb-2">
                                    Nama Lengkap Penerima <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="customer_name"
                                    name="customer_name"
                                    value="{{ old('customer_name', $user?->name) }}"
                                    required
                                    placeholder="Contoh: Budi Santoso"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                                >
                            </div>

                            <div>
                                <label for="customer_phone" class="block text-sm font-bold text-gray-800 mb-2">
                                    Nomor WhatsApp / Telepon <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="customer_phone"
                                    name="customer_phone"
                                    value="{{ old('customer_phone') }}"
                                    required
                                    placeholder="Contoh: 081234567890"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                                >
                            </div>

                            <div>
                                <label for="customer_email" class="block text-sm font-bold text-gray-800 mb-2">
                                    Alamat Email (untuk Invoice) <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="customer_email"
                                    name="customer_email"
                                    value="{{ old('customer_email', $user?->email) }}"
                                    required
                                    placeholder="Contoh: budi@gmail.com"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Shipping Address -->
                    <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-xs">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-black flex items-center justify-center text-sm">
                                2
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-gray-950">Alamat Lengkap Pengiriman</h2>
                                <p class="text-xs text-gray-500">Pastikan alamat jelas agar kurir mudah menemukan lokasi</p>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="shipping_address" class="block text-sm font-bold text-gray-800 mb-2">
                                    Jalan, No. Rumah, RT/RW, Patokan <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    rows="3"
                                    required
                                    placeholder="Contoh: Jl. Merdeka No. 45, RT 02 / RW 05, Kel. Sukamaju (Pagar Hitam samping Masjid)"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                                >{{ old('shipping_address') }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="shipping_city" class="block text-sm font-bold text-gray-800 mb-2">
                                        Kota / Kabupaten <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="shipping_city"
                                        name="shipping_city"
                                        value="{{ old('shipping_city') }}"
                                        required
                                        placeholder="Contoh: Jakarta Selatan, Surabaya, Bandung"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                                    >
                                </div>

                                <div>
                                    <label for="shipping_postal_code" class="block text-sm font-bold text-gray-800 mb-2">
                                        Kode Pos (Opsional)
                                    </label>
                                    <input
                                        type="text"
                                        id="shipping_postal_code"
                                        name="shipping_postal_code"
                                        value="{{ old('shipping_postal_code') }}"
                                        placeholder="Contoh: 12345"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-bold text-gray-800 mb-2">
                                    Catatan Tambahan untuk Penjual / Kurir (Opsional)
                                </label>
                                <input
                                    type="text"
                                    id="notes"
                                    name="notes"
                                    value="{{ old('notes') }}"
                                    placeholder="Contoh: Tolong titipkan ke pos satpam jika tidak ada orang di rumah"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl text-base focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Shipping Options -->
                    <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-xs">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-black flex items-center justify-center text-sm">
                                3
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-gray-950">Pilih Layanan Pengiriman</h2>
                                <p class="text-xs text-gray-500">Semua paket dibungkus dengan bubble wrap tebal dan asuransi</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <!-- Option 1: Bebas Ongkir -->
                            <label
                                class="flex items-center justify-between p-4 rounded-2xl border cursor-pointer transition-all duration-200"
                                :class="selectedShipping === 'bebas_ongkir' ? 'border-indigo-600 bg-indigo-50/60 ring-2 ring-indigo-600/10 shadow-xs' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="bebas_ongkir"
                                        x-model="selectedShipping"
                                        class="w-5 h-5 text-indigo-600 border-gray-300 focus:ring-indigo-600"
                                    >
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-950 text-base">Bebas Ongkir (Standar)</span>
                                            <span class="text-xs font-black uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Gratis</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5">Estimasi tiba 2 - 3 hari kerja</p>
                                    </div>
                                </div>
                                <span class="text-base font-black text-emerald-700">Rp 0</span>
                            </label>

                            <!-- Option 2: SiCepat Kilat -->
                            <label
                                class="flex items-center justify-between p-4 rounded-2xl border cursor-pointer transition-all duration-200"
                                :class="selectedShipping === 'sicepat_kilat' ? 'border-indigo-600 bg-indigo-50/60 ring-2 ring-indigo-600/10 shadow-xs' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="sicepat_kilat"
                                        x-model="selectedShipping"
                                        class="w-5 h-5 text-indigo-600 border-gray-300 focus:ring-indigo-600"
                                    >
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-950 text-base">SiCepat Kilat (Express)</span>
                                            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800">Cepat</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5">Estimasi tiba 1 - 2 hari kerja</p>
                                    </div>
                                </div>
                                <span class="text-base font-black text-gray-950">Rp 15.000</span>
                            </label>

                            <!-- Option 3: JNE Reguler -->
                            <label
                                class="flex items-center justify-between p-4 rounded-2xl border cursor-pointer transition-all duration-200"
                                :class="selectedShipping === 'jne_reguler' ? 'border-indigo-600 bg-indigo-50/60 ring-2 ring-indigo-600/10 shadow-xs' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="jne_reguler"
                                        x-model="selectedShipping"
                                        class="w-5 h-5 text-indigo-600 border-gray-300 focus:ring-indigo-600"
                                    >
                                    <div>
                                        <span class="font-bold text-gray-950 text-base block">JNE Reguler</span>
                                        <p class="text-xs text-gray-500 mt-0.5">Estimasi tiba 2 - 3 hari kerja</p>
                                    </div>
                                </div>
                                <span class="text-base font-black text-gray-950">Rp 12.000</span>
                            </label>
                        </div>
                    </div>

                    <!-- Section 4: Payment Method -->
                    <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-xs" x-data="{ paymentMethod: '{{ old('payment_method', 'manual_bank_transfer') }}' }">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-black flex items-center justify-center text-sm">
                                4
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-gray-950">Pilih Metode Pembayaran</h2>
                                <p class="text-xs text-gray-500">Pilih cara bayar yang paling mudah untuk Anda</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <!-- Method 1: Transfer Bank Manual -->
                            <label
                                class="flex items-start justify-between p-4 rounded-2xl border cursor-pointer transition-all duration-200"
                                :class="paymentMethod === 'manual_bank_transfer' ? 'border-indigo-600 bg-indigo-50/60 ring-2 ring-indigo-600/10 shadow-xs' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-start gap-3">
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="manual_bank_transfer"
                                        x-model="paymentMethod"
                                        class="w-5 h-5 mt-0.5 text-indigo-600 border-gray-300 focus:ring-indigo-600"
                                    >
                                    <div>
                                        <span class="font-bold text-gray-950 text-base block">Transfer Bank Manual (BCA & Mandiri)</span>
                                        <p class="text-xs text-gray-500 mt-1">Nomor rekening tujuan dan panduan transfer akan ditampilkan setelah pesanan dibuat.</p>
                                        <div class="flex gap-2 mt-2">
                                            <span class="px-2 py-0.5 bg-white border border-gray-200 rounded text-xs font-bold text-gray-700">BCA</span>
                                            <span class="px-2 py-0.5 bg-white border border-gray-200 rounded text-xs font-bold text-gray-700">Mandiri</span>
                                            <span class="px-2 py-0.5 bg-white border border-gray-200 rounded text-xs font-bold text-gray-700">BNI</span>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Method 2: QRIS -->
                            <label
                                class="flex items-start justify-between p-4 rounded-2xl border cursor-pointer transition-all duration-200"
                                :class="paymentMethod === 'qris' ? 'border-indigo-600 bg-indigo-50/60 ring-2 ring-indigo-600/10 shadow-xs' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-start gap-3">
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="qris"
                                        x-model="paymentMethod"
                                        class="w-5 h-5 mt-0.5 text-indigo-600 border-gray-300 focus:ring-indigo-600"
                                    >
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-950 text-base">QRIS Instan</span>
                                            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Semua E-Wallet</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Scan kode QRIS menggunakan GoPay, OVO, Dana, ShopeePay, atau BCA Mobile.</p>
                                        <div class="flex gap-2 mt-2">
                                            <span class="px-2 py-0.5 bg-white border border-gray-200 rounded text-xs font-bold text-gray-700">QRIS</span>
                                            <span class="px-2 py-0.5 bg-white border border-gray-200 rounded text-xs font-bold text-gray-700">GoPay</span>
                                            <span class="px-2 py-0.5 bg-white border border-gray-200 rounded text-xs font-bold text-gray-700">OVO</span>
                                            <span class="px-2 py-0.5 bg-white border border-gray-200 rounded text-xs font-bold text-gray-700">Dana</span>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Method 3: COD -->
                            <label
                                class="flex items-start justify-between p-4 rounded-2xl border cursor-pointer transition-all duration-200"
                                :class="paymentMethod === 'cod' ? 'border-indigo-600 bg-indigo-50/60 ring-2 ring-indigo-600/10 shadow-xs' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'"
                            >
                                <div class="flex items-start gap-3">
                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="cod"
                                        x-model="paymentMethod"
                                        class="w-5 h-5 mt-0.5 text-indigo-600 border-gray-300 focus:ring-indigo-600"
                                    >
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-950 text-base">Bayar di Tempat (COD)</span>
                                            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-900">Tunai</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">Bayar uang tunai langsung ke kurir saat barang sudah sampai di tangan Anda.</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Right Column: Sticky Order Summary -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-7 shadow-sm sticky top-28 space-y-6">
                    <h2 class="text-lg font-black text-gray-950 pb-4 border-b border-gray-200 flex items-center justify-between">
                        <span>Ringkasan Pesanan</span>
                        <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">
                            {{ $items->count() }} Macam Produk
                        </span>
                    </h2>

                    <!-- Items List Preview -->
                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        @foreach ($items as $item)
                            <div class="flex items-center justify-between gap-3 text-sm py-2 border-b border-gray-100 last:border-b-0">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-200 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if ($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-gray-900 truncate max-w-[160px]">{{ $item->product->name }}</h4>
                                        <p class="text-xs text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <span class="font-bold text-gray-950 shrink-0">
                                    Rp {{ number_format($item->getSubtotal(), 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Coupon / Voucher Input -->
                    <div class="pt-3 border-t border-gray-200 space-y-2.5">
                        <input type="hidden" name="coupon_code" :value="appliedCouponCode">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-gray-700">
                            Punya Kode Kupon / Promo?
                        </label>

                        <template x-if="!appliedCouponCode">
                            <div class="flex items-center gap-2">
                                <input
                                    type="text"
                                    x-model="couponInput"
                                    @keydown.enter.prevent="applyCoupon()"
                                    placeholder="Masukkan kode (cth: VELORA10)"
                                    class="flex-1 min-w-0 px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm uppercase font-bold tracking-wide focus:bg-white focus:outline-none focus:border-indigo-600"
                                >
                                <button
                                    type="button"
                                    @click="applyCoupon()"
                                    :disabled="applyingCoupon"
                                    class="px-4 py-2.5 bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white border border-indigo-200 hover:border-indigo-600 font-extrabold text-sm rounded-xl transition shrink-0"
                                >
                                    <span x-show="!applyingCoupon">Pakai</span>
                                    <span x-show="applyingCoupon" x-cloak>...</span>
                                </button>
                            </div>
                        </template>

                        <template x-if="appliedCouponCode">
                            <div class="flex items-center justify-between gap-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                                <div class="min-w-0">
                                    <span class="text-xs font-black tracking-wider uppercase block" x-text="appliedCouponCode"></span>
                                    <span class="text-[11px] text-emerald-700 block truncate" x-text="appliedCouponName"></span>
                                </div>
                                <button
                                    type="button"
                                    @click="removeCoupon()"
                                    class="text-xs font-bold text-red-600 hover:text-red-700 bg-white border border-red-200 px-2.5 py-1 rounded-lg shrink-0"
                                >
                                    Hapus
                                </button>
                            </div>
                        </template>

                        <p
                            x-show="couponMessage"
                            x-cloak
                            x-text="couponMessage"
                            :class="couponError ? 'text-red-600' : 'text-emerald-700'"
                            class="text-xs font-bold"
                        ></p>
                    </div>

                    <!-- Price Calculations -->
                    <div class="space-y-3 text-sm text-gray-600 pt-3 border-t border-gray-200">
                        <div class="flex justify-between">
                            <span>Subtotal Barang</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center" x-show="discountAmount > 0" x-cloak>
                            <span class="text-emerald-700 font-semibold">Diskon Kupon</span>
                            <span class="font-bold text-emerald-700" x-text="'- ' + formatRupiah(discountAmount)"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Biaya Pengiriman</span>
                            <span class="font-bold text-gray-900" x-text="formatRupiah(shippingCost)"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-gray-400">
                            <span>Asuransi & Biaya Layanan</span>
                            <span class="text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded">GRATIS</span>
                        </div>
                    </div>

                    <!-- Grand Total -->
                    <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-base font-extrabold text-gray-950">Total Pembayaran</span>
                        <span class="text-2xl sm:text-3xl font-black text-indigo-700" x-text="formatRupiah(grandTotal)"></span>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full py-4 px-6 rounded-2xl font-black text-base text-white bg-indigo-600 hover:bg-indigo-700 active:scale-98 transition-all shadow-md text-center block"
                    >
                        Bayar Sekarang & Buat Pesanan &rarr;
                    </button>

                    <div class="text-center text-xs text-gray-400 font-medium space-y-1">
                        <p>Transaksi aman dengan enkripsi SSL 256-Bit</p>
                        <p>Dengan menekan tombol, Anda menyetujui Ketentuan Layanan Velora.</p>
                    </div>
                </div>

            </div>
        </form>

    </div>
</x-storefront-layout>
