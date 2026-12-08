@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Kelola User</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Manajemen Pengguna & Role</h1>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ $users->count() }} Pengguna Terdaftar
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Atur akun operator gudang dan delegasikan wewenang akses dengan 2 role: Administrator & Staff.
            </p>
        </div>
    </div>

    <!-- 2 Columns Grid: Left (Add Form) & Right (Users Table) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left: Form Tambah Pengguna Baru -->
        <div class="lg:col-span-4">
            <div class="bg-zinc-900/90 rounded-2xl border border-zinc-800 shadow-lg shadow-black/20 p-6 space-y-5 sticky top-24">
                <div class="flex items-center gap-3 pb-4 border-b border-zinc-800">
                    <div class="w-10 h-10 rounded-xl bg-orange-500/15 border border-orange-500/30 text-orange-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-white">Tambah Akun Pengguna</h2>
                        <p class="text-xs text-zinc-400">Buat akses baru untuk Admin atau Staff</p>
                    </div>
                </div>

                <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="user-name" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="user-name" 
                               value="{{ old('name') }}" 
                               required 
                               placeholder="Contoh: Budi Santoso" 
                               class="w-full px-4 py-2.5 rounded-2xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-600 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="user-email" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               id="user-email" 
                               value="{{ old('email') }}" 
                               required 
                               placeholder="user@stockify.com" 
                               class="w-full px-4 py-2.5 rounded-2xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="user-password" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" 
                               name="password" 
                               id="user-password" 
                               required 
                               placeholder="Minimal 6 karakter" 
                               class="w-full px-4 py-2.5 rounded-2xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role Selector -->
                    <div>
                        <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">
                            Hak Akses (Role) <span class="text-rose-400">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer transition bg-zinc-950/60 border-zinc-800 hover:border-zinc-700 has-checked:border-orange-500 has-checked:bg-orange-500/10">
                                <input type="radio" name="role" value="staff" {{ old('role', 'staff') === 'staff' ? 'checked' : '' }} class="w-4 h-4 text-orange-500 focus:ring-orange-500 bg-zinc-950 border-zinc-700">
                                <div>
                                    <span class="text-xs font-bold text-white block">Staff</span>
                                    <span class="text-[10px] text-zinc-400">Mutasi &amp; stok</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer transition bg-zinc-950/60 border-zinc-800 hover:border-zinc-700 has-checked:border-orange-500 has-checked:bg-orange-500/10">
                                <input type="radio" name="role" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }} class="w-4 h-4 text-orange-500 focus:ring-orange-500 bg-zinc-950 border-zinc-700">
                                <div>
                                    <span class="text-xs font-bold text-white block">Admin</span>
                                    <span class="text-[10px] text-zinc-400">Akses penuh</span>
                                </div>
                            </label>
                        </div>
                        @error('role')
                            <p class="mt-1 text-xs text-rose-400 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" 
                            class="btn-shimmer w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs font-bold text-zinc-950 bg-orange-500 hover:bg-orange-600 shadow-lg shadow-orange-500/20 active:scale-[0.98] transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Buat Akun Pengguna</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Daftar Pengguna (Table) -->
        <div class="lg:col-span-8">
            <div class="bg-zinc-900/90 rounded-2xl border border-zinc-800 shadow-lg shadow-black/20 overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-zinc-800 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-white">Daftar Pengguna Sistem</h2>
                        <p class="text-xs text-zinc-400 mt-0.5">Kelola kredensial dan hak otorisasi staf &amp; administrator</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-zinc-300">
                        <thead class="bg-zinc-950/70 text-[11px] font-bold text-zinc-400 uppercase tracking-wider border-b border-zinc-800">
                            <tr>
                                <th class="py-3.5 px-3 w-10 text-center">No</th>
                                <th class="py-3.5 px-3">Nama &amp; Email</th>
                                <th class="py-3.5 px-3 text-center">Role Akses</th>
                                <th class="py-3.5 px-3 text-center">Transaksi</th>
                                <th class="py-3.5 px-3 text-center">Bergabung</th>
                                <th class="py-3.5 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/80">
                            @forelse ($users as $index => $u)
                                <tr class="hover:bg-zinc-800/50 transition-colors">
                                    <td class="py-3.5 px-3 text-center text-xs text-zinc-400 font-bold font-mono">
                                        {{ $index + 1 }}
                                    </td>
                                    
                                    <td class="py-3.5 px-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg {{ $u->isAdmin() ? 'bg-orange-500 text-zinc-950' : 'bg-emerald-500 text-zinc-950' }} flex items-center justify-center font-black text-xs shrink-0">
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-white flex items-center gap-1.5 flex-wrap">
                                                    <span class="truncate">{{ $u->name }}</span>
                                                    @if ($u->id === auth()->id())
                                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-orange-500/15 text-orange-400 border border-orange-500/30">Anda</span>
                                                    @endif
                                                </div>
                                                <div class="text-xs text-zinc-400 truncate">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                        @if ($u->isAdmin())
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-orange-500/15 text-orange-400 border border-orange-500/30">
                                                ADMINISTRATOR
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                                STAFF GUDANG
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-3 text-center font-bold text-zinc-200 whitespace-nowrap text-xs">
                                        {{ $u->stock_transactions_count }} Transaksi
                                    </td>

                                    <td class="py-3.5 px-3 text-center text-xs text-zinc-400 whitespace-nowrap">
                                        {{ $u->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            
                                            <!-- Edit User Button -->
                                            <button type="button" 
                                                    onclick="openEditUserModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ $u->role }}')"
                                                    class="p-2 rounded-xl text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition" 
                                                    title="Edit Pengguna">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            <!-- Delete User Button (Prevent self-deletion) -->
                                            @if ($u->id !== auth()->id())
                                                <form action="{{ route('users.destroy', $u) }}" 
                                                      method="POST" 
                                                      class="confirm-delete-form inline"
                                                      data-item-name="Akun {{ $u->name }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" 
                                                            title="Hapus Pengguna">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-slate-400">
                                        Tidak ada akun pengguna yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Hidden Form for Editing User Dynamically via SweetAlert2 -->
<form id="edit-user-form" method="POST" style="display: none;">
    @csrf
    @method('PUT')
    <input type="hidden" name="name" id="edit-user-name">
    <input type="hidden" name="email" id="edit-user-email">
    <input type="hidden" name="role" id="edit-user-role">
    <input type="hidden" name="password" id="edit-user-password">
</form>

@push('scripts')
<script>
    function openEditUserModal(id, currentName, currentEmail, currentRole) {
        Swal.fire({
            title: 'Edit Data Pengguna',
            html: `
                <div class="text-left space-y-3.5 pt-2 text-xs">
                    <div>
                        <label class="block font-extrabold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap *</label>
                        <input id="swal-user-name" class="swal2-input !m-0 !w-full !rounded-2xl text-sm" value="${currentName}">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 uppercase tracking-wider mb-1">Alamat Email *</label>
                        <input id="swal-user-email" type="email" class="swal2-input !m-0 !w-full !rounded-2xl text-sm" value="${currentEmail}">
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 uppercase tracking-wider mb-1">Role Hak Akses *</label>
                        <select id="swal-user-role" class="swal2-select !m-0 !w-full !rounded-2xl text-sm !border !border-slate-300">
                            <option value="staff" ${currentRole === 'staff' ? 'selected' : ''}>Staff Gudang (Operasional)</option>
                            <option value="admin" ${currentRole === 'admin' ? 'selected' : ''}>Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                        <input id="swal-user-password" type="password" placeholder="••••••••" class="swal2-input !m-0 !w-full !rounded-2xl text-sm">
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Simpan Perubahan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#64748b',
            focusConfirm: false,
            customClass: {
                popup: 'stockify-popup',
                title: 'stockify-title',
                htmlContainer: 'stockify-html'
            },
            preConfirm: () => {
                const name = document.getElementById('swal-user-name').value.trim();
                const email = document.getElementById('swal-user-email').value.trim();
                const role = document.getElementById('swal-user-role').value;
                const password = document.getElementById('swal-user-password').value;

                if (!name || !email) {
                    Swal.showValidationMessage('Nama dan Email tidak boleh kosong!');
                    return false;
                }
                return { name, email, role, password };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('edit-user-form');
                form.action = `/users/${id}`;
                document.getElementById('edit-user-name').value = result.value.name;
                document.getElementById('edit-user-email').value = result.value.email;
                document.getElementById('edit-user-role').value = result.value.role;
                document.getElementById('edit-user-password').value = result.value.password;
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection
