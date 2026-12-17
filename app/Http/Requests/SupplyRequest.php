<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isOwner() ?? false;
    }

    public function rules(): array
    {
        $rules = [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('supplies', 'code')->ignore($this->route('supply')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'unit' => ['required', 'string', 'max:30'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'usage_per_cycle' => ['nullable', 'numeric', 'gt:0'],
        ];

        // Stok awal hanya diisi saat tambah bahan baru (POST).
        // Saat edit (PUT), stok berubah lewat menu Transaksi Stok agar riwayat tercatat.
        if ($this->isMethod('post')) {
            $rules['current_stock'] = ['required', 'numeric', 'min:0'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode bahan wajib diisi.',
            'code.unique' => 'Kode bahan ini sudah digunakan.',
            'name.required' => 'Nama bahan wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'supplier_id.required' => 'Pemasok wajib dipilih.',
            'supplier_id.exists' => 'Pemasok yang dipilih tidak valid.',
            'unit.required' => 'Satuan wajib diisi (misal: liter, tabung, pack).',
            'current_stock.required' => 'Stok awal wajib diisi.',
            'current_stock.numeric' => 'Stok awal harus berupa angka.',
            'current_stock.min' => 'Stok awal tidak boleh kurang dari 0.',
            'min_stock.required' => 'Batas stok minimum wajib diisi.',
            'min_stock.numeric' => 'Batas stok minimum harus berupa angka.',
            'min_stock.min' => 'Batas stok minimum tidak boleh kurang dari 0.',
            'usage_per_cycle.numeric' => 'Takaran per siklus harus berupa angka.',
            'usage_per_cycle.gt' => 'Takaran per siklus harus lebih besar dari 0 (atau kosongkan jika tidak berlaku).',
        ];
    }
}