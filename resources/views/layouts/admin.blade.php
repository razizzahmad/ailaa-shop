<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Ailaa Shop Management</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ailaa-square.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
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
                        admin: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                        sage: {
                            600: '#4e6d4e',
                            700: '#3e573e',
                            800: '#344634',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col flex-shrink-0 border-r border-slate-800 transition-all duration-300 z-30">
        <!-- Brand Header -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800 gap-3 bg-slate-950">
            <div class="w-10 h-10 rounded-xl bg-slate-900 border border-amber-400/30 flex items-center justify-center p-1.5 shadow-lg overflow-hidden">
                <img src="{{ asset('images/logo-ailaa-icon.png') }}" alt="Logo Ailaa Shop" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="font-serif font-bold text-lg text-white block leading-tight tracking-wide">Ailaa Shop</span>
                <span class="text-[10px] uppercase tracking-wider text-amber-400 font-bold block">Inventory & Admin</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1 text-sm">
            
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 pb-2 pt-1">Menu Utama</div>
            
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-sage-700 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                <span>Dashboard</span>
            </a>

            <!-- Inventory Management -->
            @php
                $lowStockAlertCount = \App\Models\ProductVariant::whereHas('product', fn($q) => $q->where('is_brand_sendiri', true))
                    ->get()
                    ->filter(fn($v) => $v->stock <= ($v->product->min_stock_alert ?? 5))
                    ->count();
            @endphp
            <a href="{{ route('admin.inventory.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.inventory.index') ? 'bg-sage-700 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-boxes-stacked w-5 text-center"></i>
                    <span>Kelola Inventori</span>
                </div>
                @if($lowStockAlertCount > 0)
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-500 text-white animate-pulse" title="{{ $lowStockAlertCount }} stok brand lokal menipis!">
                        {{ $lowStockAlertCount }}
                    </span>
                @endif
            </a>

            <!-- Stock Movement Logs -->
            <a href="{{ route('admin.inventory.logs') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.inventory.logs') ? 'bg-sage-700 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                <span>Riwayat Log Stok</span>
            </a>

            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 pb-2 pt-4">Katalog & Transaksi</div>

            <!-- Products -->
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.products.*') ? 'bg-sage-700 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <i class="fa-solid fa-shirt w-5 text-center"></i>
                <span>Kelola Produk</span>
            </a>

            <!-- Orders -->
            @php
                $pendingOrdersCount = \App\Models\Order::where('order_status', 'pending')->count();
            @endphp
            <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-sage-700 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-receipt w-5 text-center"></i>
                    <span>Pesanan Masuk</span>
                </div>
                @if($pendingOrdersCount > 0)
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-500 text-slate-900">
                        {{ $pendingOrdersCount }}
                    </span>
                @endif
            </a>

            <!-- Reports -->
            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-sage-700 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <i class="fa-solid fa-file-invoice-dollar w-5 text-center"></i>
                <span>Laporan Penjualan</span>
            </a>

            <!-- Store Bank & Settings -->
            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-sage-700 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <i class="fa-solid fa-building-columns w-5 text-center"></i>
                <span>Rekening &amp; Toko</span>
            </a>

            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 pb-2 pt-4">Riset & Prototipe</div>

            <!-- Testing & SUS -->
            <a href="{{ route('testing.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-indigo-400 hover:text-white hover:bg-indigo-950/50">
                <i class="fa-solid fa-vial-circle-check w-5 text-center"></i>
                <span>Uji SUS & Black Box</span>
            </a>

            <!-- View Public Store -->
            <a href="{{ route('shop.home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-emerald-400 hover:text-white hover:bg-slate-800 transition">
                <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i>
                <span>Kunjungi Toko Web</span>
            </a>
        </nav>

        <!-- User Profile & Logout -->
        <div class="p-4 border-t border-slate-800 bg-slate-950 flex items-center justify-between">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <span class="text-xs font-semibold text-white block truncate">{{ Auth::user()->name ?? 'Admin Ailaa' }}</span>
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block">{{ Auth::user()->role ?? 'Admin' }}</span>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 transition rounded-lg hover:bg-slate-800" title="Keluar / Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Top App Bar -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 flex-shrink-0">
            <div>
                <h1 class="text-xl font-bold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                <p class="text-xs text-slate-500 mt-0.5">@yield('page_subtitle', 'Sistem Manajemen Inventori & Penjualan Ailaa Shop')</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- Status Badge -->
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Database: {{ config('database.default') }} (Sinkron Real-time)</span>
                </div>

                <!-- Notifications Pill -->
                @if($lowStockAlertCount > 0)
                    <a href="{{ route('admin.inventory.index', ['status' => 'brand_mukena']) }}" class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold hover:bg-rose-100 transition shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                        <span>{{ $lowStockAlertCount }} Brand Lokal Butuh Restock</span>
                    </a>
                @endif
            </div>
        </header>

        <!-- Dynamic Body Content -->
        <main class="flex-1 overflow-y-auto p-8 bg-slate-50">
            
            <!-- Flash Message Alerts -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg"></i>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>

