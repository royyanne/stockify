@php
    $authUser = auth()->user();
    $isAdmin = $authUser && $authUser->isAdmin();
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full dark selection:bg-orange-500 selection:text-zinc-950">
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
<body class="min-h-screen flex industrial-dark bg-zinc-950 text-zinc-100 antialiased">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-black/70 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    <!-- Industrial Warehouse Dark Sidebar -->
    <aside id="app-sidebar"
           class="fixed inset-y-0 left-0 z-50 w-72 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:shrink-0 bg-zinc-900 text-zinc-300 border-r border-zinc-800">

        <!-- Brand Header -->
        <div class="h-18 px-5 flex items-center justify-between border-b border-zinc-800 shrink-0">
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('staff.dashboard') }}" class="group flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 rounded-xl bg-orange-500/15 text-orange-500 border border-orange-500/30 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-orange-500 animate-pulse ring-2 ring-zinc-900"></span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-black tracking-tight text-white">STOCKIFY</span>
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-orange-500/15 text-orange-400 border border-orange-500/30">
                            PRO
                        </span>
                    </div>
                    <p class="text-[11px] font-medium text-zinc-400">
                        {{ $isAdmin ? 'Enterprise Inventory' : 'Operasional Gudang' }}
                    </p>
                </div>
            </a>

            <button id="sidebar-close-btn" type="button" class="lg:hidden p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 transition" aria-label="Tutup Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-6">
            @if ($isAdmin)
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-zinc-500">Utama &amp; Analitik</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('dashboard', 'admin.dashboard') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('dashboard', 'admin.dashboard') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('items.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('items.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('items.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Inventaris</span>
                        </a>

                        <a href="{{ route('transactions.create') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('transactions.create') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('transactions.create') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Transaksi</span>
                        </a>

                        <a href="{{ route('transactions.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('transactions.index') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('transactions.index') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span>Riwayat</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-zinc-500">Operasional Gudang</div>
                    <div class="space-y-1">
                        <a href="{{ route('opnames.index') }}"
                           class="group flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('opnames.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <span class="flex items-center gap-3">
                                <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('opnames.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>Opname</span>
                            </span>
                            <livewire:pending-opname-badge />
                        </a>

                        <a href="{{ route('restocks.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('restocks.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('restocks.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Pengadaan</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-zinc-500">Master &amp; Administrasi</div>
                    <div class="space-y-1">
                        <a href="{{ route('categories.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('categories.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('categories.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span>Kategori</span>
                        </a>

                        <a href="{{ route('suppliers.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('suppliers.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('suppliers.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>Supplier</span>
                        </a>

                        <a href="{{ route('users.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('users.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Manajemen User</span>
                        </a>

                        <a href="{{ route('audit-logs.index') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('audit-logs.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('audit-logs.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Audit Log</span>
                        </a>

                        <a href="{{ route('profile.edit') }}"
                           class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('profile.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-4 h-4 shrink-0 transition-colors duration-200 {{ request()->routeIs('profile.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pengaturan</span>
                        </a>
                    </div>
                </div>
            @else
                <div>
                    <div class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-zinc-500">Menu Operasional</div>
                    <div class="space-y-1.5">
                        <a href="{{ route('staff.dashboard') }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('dashboard', 'staff.dashboard') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200 {{ request()->routeIs('dashboard', 'staff.dashboard') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('items.index') }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('items.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200 {{ request()->routeIs('items.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Lihat Inventaris</span>
                        </a>

                        <a href="{{ route('transactions.create') }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('transactions.create') && !request()->has('type') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200 {{ request()->routeIs('transactions.create') && !request()->has('type') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span>Transaksi Barang</span>
                        </a>

                        <a href="{{ route('transactions.create', ['type' => 'in']) }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 hover:translate-x-1 {{ request()->routeIs('transactions.create') && request()->query('type') === 'in' ? 'bg-orange-500 text-zinc-950 font-bold' : 'text-orange-400 bg-orange-500/10 hover:bg-orange-500/20 border border-orange-500/25' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                            </svg>
                            <span>Barang Masuk</span>
                        </a>

                        <a href="{{ route('transactions.create', ['type' => 'out']) }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 hover:translate-x-1 {{ request()->routeIs('transactions.create') && request()->query('type') === 'out' ? 'bg-zinc-800 text-white border-l-4 border-amber-500' : 'text-zinc-300 bg-zinc-800/70 hover:bg-zinc-800 border border-zinc-700' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200 group-hover:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 0l-4 4m4-4l4 4" />
                            </svg>
                            <span>Barang Keluar</span>
                        </a>

                        <a href="{{ route('transactions.index') }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('transactions.index') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200 {{ request()->routeIs('transactions.index') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Riwayat Aktivitas</span>
                        </a>

                        <a href="{{ route('opnames.index') }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('opnames.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200 {{ request()->routeIs('opnames.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <span>Opname</span>
                        </a>

                        <a href="{{ route('restocks.index') }}"
                           class="group flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('restocks.*') ? 'bg-zinc-800 text-white border-l-4 border-orange-500' : 'text-zinc-400 hover:text-white hover:bg-zinc-800/80 hover:translate-x-1 ease-out' }}">
                            <svg class="w-5 h-5 shrink-0 transition-colors duration-200 {{ request()->routeIs('restocks.*') ? 'text-orange-400' : 'text-zinc-500 group-hover:text-orange-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="p-3.5 border-t border-zinc-800 bg-zinc-950/60">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 min-w-0 group" title="Profil &amp; Ganti Password">
                        <div class="w-9 h-9 rounded-xl bg-orange-500 text-zinc-950 flex items-center justify-center font-black text-xs shrink-0 shadow-xs transition-transform duration-200 group-hover:scale-105 group-hover:shadow-lg group-hover:shadow-orange-500/20">
                            {{ strtoupper(substr($authUser->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-white truncate group-hover:text-orange-400 transition">{{ $authUser->name }}</div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-orange-400">
                                {{ $isAdmin ? 'Administrator' : 'Staff Gudang' }}
                            </div>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="p-2 rounded-lg text-zinc-400 hover:text-rose-400 hover:bg-zinc-800 transition" title="Keluar / Logout">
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

        <!-- Top Workspace Header Bar -->
        <header class="sticky top-0 z-30 h-18 bg-zinc-900/95 backdrop-blur-xl border-b border-zinc-800 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button id="sidebar-open-btn" type="button" class="lg:hidden p-2.5 rounded-xl bg-zinc-800 text-zinc-200 hover:bg-zinc-700 transition" aria-label="Buka Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="flex items-center gap-3 min-w-0">
                    @if ($isAdmin)
                        <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-orange-500/15 text-orange-400 border border-orange-500/30">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                            </span>
                            ADMIN ERP
                        </span>
                    @else
                        <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-orange-500/15 text-orange-400 border border-orange-500/30">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            STAFF OPERASIONAL
                        </span>
                    @endif
                    <span class="text-xs sm:text-sm font-medium text-zinc-400 truncate">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @if ($isAdmin)
                    <a href="{{ route('items.create') }}" class="btn-shimmer hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-zinc-950 bg-orange-500 hover:bg-orange-600 focus:ring-2 focus:ring-orange-500 transition-all duration-200 hover:shadow-lg hover:shadow-orange-500/25 hover:-translate-y-0.5 active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Barang</span>
                    </a>
                    <a href="{{ route('transactions.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 hover:border-orange-500/40 transition-all duration-200 hover:shadow-lg hover:shadow-orange-500/15 hover:-translate-y-0.5 active:scale-95">
                        <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span>Transaksi</span>
                    </a>
                @else
                    <a href="{{ route('transactions.create', ['type' => 'in']) }}" class="btn-shimmer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-zinc-950 bg-orange-500 hover:bg-orange-600 focus:ring-2 focus:ring-orange-500 transition-all duration-200 hover:shadow-lg hover:shadow-orange-500/25 hover:-translate-y-0.5 active:scale-95">
                        <span>+ Barang Masuk</span>
                    </a>
                    <a href="{{ route('transactions.create', ['type' => 'out']) }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 hover:border-orange-500/40 transition-all duration-200 hover:shadow-lg hover:shadow-orange-500/15 hover:-translate-y-0.5 active:scale-95">
                        <span>- Barang Keluar</span>
                    </a>
                @endif
            </div>
        </header>

        <!-- Page Workspace -->
        <main class="flex-1 py-6 sm:py-8 px-4 sm:px-6 lg:px-8 {{ !$isAdmin ? 'pb-24 lg:pb-8' : '' }}">
            <div class="max-w-7xl mx-auto animate-page-enter">
                @yield('content')
            </div>
        </main>

        @auth
            <livewire:quick-stock-transaction />
        @endauth

        <!-- Footer -->
        <footer class="bg-zinc-900/80 border-t border-zinc-800 py-5 px-4 sm:px-6 lg:px-8 mt-auto">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-zinc-500">
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-lg bg-orange-500 text-zinc-950 flex items-center justify-center font-black text-[11px]">S</span>
                    <span class="font-bold text-zinc-300">STOCKIFY</span>
                    <span class="text-zinc-600">&bull;</span>
                    <span>Enterprise Inventory &amp; Audit System</span>
                </div>
                <span class="text-zinc-500">&copy; {{ date('Y') }} STOCKIFY. All rights reserved.</span>
            </div>
        </footer>
    </div>

    @if (!$isAdmin)
        <!-- Mobile Quick Bottom Bar for Staff -->
        <nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-zinc-900/95 backdrop-blur-lg border-t border-zinc-800 px-2 py-1.5 grid grid-cols-4 gap-1 shadow-lg">
            <a href="{{ route('staff.dashboard') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-semibold {{ request()->routeIs('dashboard', 'staff.dashboard') ? 'text-orange-400 bg-orange-500/10' : 'text-zinc-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('items.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-semibold {{ request()->routeIs('items.*') ? 'text-orange-400 bg-orange-500/10' : 'text-zinc-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                <span>Inventaris</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'in']) }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-semibold text-orange-400 bg-orange-500/10">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4" /></svg>
                <span>Masuk</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'out']) }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-[11px] font-semibold text-zinc-300 bg-zinc-800/80">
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
                confirmButtonColor: '#f97316',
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
                confirmButtonColor: '#f97316',
                customClass: {
                    popup: 'stockify-popup',
                    title: 'stockify-title',
                    htmlContainer: 'stockify-html'
                }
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
                        html: `Apakah Anda benar-benar yakin ingin menghapus <strong class="text-white font-bold">"${itemName}"</strong>?<br><span class="inline-block mt-2 text-xs font-semibold px-2 py-0.5 rounded bg-rose-500/15 text-rose-400 border border-rose-500/30">Data yang telah dihapus tidak dapat dipulihkan kembali.</span>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48',
                        cancelButtonColor: '#3f3f46',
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
