<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 selection:bg-indigo-600 selection:text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Kata Sandi Baru — {{ config('app.name', 'STOCKIFY') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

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
        <div class="text-center space-y-2">
            <h1 class="text-2xl font-black tracking-tight text-white">Atur Ulang Kata Sandi</h1>
            <p class="text-xs text-slate-400">Masukkan kata sandi baru untuk akun STOCKIFY Anda.</p>
        </div>

        <div class="bg-slate-900/80 backdrop-blur-xl rounded-3xl border border-slate-800 p-7 sm:p-8 shadow-2xl space-y-5">
            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                        Alamat Email
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email', $email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/70 border border-slate-700/80 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                        Kata Sandi Baru
                    </label>
                    <input type="password" name="password" id="password" required minlength="8" placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/70 border border-slate-700/80 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition">
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                        Konfirmasi Kata Sandi Baru
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" placeholder="Ulangi kata sandi baru"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/70 border border-slate-700/80 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-600 hover:brightness-110 active:scale-95 shadow-lg shadow-indigo-600/30 transition-all">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </div>
    </div>

</body>
</html>
