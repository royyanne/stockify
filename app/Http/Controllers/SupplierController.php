<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    /**
     * Display a listing of suppliers and creation form (Admin only).
     */
    public function index(): View
    {
        $suppliers = Supplier::withCount('items')
            ->orderBy('name')
            ->get();

        return view('suppliers.index', [
            'suppliers' => $suppliers,
        ]);
    }

    /**
     * Store a newly created supplier (Admin only).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:365'],
        ], [
            'name.required' => 'Nama supplier wajib diisi.',
            'lead_time_days.required' => 'Estimasi lead time pengiriman wajib diisi.',
            'lead_time_days.min' => 'Lead time minimal 1 hari.',
        ]);

        $supplier = Supplier::create($validated);

        AuditLog::record(
            $supplier,
            'created',
            null,
            $supplier->only(['name', 'contact_person', 'phone', 'email', 'lead_time_days'])
        );

        return redirect()->route('suppliers.index')
            ->with('success', "Supplier \"{$validated['name']}\" berhasil ditambahkan.");
    }

    /**
     * Update an existing supplier (Admin only).
     */
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $trackedKeys = ['name', 'contact_person', 'phone', 'email', 'address', 'lead_time_days'];
        $before = $supplier->only($trackedKeys);

        $supplier->update($validated);
        $after = $supplier->fresh()->only($trackedKeys);

        $oldChanged = [];
        $newChanged = [];
        foreach ($trackedKeys as $key) {
            if ((string) ($before[$key] ?? '') !== (string) ($after[$key] ?? '')) {
                $oldChanged[$key] = $before[$key];
                $newChanged[$key] = $after[$key];
            }
        }

        if ($newChanged !== []) {
            AuditLog::record($supplier, 'updated', $oldChanged, $newChanged);
        }

        return redirect()->route('suppliers.index')
            ->with('success', "Data supplier \"{$supplier->name}\" berhasil diperbarui.");
    }

    /**
     * Remove a supplier (Admin only).
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $name = $supplier->name;

        AuditLog::record(
            $supplier,
            'deleted',
            $supplier->only(['name', 'contact_person', 'phone', 'email', 'lead_time_days']),
            null
        );

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', "Supplier \"{$name}\" telah dihapus.");
    }
}
