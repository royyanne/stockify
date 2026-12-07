@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Manajemen Supplier</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Master Data Supplier</h1>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ $suppliers->count() }} Supplier Terdaftar
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Kelola data pemasok, kontak PIC, dan estimasi lead time pengiriman untuk perencanaan pengadaan stok.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left: Add Supplier Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-5 sticky top-24">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Tambah Supplier Baru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftarkan vendor atau distributor resmi barang gudang.</p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>&bull; {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Supplier / PT <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}"
                               placeholder="Contoh: PT Sumber Teknologi"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="contact_person" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                Kontak PIC
                            </label>
                            <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person') }}"
                                   placeholder="Nama PIC"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                        </div>
                        <div>
                            <label for="lead_time_days" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                Lead Time (Hari) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="lead_time_days" id="lead_time_days" min="1" max="365" required
                                   value="{{ old('lead_time_days', 3) }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm font-bold text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="phone" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                No. Telepon / WA
                            </label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                   placeholder="0812-xxxx-xxxx"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                Email
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   placeholder="sales@vendor.com"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Gudang / Kantor
                        </label>
                        <textarea name="address" id="address" rows="2" placeholder="Alamat lengkap supplier..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">{{ old('address') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-600 hover:brightness-110 active:scale-95 shadow-lg shadow-indigo-600/25 transition-all">
                        + Simpan Supplier
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Suppliers Table -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Supplier Terdaftar</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Klik edit untuk memperbarui kontak atau estimasi lead time pengiriman</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="py-3.5 px-5">Nama Supplier</th>
                                <th class="py-3.5 px-4">Kontak & Alamat</th>
                                <th class="py-3.5 px-4 text-center">Lead Time</th>
                                <th class="py-3.5 px-4 text-center">Barang</th>
                                <th class="py-3.5 px-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($suppliers as $sup)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-4 px-5">
                                        <div class="font-bold text-slate-900">{{ $sup->name }}</div>
                                        @if ($sup->contact_person)
                                            <div class="text-xs text-slate-500 mt-0.5">PIC: {{ $sup->contact_person }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-xs">
                                        @if ($sup->phone)
                                            <div class="font-semibold text-slate-700">{{ $sup->phone }}</div>
                                        @endif
                                        @if ($sup->email)
                                            <div class="text-slate-500">{{ $sup->email }}</div>
                                        @endif
                                        @if ($sup->address)
                                            <div class="text-slate-400 truncate max-w-xs" title="{{ $sup->address }}">{{ $sup->address }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            {{ $sup->lead_time_days }} Hari
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold text-slate-700">
                                        {{ $sup->items_count }}
                                    </td>
                                    <td class="py-4 px-5 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1">
                                            <button type="button"
                                                    onclick="openEditSupplierModal({{ $sup->id }}, @js($sup->name), @js($sup->contact_person ?? ''), @js($sup->phone ?? ''), @js($sup->email ?? ''), @js($sup->address ?? ''), {{ $sup->lead_time_days }})"
                                                    class="p-2 rounded-xl text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition"
                                                    title="Edit Supplier">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" class="confirm-delete-form inline" data-item-name="{{ $sup->name }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Supplier">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-sm text-slate-400">
                                        Belum ada data supplier. Silakan tambahkan melalui formulir di samping.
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

<!-- Hidden Edit Supplier Form -->
<form id="edit-supplier-form" method="POST" class="hidden">
    @csrf
    @method('PUT')
    <input type="hidden" name="name" id="edit-sup-name">
    <input type="hidden" name="contact_person" id="edit-sup-pic">
    <input type="hidden" name="phone" id="edit-sup-phone">
    <input type="hidden" name="email" id="edit-sup-email">
    <input type="hidden" name="address" id="edit-sup-address">
    <input type="hidden" name="lead_time_days" id="edit-sup-lead">
</form>

@push('scripts')
<script>
    function openEditSupplierModal(id, name, pic, phone, email, address, leadTime) {
        Swal.fire({
            title: 'Edit Data Supplier',
            html: `
                <div class="text-left space-y-3 pt-2 text-xs">
                    <div>
                        <label class="block font-extrabold text-slate-700 uppercase mb-1">Nama Supplier *</label>
                        <input id="swal-sup-name" class="swal2-input !m-0 !w-full !rounded-xl text-sm" value="${name}">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-extrabold text-slate-700 uppercase mb-1">Kontak PIC</label>
                            <input id="swal-sup-pic" class="swal2-input !m-0 !w-full !rounded-xl text-sm" value="${pic}">
                        </div>
                        <div>
                            <label class="block font-extrabold text-slate-700 uppercase mb-1">Lead Time (Hari) *</label>
                            <input id="swal-sup-lead" type="number" min="1" class="swal2-input !m-0 !w-full !rounded-xl text-sm" value="${leadTime}">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-extrabold text-slate-700 uppercase mb-1">Telepon</label>
                            <input id="swal-sup-phone" class="swal2-input !m-0 !w-full !rounded-xl text-sm" value="${phone}">
                        </div>
                        <div>
                            <label class="block font-extrabold text-slate-700 uppercase mb-1">Email</label>
                            <input id="swal-sup-email" class="swal2-input !m-0 !w-full !rounded-xl text-sm" value="${email}">
                        </div>
                    </div>
                    <div>
                        <label class="block font-extrabold text-slate-700 uppercase mb-1">Alamat</label>
                        <input id="swal-sup-address" class="swal2-input !m-0 !w-full !rounded-xl text-sm" value="${address}">
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Simpan Perubahan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#4f46e5',
            preConfirm: () => {
                const sName = document.getElementById('swal-sup-name').value.trim();
                const sLead = parseInt(document.getElementById('swal-sup-lead').value || '1', 10);
                if (!sName || sLead < 1) {
                    Swal.showValidationMessage('Nama supplier dan lead time minimal 1 hari wajib diisi!');
                    return false;
                }
                return {
                    name: sName,
                    pic: document.getElementById('swal-sup-pic').value.trim(),
                    phone: document.getElementById('swal-sup-phone').value.trim(),
                    email: document.getElementById('swal-sup-email').value.trim(),
                    address: document.getElementById('swal-sup-address').value.trim(),
                    lead: sLead
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('edit-supplier-form');
                form.action = `/suppliers/${id}`;
                document.getElementById('edit-sup-name').value = result.value.name;
                document.getElementById('edit-sup-pic').value = result.value.pic;
                document.getElementById('edit-sup-phone').value = result.value.phone;
                document.getElementById('edit-sup-email').value = result.value.email;
                document.getElementById('edit-sup-address').value = result.value.address;
                document.getElementById('edit-sup-lead').value = result.value.lead;
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection
