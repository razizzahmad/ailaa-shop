<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ailaa Shop - Koleksi Pakaian Brand Lokal')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ailaa-square.png') }}">
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f7f6f2',
                            100: '#eeebe1',
                            200: '#ded8c5',
                            300: '#c8bfa2',
                            400: '#b1a37f',
                            500: '#9b8b64',
                            600: '#837250',
                            700: '#695a40',
                            800: '#524734',
                            900: '#41382a',
                        },
                        sage: {
                            50: '#f4f7f4',
                            100: '#e5ece5',
                            200: '#ceddce',
                            300: '#abc4ab',
                            400: '#83a583',
                            500: '#648864',
                            600: '#4e6d4e',
                            700: '#3e573e',
                            800: '#344634',
                            900: '#2c3a2c',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        [x-cloak] { display: none !important; }
        .font-serif-luxury { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#faf9f6] text-gray-800 font-sans antialiased flex flex-col min-h-screen">

    <!-- Top Announcement Bar -->
    <div class="bg-sage-800 text-white text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-1 text-center sm:text-left">
            <div class="flex items-center gap-2 justify-center">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Koleksi Brand Lokal Ailaa Signature kini tersedia! Belanja aman dengan perlindungan data pembeli.</span>
            </div>
            <div class="flex items-center gap-3 sm:gap-4 text-[11px] text-sage-200 flex-wrap justify-center">
                <a href="{{ route('shop.track') }}" class="hover:text-white transition flex items-center gap-1">
                    <i class="fa-solid fa-truck-fast"></i> Lacak Pesanan
                </a>
                <span>|</span>
                <a href="{{ route('testing.index') }}" class="hover:text-amber-300 transition text-amber-200 flex items-center gap-1 font-semibold">
                    <i class="fa-solid fa-flask"></i> Uji Prototipe (SUS)
                </a>
                <span>|</span>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-0.5 rounded-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold transition flex items-center gap-1">
                            <i class="fa-solid fa-gauge-high"></i> Portal Admin
                        </a>
                        <span>|</span>
                    @endif
                    <a href="{{ route('account.index') }}" class="hover:text-white transition flex items-center gap-1 font-semibold text-white">
                        <i class="fa-solid fa-user-circle"></i> {{ auth()->user()->name }}
                    </a>
                    <span>|</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-rose-300 transition flex items-center gap-1">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="hover:text-white transition font-semibold">
                        Daftar
                    </a>
                    <span>|</span>
                    <a href="{{ route('login') }}" class="px-2.5 py-0.5 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold transition flex items-center gap-1">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm backdrop-blur-md bg-white/95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('shop.home') }}" class="flex items-center gap-2.5 group">
                        <div class="w-11 h-11 rounded-full bg-sage-900 border border-amber-400/30 flex items-center justify-center p-1.5 shadow-md group-hover:scale-105 transition overflow-hidden">
                            <img src="{{ asset('images/logo-ailaa-icon.png') }}" alt="Logo Ailaa Shop" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <span class="font-serif-luxury text-2xl font-bold text-gray-900 tracking-wide block leading-none">Ailaa Shop</span>
                            <span class="text-[10px] tracking-widest uppercase text-sage-700 font-semibold block mt-0.5">Fashion & Brand Lokal</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ route('shop.home') }}" class="text-sm font-semibold {{ request()->routeIs('shop.home') ? 'text-sage-700' : 'text-gray-600 hover:text-sage-700' }} transition">
                        Beranda
                    </a>
                    <a href="{{ route('shop.catalog') }}" class="text-sm font-semibold {{ request()->routeIs('shop.catalog') && !request()->filled('brand_sendiri') ? 'text-sage-700' : 'text-gray-600 hover:text-sage-700' }} transition">
                        Semua Produk
                    </a>
                    <a href="{{ route('shop.catalog', ['brand_sendiri' => 1]) }}" class="text-sm font-semibold {{ request()->filled('brand_sendiri') ? 'text-sage-700' : 'text-gray-600 hover:text-sage-700' }} transition flex items-center gap-1.5">
                        <span class="px-2 py-0.5 text-[11px] bg-amber-100 text-amber-800 rounded-full font-bold">Brand Sendiri</span>
                        Brand Lokal Signature
                    </a>
                    <a href="{{ route('shop.track') }}" class="text-sm font-semibold {{ request()->routeIs('shop.track') ? 'text-sage-700' : 'text-gray-600 hover:text-sage-700' }} transition">
                        Lacak Pesanan
                    </a>
                </nav>

                <!-- Search & Cart Action -->
                <div class="flex items-center gap-4">
                    <!-- Quick Search Bar -->
                    <form action="{{ route('shop.catalog') }}" method="GET" class="hidden sm:flex relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk brand lokal..." class="w-48 lg:w-64 pl-9 pr-4 py-2 text-xs rounded-full border border-gray-200 bg-gray-50 focus:bg-white focus:outline-none focus:border-sage-600 focus:ring-1 focus:ring-sage-600 transition">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    </form>

                    <!-- Cart Button with Counter -->
                    @php
                        $cart = session()->get('cart', []);
                        $cartCount = array_sum(array_column($cart, 'quantity'));
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-full bg-sage-50 text-sage-800 hover:bg-sage-100 transition shadow-sm border border-sage-200/60 flex items-center justify-center group" title="Keranjang Belanja">
                        <i class="fa-solid fa-bag-shopping text-lg group-hover:scale-110 transition"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-rose-600 text-white text-[11px] font-bold w-5 h-5 rounded-full flex items-center justify-center border-2 border-white shadow-sm animate-bounce">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden p-2 text-gray-600 hover:text-gray-900 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Nav Dropdown -->
            <div id="mobileMenu" class="hidden md:hidden py-4 border-t border-gray-100 space-y-3">
                <form action="{{ route('shop.catalog') }}" method="GET" class="relative mb-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk brand lokal..." class="w-full pl-9 pr-4 py-2 text-xs rounded-full border border-gray-200 bg-gray-50 focus:bg-white">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </form>
                <a href="{{ route('shop.home') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-gray-700 hover:bg-sage-50">Beranda</a>
                <a href="{{ route('shop.catalog') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-gray-700 hover:bg-sage-50">Semua Produk</a>
                <a href="{{ route('shop.catalog', ['brand_sendiri' => 1]) }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-amber-800 bg-amber-50">🌟 Koleksi Brand Lokal</a>
                <a href="{{ route('shop.track') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-gray-700 hover:bg-sage-50">Lacak Pesanan</a>
                <a href="{{ route('testing.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-indigo-700 bg-indigo-50">🧪 Uji Prototipe & Evaluasi SUS</a>
                <div class="pt-2 border-t border-gray-100 space-y-2">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-slate-900 bg-amber-100">⚙️ Portal Admin</a>
                        @endif
                        <a href="{{ route('account.index') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-sage-800 bg-sage-50">👤 Akun Saya ({{ auth()->user()->name }})</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-semibold text-rose-700 hover:bg-rose-50">🚪 Keluar</button>
                        </form>
                    @else
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('login') }}" class="text-center px-3 py-2 rounded-lg text-sm font-bold bg-sage-700 text-white">Masuk</a>
                            <a href="{{ route('register') }}" class="text-center px-3 py-2 rounded-lg text-sm font-bold border border-sage-700 text-sage-700">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm mb-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm mb-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm mb-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-info text-blue-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('info') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-700 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t border-gray-800 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-gray-800">
                
                <!-- Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-full bg-gray-800 border border-amber-400/30 flex items-center justify-center p-1.5 overflow-hidden">
                            <img src="{{ asset('images/logo-ailaa-icon.png') }}" alt="Logo Ailaa Shop" class="w-full h-full object-contain">
                        </div>
                        <span class="font-serif-luxury text-2xl font-bold text-white">Ailaa Shop</span>
                    </div>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Toko pakaian brand lokal eksklusif berkualitas tinggi. Didesain dengan material premium yang jatuh, adem, dan nyaman untuk menemani gaya berpakaian harian Anda.
                    </p>
                    <div class="flex items-center gap-3 text-gray-400 text-sm">
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-sage-600 hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-sage-600 hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-sage-600 hover:text-white flex items-center justify-center transition"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Navigasi Belanja</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="{{ route('shop.home') }}" class="hover:text-sage-400 transition">Beranda Utama</a></li>
                        <li><a href="{{ route('shop.catalog') }}" class="hover:text-sage-400 transition">Katalog Produk</a></li>
                        <li><a href="{{ route('shop.catalog', ['brand_sendiri' => 1]) }}" class="hover:text-amber-400 transition">Koleksi Brand Lokal</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-sage-400 transition">Keranjang Belanja</a></li>
                        <li><a href="{{ route('shop.track') }}" class="hover:text-sage-400 transition">Lacak Status Pesanan</a></li>
                    </ul>
                </div>

                <!-- Testing & Research Info -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Informasi Penelitian</h4>
                    <p class="text-xs text-gray-400 leading-relaxed mb-3">
                        Prototipe E-Commerce berbasis Web dengan Fitur Manajemen Inventori untuk Meningkatkan Efisiensi Penjualan Produk Pakaian Brand Lokal pada Ailaa Shop.
                    </p>
                    <div class="space-y-2 text-xs">
                        <a href="{{ route('testing.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-900/60 text-indigo-300 border border-indigo-700/50 hover:bg-indigo-800 transition">
                            <i class="fa-solid fa-chart-simple"></i>
                            <span>Evaluasi SUS & Black Box</span>
                        </a>
                    </div>
                </div>

                <!-- Customer Service & Payment -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Bantuan & Kontak</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-sage-400"></i>
                            <span>+62 822-7915-6932</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-sage-400"></i>
                            <span>kontak@ailaashop.com</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-sage-400"></i>
                            <span>Sentra Fashion Brand Lokal, Indonesia</span>
                        </li>
                    </ul>
                    <div class="mt-4 pt-4 border-t border-gray-800">
                        <span class="text-[11px] text-gray-500 block mb-2">Metode Pembayaran:</span>
                        <div class="flex items-center gap-2 text-gray-400 text-xs">
                            <span class="px-2 py-1 bg-gray-800 rounded font-semibold text-[10px]">BCA</span>
                            <span class="px-2 py-1 bg-gray-800 rounded font-semibold text-[10px]">MANDIRI</span>
                            <span class="px-2 py-1 bg-gray-800 rounded font-semibold text-[10px]">BRI</span>
                            <span class="px-2 py-1 bg-gray-800 rounded font-semibold text-[10px]">QRIS</span>
                            <span class="px-2 py-1 bg-gray-800 rounded font-semibold text-[10px]">COD</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="pt-8 text-center text-xs text-gray-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} Ailaa Shop. Hak Cipta Dilindungi. Prototipe Sistem E-Commerce & Inventori.</span>
                <span class="text-gray-600">Dikembangkan dengan Laravel & MySQL / SQLite</span>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Action Button -->
    <a href="https://wa.me/6282279156932?text=Halo%20Admin%20Ailaa%20Shop,%20saya%20tertarik%20dengan%20koleksi%20brand%20lokal%20Anda" target="_blank" class="fixed bottom-6 right-6 z-50 bg-emerald-600 hover:bg-emerald-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition duration-300 group" title="Chat WhatsApp Customer Service">
        <i class="fa-brands fa-whatsapp text-3xl"></i>
        <span class="absolute right-16 bg-gray-900 text-white text-xs px-3 py-1.5 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition pointer-events-none shadow-md">
            Butuh Bantuan? Chat CS Kami
        </span>
    </a>

    <script>
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>

