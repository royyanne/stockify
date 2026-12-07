@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Kategori Barang</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Manajemen Kategori</h1>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-violet-50 text-violet-700 border border-violet-100">
                    {{ $categories->count() }} Kategori Aktif
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Atur struktur klasifikasi untuk mengelompokkan stok dan mempermudah filter inventaris.
            </p>
        </div>
    </div>

    <!-- 2 Columns Grid: Left (Add Form) & Right (Categories List Table) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Form Tambah Kategori -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-7 space-y-5 sticky top-24">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-500 to-violet-600 text-white flex items-center justify-center shadow-md shadow-indigo-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Tambah Kategori Baru</h2>
                        <p class="text-xs text-slate-400">Buat klasifikasi produk baru</p>
                    </div>
                </div>

                <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="cat-name" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Nama Kategori <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="cat-name" 
                               value="{{ old('name') }}" 
                               required 
                               placeholder="Contoh: Elektronik, ATK..." 
                               class="w-full px-4 py-2.5 rounded-2xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        @error('name')
                            <p class="mt-2 text-xs text-rose-600 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cat-desc" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Deskripsi Kategori <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                        </label>
                        <textarea name="description" 
                                  id="cat-desc" 
                                  rows="3" 
                                  placeholder="Keterangan singkat jenis barang..." 
                                  class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-xs text-rose-600 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 cursor-pointer">
                            <input type="checkbox" name="track_expiry" value="1" {{ old('track_expiry') ? 'checked' : '' }}
                                   class="mt-0.5 w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300">
                            <div class="text-xs">
                                <span class="font-bold text-slate-800 block">Lacak Batch & Kedaluwarsa</span>
                                <span class="text-[11px] text-slate-400">Aktifkan untuk kategori sensitif (mis. Makanan & Minuman).</span>
                            </div>
                        </label>
                    </div>

                    <button type="submit" 
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl text-xs font-bold text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:brightness-110 shadow-md shadow-indigo-600/20 active:scale-95 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Simpan Kategori</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Daftar Kategori (Table) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Kategori Terdaftar</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Klasifikasi aktif dalam sistem inventaris</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/80">
                            <tr>
                                <th class="py-4 px-4 w-12 text-center">No</th>
                                <th class="py-4 px-5">Nama Kategori & Keterangan</th>
                                <th class="py-4 px-4 text-center">Jumlah Barang</th>
                                <th class="py-4 px-4 text-center">Total Stok Fisik</th>
                                <th class="py-4 px-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($categories as $index => $cat)
                                <tr class="hover:bg-indigo-50/20 transition-colors">
                                    <td class="py-4 px-4 text-center text-xs text-slate-400 font-bold">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-extrabold text-slate-900 text-sm">{{ $cat->name }}</span>
                                            @if ($cat->track_expiry)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                    Lacak Expired
                                                </span>
                                            @endif
                                        </div>
                                        @if ($cat->description)
                                            <div class="text-xs text-slate-400 truncate max-w-sm mt-0.5">{{ $cat->description }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <a href="{{ route('items.index', ['category_id' => $cat->id]) }}" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-100 transition shadow-2xs">
                                            {{ $cat->items_count }} Item
                                        </a>
                                    </td>
                                    <td class="py-4 px-4 text-center font-extrabold text-slate-800">
                                        {{ number_format($cat->items_sum_stock ?? 0, 0, ',', '.') }} Unit
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <div class="inline-flex items-center gap-1.5">
                                            
                                            <!-- Edit Button (triggers SweetAlert2 popup) -->
                                            <button type="button" 
                                                    onclick="openEditCategoryModal({{ $cat->id }}, @js($cat->name), @js($cat->description ?? ''), {{ $cat->track_expiry ? 'true' : 'false' }})"
                                                    class="p-2 rounded-xl text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition" 
                                                    title="Edit Kategori">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            <!-- Delete Button with SweetAlert2 -->
                                            <form action="{{ route('categories.destroy', $cat) }}" 
                                                  method="POST" 
                                                  class="confirm-delete-form inline"
                                                  data-item-name="Kategori {{ $cat->name }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" 
                                                        title="Hapus Kategori">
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
                                    <td colspan="5" class="py-12 text-center text-slate-400">
                                        Belum ada kategori yang ditambahkan.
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

<!-- Hidden Form for Editing Category dynamically via SweetAlert2 -->
<form id="edit-category-form" method="POST" style="display: none;">
    @csrf
    @method('PUT')
    <input type="hidden" name="name" id="edit-cat-name-input">
    <input type="hidden" name="description" id="edit-cat-desc-input">
    <input type="hidden" name="track_expiry" id="edit-cat-expiry-input">
</form>

@push('scripts')
<script>
    function openEditCategoryModal(id, currentName, currentDesc, trackExpiry) {
        Swal.fire({
            title: 'Edit Kategori',
            html: `
                <div class="text-left space-y-3.5 pt-2">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kategori *</label>
                        <input id="swal-input-name" class="swal2-input !m-0 !w-full !rounded-2xl text-sm" value="${currentName}" placeholder="Nama kategori...">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi Kategori (Opsional)</label>
                        <textarea id="swal-input-desc" class="swal2-textarea !m-0 !w-full !rounded-2xl text-sm" rows="3" placeholder="Keterangan singkat...">${currentDesc}</textarea>
                    </div>
                    <label class="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer pt-1">
                        <input type="checkbox" id="swal-input-expiry" ${trackExpiry ? 'checked' : ''} class="w-4 h-4 rounded text-indigo-600">
                        <span>Lacak Batch & Kedaluwarsa</span>
                    </label>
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
                const name = document.getElementById('swal-input-name').value.trim();
                const desc = document.getElementById('swal-input-desc').value.trim();
                const expiry = document.getElementById('swal-input-expiry').checked ? '1' : '0';
                if (!name) {
                    Swal.showValidationMessage('Nama kategori tidak boleh kosong!');
                    return false;
                }
                return { name: name, description: desc, expiry: expiry };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('edit-category-form');
                form.action = `/categories/${id}`;
                document.getElementById('edit-cat-name-input').value = result.value.name;
                document.getElementById('edit-cat-desc-input').value = result.value.description;
                document.getElementById('edit-cat-expiry-input').value = result.value.expiry;
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection
