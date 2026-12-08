@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('items.index') }}" class="hover:text-indigo-600 transition">Inventaris Barang</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Edit Barang</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Edit / Update Barang</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Perbarui rincian produk, harga satuan, atau lakukan penyesuaian stok opname fisik.
            </p>
        </div>
        <a href="{{ route('items.show', $item) }}" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200/60 shadow-2xs transition">
            <span>Detail Lengkap &rarr;</span>
        </a>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10 relative overflow-hidden">
        
        <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data" id="edit-item-form" novalidate class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Form Errors Summary if any -->
            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Terdapat kesalahan pada input:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. Nama Barang -->
            <div>
                <label for="name" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Barang <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name', $item->name) }}" 
                       required 
                       placeholder="Nama barang..." 
                       class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                @error('name')
                    <p class="mt-2 text-xs font-bold text-rose-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- 2. Kategori Barang -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="category_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                        Kategori Barang <span class="text-rose-500">*</span>
                    </label>
                    <a href="{{ route('categories.index') }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                        + Tambah Kategori
                    </a>
                </div>
                <select name="category_id" 
                        id="category_id" 
                        required 
                        class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('category_id') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) old('category_id', $item->category_id) === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-2 text-xs font-bold text-rose-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Grid 2 Kolom: Supplier & Lokasi Rak -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="supplier_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Supplier Utama <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <select name="supplier_id" id="supplier_id"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ (string) old('supplier_id', $item->supplier_id) === (string) $sup->id ? 'selected' : '' }}>
                                {{ $sup->name }} (Lead Time: {{ $sup->lead_time_days }} hr)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="storage_location" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Lokasi Rak / Zona Gudang
                    </label>
                    <input type="text"
                           name="storage_location"
                           id="storage_location"
                           value="{{ old('storage_location', $item->storage_location) }}"
                           placeholder="Contoh: Rak A-02 / Zona Elektronik"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Grid 3 Kolom: Stok, Satuan & Harga -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                
                <!-- 3. Stok Barang with Quick Stepper -->
                <div>
                    <label for="stock" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Jumlah Stok Fisik <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               name="stock" 
                               id="stock" 
                               value="{{ old('stock', $item->stock) }}" 
                               min="0" 
                               step="1" 
                               required 
                               class="w-full px-4 py-3 pr-16 rounded-2xl border {{ $errors->has('stock') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        <div id="stock-unit-suffix" class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                            {{ old('unit', $item->unitLabel()) }}
                        </div>
                    </div>
                    @error('stock')
                        <p class="mt-2 text-xs font-bold text-rose-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ $message }}
                        </p>
                    @enderror

                    <!-- Quick Stock Increment / Decrement Buttons -->
                    <div class="mt-2.5 flex items-center gap-1.5 flex-wrap">
                        <span class="text-[11px] text-slate-400 font-semibold mr-1">Penyesuaian cepat:</span>
                        <button type="button" onclick="adjustStock(1)" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 active:scale-95 transition">+1</button>
                        <button type="button" onclick="adjustStock(5)" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 active:scale-95 transition">+5</button>
                        <button type="button" onclick="adjustStock(10)" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 active:scale-95 transition">+10</button>
                        <button type="button" onclick="adjustStock(-1)" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 active:scale-95 transition">-1</button>
                        <button type="button" onclick="adjustStock(-5)" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 active:scale-95 transition">-5</button>
                    </div>
                </div>

                <!-- 3b. Satuan Barang -->
                <div>
                    <label for="unit" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Satuan Barang <span class="text-rose-500">*</span>
                    </label>
                    <select name="unit"
                            id="unit"
                            class="w-full px-4 py-3 rounded-2xl border {{ $errors->has('unit') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        @foreach (\App\Models\Item::UNITS as $unitKey => $unitLabel)
                            <option value="{{ $unitKey }}" {{ old('unit', $item->unitLabel()) === $unitKey ? 'selected' : '' }}>
                                {{ strtoupper($unitLabel) }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit')
                        <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 4. Harga Satuan -->
                <div>
                    <label for="price" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Harga Satuan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-xs font-black text-slate-400">
                            Rp
                        </div>
                        <input type="number" 
                               name="price" 
                               id="price" 
                               value="{{ old('price', (float) $item->price) }}" 
                               min="0" 
                               step="any" 
                               required 
                               class="w-full pl-11 pr-4 py-3 rounded-2xl border {{ $errors->has('price') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-200 bg-slate-50/70' }} text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    </div>
                    @error('price')
                        <p class="mt-2 text-xs font-bold text-rose-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-1.5 text-xs text-slate-400">Minimal 0 (tidak boleh bernilai negatif).</p>
                </div>

            </div>

            <!-- Total Nilai Aset Live Recalculation -->
            <div class="p-5 rounded-2xl bg-gradient-to-r from-slate-50 to-indigo-50/40 border border-slate-200/80 flex items-center justify-between text-xs">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                        Rp
                    </div>
                    <div>
                        <span class="font-extrabold text-slate-800 uppercase block">Total Nilai Valuasi Aset Terkini:</span>
                        <span class="text-[11px] text-slate-500">Dihitung otomatis (Stok Fisik &times; Harga Satuan)</span>
                    </div>
                </div>
                <div id="preview-total-value" class="text-lg sm:text-xl font-black text-indigo-700">
                    Rp 0
                </div>
            </div>

            <!-- 5. Foto Produk (Opsional) -->
            <div>
                <label for="image" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Foto Produk <span class="text-slate-400 font-normal lowercase">(opsional, jpg/png/webp maks 2MB)</span>
                </label>
                <div class="flex items-center gap-4">
                    <div id="image-preview-box" class="w-16 h-16 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0 text-slate-400">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        @endif
                    </div>
                    <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
                           onchange="previewProductImage(this)"
                           class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                </div>
                @error('image')
                    <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 6. Keterangan / Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Deskripsi / Catatan Barang <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                </label>
                <textarea name="description" 
                          id="description" 
                          rows="3" 
                          class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">{{ old('description', $item->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                <a href="{{ route('items.index') }}" 
                   class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition">
                    Kembali
                </a>
                
                <div class="flex items-center gap-3">
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-600 hover:brightness-110 shadow-lg shadow-indigo-600/25 active:scale-95 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Perubahan Data</span>
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@push('scripts')
<script>
    const stockInput = document.getElementById('stock');
    const priceInput = document.getElementById('price');
    const unitSelect = document.getElementById('unit');
    const stockUnitSuffix = document.getElementById('stock-unit-suffix');
    const previewTotal = document.getElementById('preview-total-value');

    if (unitSelect && stockUnitSuffix) {
        unitSelect.addEventListener('change', () => {
            stockUnitSuffix.textContent = unitSelect.value || 'pcs';
        });
    }

    function calculateTotal() {
        const stock = parseFloat(stockInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const total = Math.max(0, stock) * Math.max(0, price);
        previewTotal.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    function adjustStock(amount) {
        let current = parseInt(stockInput.value) || 0;
        let nextVal = Math.max(0, current + amount);
        stockInput.value = nextVal;
        calculateTotal();
    }

    if (stockInput && priceInput) {
        stockInput.addEventListener('input', calculateTotal);
        priceInput.addEventListener('input', calculateTotal);
        calculateTotal();
    }

    function previewProductImage(input) {
        const box = document.getElementById('image-preview-box');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                box.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
