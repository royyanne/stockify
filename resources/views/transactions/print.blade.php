<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Mutasi Stok — STOCKIFY</title>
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
        .badge-in {
            color: #059669;
            font-weight: bold;
        }
        .badge-out {
            color: #e11d48;
            font-weight: bold;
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
            <div class="title">STOCKIFY — LAPORAN MUTASI STOK</div>
            <div class="meta">Audit Trail & Riwayat Keluar-Masuk Inventaris</div>
        </div>
        <div class="meta" style="text-align: right;">
            <div>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
            <div>Oleh: {{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})</div>
        </div>
    </div>

    <div class="summary-box">
        <div><strong>Total Transaksi:</strong> {{ $transactions->count() }} Data</div>
        <div><strong>Total Stok Masuk:</strong> <span class="badge-in">+{{ number_format($totalIn, 0, ',', '.') }} Unit</span></div>
        <div><strong>Total Stok Keluar:</strong> <span class="badge-out">-{{ number_format($totalOut, 0, ',', '.') }} Unit</span></div>
        <div><strong>Mutasi Bersih:</strong> {{ number_format($totalIn - $totalOut, 0, ',', '.') }} Unit</div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th>ID Transaksi</th>
                <th>Tanggal & Jam</th>
                <th>Kode SKU</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="text-center">Jenis</th>
                <th class="text-center">Jumlah</th>
                <th>Petugas</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $idx => $tx)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>#TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                    <td>#ITM-{{ str_pad($tx->item_id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td><strong>{{ $tx->item?->name ?? 'Barang Dihapus' }}</strong></td>
                    <td>{{ $tx->item?->category?->name ?? '-' }}</td>
                    <td class="text-center {{ $tx->type === 'in' ? 'badge-in' : 'badge-out' }}">
                        {{ $tx->type === 'in' ? 'MASUK (+)' : 'KELUAR (-)' }}
                    </td>
                    <td class="text-center font-bold">
                        {{ $tx->quantity }} Unit
                    </td>
                    <td>{{ $tx->user?->name ?? '-' }}</td>
                    <td>{{ $tx->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data transaksi stok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
