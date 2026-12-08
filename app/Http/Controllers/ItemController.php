<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ItemController extends Controller
{
    /**
     * Display a listing of the inventory items with search and filters.
     */
    public function index(Request $request): View
    {
        $searchTerm = $request->query('search');
        $categoryId = $request->filled('category_id') ? (int) $request->query('category_id') : null;
        $status = $request->query('status');
        $sortBy = $request->query('sort', 'latest');

        $query = Item::query()->with(['category', 'supplier']);

        if (! blank($searchTerm)) {
            $query->search($searchTerm);
        }

        if (! blank($categoryId)) {
            $query->category($categoryId);
        }

        if (! blank($status)) {
            $query->stockStatus($status);
        }

        match ($sortBy) {
            'name_asc' => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            'stock_asc' => $query->orderBy('stock', 'asc'),
            'stock_desc' => $query->orderBy('stock', 'desc'),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest('id'),
        };

        $items = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $totalItemsInDatabase = Item::count();
        $totalStockInDatabase = (int) Item::sum('stock');

        return view('items.index', [
            'items' => $items,
            'categories' => $categories,
            'searchTerm' => $searchTerm,
            'selectedCategoryId' => $categoryId,
            'selectedStatus' => $status,
            'selectedSort' => $sortBy,
            'totalItemsInDatabase' => $totalItemsInDatabase,
            'totalStockInDatabase' => $totalStockInDatabase,
        ]);
    }

    /**
     * Show the form for creating a new inventory item (Admin only).
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('items.create', [
            'categories' => $categories,
            'suppliers' => $suppliers,
        ]);
    }

    /**
     * Store a newly created inventory item in storage (Admin only).
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['unit'] = filled($data['unit'] ?? null) ? $data['unit'] : 'pcs';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item = Item::create($data);

        AuditLog::record(
            $item,
            'created',
            null,
            $item->only(['name', 'category_id', 'supplier_id', 'stock', 'min_stock', 'unit', 'storage_location', 'price'])
        );

        return redirect()
            ->route('items.index')
            ->with('success', "Barang '{$item->name}' berhasil ditambahkan ke inventaris!");
    }

    /**
     * Display the specified inventory item.
     */
    public function show(Item $item): View
    {
        $item->load(['category', 'supplier', 'batches']);

        $transactionsDesc = $item->stockTransactions()
            ->with(['user', 'supplier'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $runningStock = (int) $item->stock;
        $stockCardEntries = $transactionsDesc->map(function (StockTransaction $tx) use (&$runningStock): array {
            $balanceAfter = $runningStock;
            $delta = $tx->type === 'in' ? (int) $tx->quantity : -(int) $tx->quantity;
            $balanceBefore = $balanceAfter - $delta;
            $runningStock = $balanceBefore;

            return [
                'transaction' => $tx,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'delta' => $delta,
            ];
        });

        return view('items.show', [
            'item' => $item,
            'stockCardEntries' => $stockCardEntries,
        ]);
    }

    /**
     * Show the form for editing the specified inventory item (Admin only).
     */
    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('items.edit', [
            'item' => $item,
            'categories' => $categories,
            'suppliers' => $suppliers,
        ]);
    }

    /**
     * Update the specified inventory item in storage (Admin only).
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $trackedKeys = ['name', 'category_id', 'supplier_id', 'stock', 'min_stock', 'unit', 'storage_location', 'price', 'image'];
        $before = $item->only($trackedKeys);

        $data = $request->validated();
        $data['unit'] = filled($data['unit'] ?? null) ? $data['unit'] : $item->unitLabel();

        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);
        $after = $item->fresh()->only($trackedKeys);

        $oldChanged = [];
        $newChanged = [];
        foreach ($trackedKeys as $key) {
            if ((string) ($before[$key] ?? '') !== (string) ($after[$key] ?? '')) {
                $oldChanged[$key] = $before[$key];
                $newChanged[$key] = $after[$key];
            }
        }

        if ($newChanged !== []) {
            AuditLog::record($item, 'updated', $oldChanged, $newChanged);
        }

        return redirect()
            ->route('items.index')
            ->with('success', "Data barang '{$item->name}' berhasil diperbarui!");
    }

    /**
     * Remove the specified inventory item from storage (Admin only).
     */
    public function destroy(Item $item): RedirectResponse
    {
        $itemName = $item->name;

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        AuditLog::record(
            $item,
            'deleted',
            $item->only(['name', 'category_id', 'supplier_id', 'stock', 'min_stock', 'price']),
            null
        );

        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', "Barang '{$itemName}' berhasil dihapus dari inventaris!");
    }

    /**
     * Export items inventory data to native CSV (Admin only).
     */
    public function export(Request $request): StreamedResponse
    {
        $filename = 'stockify-data-inventaris-'.date('Ymd-His').'.csv';

        $query = $this->buildFilteredQuery($request);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header Row
            fputcsv($handle, [
                'ID Barang',
                'Kode SKU',
                'Nama Barang',
                'Kategori',
                'Supplier',
                'Lokasi Rak',
                'Stok Fisik Saat Ini',
                'Satuan',
                'Batas Stok Minimum',
                'Harga Satuan (Rp)',
                'Total Valuasi Aset (Rp)',
                'Status Stok',
                'Tanggal Dibuat',
            ]);

            $query->chunk(100, function ($items) use ($handle) {
                foreach ($items as $item) {
                    $status = 'Aman';
                    if ($item->stock <= 0) {
                        $status = 'Habis';
                    } elseif ($item->isLowStock()) {
                        $status = 'Menipis';
                    }

                    fputcsv($handle, [
                        $item->id,
                        '#'.$item->sku,
                        $item->name,
                        $item->category?->name ?? '-',
                        $item->supplier?->name ?? '-',
                        $item->storage_location ?? '-',
                        $item->stock,
                        $item->unitLabel(),
                        $item->min_stock ?? 5,
                        (float) $item->price,
                        (float) $item->total_value,
                        $status,
                        $item->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Display a clean printable view for items report.
     */
    public function printReport(Request $request): View
    {
        $items = $this->buildFilteredQuery($request)->get();

        return view('items.print', [
            'items' => $items,
            'totalStock' => $items->sum('stock'),
            'totalValue' => $items->sum(fn ($i) => $i->total_value),
        ]);
    }

    /**
     * Build a filtered Item query consistent with the index listing.
     *
     * @return Builder<Item>
     */
    private function buildFilteredQuery(Request $request): Builder
    {
        $query = Item::with(['category', 'supplier'])->latest('id');

        if ($request->filled('search')) {
            $query->search((string) $request->query('search'));
        }

        if ($request->filled('category_id')) {
            $query->category((int) $request->query('category_id'));
        }

        if ($request->filled('status')) {
            $query->stockStatus((string) $request->query('status'));
        }

        return $query;
    }
}
