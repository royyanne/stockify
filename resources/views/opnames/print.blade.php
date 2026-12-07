<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stock Opname — STOCKIFY PRO</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; color: #0f172a; margin: 24px; font-size: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 16px; }
        .title { font-size: 20px; font-weight: 800; margin: 0; }
        .subtitle { font-size: 12px; color: #475569; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; }
        .text-center { text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print();">
    <div class="header">
        <div>
            <h1 class="title">STOCKIFY PRO — Laporan Stock Opname</h1>
            <p class="subtitle">Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB oleh {{ auth()->user()->name }}</p>
        </div>
        <button class="no-print" onclick="window.print()" style="padding: 8px 14px; background: #4f46e5; color: #fff; border: none; border-radius: 6px; font-weight: 700; cursor: pointer;">
            Cetak / Simpan PDF
        </button>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal</th>
                <th>Petugas</th>
                <th>SKU & Barang</th>
                <th class="text-center">Sistem</th>
                <th class="text-center">Fisik</th>
                <th class="text-center">Selisih</th>
                <th>Alasan & Catatan</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($opnames as $idx => $opname)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $opname->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $opname->user?->name ?? '-' }}</td>
                    <td>#{{ $opname->item?->sku ?? '-' }} — {{ $opname->item?->name ?? '-' }}</td>
                    <td class="text-center">{{ $opname->system_stock }}</td>
                    <td class="text-center">{{ $opname->physical_stock }}</td>
                    <td class="text-center">{{ $opname->difference > 0 ? '+' : '' }}{{ $opname->difference }}</td>
                    <td><strong>{{ \App\Models\StockOpname::reasonLabel($opname->reason_code) }}:</strong> {{ $opname->notes }}</td>
                    <td class="text-center">{{ ucfirst($opname->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data stock opname.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
