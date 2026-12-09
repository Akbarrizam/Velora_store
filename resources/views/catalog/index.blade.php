<x-storefront-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- E-Commerce Hero Promo Banner Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">
            <!-- Animated Hero Carousel (Left 2 Columns) -->
            <div
                x-data="{
                    activeSlide: 0,
                    slides: [
                        {
                            badge: 'Promo Spesial Minggu Ini',
                            title: 'Upgrade Setup & Ruang Kerja Idamanmu',
                            desc: 'Dapatkan koleksi perlengkapan kerja & elektronik original dengan diskon s/d 40% dan proteksi garansi resmi.',
                            cta: 'Belanja Sekarang',
                            link: '#produk',
                            gradient: 'from-indigo-900 via-violet-900 to-purple-900',
                            accent: 'Garansi 30 Hari Retur'
                        },
                        {
                            badge: 'Koleksi Fashion Terbaru',
                            title: 'Tampil Percaya Diri dengan Gaya Masa Kini',
                            desc: 'Material premium berstandar internasional, nyaman dipakai seharian untuk gaya kasual maupun formal.',
                            cta: 'Lihat Fashion',
                            link: '{{ route('home', ['category' => 'pakaian-pria']) }}',
                            gradient: 'from-slate-900 via-indigo-900 to-blue-950',
                            accent: 'Bahan Cotton 100%'
                        },
                        {
                            badge: 'Gratis Ongkir Seluruh Indonesia',
                            title: 'Pesta Bebas Ongkir Tanpa Syarat Minimum',
                            desc: 'Belanja berapa pun tetap hemat. Pengiriman kilat dan aman langsung sampai ke depan pintu rumahmu.',
                            cta: 'Klaim Sekarang',
                            link: '#produk',
                            gradient: 'from-violet-950 via-purple-900 to-indigo-900',
                            accent: 'Bisa Bayar di Tempat (COD)'
                        }
                    ],
                    timer: null,
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                    },
                    prev() {
                        this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
                    },
                    startTimer() {
                        this.timer = setInterval(() => { this.next() }, 5500);
                    },
                    stopTimer() {
                        if (this.timer) clearInterval(this.timer);
                    }
                }"
                x-init="startTimer()"
                @mouseenter="stopTimer()"
                @mouseleave="startTimer()"
                class="lg:col-span-2 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-lg min-h-[360px] sm:min-h-[420px] transition-all duration-500">
                <!-- Carousel Slides -->
                <template x-for="(slide, index) in slides" :key="index">
                    <div
                        x-show="activeSlide === index"
                        x-transition:enter="transition ease-out duration-700"
                        x-transition:enter-start="opacity-0 translate-x-12"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        x-transition:leave="transition ease-in duration-300 absolute inset-0"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0 -translate-x-12"
                        :class="'w-full h-full p-6 pb-16 sm:p-12 sm:pb-16 lg:p-14 text-white flex flex-col justify-between bg-gradient-to-r ' + slide.gradient">
                        <div class="relative z-10 max-w-xl">
                            <span
                                x-text="slide.badge"
                                class="inline-block px-3.5 py-1 sm:px-4 sm:py-1.5 rounded-full text-xs sm:text-sm font-extrabold uppercase tracking-wider bg-white/20 text-white backdrop-blur-md border border-white/25 mb-3 sm:mb-4 shadow-xs"></span>
                            <h1
                                x-text="slide.title"
                                class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight mb-3 sm:mb-4 drop-shadow-sm"></h1>
                            <p
                                x-text="slide.desc"
                                class="text-white/90 text-sm sm:text-lg mb-6 sm:mb-8 leading-relaxed max-w-lg"></p>
                            <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                                <a
                                    :href="slide.link"
                                    class="px-5 py-2.5 sm:px-7 sm:py-3.5 bg-white text-gray-900 hover:bg-indigo-50 active:scale-95 font-black text-sm sm:text-base rounded-xl sm:rounded-2xl shadow-md transition-all duration-200 flex items-center gap-2 group">
                                    <span x-text="slide.cta"></span>
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                                <span
                                    x-text="slide.accent"
                                    class="text-sm font-bold text-white/80 px-3 py-1.5 rounded-xl bg-black/20 backdrop-blur-xs"></span>
                            </div>
                        </div>

                        <!-- Abstract Background Decoration -->
                        <div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
                        <div class="absolute right-12 top-10 w-44 h-44 rounded-full bg-violet-400/20 blur-xl pointer-events-none animate-float-slow"></div>
                    </div>
                </template>

                <!-- Navigation Controls (Prev/Next Arrows) -->
                <div class="absolute bottom-4 right-4 sm:bottom-6 sm:right-6 z-20 flex items-center gap-2 sm:gap-3">
                    <button
                        @click="prev()"
                        class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-black/30 hover:bg-black/50 text-white backdrop-blur-md flex items-center justify-center border border-white/20 active:scale-90 transition-all"
                        title="Slide Sebelumnya">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    <button
                        @click="next()"
                        class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-black/30 hover:bg-black/50 text-white backdrop-blur-md flex items-center justify-center border border-white/20 active:scale-90 transition-all"
                        title="Slide Selanjutnya">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                </div>

                <!-- Slide Dots Indicators -->
                <div class="absolute bottom-5 left-6 sm:bottom-6 sm:left-14 z-20 flex items-center gap-2">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button
                            @click="activeSlide = index"
                            class="h-2.5 rounded-full transition-all duration-300"
                            :class="activeSlide === index ? 'w-8 bg-white' : 'w-2.5 bg-white/40 hover:bg-white/70'"></button>
                    </template>
                </div>
            </div>

            <!-- Mini Promo Cards (Right Column) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-5">
                <!-- Mini Card 1 -->
                <div class="rounded-3xl bg-gradient-to-br from-amber-50 via-orange-50 to-amber-100/60 border border-amber-200/90 p-7 flex flex-col justify-between shadow-sm hover:shadow-md transition-all duration-300">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-lg text-xs font-black uppercase tracking-wider bg-amber-200 text-amber-950 mb-3">
                            Official Store
                        </span>
                        <h3 class="font-extrabold text-gray-900 text-lg sm:text-xl leading-snug">
                            100% Produk Original & Bergaransi Resmi
                        </h3>
                        <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                            Semua barang dikirim langsung dari distributor terverifikasi dengan jaminan uang kembali.
                        </p>
                    </div>
                    <div class="pt-6 flex items-center justify-between">
                        <a href="{{ route('home', ['category' => 'elektronik']) }}" class="text-sm font-extrabold text-amber-900 hover:text-amber-700 flex items-center gap-1 group">
                            <span>Lihat Elektronik</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </a>
                        <span class="text-xs font-bold text-gray-500 bg-white/70 px-2.5 py-1 rounded-md">Garansi Pabrik</span>
                    </div>
                </div>

                <!-- Mini Card 2 -->
                <div class="rounded-3xl bg-gradient-to-br from-indigo-50 via-blue-50 to-indigo-100/60 border border-indigo-200/90 p-7 flex flex-col justify-between shadow-sm hover:shadow-md transition-all duration-300">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-lg text-xs font-black uppercase tracking-wider bg-indigo-200 text-indigo-950 mb-3">
                            Bebas Biaya Kirim
                        </span>
                        <h3 class="font-extrabold text-gray-900 text-lg sm:text-xl leading-snug">
                            Gratis Ongkos Kirim Tanpa Syarat Minimum
                        </h3>
                        <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                            Gunakan ekspedisi pilihan untuk pengiriman kilat dengan pelacakan nomor resi otomatis.
                        </p>
                    </div>
                    <div class="pt-6 flex items-center justify-between">
                        <a href="{{ route('home') }}" class="text-sm font-extrabold text-indigo-900 hover:text-indigo-700 flex items-center gap-1 group">
                            <span>Cek Semua Produk</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </a>
                        <span class="text-xs font-bold text-indigo-800 bg-indigo-100 px-2.5 py-1 rounded-md">Tersedia COD</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Navigation Chips -->
        <div id="kategori" class="mb-10">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">Kategori Pilihan</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Pilih kategori untuk mempermudah pencarian kebutuhanmu</p>
                </div>
                @if(request('category') || request('search'))
                <a href="{{ route('home') }}" class="text-sm font-bold text-red-600 hover:text-red-700 flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded-xl border border-red-200 transition">
                    <span>Hapus Filter</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
                @endif
            </div>

            <!-- Categories Horizontal Bar -->
            <div class="flex items-center gap-3 overflow-x-auto pb-3 scrollbar-none">
                <a
                    href="{{ route('home', ['search' => request('search')]) }}"
                    class="px-5 py-3 rounded-2xl text-sm sm:text-base font-bold whitespace-nowrap transition-all duration-200 flex items-center gap-2.5 {{ !request('category') ? 'bg-indigo-600 text-white shadow-md scale-102' : 'bg-white text-gray-800 border border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Semua Kategori</span>
                </a>

                @foreach ($categories as $category)
                <a
                    href="{{ route('home', ['category' => $category->slug, 'search' => request('search')]) }}"
                    class="px-5 py-3 rounded-2xl text-sm sm:text-base font-bold whitespace-nowrap transition-all duration-200 flex items-center gap-2.5 {{ request('category') === $category->slug ? 'bg-indigo-600 text-white shadow-md scale-102' : 'bg-white text-gray-800 border border-gray-200 hover:border-gray-300 hover:bg-gray-50' }}">
                    @if(str_contains(strtolower($category->name), 'elektronik'))
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    @elseif(str_contains(strtolower($category->name), 'pakaian') || str_contains(strtolower($category->name), 'fashion'))
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    @endif
                    <span>{{ $category->name }}</span>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ request('category') === $category->slug ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $category->products_count }}
                    </span>
                </a>
                @endforeach
            </div>
        </div>

        <!-- Filter Active Notice -->
        @if ($selectedCategory || $searchQuery)
        <div class="mb-8 p-5 rounded-2xl bg-white border border-gray-200 flex flex-wrap items-center justify-between gap-4 shadow-xs">
            <div class="text-sm sm:text-base text-gray-700">
                Menampilkan hasil untuk:
                @if ($selectedCategory)
                kategori <strong class="text-gray-950 font-black">"{{ $selectedCategory->name }}"</strong>
                @endif
                @if ($searchQuery)
                kata kunci <strong class="text-gray-950 font-black">"{{ $searchQuery }}"</strong>
                @endif
                <span class="text-gray-500 font-medium">({{ $products->total() }} barang ditemukan)</span>
            </div>
            <a href="{{ route('home') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 underline">
                Reset Filter Pencarian
            </a>
        </div>
        @endif

        <!-- Product Grid Section -->
        <div id="produk" class="mb-12">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                <div>
                    <h2 class="text-xl sm:text-3xl font-black text-gray-950 tracking-tight">
                        {{ $selectedCategory ? $selectedCategory->name : 'Daftar Produk Terbaru' }}
                    </h2>
                    <p class="text-xs sm:text-base text-gray-500 mt-1">Pilihan produk berkualitas dengan rating tertinggi</p>
                </div>
                <span class="text-xs sm:text-sm font-semibold text-gray-500">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</span>
            </div>

            @if ($products->count() > 0)
            <div class="grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $product)
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group">
                    <!-- Product Image -->
                    <div class="aspect-square bg-gray-100 relative overflow-hidden flex items-center justify-center">
                        @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500 ease-out">
                        @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                            <svg class="w-12 h-12 text-gray-300 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-xs font-semibold text-gray-400 mt-2">Foto Produk</span>
                        </div>
                        @endif

                        @if ($product->stock <= 0)
                            <div class="absolute inset-0 bg-white/80 backdrop-blur-xs flex items-center justify-center">
                            <span class="bg-gray-900 text-white text-xs font-black uppercase tracking-wider px-3.5 py-1.5 rounded-lg shadow-sm">
                                Stok Habis
                            </span>
                    </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="p-3.5 sm:p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <!-- Category Tag -->
                        <span class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-indigo-700 block mb-1">
                            {{ $product->category->name ?? 'Produk' }}
                        </span>

                        <!-- Product Title -->
                        <h3 class="font-extrabold text-gray-900 text-sm sm:text-lg line-clamp-2 leading-snug group-hover:text-indigo-600 transition">
                            <a href="{{ route('products.show', $product->slug) }}">
                                {{ $product->name }}
                            </a>
                        </h3>

                        <!-- Price -->
                        <div class="mt-2 sm:mt-3">
                            <span class="text-base sm:text-2xl font-black text-gray-950 block">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Location & Rating Mockup -->
                        <div class="mt-2.5 sm:mt-3 pt-2.5 sm:pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] sm:text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-amber-400 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span class="font-bold text-gray-800">4.9</span>
                            </span>
                            <span class="font-medium">Stok: <strong class="text-gray-900 font-bold">{{ $product->stock }}</strong></span>
                        </div>
                    </div>

                    <!-- Add to Cart Button -->
                    <div class="mt-3 sm:mt-4 pt-2 sm:pt-3">
                        @if ($product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button
                                type="submit"
                                class="w-full py-2 px-2.5 sm:py-2.5 sm:px-4 bg-indigo-50 hover:bg-indigo-600 text-indigo-800 hover:text-white font-extrabold text-xs sm:text-sm rounded-xl border border-indigo-200 hover:border-indigo-600 active:scale-95 transition-all duration-200 flex items-center justify-center gap-1.5 sm:gap-2 shadow-xs">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                <span class="truncate">Keranjang</span>
                            </button>
                        </form>
                        @else
                        <button
                            type="button"
                            disabled
                            class="w-full py-2.5 text-sm font-bold text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed">
                            Stok Habis
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $products->links() }}
        </div>
        @else
        <!-- Clean Empty State -->
        <div class="text-center py-20 bg-white rounded-3xl border border-gray-200 shadow-xs">
            <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4 text-gray-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-black text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
            <p class="text-sm sm:text-base text-gray-600 max-w-md mx-auto mb-6">
                Tidak ada barang yang cocok dengan kata kunci atau kategori yang Anda pilih. Silakan gunakan kata kunci lain.
            </p>
            <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-xl text-sm font-bold hover:bg-indigo-700 active:scale-95 shadow-sm transition-all">
                Tampilkan Semua Produk
            </a>
        </div>
        @endif
    </div>

    </div>
</x-storefront-layout>
