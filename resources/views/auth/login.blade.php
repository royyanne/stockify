<!DOCTYPE html>
<html lang="id" class="dark bg-zinc-950 selection:bg-orange-500 selection:text-zinc-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun — {{ config('app.name', 'STOCKIFY') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen flex flex-col justify-center items-center relative overflow-x-hidden p-4 sm:p-6 antialiased isolate">

    <!-- Industrial Grid & Top-Center Ambient Orange Glow -->
    <div class="pointer-events-none fixed inset-0 -z-10 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:32px_32px]" aria-hidden="true"></div>
    <div class="pointer-events-none fixed top-8 left-1/2 -translate-x-1/2 -z-10 w-80 h-80 bg-orange-500/15 blur-3xl rounded-full animate-pulse" aria-hidden="true"></div>

    <div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 50)" class="relative z-10 w-full max-w-md space-y-6">

        <!-- Brand Header -->
        <div class="text-center space-y-2 transition-all duration-500 ease-out"
             :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
            <div class="animate-float-slow w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 text-zinc-950 shadow-lg shadow-orange-500/20 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div class="flex items-center justify-center gap-2.5">
                <h1 class="text-2xl font-extrabold tracking-tight text-white">STOCKIFY</h1>
                <span class="bg-orange-500/15 text-orange-400 border border-orange-500/30 text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-full">
                    ENTERPRISE
                </span>
            </div>
            <p class="text-sm text-zinc-400 text-center mt-1">Sistem Operasional Manajemen Inventaris &amp; Mutasi Stok</p>
        </div>

        <!-- Login Card -->
        <div class="w-full max-w-md bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-2xl relative z-10 visible space-y-5 transition-all duration-500 delay-150 ease-out"
             :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">

            <div>
                <h2 class="text-xl font-bold text-white">Masuk ke Portal</h2>
                <p class="text-xs text-zinc-400 mt-1">Silakan gunakan kredensial akun Anda untuk melanjutkan.</p>
            </div>

            <!-- Error Notification -->
            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-xs rounded-lg p-3 space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-red-300">
                        <svg class="w-4 h-4 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs rounded-lg p-3">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                        Alamat Email
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500 group-focus-within:text-orange-400 transition-colors duration-200">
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
                               class="w-full bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-600 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/40 transition-all duration-200">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                        Kata Sandi
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500 group-focus-within:text-orange-400 transition-colors duration-200">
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
                               class="w-full bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-600 rounded-xl pl-10 pr-10 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/40 transition-all duration-200">
                        <button type="button"
                                onclick="togglePasswordVisibility()"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-zinc-500 hover:text-zinc-300 transition">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-zinc-400 hover:text-zinc-200">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-zinc-950 border-zinc-700 text-orange-500 focus:ring-orange-500">
                        <span>Ingat perangkat ini</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-orange-400 hover:text-orange-300 transition">
                        Lupa Password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="group btn-shimmer w-full bg-orange-500 hover:bg-orange-600 active:bg-orange-700 active:scale-[0.98] text-zinc-950 font-bold text-sm py-3 px-4 rounded-xl shadow-lg shadow-orange-500/20 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                    <span class="relative z-10">Masuk ke Sistem</span>
                    <span class="relative z-10 inline-block group-hover:translate-x-1 transition-transform duration-200">&rarr;</span>
                </button>
            </form>

            @if (! app()->isProduction())
                <!-- Quick Demo Credentials Box (Hidden in Production) -->
                <div class="pt-4 border-t border-zinc-800 space-y-2.5">
                    <span class="text-[10px] font-semibold uppercase tracking-widest text-zinc-500 block text-center">Akun Demo Siap Pakai (1-Klik Masuk)</span>
                    <div class="space-y-2">
                        <button type="button"
                                onclick="fillCredentials('admin@stockify.com', 'password')"
                                class="w-full bg-zinc-950 hover:bg-zinc-900 border border-zinc-800 hover:border-orange-500/60 hover:-translate-y-0.5 active:scale-[0.99] text-zinc-200 rounded-xl px-4 py-2.5 transition-all duration-200 flex items-center justify-between group cursor-pointer">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span class="bg-orange-500/15 text-orange-400 border border-orange-500/30 text-[10px] font-bold px-2 py-0.5 rounded shrink-0">ADMIN</span>
                                <span class="text-xs font-mono text-zinc-300 group-hover:text-white truncate">admin@stockify.com</span>
                            </span>
                            <span class="text-xs text-zinc-500 group-hover:text-orange-400 group-hover:translate-x-1.5 transition-all duration-200 inline-block">&rarr;</span>
                        </button>
                        <button type="button"
                                onclick="fillCredentials('staff@stockify.com', 'password')"
                                class="w-full bg-zinc-950 hover:bg-zinc-900 border border-zinc-800 hover:border-orange-500/60 hover:-translate-y-0.5 active:scale-[0.99] text-zinc-200 rounded-xl px-4 py-2.5 transition-all duration-200 flex items-center justify-between group cursor-pointer">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <span class="bg-zinc-800 text-zinc-300 border border-zinc-700 text-[10px] font-bold px-2 py-0.5 rounded shrink-0">STAFF</span>
                                <span class="text-xs font-mono text-zinc-300 group-hover:text-white truncate">staff@stockify.com</span>
                            </span>
                            <span class="text-xs text-zinc-500 group-hover:text-orange-400 group-hover:translate-x-1.5 transition-all duration-200 inline-block">&rarr;</span>
                        </button>
                    </div>
                </div>
            @endif

        </div>

        <p class="text-center text-xs text-zinc-500 mt-6 tracking-wide transition-all duration-500 delay-300 ease-out"
           :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
            STOCKIFY Inventory System &bull; 2-Role RBAC Protected
        </p>

    </div>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
        }
    </script>
    @livewireScripts
</body>
</html>
