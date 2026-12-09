<x-storefront-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8 font-medium">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Beranda</a>
            <span>/</span>
            @if ($product->category)
                <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600 transition">
                    {{ $product->category->name }}
                </a>
                <span>/</span>
            @endif
            <span class="text-gray-950 font-bold truncate">{{ $product->name }}</span>
        </nav>

        <!-- Main Product Detail Card -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-10 mb-12 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-14 items-start">

                <!-- Left: Product Photo Area -->
                <div>
                    <div class="aspect-square bg-gray-50 rounded-2xl overflow-hidden border border-gray-200 flex items-center justify-center p-4 group">
                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-500 ease-out"
                            >
                        @else
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm text-gray-400 mt-3 font-semibold">Foto Produk Belum Tersedia</span>
                            </div>
                        @endif
                    </div>

                    <!-- Trust Points Bar -->
                    <div class="grid grid-cols-3 gap-2 sm:gap-3.5 mt-4 sm:mt-5 text-center">
                        <div class="p-2.5 sm:p-3.5 bg-gray-50 border border-gray-200 rounded-xl sm:rounded-2xl">
                            <span class="text-xs sm:text-sm font-extrabold text-gray-900 block">Original 100%</span>
                            <span class="text-[11px] sm:text-xs text-gray-500 mt-0.5 block">Garansi Resmi</span>
                        </div>
                        <div class="p-2.5 sm:p-3.5 bg-gray-50 border border-gray-200 rounded-xl sm:rounded-2xl">
                            <span class="text-xs sm:text-sm font-extrabold text-gray-900 block">Bebas Ongkir</span>
                            <span class="text-[11px] sm:text-xs text-gray-500 mt-0.5 block">Se-Indonesia</span>
                        </div>
                        <div class="p-2.5 sm:p-3.5 bg-gray-50 border border-gray-200 rounded-xl sm:rounded-2xl">
                            <span class="text-xs sm:text-sm font-extrabold text-gray-900 block">30 Hari Retur</span>
                            <span class="text-[11px] sm:text-xs text-gray-500 mt-0.5 block">Jika Kendala</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Product Information & Action Form -->
                <div>
                    <!-- Category & Status -->
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-xs font-black uppercase tracking-wider text-indigo-800 bg-indigo-100 px-3 py-1 rounded-lg">
                            {{ $product->category->name ?? 'Produk' }}
                        </span>
                        @if ($product->stock > 0)
                            <span class="text-sm font-bold text-indigo-700 flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                Stok Tersedia ({{ $product->stock }})
                            </span>
                        @else
                            <span class="text-sm font-bold text-red-600 flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-950 leading-tight mb-4">
                        {{ $product->name }}
                    </h1>

                    <!-- Rating Mockup -->
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-600 pb-5 border-b border-gray-100">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-5 h-5 text-amber-400 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span class="font-extrabold text-gray-900 text-base">4.9</span>
                        </div>
                        <span>&bull;</span>
                        <span class="font-medium">Terjual 150+ unit</span>
                        <span>&bull;</span>
                        <span class="text-indigo-700 font-bold">99% Pembeli Puas</span>
                    </div>

                    <!-- Price Box -->
                    <div class="bg-gray-50 rounded-2xl p-5 my-6 border border-gray-100">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-1">Harga Terbaik Hari Ini</span>
                        <div class="text-3xl sm:text-4xl lg:text-5xl font-black text-indigo-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        <span class="text-xs text-gray-500 mt-2 block font-medium">Harga sudah termasuk PPN & asuransi pengiriman standar</span>
                    </div>

                    <!-- Shipping Estimator Card -->
                    <div class="p-4 bg-indigo-50/50 border border-indigo-200/60 rounded-2xl mb-6 text-sm text-gray-700 space-y-1.5">
                        <div class="flex items-center gap-2 text-gray-900 font-bold">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                            </svg>
                            <span>Layanan Pengiriman: Bebas Ongkir</span>
                        </div>
                        <p class="text-gray-600 pl-7 text-xs sm:text-sm">Estimasi tiba dalam 1 - 3 hari kerja langsung ke alamat tujuan.</p>
                    </div>

                    <!-- Cart Purchase Form -->
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST" class="space-y-5 pt-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="flex items-center gap-4">
                                <label for="quantity" class="text-sm font-bold text-gray-800">Jumlah Pembelian:</label>
                                <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden bg-white shadow-xs" x-data="{ qty: 1, max: {{ $product->stock }} }">
                                    <button
                                        type="button"
                                        @click="if (qty > 1) qty--"
                                        class="w-11 h-11 flex items-center justify-center text-gray-700 hover:bg-gray-100 active:scale-95 transition font-black text-lg"
                                    >&minus;</button>
                                    <input
                                        type="number"
                                        id="quantity"
                                        name="quantity"
                                        x-model.number="qty"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        class="w-16 text-center border-none focus:ring-0 text-base font-black p-1 text-gray-900"
                                        required
                                    >
                                    <button
                                        type="button"
                                        @click="if (qty < max) qty++"
                                        class="w-11 h-11 flex items-center justify-center text-gray-700 hover:bg-gray-100 active:scale-95 transition font-black text-lg"
                                    >+</button>
                                </div>
                                <span class="text-sm font-medium text-gray-500">Tersisa <strong class="text-gray-900 font-bold">{{ $product->stock }}</strong> barang</span>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-4 pt-3">
                                <button
                                    type="submit"
                                    class="flex-1 py-4 px-8 bg-indigo-600 hover:bg-indigo-700 active:scale-98 text-white font-black text-base rounded-2xl shadow-md transition-all duration-200 flex items-center justify-center gap-3 group"
                                >
                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    <span>Masukkan ke Keranjang</span>
                                </button>
                                <a
                                    href="{{ route('home') }}"
                                    class="py-4 px-6 text-center text-base font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 active:scale-98 rounded-2xl transition-all"
                                >
                                    Lihat Produk Lain
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="pt-4">
                            <button disabled class="w-full py-4 bg-gray-200 text-gray-500 font-bold text-base rounded-2xl cursor-not-allowed">
                                Stok Saat Ini Sedang Habis
                            </button>
                            <a href="{{ route('home') }}" class="block text-center mt-4 text-sm font-bold text-indigo-600 hover:underline">
                                &larr; Kembali ke Katalog Belanja
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description Details Section -->
        <div class="bg-white rounded-3xl border border-gray-200 p-8 sm:p-10 mb-12 shadow-sm">
            <h3 class="text-xl font-black text-gray-900 pb-4 border-b border-gray-200 mb-6">
                Deskripsi & Spesifikasi Produk
            </h3>
            <div class="text-base text-gray-700 leading-relaxed space-y-4">
                {!! nl2br(e($product->description ?? 'Belum ada deskripsi lengkap untuk produk ini.')) !!}
            </div>

            <div class="mt-10 pt-6 border-t border-gray-100">
                <h4 class="text-sm font-bold uppercase tracking-wider text-gray-500 mb-2">Kebijakan Garansi & Pengiriman</h4>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Setiap barang yang dibeli dilengkapi garansi toko selama 30 hari kalender. Mohon sertakan video unboxing lengkap tanpa jeda untuk proses klaim komplain.
                </p>
            </div>
        </div>

        <!-- Related Products Section -->
        @if ($relatedProducts->count() > 0)
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-gray-900 mb-6">Produk Pilihan Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $related)
                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div class="aspect-square bg-gray-100 relative overflow-hidden flex items-center justify-center">
                                @if ($related->image)
                                    <img
                                        src="{{ asset('storage/' . $related->image) }}"
                                        alt="{{ $related->name }}"
                                        class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                                    >
                                @else
                                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="p-5">
                                <h4 class="font-bold text-base text-gray-900 line-clamp-1 group-hover:text-indigo-600 transition">
                                    <a href="{{ route('products.show', $related->slug) }}">
                                        {{ $related->name }}
                                    </a>
                                </h4>
                                <span class="text-lg font-black text-gray-950 mt-1.5 block">
                                    Rp {{ number_format($related->price, 0, ',', '.') }}
                                </span>
                                <a
                                    href="{{ route('products.show', $related->slug) }}"
                                    class="mt-4 block text-center py-2.5 bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-800 font-bold text-sm rounded-xl transition duration-200"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-storefront-layout>
