@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div>
        <nav class="flex items-center gap-2 text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-2">
            <a href="{{ route('dashboard') }}" class="hover:text-orange-400 transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-orange-400 font-bold">Profil Saya</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Pengaturan Profil &amp; Keamanan</h1>
        <p class="text-sm text-zinc-400 mt-1">
            Kelola informasi nama tampilan akun dan perbarui kata sandi Anda secara mandiri.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Card 1: Informasi Profil -->
        <div class="bg-zinc-900/90 rounded-2xl border border-zinc-800 shadow-lg shadow-black/20 p-6 sm:p-7 space-y-5 transition-all duration-200 hover:border-zinc-700/80 hover:shadow-xl hover:shadow-black/40">
            <div class="flex items-center gap-4 pb-4 border-b border-zinc-800">
                <div class="w-14 h-14 rounded-2xl {{ $user->isAdmin() ? 'bg-orange-500 text-zinc-950' : 'bg-emerald-500 text-zinc-950' }} flex items-center justify-center font-black text-lg shadow-md transition-transform duration-200 hover:scale-105 hover:shadow-lg hover:shadow-orange-500/20">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-base font-bold text-white">{{ $user->name }}</h2>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs text-zinc-400">{{ $user->email }}</span>
                        @if ($user->isAdmin())
                            <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-orange-500/15 text-orange-400 border border-orange-500/30">Administrator</span>
                        @else
                            <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Staff Gudang</span>
                        @endif
                    </div>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name', $user->name) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 placeholder-zinc-600 transition-all duration-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 focus:bg-zinc-900">
                    @error('name')
                        <p class="mt-1.5 text-xs font-bold text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email" value="{{ $user->email }}" disabled
                           class="w-full px-4 py-2.5 rounded-xl border border-zinc-800/80 bg-zinc-950/60 text-sm text-zinc-500 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">
                        Role Hak Akses
                    </label>
                    <input type="text" value="{{ $user->isAdmin() ? 'Administrator (Akses Penuh)' : 'Staff Gudang (Operasional)' }}" disabled
                           class="w-full px-4 py-2.5 rounded-xl border border-zinc-800/80 bg-zinc-950/60 text-sm text-zinc-500 cursor-not-allowed">
                </div>

                <button type="submit"
                        class="btn-shimmer w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold text-zinc-950 bg-orange-500 hover:bg-orange-600 shadow-md shadow-orange-500/20 transition-all duration-150 hover:brightness-110 active:scale-[0.98] cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <!-- Card 2: Ganti Kata Sandi -->
        <div class="bg-zinc-900/90 rounded-2xl border border-zinc-800 shadow-lg shadow-black/20 p-6 sm:p-7 space-y-5 transition-all duration-200 hover:border-zinc-700/80 hover:shadow-xl hover:shadow-black/40">
            <div class="pb-4 border-b border-zinc-800">
                <h2 class="text-base font-bold text-white">Ganti Kata Sandi</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Masukkan kata sandi lama untuk memverifikasi identitas Anda.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">
                        Kata Sandi Saat Ini <span class="text-rose-400">*</span>
                    </label>
                    <input type="password" name="current_password" id="current_password" required
                           placeholder="Masukkan password saat ini"
                           class="w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 placeholder-zinc-600 transition-all duration-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 focus:bg-zinc-900">
                    @error('current_password')
                        <p class="mt-1.5 text-xs font-bold text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">
                        Kata Sandi Baru <span class="text-rose-400">*</span>
                    </label>
                    <input type="password" name="password" id="password" required minlength="8"
                           placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 placeholder-zinc-600 transition-all duration-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 focus:bg-zinc-900">
                    @error('password')
                        <p class="mt-1.5 text-xs font-bold text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">
                        Konfirmasi Kata Sandi Baru <span class="text-rose-400">*</span>
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                           placeholder="Ulangi kata sandi baru"
                           class="w-full px-4 py-2.5 rounded-xl border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 placeholder-zinc-600 transition-all duration-200 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 focus:bg-zinc-900">
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold text-white bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 shadow-md transition-all duration-150 hover:brightness-110 active:scale-[0.98] cursor-pointer">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
