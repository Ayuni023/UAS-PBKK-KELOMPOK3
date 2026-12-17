<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('type') === 'in') {
            $this->merge(['service_channel' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'supply_id' => ['required', 'exists:supplies,id'],
            'type' => ['required', 'in:in,out'],
            'service_channel' => ['nullable', 'required_if:type,out', 'in:self_service,drop_off,general'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'supply_id.required' => 'Bahan operasional wajib dipilih.',
            'supply_id.exists' => 'Bahan yang dipilih tidak ditemukan.',
            'type.required' => 'Tipe transaksi wajib dipilih.',
            'type.in' => 'Tipe transaksi tidak valid.',
            'service_channel.required_if' => 'Jalur layanan wajib dipilih untuk transaksi barang keluar.',
            'service_channel.in' => 'Jalur layanan tidak valid.',
            'quantity.required' => 'Jumlah transaksi wajib diisi.',
            'quantity.numeric' => 'Jumlah transaksi harus berupa angka.',
            'quantity.gt' => 'Jumlah transaksi harus lebih besar dari 0.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}