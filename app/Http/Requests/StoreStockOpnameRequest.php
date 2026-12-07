<?php

namespace App\Http\Requests;

use App\Models\StockOpname;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockOpnameRequest extends FormRequest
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
            'physical_stock' => ['required', 'integer', 'min:0'],
            'reason_code' => ['required', 'string', Rule::in(array_keys(StockOpname::REASON_CODES))],
            'notes' => ['required', 'string', 'max:1000'],
            'apply_adjustment' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_id.required' => 'Barang inventaris wajib dipilih.',
            'item_id.exists' => 'Barang yang dipilih tidak valid.',
            'physical_stock.required' => 'Jumlah stok fisik wajib diisi.',
            'physical_stock.integer' => 'Jumlah stok fisik harus berupa angka bulat.',
            'physical_stock.min' => 'Jumlah stok fisik tidak boleh bernilai negatif.',
            'reason_code.required' => 'Kode / jenis alasan wajib dipilih.',
            'reason_code.in' => 'Jenis alasan yang dipilih tidak valid.',
            'notes.required' => 'Catatan / keterangan audit wajib diisi.',
        ];
    }
}
