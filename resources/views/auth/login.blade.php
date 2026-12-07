<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 selection:bg-indigo-600 selection:text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun — {{ config('app.name', 'STOCKIFY') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #030712;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.18) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.15) 0px, transparent 50%),
                radial-gradient(#1f2937 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 28px 28px;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 sm:p-6 text-slate-100 antialiased min-h-screen">

    <div class="w-full max-w-md space-y-6">
        
        <!-- Brand Header -->
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-700 to-blue-600 text-white shadow-xl shadow-indigo-600/30 mb-2">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div class="flex items-center justify-center gap-2">
                <h1 class="text-2xl font-black tracking-tight text-white">STOCKIFY</h1>
                <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-400/30">
                    ENTERPRISE
                </span>
            </div>
            <p class="text-xs text-slate-400">Sistem Operasional Manajemen Inventaris & Mutasi Stok</p>
        </div>

        <!-- Login Card -->
        <div class="bg-slate-900/80 backdrop-blur-xl rounded-3xl border border-slate-800 p-7 sm:p-8 shadow-2xl space-y-5">
            
            <div class="pb-1">
                <h2 class="text-lg font-extrabold text-white">Masuk ke Portal</h2>
                <p class="text-xs text-slate-400 mt-0.5">Silakan gunakan kredensial akun Anda untuk melanjutkan.</p>
            </div>

            <!-- Error Notification -->
            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-rose-200">
                        <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Gagal Masuk</span>
                    </div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                        </div>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email', app()->isProduction() ? '' : 'admin@stockify.com') }}" 
                               required 
                               autofocus
                               placeholder="nama@stockify.com" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-950/70 border border-slate-700/80 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               value="{{ app()->isProduction() ? '' : 'password' }}"
                               required 
                               placeholder="••••••••" 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-950/70 border border-slate-700/80 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition">
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-400 hover:text-slate-200">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-950 border-slate-700 text-indigo-600 focus:ring-indigo-500">
                        <span>Ingat perangkat ini</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="font-semibold text-indigo-400 hover:text-indigo-300 transition">
                        Lupa Password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-600 hover:brightness-110 active:scale-95 shadow-lg shadow-indigo-600/30 transition-all">
                    Masuk ke Sistem &rarr;
                </button>
            </form>

            @if (! app()->isProduction())
                <!-- Quick Demo Credentials Box (Hidden in Production) -->
                <div class="pt-4 border-t border-slate-800 space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block text-center">Akun Demo Siap Pakai (1-Klik Masuk)</span>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" 
                                onclick="fillCredentials('admin@stockify.com', 'password')"
                                class="p-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700 text-left transition group">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-indigo-300">ADMIN</span>
                                <span class="text-[10px] text-slate-400 group-hover:text-white">&rarr;</span>
                            </div>
                            <div class="text-[11px] text-slate-400 truncate mt-0.5">admin@stockify.com</div>
                        </button>
                        <button type="button" 
                                onclick="fillCredentials('staff@stockify.com', 'password')"
                                class="p-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700 text-left transition group">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-emerald-300">STAFF</span>
                                <span class="text-[10px] text-slate-400 group-hover:text-white">&rarr;</span>
                            </div>
                            <div class="text-[11px] text-slate-400 truncate mt-0.5">staff@stockify.com</div>
                        </button>
                    </div>
                </div>
            @endif

        </div>

        <p class="text-center text-xs text-slate-500">
            STOCKIFY Inventory System &bull; 2-Role RBAC Protected
        </p>

    </div>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
