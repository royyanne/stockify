<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\RestockOrder;
use App\Models\RestockOrderItem;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;

class RestockOrderController extends Controller
{
    /**
     * Display critical restock recommendations and procurement orders.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $criticalItems = Item::with('category')
            ->withSum(['stockTransactions as outgoing_30d' => function ($query): void {
                $query->where('type', 'out')
                    ->where('created_at', '>=', now()->subDays(30));
            }], 'quantity')
            ->whereRaw('stock <= COALESCE(min_stock, 5)')
            ->orderBy('stock', 'asc')
            ->get()
            ->map(function (Item $item): Item {
                $item->suggested_qty = $item->recommendedRestockQty((int) ($item->outgoing_30d ?? 0));

                return $item;
            });

        $ordersQuery = RestockOrder::with(['user', 'items.item'])
            ->latest('id');

        if (in_array($statusFilter, ['draft', 'ordered', 'partial', 'completed', 'cancelled'], true)) {
            $ordersQuery->where('status', $statusFilter);
        }

        $orders = $ordersQuery->paginate(10)->withQueryString();
        $allItems = Item::with('category')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        $statusCounts = [
            'draft' => RestockOrder::where('status', 'draft')->count(),
            'ordered' => RestockOrder::where('status', 'ordered')->count(),
            'partial' => RestockOrder::where('status', 'partial')->count(),
            'completed' => RestockOrder::where('status', 'completed')->count(),
        ];

        return view('restocks.index', [
            'criticalItems' => $criticalItems,
            'orders' => $orders,
            'allItems' => $allItems,
            'suppliers' => $suppliers,
            'statusFilter' => $statusFilter,
            'statusCounts' => $statusCounts,
        ]);
    }

    /**
     * Create a new restock/procurement order (Draft or Ordered).
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:draft,ordered'],
        ];

        if ($request->has('items')) {
            $rules['items'] = ['required', 'array', 'min:1'];
            $rules['items.*.item_id'] = ['required', 'integer', 'exists:items,id'];
            $rules['items.*.ordered_qty'] = ['required', 'integer', 'min:1', 'max:100000'];
        } else {
            $rules['item_id'] = ['required', 'integer', 'exists:items,id'];
            $rules['ordered_qty'] = ['required', 'integer', 'min:1', 'max:100000'];
        }

        $validated = $request->validate($rules, [
            'items.required' => 'Minimal 1 barang harus ditambahkan ke order pengadaan.',
            'items.*.item_id.required' => 'Barang pada setiap baris wajib dipilih.',
            'items.*.ordered_qty.required' => 'Jumlah pesanan pada setiap baris wajib diisi.',
            'items.*.ordered_qty.min' => 'Jumlah pesanan minimal 1 unit.',
            'item_id.required' => 'Barang yang akan direstok wajib dipilih.',
            'item_id.exists' => 'Barang tidak ditemukan.',
            'ordered_qty.required' => 'Jumlah pesanan restok wajib diisi.',
            'ordered_qty.min' => 'Jumlah pesanan minimal 1 unit.',
        ]);

        $lineItems = $request->has('items')
            ? $validated['items']
            : [['item_id' => $validated['item_id'], 'ordered_qty' => $validated['ordered_qty']]];

        $status = $validated['status'] ?? 'draft';
        $supplier = ! empty($validated['supplier_id']) ? Supplier::find($validated['supplier_id']) : null;

        $order = DB::transaction(function () use ($validated, $status, $supplier, $lineItems): RestockOrder {
            $nextNumber = (RestockOrder::max('id') ?? 0) + 1;
            $orderNumber = 'PO-'.now()->format('Ymd').'-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            $order = RestockOrder::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'supplier_id' => $supplier?->id,
                'supplier_name' => $supplier?->name ?? ($validated['supplier_name'] ?? null),
                'status' => $status,
                'notes' => $validated['notes'] ?? null,
                'ordered_at' => $status === 'ordered' ? now() : null,
            ]);

            foreach ($lineItems as $line) {
                $item = Item::findOrFail($line['item_id']);

                RestockOrderItem::create([
                    'restock_order_id' => $order->id,
                    'item_id' => $item->id,
                    'ordered_qty' => (int) $line['ordered_qty'],
                    'received_qty' => 0,
                    'unit_cost' => $item->price,
                ]);
            }

            return $order;
        });

        return redirect()->route('restocks.show', $order)
            ->with('success', "Order Pengadaan {$order->order_number} berhasil dibuat dengan status {$order->statusLabel()}.");
    }

    /**
     * Show restock order details and partial receiving interface.
     */
    public function show(RestockOrder $restock): View
    {
        $restock->load(['user', 'items.item.category']);

        return view('restocks.show', [
            'order' => $restock,
        ]);
    }

    /**
     * Transition a draft restock order to ordered status.
     */
    public function markOrdered(RestockOrder $restock): RedirectResponse
    {
        if ($restock->status !== 'draft') {
            return redirect()->route('restocks.show', $restock)
                ->with('error', 'Hanya order berstatus Draft yang dapat ditandai sebagai Dipesan.');
        }

        $restock->update([
            'status' => 'ordered',
            'ordered_at' => now(),
        ]);

        return redirect()->route('restocks.show', $restock)
            ->with('success', "Order {$restock->order_number} sekarang berstatus Dipesan dan siap menerima barang masuk.");
    }

    /**
     * Receive stock incrementally (partial or full) and update inventory atomically.
     */
    public function receive(Request $request, RestockOrder $restock): RedirectResponse
    {
        $request->validate([
            'receive_qty' => ['required', 'array'],
            'receive_qty.*' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'receive_qty.required' => 'Data jumlah penerimaan barang wajib diisi.',
            'receive_qty.*.integer' => 'Jumlah penerimaan harus berupa angka bulat.',
            'receive_qty.*.min' => 'Jumlah penerimaan tidak boleh negatif.',
        ]);

        try {
            $result = DB::transaction(function () use ($request, $restock): array {
                $order = RestockOrder::with('items')->lockForUpdate()->findOrFail($restock->id);

                if (! in_array($order->status, ['ordered', 'partial'], true)) {
                    throw new InvalidArgumentException('Penerimaan stok hanya dapat dilakukan pada order berstatus Dipesan atau Diterima Sebagian.');
                }

                $receiveInputs = $request->input('receive_qty', []);
                $totalReceivedNow = 0;

                foreach ($order->items as $orderItem) {
                    $qty = (int) ($receiveInputs[$orderItem->id] ?? 0);
                    if ($qty <= 0) {
                        continue;
                    }

                    $lockedOrderItem = RestockOrderItem::lockForUpdate()->findOrFail($orderItem->id);
                    $remaining = $lockedOrderItem->remainingQty();

                    $item = Item::lockForUpdate()->findOrFail($lockedOrderItem->item_id);

                    if ($qty > $remaining) {
                        throw new InvalidArgumentException("Jumlah diterima untuk {$item->name} ({$qty}) melebihi sisa pesanan ({$remaining} unit).");
                    }

                    $lockedOrderItem->received_qty += $qty;
                    $lockedOrderItem->save();

                    $item->stock += $qty;
                    $item->save();

                    $noteSuffix = $request->filled('notes') ? ": {$request->input('notes')}" : '';
                    StockTransaction::create([
                        'item_id' => $item->id,
                        'user_id' => Auth::id(),
                        'supplier_id' => $order->supplier_id,
                        'type' => 'in',
                        'quantity' => $qty,
                        'reason_code' => 'restock',
                        'notes' => "Penerimaan Pengadaan {$order->order_number}{$noteSuffix}",
                    ]);

                    $totalReceivedNow += $qty;
                }

                if ($totalReceivedNow === 0) {
                    throw new InvalidArgumentException('Masukkan minimal 1 unit barang pada kolom jumlah diterima.');
                }

                $order->load('items');
                $allCompleted = $order->items->every(fn (RestockOrderItem $oi): bool => $oi->received_qty >= $oi->ordered_qty);

                $order->status = $allCompleted ? 'completed' : 'partial';
                if ($allCompleted) {
                    $order->completed_at = now();
                }
                $order->save();

                return [
                    'total_received' => $totalReceivedNow,
                    'status_label' => $order->statusLabel(),
                ];
            });

            return redirect()->route('restocks.show', $restock)
                ->with('success', "Berhasil menerima {$result['total_received']} unit stok masuk! Status order kini: {$result['status_label']}.");
        } catch (InvalidArgumentException $e) {
            return redirect()->route('restocks.show', $restock)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel a draft or ordered (unreceived) restock order (Admin only).
     */
    public function cancel(RestockOrder $restock): RedirectResponse
    {
        if (in_array($restock->status, ['partial', 'completed', 'cancelled'], true)) {
            return redirect()->route('restocks.show', $restock)
                ->with('error', 'Order yang sudah diterima sebagian, selesai, atau dibatalkan tidak dapat dibatalkan lagi.');
        }

        $restock->update([
            'status' => 'cancelled',
        ]);

        return redirect()->route('restocks.show', $restock)
            ->with('success', "Order {$restock->order_number} telah dibatalkan.");
    }
}
