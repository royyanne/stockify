<!DOCTYPE html>
<html lang="id" class="dark bg-zinc-950 selection:bg-orange-500 selection:text-zinc-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — {{ config('app.name', 'STOCKIFY') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen flex flex-col justify-center items-center relative overflow-x-hidden p-4 sm:p-6 antialiased isolate">

    <div class="pointer-events-none fixed inset-0 -z-10 bg-[linear-gradient(to_right,#ffffff06_1px,transparent_1px),linear-gradient(to_bottom,#ffffff06_1px,transparent_1px)] bg-[size:32px_32px]" aria-hidden="true"></div>
    <div class="pointer-events-none fixed top-8 left-1/2 -translate-x-1/2 -z-10 w-80 h-80 bg-orange-500/10 blur-3xl rounded-full" aria-hidden="true"></div>

    <div class="relative z-10 w-full max-w-md space-y-6">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 text-zinc-950 shadow-lg shadow-orange-500/20 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
            <div class="flex items-center justify-center gap-2.5">
                <h1 class="text-2xl font-extrabold tracking-tight text-white">Reset Kata Sandi</h1>
                <span class="bg-orange-500/15 text-orange-400 border border-orange-500/30 text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-full">
                    STOCKIFY
                </span>
            </div>
            <p class="text-sm text-zinc-400 mt-1">Masukkan email terdaftar untuk menerima tautan pemulihan akun.</p>
        </div>

        <div class="w-full max-w-md bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-2xl relative z-10 opacity-100 visible space-y-5">
            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-xs rounded-lg p-3 space-y-1">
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

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-400">
                        Alamat Email Terdaftar
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@stockify.com"
                           class="w-full bg-zinc-950 border border-zinc-700 text-zinc-100 placeholder-zinc-600 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition">
                </div>

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 active:bg-orange-700 text-zinc-950 font-bold text-sm py-3 px-4 rounded-xl shadow-lg shadow-orange-500/20 transition flex items-center justify-center gap-2">
                    Kirim Tautan Reset Password
                </button>
            </form>

            <div class="pt-4 border-t border-zinc-800 text-center">
                <a href="{{ route('login') }}" class="text-xs font-medium text-orange-400 hover:text-orange-300 transition">
                    &larr; Kembali ke Halaman Login
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-zinc-500 mt-6 tracking-wide">
            STOCKIFY Inventory System &bull; 2-Role RBAC Protected
        </p>
    </div>

</body>
</html>
