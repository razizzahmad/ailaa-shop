<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Ailaa Shop Management</title>
    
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-900 text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo and Heading -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-sage-700 flex items-center justify-center text-white mx-auto mb-3 shadow-xl font-serif text-2xl font-bold">
                A
            </div>
            <h1 class="font-serif text-2xl font-bold text-white tracking-wide">Ailaa Shop Admin</h1>
            <p class="text-xs text-slate-400 mt-1">Sistem Manajemen Inventori & Pesanan Brand Lokal</p>
        </div>

        <!-- Login Card -->
        <div class="bg-slate-800 border border-slate-700 rounded-3xl p-8 shadow-2xl">
            
            @if($errors->any())
                <div class="mb-5 bg-rose-950/60 border border-rose-800 text-rose-300 text-xs p-3.5 rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <input type="email" id="inputEmail" name="email" value="{{ old('email', 'admin@ailaashop.com') }}" required class="w-full text-xs pl-9 pr-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-sage-500 focus:ring-1 focus:ring-sage-500">
                        <i class="fa-solid fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kata Sandi (Password)</label>
                    <div class="relative">
                        <input type="password" id="inputPassword" name="password" value="password" required class="w-full text-xs pl-9 pr-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-sage-500 focus:ring-1 focus:ring-sage-500">
                        <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 text-sage-600 focus:ring-sage-500">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-sage-700 hover:bg-sage-600 text-white font-bold text-xs shadow-lg transition duration-200 mt-2">
                    Masuk ke Dashboard Admin
                </button>
            </form>

            <!-- Quick Demo Credentials for Prototype Testing -->
            <div class="mt-6 pt-5 border-t border-slate-700 text-center">
                <span class="text-[11px] text-slate-400 block mb-2">Akun Uji Coba Cepat (Demo Prototipe):</span>
                <div class="grid grid-cols-2 gap-2 text-[10px]">
                    <button type="button" onclick="fillAdmin()" class="p-2 rounded-lg bg-slate-900 hover:bg-slate-700 border border-slate-700 text-slate-300 transition text-left">
                        <strong class="text-amber-400 block">Owner / Admin:</strong>
                        admin@ailaashop.com / password
                    </button>
                    <button type="button" onclick="fillStaff()" class="p-2 rounded-lg bg-slate-900 hover:bg-slate-700 border border-slate-700 text-slate-300 transition text-left">
                        <strong class="text-emerald-400 block">Staff Inventori:</strong>
                        staff@ailaashop.com / password
                    </button>
                </div>
            </div>

        </div>

        <div class="text-center mt-6">
            <a href="{{ route('shop.home') }}" class="text-xs text-slate-400 hover:text-white transition">
                &larr; Kembali ke Beranda Toko Web
            </a>
        </div>
    </div>

    <script>
        function fillAdmin() {
            document.getElementById('inputEmail').value = 'admin@ailaashop.com';
            document.getElementById('inputPassword').value = 'password';
        }
        function fillStaff() {
            document.getElementById('inputEmail').value = 'staff@ailaashop.com';
            document.getElementById('inputPassword').value = 'password';
        }
    </script>
</body>
</html>
