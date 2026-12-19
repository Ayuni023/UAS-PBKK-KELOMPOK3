@extends('layouts.app')

@section('title', 'Tambah Bahan Operasional')
@section('subtitle', 'Daftarkan bahan operasional baru lengkap dengan batas stok minimum dan takaran per siklus.')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('supplies.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="code" class="block text-sm font-medium text-slate-700 mb-1">
                        Kode Bahan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        required
                        placeholder="INV-007"
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('code') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                    >
                    @error('code')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
                        Nama Bahan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Contoh: Pemutih Pakaian Oxi"
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1">
                        Kategori <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id"
                            name="category_id"
                            required
                            class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('category_id') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-slate-700 mb-1">
                        Pemasok <span class="text-rose-500">*</span>
                    </label>
                    <select id="supplier_id"
                            name="supplier_id"
                            required
                            class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('supplier_id') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}">
                        <option value="">-- Pilih Pemasok --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected((string) old('supplier_id') === (string) $supplier->id)>
                                {{ $supplier->name }} (Lead time {{ $supplier->lead_time_days }} hari)
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="unit" class="block text-sm font-medium text-slate-700 mb-1">
                        Satuan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="unit"
                        name="unit"
                        value="{{ old('unit') }}"
                        required
                        placeholder="liter / tabung / pack"
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('unit') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                    >
                    @error('unit')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="current_stock" class="block text-sm font-medium text-slate-700 mb-1">
                        Stok Awal <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="current_stock"
                        name="current_stock"
                        value="{{ old('current_stock', '0') }}"
                        required
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('current_stock') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                    >
                    @error('current_stock')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_stock" class="block text-sm font-medium text-slate-700 mb-1">
                        Batas Stok Minimum <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        id="min_stock"
                        name="min_stock"
                        value="{{ old('min_stock', '1') }}"
                        required
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('min_stock') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                    >
                    @error('min_stock')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="usage_per_cycle" class="block text-sm font-medium text-slate-700 mb-1">
                    Takaran per Siklus Mesin <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <input
                    type="number"
                    step="0.01"
                    min="0.01"
                    id="usage_per_cycle"
                    name="usage_per_cycle"
                    value="{{ old('usage_per_cycle') }}"
                    placeholder="Contoh: 0.10 (artinya 0.10 liter per 1 siklus cuci)"
                    class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('usage_per_cycle') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                >
                <p class="mt-1 text-[11px] text-slate-400">Dipakai sistem untuk memperkirakan berapa siklus mesin lagi sebelum bahan habis.</p>
                @error('usage_per_cycle')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition cursor-pointer">
                    Simpan Bahan
                </button>
                <a href="{{ route('supplies.index') }}"
                   class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection