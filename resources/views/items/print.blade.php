<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Inventaris — STOCKIFY</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #0f172a;
            padding: 30px;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            margin: 0;
            color: #4f46e5;
        }
        .meta {
            font-size: 11px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .summary-box {
            margin-top: 20px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            display: flex;
            gap: 30px;
        }
        .badge-out { color: #e11d48; font-weight: bold; }
        .badge-low { color: #d97706; font-weight: bold; }
        .badge-safe { color: #059669; font-weight: bold; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #4f46e5; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            &star; Cetak Dokumen / Simpan PDF
        </button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #e2e8f0; color: #334155; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <div class="header">
        <div>
            <div class="title">STOCKIFY — LAPORAN MASTER INVENTARIS</div>
            <div class="meta">Rekapitulasi Ketersediaan Stok & Valuasi Aset Barang</div>
        </div>
        <div class="meta" style="text-align: right;">
            <div>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
            <div>Oleh: {{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</div>
        </div>
    </div>

    <div class="summary-box">
        <div><strong>Total SKU:</strong> {{ $items->count() }} Produk</div>
        <div><strong>Total Stok Fisik:</strong> {{ number_format($totalStock, 0, ',', '.') }} Unit</div>
        @if (auth()->user()->isAdmin())
            <div><strong>Total Valuasi Aset:</strong> Rp {{ number_format($totalValue, 0, ',', '.') }}</div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th>Kode SKU</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="text-center">Stok</th>
                <th class="text-center">Min. Stok</th>
                <th class="text-center">Status</th>
                @if (auth()->user()->isAdmin())
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Total Valuasi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>#{{ $item->sku }}</td>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td>{{ $item->category?->name ?? '-' }}</td>
                    <td class="text-center font-bold">{{ $item->stock }} {{ $item->unitLabel() }}</td>
                    <td class="text-center">{{ $item->min_stock ?? 5 }} {{ $item->unitLabel() }}</td>
                    <td class="text-center">
                        @if ($item->stock <= 0)
                            <span class="badge-out">Habis</span>
                        @elseif ($item->isLowStock())
                            <span class="badge-low">Menipis</span>
                        @else
                            <span class="badge-safe">Aman</span>
                        @endif
                    </td>
                    @if (auth()->user()->isAdmin())
                        <td class="text-right">{{ $item->formatted_price }}</td>
                        <td class="text-right font-bold">{{ $item->formatted_total_value }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 9 : 7 }}" class="text-center">Tidak ada data barang inventaris.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
