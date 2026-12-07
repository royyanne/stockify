<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 selection:bg-indigo-600 selection:text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ (isset($title) && $title) ? $title . ' — ' : '' }}{{ config('app.name', 'STOCKIFY') }} &bull; Enterprise Inventory Management</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind CSS & App Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="h-full flex flex-col text-slate-800 antialiased min-h-screen">

    <!-- Top Announcement / Status Strip -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-slate-300 text-[11px] font-medium py-1.5 px-4 border-b border-indigo-950/40">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 text-emerald-400 font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem Inventaris Aktif
                </span>
                <span class="text-slate-600">&bull;</span>
                <span class="hidden sm:inline text-slate-400">Database MySQL Synchronized</span>
            </div>
            <div class="flex items-center gap-4 text-slate-400">
                @auth
                    <span class="flex items-center gap-1.5 text-xs text-slate-300">
                        <span>Role:</span>
                        @if (auth()->user()->isAdmin())
                            <span class="font-extrabold text-indigo-400 uppercase tracking-wider">Administrator</span>
                        @else
                            <span class="font-extrabold text-emerald-400 uppercase tracking-wider">Staff Gudang</span>
                        @endif
                    </span>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar (Glassmorphic) -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-slate-200/80 shadow-xs transition-all">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-3 h-18">
                
                <!-- Logo & Brand Identity -->
                <div class="flex items-center gap-4 shrink-0">
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 transition">
                        <div class="relative">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-700 to-blue-600 flex items-center justify-center text-white shadow-md shadow-indigo-500/25 group-hover:scale-105 group-hover:shadow-indigo-500/40 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <span class="absolute -top-1 -right-1 flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-indigo-500"></span>
                            </span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xl font-black tracking-tight text-slate-900 group-hover:text-indigo-600 transition-colors">STOCKIFY</span>
                                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-gradient-to-r from-indigo-50 to-blue-50 text-indigo-700 border border-indigo-200/60 shadow-2xs">
                                    PRO
                                </span>
                            </div>
                            <p class="text-[11px] font-semibold text-slate-400 -mt-0.5 hidden 2xl:block whitespace-nowrap">Inventory Operating System</p>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden xl:flex items-center p-1 rounded-xl bg-slate-100/80 border border-slate-200/70 gap-0.5 shrink-0">
                    
                    <!-- 1. Dashboard (All) -->
                    <a href="{{ route('dashboard') }}" 
                       class="px-2.5 2xl:px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap shrink-0 transition-all flex items-center gap-1.5 {{ request()->routeIs('dashboard') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>

                    <!-- 2. Data Inventaris (All) -->
                    <a href="{{ route('items.index') }}" 
                       class="px-2.5 2xl:px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap shrink-0 transition-all flex items-center gap-1.5 {{ request()->routeIs('items.index', 'items.show', 'items.create', 'items.edit') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('items.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Data Inventaris
                    </a>

                    <!-- 3. Riwayat Stok (All) -->
                    <a href="{{ route('transactions.index') }}" 
                       class="px-2.5 2xl:px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap shrink-0 transition-all flex items-center gap-1.5 {{ request()->routeIs('transactions.*') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('transactions.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        Riwayat Stok
                    </a>

                    <!-- 4. Stock Opname / Approval Opname -->
                    <a href="{{ route('opnames.index') }}"
                       class="px-2.5 2xl:px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap shrink-0 transition-all flex items-center gap-1.5 {{ request()->routeIs('opnames.*') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('opnames.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>{{ (auth()->check() && auth()->user()->isAdmin()) ? 'Approval Opname' : 'Stock Opname' }}</span>
                        @if (auth()->check() && auth()->user()->isAdmin())
                            <livewire:pending-opname-badge />
                        @endif
                    </a>

                    <!-- 5. Pengadaan / Restok (All) -->
                    <a href="{{ route('restocks.index') }}"
                       class="px-2.5 2xl:px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap shrink-0 transition-all flex items-center gap-1.5 {{ request()->routeIs('restocks.*') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('restocks.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Pengadaan</span>
                    </a>

                    <!-- 4. Kategori (Admin Only) -->
                    @if (auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('categories.index') }}" 
                           class="px-2.5 2xl:px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap shrink-0 transition-all flex items-center gap-1.5 {{ request()->routeIs('categories.*') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('categories.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            Kategori
                        </a>

                        <!-- 6. Supplier (Admin Only) -->
                        <a href="{{ route('suppliers.index') }}" 
                           class="px-2.5 2xl:px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap shrink-0 transition-all flex items-center gap-1.5 {{ request()->routeIs('suppliers.*') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('suppliers.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Supplier
                        </a>

                        <!-- 7. Kelola User (Admin Only) -->
                        <a href="{{ route('users.index') }}" 
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 {{ request()->routeIs('users.*') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            User
                        </a>

                        <!-- 8. Audit Log Master (Admin Only) -->
                        <a href="{{ route('audit-logs.index') }}" 
                           class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 {{ request()->routeIs('audit-logs.*') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Audit
                        </a>
                    @endif

                </nav>

                <!-- Action CTA & User Profile -->
                <div class="flex items-center gap-2.5 shrink-0">
                    
                    <!-- Quick Stock Transaction CTA (Accessible to Admin & Staff) -->
                    <a href="{{ route('transactions.create') }}" 
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold whitespace-nowrap shrink-0 text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200/80 active:scale-95 transition">
                        <svg class="w-4 h-4 shrink-0 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span>+ Transaksi Stok</span>
                    </a>

                    <!-- User Identity Badge & Logout -->
                    @auth
                        <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                            
                            <a href="{{ route('profile.edit') }}" 
                               class="flex items-center gap-2 rounded-xl px-1.5 py-1 -mx-1.5 hover:bg-slate-100/80 transition group"
                               title="Pengaturan Profil & Kata Sandi">
                                <div class="w-9 h-9 rounded-xl {{ auth()->user()->isAdmin() ? 'bg-indigo-600 text-white' : 'bg-emerald-600 text-white' }} flex items-center justify-center font-black text-xs shadow-xs group-hover:scale-105 transition-transform">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                                <div class="hidden lg:block text-left">
                                    <div class="text-xs font-extrabold text-slate-800 group-hover:text-indigo-600 leading-tight truncate max-w-[120px] transition-colors" title="{{ auth()->user()->name }}">
                                        {{ auth()->user()->name }}
                                    </div>
                                    <div class="text-[10px] font-black uppercase mt-0.5">
                                        @if (auth()->user()->isAdmin())
                                            <span class="text-indigo-600 bg-indigo-50 px-1.5 py-0.2 rounded border border-indigo-200/50">Admin</span>
                                        @else
                                            <span class="text-emerald-600 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200/50">Staff</span>
                                        @endif
                                    </div>
                                </div>
                            </a>

                            <!-- Logout Button -->
                            <form action="{{ route('logout') }}" method="POST" class="inline" id="logout-form">
                                @csrf
                                <button type="submit" 
                                        class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" 
                                        title="Keluar / Logout Akun">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>

                        </div>
                    @endauth

                    <!-- Mobile Menu Hamburger -->
                    <button id="mobile-menu-btn" type="button" 
                            class="xl:hidden p-2.5 rounded-xl text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 transition focus:outline-none"
                            aria-label="Buka Menu Navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden xl:hidden border-t border-slate-200 bg-white/95 backdrop-blur-xl px-4 pt-3 pb-5 space-y-1.5 shadow-xl">
            @auth
                <div class="p-3 mb-2 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 hover:opacity-80 transition">
                        <div class="w-8 h-8 rounded-lg {{ auth()->user()->isAdmin() ? 'bg-indigo-600 text-white' : 'bg-emerald-600 text-white' }} flex items-center justify-center font-black text-xs">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">{{ auth()->user()->role }} &bull; Edit Profil</div>
                        </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-lg">Logout</button>
                    </form>
                </div>
            @endauth

            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('items.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('items.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Data Inventaris
            </a>

            <a href="{{ route('transactions.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('transactions.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
                Riwayat Stok
            </a>

            <a href="{{ route('opnames.index') }}" 
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('opnames.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>{{ (auth()->check() && auth()->user()->isAdmin()) ? 'Approval Opname' : 'Stock Opname' }}</span>
                </div>
                @if (auth()->check() && auth()->user()->isAdmin() && ($pendingOpnamesCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full text-xs font-black bg-rose-500 text-white">{{ $pendingOpnamesCount }}</span>
                @endif
            </a>

            <a href="{{ route('restocks.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('restocks.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Pengadaan & Restok
            </a>

            @if (auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('categories.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Kategori
                </a>

                <a href="{{ route('suppliers.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('suppliers.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Supplier
                </a>

                <a href="{{ route('users.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Kelola User
                </a>

                <a href="{{ route('audit-logs.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('audit-logs.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Audit Log Master
                </a>
            @endif

            <a href="{{ route('transactions.create') }}" 
               class="flex items-center justify-center gap-2 mt-3 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
                + Transaksi Stok
            </a>
        </div>
    </header>

    <!-- Content Workspace Container -->
    <main class="flex-1 py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    @auth
        <livewire:quick-stock-transaction />
    @endauth

    <!-- High-End Minimalist Footer -->
    <footer class="bg-white/80 backdrop-blur-md border-t border-slate-200/80 mt-auto py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-xs">
                        S
                    </div>
                    <div>
                        <span class="font-extrabold text-slate-800">STOCKIFY</span>
                        <span class="mx-1.5 text-slate-300">&bull;</span>
                        <span class="text-slate-500 font-medium">Platform Modern Manajemen Stok & Audit Mutasi Barang</span>
                    </div>
                </div>
                <div class="flex items-center gap-6 text-slate-400 font-medium">
                    <span>Multi-Role Access Control (Admin & Staff)</span>
                    <span class="hidden sm:inline text-slate-300">|</span>
                    <span class="text-slate-500">&copy; {{ date('Y') }} STOCKIFY System. All rights reserved.</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Interactive Scripts & Premium SweetAlert2 Handler -->
    <script>
        // Toggle Mobile Menu
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // SweetAlert2 Custom Toast Configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            customClass: {
                popup: 'stockify-toast'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        // Flash Messages Listeners
        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Perhatian / Gagal',
                text: @json(session('error')),
                confirmButtonColor: '#4f46e5',
                customClass: {
                    popup: 'stockify-popup',
                    title: 'stockify-title',
                    htmlContainer: 'stockify-html'
                }
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan Sistem',
                text: @json(session('warning')),
                confirmButtonColor: '#4f46e5',
                customClass: {
                    popup: 'stockify-popup',
                    title: 'stockify-title',
                    htmlContainer: 'stockify-html'
                }
            });
        @endif

        // SweetAlert2 Delete Confirmation Function
        document.addEventListener('DOMContentLoaded', () => {
            const deleteForms = document.querySelectorAll('.confirm-delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const itemName = this.getAttribute('data-item-name') || 'data ini';

                    Swal.fire({
                        title: 'Konfirmasi Hapus Data',
                        html: `Apakah Anda benar-benar yakin ingin menghapus <strong class="text-slate-900 font-bold">"${itemName}"</strong>?<br><span class="inline-block mt-2 text-xs font-semibold px-2 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200">Data yang telah dihapus tidak dapat dipulihkan kembali.</span>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus Data',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        focusCancel: true,
                        customClass: {
                            popup: 'stockify-popup',
                            title: 'stockify-title',
                            htmlContainer: 'stockify-html'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    <script>
        window.addEventListener('toast-notify', (event) => {
            if (typeof Toast !== 'undefined' && event.detail?.message) {
                Toast.fire({
                    icon: 'success',
                    title: event.detail.message
                });
            }
        });
    </script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
