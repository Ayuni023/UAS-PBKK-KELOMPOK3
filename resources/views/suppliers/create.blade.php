@extends('layouts.app')

@section('title', 'Tambah Pemasok')
@section('subtitle', 'Tambahkan agen bahan laundry atau pangkalan gas baru beserta estimasi waktu kirimnya.')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
                    Nama Pemasok <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Agen Deterjen Berkah"
                    class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">
                        Nomor Telepon / WA <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                        placeholder="0812-xxxx-xxxx"
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('phone') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                    >
                    @error('phone')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lead_time_days" class="block text-sm font-medium text-slate-700 mb-1">
                        Lead Time Kirim (Hari) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="lead_time_days"
                        name="lead_time_days"
                        value="{{ old('lead_time_days', 1) }}"
                        min="1"
                        max="60"
                        required
                        class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('lead_time_days') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                    >
                    <p class="mt-1 text-[11px] text-slate-400">Lama pengiriman sejak pesanan dikirim ke agen.</p>
                    @error('lead_time_days')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">
                    Alamat <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="Alamat lengkap agen atau pangkalan..."
                    class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('address') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                >{{ old('address') }}</textarea>
                @error('address')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition cursor-pointer">
                    Simpan Pemasok
                </button>
                <a href="{{ route('suppliers.index') }}"
                   class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection