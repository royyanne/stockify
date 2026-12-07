@php
    $authUser = auth()->user();
    $isAdmin = $authUser && $authUser->isAdmin();
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full {{ $isAdmin ? 'selection:bg-indigo-600' : 'selection:bg-teal-600' }} selection:text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ (isset($title) && $title) ? $title . ' — ' : '' }}{{ config('app.name', 'STOCKIFY') }} &bull; {{ $isAdmin ? 'Enterprise Inventory ERP' : 'Warehouse Operations' }}</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind CSS & App Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex {{ $isAdmin ? 'theme-admin bg-admin-mesh' : 'theme-staff bg-staff-dots' }} text-slate-800 antialiased">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    <!-- Role-Adaptive Sidebar Navigation (Unified Dark Navy #0B1120) -->
    <aside id="app-sidebar"
           class="fixed inset-y-0 left-0 z-50 w-72 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:shrink-0 bg-[#0B1120] text-slate-300 border-r border-slate-800/80">

        <!-- Brand Header (Consistent STOCKIFY Identity) -->
        <div class="h-18 px-5 flex items-center justify-between border-b border-slate-800/80 shrink-0">
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('staff.dashboard') }}" class="group flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 rounded-xl {{ $isAdmin ? 'bg-gradient-to-tr from-indigo-600 via-blue-600 to-indigo-500 shadow-lg shadow-indigo-600/30' : 'bg-gradient-to-tr from-teal-500 to-emerald-500 shadow-lg shadow-teal-500/25' }} flex items-center justify-center text-white group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full {{ $isAdmin ? 'bg-indigo-400' : 'bg-emerald-400 animate-pulse' }} ring-2 ring-[#0B1120]"></span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-black tracking-tight text-white">STOCKIFY</span>
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full {{ $isAdmin ? 'badge-shimmer bg-indigo-500/20 text-indigo-300 border border-indigo-400/30' : 'bg-teal-500/20 text-teal-300 border border-teal-400/30' }}">
                            {{ $isAdmin ? 'PRO' : 'OPS' }}
                        </span>
                    </div>
                    <p class="text-[11px] font-medium text-slate-400">
                        {{ $isAdmin ? 'Enterprise Inventory' : 'Operasional Gudang' }}
                    </p>
                </div>
            </a>

            <button id="sidebar-close-btn" type="button" class="lg:hidden p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 hover:translate-x-1 transition" aria-label="Tutup Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-6">
            @if ($isAdmin)
                {{-- ADMIN NAVIGATION: ENTERPRISE ERP --}}
                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Utama &amp; Analitik</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('dashboard', 'admin.dashboard') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard', 'admin.dashboard') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('items.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('items.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('items.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Inventaris</span>
                        </a>

                        <a href="{{ route('transactions.create') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('transactions.create') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('transactions.create') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Transaksi</span>
                        </a>

                        <a href="{{ route('transactions.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('transactions.index') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('transactions.index') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span>Riwayat</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Operasional Gudang</div>
                    <div class="space-y-1">
                        <a href="{{ route('opnames.index') }}"
                           class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('opnames.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('opnames.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>Opname</span>
                            </span>
                            <livewire:pending-opname-badge />
                        </a>

                        <a href="{{ route('restocks.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('restocks.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('restocks.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Pengadaan</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-500">Master &amp; Administrasi</div>
                    <div class="space-y-1">
                        <a href="{{ route('categories.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('categories.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('categories.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span>Kategori</span>
                        </a>

                        <a href="{{ route('suppliers.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('suppliers.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('suppliers.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>Supplier</span>
                        </a>

                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('users.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Manajemen User</span>
                        </a>

                        <a href="{{ route('audit-logs.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('audit-logs.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Audit Log</span>
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('profile.*') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-[0_0_20px_rgba(79,70,229,0.4)]' : 'text-slate-300 hover:text-white hover:bg-white/5 hover:translate-x-1' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('profile.*') ? 'text-teal-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pengaturan</span>
                        </a>
                    </div>
                </div>
            @else
                {{-- STAFF NAVIGATION: SIMPLE OPERATIONAL WAREHOUSE --}}
                <div>
                    <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-widest text-slate-400">Menu Operasional</div>
                    <div class="space-y-1.5">
                        <a href="{{ route('staff.dashboard') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('dashboard', 'staff.dashboard') ? 'bg-gradient-to-r from-teal-600 to-emerald-600 text-white shadow-[0_0_18px_rgba(13,148,136,0.38)]' : 'text-slate-200 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('items.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('items.*') ? 'bg-gradient-to-r from-teal-600 to-emerald-600 text-white shadow-[0_0_18px_rgba(13,148,136,0.38)]' : 'text-slate-200 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Lihat Inventaris</span>
                        </a>

                        <a href="{{ route('transactions.create') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('transactions.create') && !request()->has('type') ? 'bg-gradient-to-r from-teal-600 to-emerald-600 text-white shadow-[0_0_18px_rgba(13,148,136,0.38)]' : 'text-slate-200 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span>Transaksi Barang</span>
                        </a>

                        <a href="{{ route('transactions.create', ['type' => 'in']) }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('transactions.create') && request()->query('type') === 'in' ? 'bg-emerald-600 text-white shadow-md' : 'text-emerald-200 bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-400/20' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                            </svg>
                            <span>Barang Masuk</span>
                        </a>

                        <a href="{{ route('transactions.create', ['type' => 'out']) }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('transactions.create') && request()->query('type') === 'out' ? 'bg-blue-600 text-white shadow-md' : 'text-blue-200 bg-blue-500/10 hover:bg-blue-500/20 border border-blue-400/20' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 0l-4 4m4-4l4 4" />
                            </svg>
                            <span>Barang Keluar</span>
                        </a>

                        <a href="{{ route('transactions.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('transactions.index') ? 'bg-gradient-to-r from-teal-600 to-emerald-600 text-white shadow-[0_0_18px_rgba(13,148,136,0.38)]' : 'text-slate-200 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Riwayat Aktivitas</span>
                        </a>

                        <a href="{{ route('opnames.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('opnames.*') ? 'bg-gradient-to-r from-teal-600 to-emerald-600 text-white shadow-[0_0_18px_rgba(13,148,136,0.38)]' : 'text-slate-200 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <span>Opname</span>
                        </a>

                        <a href="{{ route('restocks.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('restocks.*') ? 'bg-gradient-to-r from-teal-600 to-emerald-600 text-white shadow-[0_0_18px_rgba(13,148,136,0.38)]' : 'text-slate-200 hover:text-white hover:bg-white/10 hover:translate-x-1' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Pengadaan</span>
                        </a>
                    </div>
                </div>
            @endif
        </nav>

        <!-- Sidebar Footer User Card -->
        @auth
            <div class="p-3.5 border-t border-slate-800/80 bg-slate-900/60">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 min-w-0 group" title="Profil &amp; Ganti Password">
                        <div class="w-9 h-9 rounded-xl {{ $isAdmin ? 'bg-gradient-to-br from-indigo-600 to-blue-600' : 'bg-gradient-to-br from-teal-500 to-emerald-600' }} text-white flex items-center justify-center font-black text-xs shrink-0 shadow-xs">
                            {{ strtoupper(substr($authUser->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-white truncate group-hover:text-teal-300 transition">{{ $authUser->name }}</div>
                            <div class="text-[10px] font-bold uppercase tracking-wider {{ $isAdmin ? 'text-indigo-400' : 'text-emerald-400' }}">
                                {{ $isAdmin ? 'Administrator' : 'Staff Gudang' }}
                            </div>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-white/10 transition" title="Keluar / Logout">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </aside>

    <!-- Main Content Shell -->
    <div class="flex-1 flex flex-col min-w-0 relative">

        @if (!$isAdmin)
            <!-- Subtle Logistics & Warehouse SVG Watermark Pattern for Staff -->
            <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden opacity-[0.035] text-emerald-900" aria-hidden="true">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="warehouse-watermark" width="220" height="220" patternUnits="userSpaceOnUse">
                            <!-- Cardboard Box -->
                            <path d="M24 38l22-12 22 12v24L46 74 24 62V38zm22-12v24m0 0l22-12m-22 12L24 38" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            <!-- Warehouse Rack -->
                            <path d="M135 28v52m44-52v52m-44-36h44m-44 20h44M143 38h12v6h-12zm18 0h10v6h-10zm-18 20h16v6h-16z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <!-- Barcode Scanner -->
                            <path d="M36 142h6m4 0h3m4 0h7m4 0h4m-28 8v12m5-12v12m4-12v12m6-12v12m5-12v12m4-12v12m4-12v12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <!-- Pallet -->
                            <path d="M130 170h56v8h-56zm8 8v8m20-8v8m20-8v8m-48 8h56" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#warehouse-watermark)" />
                </svg>
            </div>
        @endif

        <!-- Top Workspace Header Bar -->
        <header class="sticky top-0 z-30 h-18 bg-white/90 backdrop-blur-xl border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button id="sidebar-open-btn" type="button" class="lg:hidden p-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition" aria-label="Buka Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="flex items-center gap-2.5 min-w-0">
                    @if ($isAdmin)
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider badge-shimmer bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                            ADMIN ERP
                        </span>
                    @else
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            STAFF OPERASIONAL
                        </span>
                    @endif
                    <span class="text-xs sm:text-sm font-semibold text-slate-500 truncate">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @if ($isAdmin)
                    <a href="{{ route('items.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 active:scale-[0.98] transition">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Barang</span>
                    </a>
                    <a href="{{ route('transactions.create') }}" class="btn-shimmer inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 shadow-sm shadow-indigo-600/20 active:scale-[0.98] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span>+ Transaksi</span>
                    </a>
                @else
                    <a href="{{ route('transactions.create', ['type' => 'in']) }}" class="btn-shimmer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 shadow-sm shadow-teal-600/20 active:scale-[0.98] transition">
                        <span>+ Barang Masuk</span>
                    </a>
                    <a href="{{ route('transactions.create', ['type' => 'out']) }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 active:scale-[0.98] transition">
                        <span>- Barang Keluar</span>
                    </a>
                @endif
            </div>
        </header>

        <!-- Page Workspace -->
        <main class="flex-1 py-6 sm:py-8 px-4 sm:px-6 lg:px-8 {{ !$isAdmin ? 'pb-24 lg:pb-8' : '' }}">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

        @auth
            <livewire:quick-stock-transaction />
        @endauth

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200/80 py-5 px-4 sm:px-6 lg:px-8 mt-auto">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg {{ $isAdmin ? 'bg-blue-600' : 'bg-teal-600' }} text-white flex items-center justify-center font-black text-[11px]">S</span>
                    <span class="font-extrabold text-slate-800">STOCKIFY</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>{{ $isAdmin ? 'Enterprise Inventory & Audit System' : 'Warehouse Operations Portal' }}</span>
                </div>
                <span class="text-slate-400">&copy; {{ date('Y') }} STOCKIFY System. All rights reserved.</span>
            </div>
        </footer>
    </div>

    @if (!$isAdmin)
        <!-- Mobile Quick Bottom Bar for Staff -->
        <nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-lg border-t border-slate-200 px-2 py-1.5 grid grid-cols-4 gap-1 shadow-lg">
            <a href="{{ route('staff.dashboard') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold {{ request()->routeIs('dashboard', 'staff.dashboard') ? 'text-teal-700 bg-teal-50' : 'text-slate-500' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('items.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold {{ request()->routeIs('items.*') ? 'text-teal-700 bg-teal-50' : 'text-slate-500' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                <span>Inventaris</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'in']) }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold text-emerald-700 bg-emerald-50/70">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4" /></svg>
                <span>Masuk</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'out']) }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-bold text-blue-700 bg-blue-50/70">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 0l-4 4m4-4l4 4" /></svg>
                <span>Keluar</span>
            </a>
        </nav>
    @endif

    <!-- Interactive Scripts & SweetAlert2 Handler -->
    <script>
        const appSidebar = document.getElementById('app-sidebar');
        const sidebarBackdrop = document.getElementById('sidebar-backdrop');
        const sidebarOpenBtn = document.getElementById('sidebar-open-btn');
        const sidebarCloseBtn = document.getElementById('sidebar-close-btn');

        function openSidebar() {
            if (appSidebar && sidebarBackdrop) {
                appSidebar.classList.remove('-translate-x-full');
                sidebarBackdrop.classList.remove('hidden');
            }
        }

        function closeSidebar() {
            if (appSidebar && sidebarBackdrop) {
                appSidebar.classList.add('-translate-x-full');
                sidebarBackdrop.classList.add('hidden');
            }
        }

        if (sidebarOpenBtn) sidebarOpenBtn.addEventListener('click', openSidebar);
        if (sidebarCloseBtn) sidebarCloseBtn.addEventListener('click', closeSidebar);
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebar);

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            customClass: { popup: 'stockify-toast' },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if (session('success'))
            Toast.fire({ icon: 'success', title: @json(session('success')) });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Perhatian / Gagal',
                text: @json(session('error')),
                confirmButtonColor: '#2563eb'
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan Sistem',
                text: @json(session('warning')),
                confirmButtonColor: '#2563eb'
            });
        @endif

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
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });

        window.addEventListener('toast-notify', (event) => {
            if (typeof Toast !== 'undefined' && event.detail?.message) {
                Toast.fire({ icon: 'success', title: event.detail.message });
            }
        });
    </script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
