@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('subtitle', 'Tambahkan kategori baru untuk mengelompokkan bahan operasional laundry.')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
                    Nama Kategori <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Pembersih Noda"
                    class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
                    Deskripsi <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Penjelasan singkat kategori bahan ini..."
                    class="w-full rounded-lg border px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('description') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition cursor-pointer">
                    Simpan Kategori
                </button>
                <a href="{{ route('categories.index') }}"
                   class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection