@extends('layouts.app')

@section('title', 'Master Bahan Operasional')
@section('subtitle', 'Kelola daftar bahan laundry, batas stok minimum, pemasok, dan takaran per siklus mesin.')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-slate-600">
            Menampilkan <strong class="text-slate-800">{{ $supplies->count() }}</strong> bahan operasional
        </p>
        <a href="{{ route('supplies.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
            + Tambah Bahan
        </a>
    </div>

    {{-- Bar Pencarian & Filter (sesuai Wireframe Layar C) --}}
    <form method="GET" action="{{ route('supplies.index') }}"
          class="bg-white rounded-xl border border-slate-200 p-4 grid grid-cols-1 md:grid-cols-4 gap-3">
        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama atau kode bahan..."
            class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        >

        <select name="category_id"
                class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="status"
                class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <option value="">Semua Status</option>
            <option value="critical" @selected($statusFilter === 'critical')>Kritis</option>
            <option value="low" @selected($statusFilter === 'low')>Menipis</option>
            <option value="safe" @selected($statusFilter === 'safe')>Aman</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="flex-1 rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900 transition cursor-pointer">
                Terapkan
            </button>
            @if ($search !== '' || ! empty($categoryId) || ! empty($statusFilter))
                <a href="{{ route('supplies.index') }}"
                   class="rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-200 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Tabel Master Bahan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Nama Bahan</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Pemasok</th>
                        <th class="px-6 py-3 text-right">Stok / Min</th>
                        <th class="px-6 py-3 text-right">Takaran / Siklus</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($supplies as $supply)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3.5 font-mono text-xs text-slate-500">{{ $supply->code }}</td>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $supply->name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $supply->category->name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">
                                {{ $supply->supplier->name }}
                                <span class="text-xs text-slate-400">({{ $supply->supplier->lead_time_days }}h)</span>
                            </td>
                            <td class="px-6 py-3.5 text-right font-medium">
                                {{ number_format((float) $supply->current_stock, 2) }} / {{ number_format((float) $supply->min_stock, 2) }}
                                <span class="text-xs font-normal text-slate-500">{{ $supply->unit }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right text-slate-600">
                                @if ($supply->usage_per_cycle)
                                    {{ number_format((float) $supply->usage_per_cycle, 2) }} {{ $supply->unit }}
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-center">
                                @if ($supply->stock_status === 'critical')
                                    <span class="inline-flex rounded-full bg-rose-100 text-rose-800 px-2.5 py-0.5 text-xs font-semibold">Kritis</span>
                                @elseif ($supply->stock_status === 'low')
                                    <span class="inline-flex rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">Menipis</span>
                                @else
                                    <span class="inline-flex rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-xs font-semibold">Aman</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('supplies.edit', $supply) }}"
                                       class="rounded-md bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-medium text-amber-700 hover:bg-amber-100 transition">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('supplies.destroy', $supply) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus bahan {{ $supply->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-md bg-rose-50 border border-rose-200 px-3 py-1 text-xs font-medium text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">
                                Tidak ada bahan yang cocok dengan pencarian atau filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection