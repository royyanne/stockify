<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

        $query = Item::query()->with('category');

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
     * Show the form for creating a new inventory item.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created inventory item in storage.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $item = Item::create($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', "Barang '{$item->name}' berhasil ditambahkan ke inventaris!");
    }

    /**
     * Display the specified inventory item.
     */
    public function show(Item $item): View
    {
        $item->load('category');

        return view('items.show', [
            'item' => $item,
        ]);
    }

    /**
     * Show the form for editing the specified inventory item.
     */
    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.edit', [
            'item' => $item,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified inventory item in storage.
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', "Data barang '{$item->name}' berhasil diperbarui!");
    }

    /**
     * Remove the specified inventory item from storage.
     */
    public function destroy(Item $item): RedirectResponse
    {
        $itemName = $item->name;
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', "Barang '{$itemName}' berhasil dihapus dari inventaris!");
    }
}
