<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(): View
    {
        $categories = Category::withCount('items')
            ->withSum('items', 'stock')
            ->orderBy('name')
            ->get();

        return view('categories.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['track_expiry'] = $request->boolean('track_expiry');
        $category = Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori '{$category->name}' berhasil ditambahkan!");
    }

    /**
     * Update the specified category in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['track_expiry'] = $request->boolean('track_expiry');
        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori '{$category->name}' berhasil diperbarui!");
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $categoryName = $category->name;
        $itemsCount = $category->items()->count();

        if ($itemsCount > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', "Kategori '{$categoryName}' tidak dapat dihapus karena masih memiliki {$itemsCount} barang terkait!");
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori '{$categoryName}' berhasil dihapus!");
    }
}
