@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('transactions.index') }}" class="hover:text-indigo-600 transition">Riwayat Stok</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Catat Mutasi</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Catat Transaksi Mutasi Stok</h1>
            <p class="text-sm text-slate-500 mt-1">
                Tambahkan stok masuk dari supplier atau kurangi stok keluar untuk penjualan/distribusi.
            </p>
        </div>
        <a href="{{ route('transactions.index') }}" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 shadow-2xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Riwayat Log</span>
        </a>
    </div>

    <!-- Transaction Form Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10 relative overflow-hidden">
        
        <form action="{{ route('transactions.store') }}" method="POST" id="transaction-form" class="space-y-6">
            @csrf

            <!-- Form Errors -->
            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Terdapat kesalahan pada input transaksi:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. Pilihan Barang -->
            <div>
                <label for="item_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Pilih Barang Inventaris <span class="text-rose-500">*</span>
                </label>
                <select name="item_id" 
                        id="item_id" 
                        required 
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" 
                                data-stock="{{ $item->stock }}"
                                data-price="{{ (float) $item->price }}"
                                {{ (string) old('item_id', $selectedItem?->id) === (string) $item->id ? 'selected' : '' }}>
                            [{{ $item->sku }}] {{ $item->name }} (Stok: {{ $item->stock }} Unit) — {{ $item->category->name }}
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Jenis Transaksi: Radio Buttons (Masuk vs Keluar) -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2.5">
                    Jenis Mutasi Stok <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-4">
                    
                    <!-- Masuk (In) -->
                    <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition-all has-checked:border-emerald-500 has-checked:bg-emerald-50/40 border-slate-200 hover:border-slate-300">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">
                                    &darr;
                                </span>
                                <div>
                                    <span class="text-sm font-extrabold text-slate-900 block">Stok Masuk (+)</span>
                                    <span class="text-[11px] text-slate-500">Penerimaan dari supplier / restok</span>
                                </div>
                            </div>
                            <input type="radio" name="type" value="in" {{ old('type', $defaultType) === 'in' ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 focus:ring-emerald-500">
                        </div>
                    </label>

                    <!-- Keluar (Out) -->
                    <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition-all has-checked:border-rose-500 has-checked:bg-rose-50/40 border-slate-200 hover:border-slate-300">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-sm">
                                    &uarr;
                                </span>
                                <div>
                                    <span class="text-sm font-extrabold text-slate-900 block">Stok Keluar (-)</span>
                                    <span class="text-[11px] text-slate-500">Pengiriman, penjualan, atau sampel</span>
                                </div>
                            </div>
                            <input type="radio" name="type" value="out" {{ old('type', $defaultType) === 'out' ? 'checked' : '' }} class="w-4 h-4 text-rose-600 focus:ring-rose-500">
                        </div>
                    </label>

                </div>
            </div>

            <!-- 2b. Supplier (Opsional untuk Stok Masuk) -->
            <div>
                <label for="supplier_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Supplier / Pemasok <span class="text-slate-400 font-normal">(Opsional, khusus Stok Masuk)</span>
                </label>
                <select name="supplier_id" id="supplier_id"
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all">
                    <option value="">-- Tidak Ada / Internal --</option>
                    @foreach ($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ (string) old('supplier_id') === (string) $sup->id ? 'selected' : '' }}>
                            {{ $sup->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 2c. Batch / Lot & Tanggal Kedaluwarsa (Opsional untuk Stok Masuk) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="batch_number" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Nomor Batch / Lot <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="text" name="batch_number" id="batch_number" value="{{ old('batch_number') }}"
                           placeholder="Contoh: LOT-2026-A1"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all">
                </div>
                <div>
                    <label for="expired_at" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Tanggal Kedaluwarsa <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="date" name="expired_at" id="expired_at" value="{{ old('expired_at') }}"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all">
                </div>
            </div>

            <!-- 2d. Kode Alasan Mutasi (Opsional) -->
            <div>
                <label for="reason_code" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Kode / Jenis Alasan <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <select name="reason_code" id="reason_code"
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition-all">
                    <option value="">-- Mutasi Normal (Penjualan / Pembelian) --</option>
                    @foreach (\App\Models\StockOpname::REASON_CODES as $code => $label)
                        <option value="{{ $code }}" {{ old('reason_code') === $code ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 3. Kuantitas -->
            <div>
                <label for="quantity" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Jumlah Kuantitas (Unit) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="number" 
                           name="quantity" 
                           id="quantity" 
                           value="{{ old('quantity', 1) }}" 
                           min="1" 
                           step="1" 
                           required 
                           class="w-full px-4 py-3 pr-16 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 font-bold focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                        Unit
                    </div>
                </div>
                @error('quantity')
                    <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Real-time Stock Calculation Preview Box -->
            <div class="p-5 rounded-2xl bg-gradient-to-r from-slate-50 to-indigo-50/40 border border-slate-200/80 space-y-2">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>Stok Saat Ini:</span>
                    <strong id="preview-current-stock" class="text-slate-900 font-bold">0 Unit</strong>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>Perubahan Stok:</span>
                    <strong id="preview-change" class="font-bold text-emerald-600">+1 Unit</strong>
                </div>
                <div class="flex items-center justify-between text-sm pt-2 border-t border-slate-200">
                    <span class="font-extrabold text-slate-800">Estimasi Stok Akhir:</span>
                    <strong id="preview-final-stock" class="text-base font-black text-indigo-700">1 Unit</strong>
                </div>
            </div>

            <!-- 4. Catatan Transaksi -->
            <div>
                <label for="notes" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                    Catatan / Alasan Mutasi <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                </label>
                <textarea name="notes" 
                          id="notes" 
                          rows="3" 
                          placeholder="Contoh: Pengiriman barang ke cabang Bandung / Surat Jalan #SJ-2026-08..." 
                          class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                <a href="{{ route('transactions.index') }}" 
                   class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition">
                    Batal
                </a>
                
                <button type="submit" 
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-600 hover:brightness-110 shadow-lg shadow-indigo-600/25 active:scale-95 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan & Mutasikan Stok</span>
                </button>
            </div>

        </form>
    </div>

</div>

@push('scripts')
<script>
    const itemSelect = document.getElementById('item_id');
    const quantityInput = document.getElementById('quantity');
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const previewCurrentStock = document.getElementById('preview-current-stock');
    const previewChange = document.getElementById('preview-change');
    const previewFinalStock = document.getElementById('preview-final-stock');

    function updateStockPreview() {
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        const currentStock = selectedOption ? (parseInt(selectedOption.getAttribute('data-stock')) || 0) : 0;
        const qty = parseInt(quantityInput.value) || 0;
        let selectedType = 'in';
        typeRadios.forEach(r => { if (r.checked) selectedType = r.value; });

        previewCurrentStock.textContent = currentStock.toLocaleString('id-ID') + ' Unit';

        if (selectedType === 'in') {
            previewChange.textContent = '+' + qty.toLocaleString('id-ID') + ' Unit';
            previewChange.className = 'font-bold text-emerald-600';
            const finalStock = currentStock + qty;
            previewFinalStock.textContent = finalStock.toLocaleString('id-ID') + ' Unit';
            previewFinalStock.className = 'text-base font-black text-indigo-700';
        } else {
            previewChange.textContent = '-' + qty.toLocaleString('id-ID') + ' Unit';
            previewChange.className = 'font-bold text-rose-600';
            const finalStock = currentStock - qty;
            previewFinalStock.textContent = finalStock.toLocaleString('id-ID') + ' Unit';
            if (finalStock < 0) {
                previewFinalStock.className = 'text-base font-black text-rose-600';
            } else {
                previewFinalStock.className = 'text-base font-black text-slate-800';
            }
        }
    }

    if (itemSelect && quantityInput) {
        itemSelect.addEventListener('change', updateStockPreview);
        quantityInput.addEventListener('input', updateStockPreview);
        typeRadios.forEach(r => r.addEventListener('change', updateStockPreview));
        updateStockPreview();
    }
</script>
@endpush
@endsection
