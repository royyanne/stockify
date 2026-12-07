<?php

namespace App\Http\Requests;

use App\Models\StockOpname;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'type' => ['required', 'string', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'batch_number' => ['nullable', 'string', 'max:80'],
            'expired_at' => ['nullable', 'date'],
            'reason_code' => ['nullable', 'string', Rule::in(array_keys(StockOpname::REASON_CODES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_id.required' => 'Barang inventaris wajib dipilih.',
            'item_id.exists' => 'Barang yang dipilih tidak ditemukan dalam sistem.',
            'type.required' => 'Jenis transaksi (Masuk / Keluar) wajib dipilih.',
            'type.in' => 'Jenis transaksi harus berupa Stok Masuk (in) atau Stok Keluar (out).',
            'quantity.required' => 'Jumlah kuantitas barang wajib diisi.',
            'quantity.integer' => 'Jumlah kuantitas harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah kuantitas minimal 1 unit.',
        ];
    }
}
