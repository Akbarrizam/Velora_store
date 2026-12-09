<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Velora' }} - Temukan Gaya Terbaikmu</title>

    <!-- Google Font: Plus Jakarta Sans (clean, modern) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-feature-settings: 'cv02', 'cv03', 'cv04', 'cv11';
        }
    </style>

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased text-sm sm:text-base">


    <!-- Main Navigation Bar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-xs backdrop-blur-md bg-white/95 transition-all duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2 sm:gap-4 lg:gap-8">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0 group">
                    <!-- Velora Logo Mark -->
                    <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-700 flex items-center justify-center shadow-md group-hover:scale-105 transition-all duration-300 shrink-0">
                        <svg class="w-5 h-5 sm:w-7 sm:h-7" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- V shape -->
                            <path d="M6 6 L14 20 L22 6" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <!-- dot accent below V -->
                            <circle cx="14" cy="24" r="2" fill="white"/>
                        </svg>
                    </div>
                    <div>
                        <!-- Velora wordmark: two-tone -->
                        <div class="flex items-baseline leading-none">
                            <span class="text-xl sm:text-3xl font-black tracking-tight text-gray-900 group-hover:text-indigo-700 transition">Vel</span><span class="text-xl sm:text-3xl font-black tracking-tight text-indigo-600">ora</span>
                        </div>
                        <span class="hidden sm:block text-[10px] sm:text-xs font-bold tracking-widest text-gray-400 uppercase mt-0.5">Temukan Gaya Terbaikmu</span>
                    </div>
                </a>

                <!-- Kategori Dropdown Shortcut -->
                <div class="hidden lg:block shrink-0">
                    <a href="#kategori" class="text-base font-bold text-gray-700 hover:text-indigo-600 flex items-center gap-2 px-4 py-2.5 rounded-xl hover:bg-gray-100 transition">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <span>Kategori</span>
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 max-w-2xl hidden md:block">
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <div class="relative flex items-center">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari di Velora (cth: Keyboard, Kaos, Mouse, Sepatu)..."
                                class="w-full pl-12 pr-28 py-3 bg-gray-50 hover:bg-white focus:bg-white border border-gray-300 rounded-xl text-base placeholder:text-gray-400 focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 shadow-xs transition"
                            >
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <div class="absolute inset-y-0 right-1.5 flex items-center pr-1">
                                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-sm font-bold rounded-lg shadow-xs transition-all">
                                    Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Right Action Bar: Cart & Profile -->
                <div class="flex items-center gap-1.5 sm:gap-4 shrink-0">
                    <!-- Cart Button with Counter -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 sm:p-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50/60 rounded-xl transition-all duration-200 flex items-center justify-center group" title="Keranjang Belanja">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @if (($cartCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-black min-w-[22px] h-[22px] px-1 rounded-full flex items-center justify-center border-2 border-white shadow-md animate-pulse-subtle">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    <div class="h-7 w-px bg-gray-200 hidden sm:block"></div>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="/admin" target="_blank" class="hidden md:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300 hover:bg-amber-200 shadow-xs transition">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-600 animate-ping"></span>
                                Admin Toko
                            </a>
                        @endif

                        <!-- User Profile Menu -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-3 p-1.5 pr-3 text-base font-bold text-gray-800 rounded-xl hover:bg-gray-100 transition">
                                <div class="w-9 h-9 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline font-bold text-gray-900 max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div
                                x-show="open"
                                @click.away="open = false"
                                x-cloak
                                class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 divide-y divide-gray-100 transition-all"
                            >
                                <div class="px-5 py-3">
                                    <p class="text-xs text-gray-400">Masuk sebagai</p>
                                    <p class="text-base font-bold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                    <span class="inline-block mt-1 text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                        {{ auth()->user()->role ?? 'Customer' }}
                                    </span>
                                </div>
                                <div class="py-1">
                                    <a href="{{ route('orders.index') }}" class="block px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition flex items-center justify-between">
                                        <span>Pesanan Saya</span>
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('dashboard') }}" class="block px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition">
                                        Dashboard Saya
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="/admin" target="_blank" class="block px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition">
                                            Panel Admin Toko
                                        </a>
                                    @endif
                                    <a href="{{ route('profile.edit') }}" class="block px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition">
                                        Pengaturan Akun
                                    </a>
                                </div>
                                <div class="py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-5 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 transition">
                                            Keluar (Logout)
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-1.5 sm:gap-3">
                            <a href="{{ route('login') }}" class="px-3 py-1.5 sm:px-5 sm:py-2.5 text-sm sm:text-base font-bold text-gray-700 hover:text-indigo-600 hover:bg-gray-100 rounded-xl transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="px-3.5 py-1.5 sm:px-5 sm:py-2.5 text-sm sm:text-base font-bold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl shadow-sm transition-all duration-200">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Mobile Search Bar -->
            <div class="md:hidden pb-3 pt-1">
                <form action="{{ route('home') }}" method="GET" class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari produk di Velora..."
                        class="w-full pl-10 pr-20 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm placeholder:text-gray-400 focus:bg-white focus:outline-none focus:border-indigo-600"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <div class="absolute inset-y-0 right-1 flex items-center pr-1">
                        <button type="submit" class="px-3 py-1 bg-indigo-600 text-white text-xs font-bold rounded-lg">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="grow">
        <!-- Flash Alert Messages -->
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="p-4 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-900 flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-indigo-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    <a href="{{ route('cart.index') }}" class="text-xs font-bold text-indigo-700 bg-white border border-indigo-300 hover:bg-indigo-50 px-3 py-1.5 rounded-lg transition shrink-0 ml-4">
                        Buka Keranjang &rarr;
                    </a>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 flex items-center gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Professional E-Commerce Footer -->
    <footer class="bg-white border-t border-gray-200 mt-20">
        <!-- Service Guarantees Bar -->
        <div class="border-b border-gray-200 py-8 bg-gray-50/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900">Gratis Ongkir</h4>
                            <p class="text-xs text-gray-500">Bebas ongkir ke seluruh Indonesia</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900">Jaminan 100% Asli</h4>
                            <p class="text-xs text-gray-500">Produk original garansi resmi</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900">Pengiriman Cepat</h4>
                            <p class="text-xs text-gray-500">Proses kirim di hari yang sama</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900">Bantuan 24/7</h4>
                            <p class="text-xs text-gray-500">Customer care siap membantu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Links -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-8 md:gap-12">
                <!-- Col 1: About Velora -->
                <div class="max-w-md">
                    <!-- Mini Logo in footer -->
                    <div class="flex items-center gap-2 mb-3.5">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-700 flex items-center justify-center shadow-sm shrink-0">
                            <svg width="20" height="20" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 6 L14 20 L22 6" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="14" cy="24" r="2" fill="white"/>
                            </svg>
                        </div>
                        <span class="font-black text-lg tracking-tight"><span class="text-gray-900">Vel</span><span class="text-indigo-600">ora</span></span>
                    </div>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-3">
                        Velora adalah marketplace lokal yang menyediakan kebutuhan elektronik, gadget, dan fashion original dengan pengalaman belanja yang praktis, aman, dan menyenangkan.
                    </p>
                    <p class="text-xs text-gray-500 font-medium">Senin - Minggu: 08.00 - 21.00 WIB</p>
                </div>

                <!-- Right Links Group (Tightly Spaced) -->
                <div class="grid grid-cols-2 gap-8 sm:gap-14 md:gap-16 shrink-0">
                    <!-- Col 2: Categories -->
                    <div>
                        <h5 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3.5">Kategori Belanja</h5>
                        <ul class="space-y-2 text-xs sm:text-sm text-gray-600">
                            <li><a href="{{ route('home', ['category' => 'elektronik']) }}" class="hover:text-indigo-600 transition">Elektronik & Komputer</a></li>
                            <li><a href="{{ route('home', ['category' => 'pakaian-fashion']) }}" class="hover:text-indigo-600 transition">Pakaian & Gaya Hidup</a></li>
                            <li><a href="{{ route('home', ['category' => 'aksesoris-gadget']) }}" class="hover:text-indigo-600 transition">Aksesoris & Setup Meja</a></li>
                            <li><a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Semua Kategori Produk</a></li>
                        </ul>
                    </div>

                    <!-- Col 3: Customer Service -->
                    <div>
                        <h5 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3.5">Layanan Pelanggan</h5>
                        <ul class="space-y-2 text-xs sm:text-sm text-gray-600">
                            <li><a href="{{ route('orders.track') }}" class="font-bold text-indigo-700 hover:text-indigo-900 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                <span>Lacak Pesanan Saya</span>
                            </a></li>
                            <li><a href="#bantuan" class="hover:text-indigo-600 transition">Pusat Bantuan</a></li>
                            <li><a href="#cara-beli" class="hover:text-indigo-600 transition">Cara Pembelian</a></li>
                            <li><a href="#pengembalian" class="hover:text-indigo-600 transition">Kebijakan Pengembalian</a></li>
                            <li><a href="#ongkir" class="hover:text-indigo-600 transition">Informasi Ongkos Kirim</a></li>
                            <li><a href="#syarat" class="hover:text-indigo-600 transition">Syarat & Ketentuan</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} <span class="font-black text-gray-700">Vel<span class="text-indigo-600">ora</span></span>. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-4 text-gray-400">
                    <span>Keamanan Transaksi Terjamin SSL 256-Bit</span>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>

