@extends('layouts.app')

@section('title', 'Dashboard Ringkasan Stok')
@section('subtitle', 'Pantauan kondisi bahan operasional UMKM Andilyat Coin Laundry secara real-time.')

@section('content')
    {{-- 4 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500 uppercase">Total Bahan</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $summary['total'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Item operasional terdaftar</p>
        </div>

        <div class="bg-white rounded-xl border border-rose-200 p-5">
            <p class="text-xs font-medium text-rose-600 uppercase">Stok Kritis</p>
            <p class="text-3xl font-bold text-rose-600 mt-2">{{ $summary['critical'] }}</p>
            <p class="text-xs text-rose-500 mt-1">Stok &le; batas minimum</p>
        </div>

        <div class="bg-white rounded-xl border border-amber-200 p-5">
            <p class="text-xs font-medium text-amber-600 uppercase">Stok Menipis</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $summary['low'] }}</p>
            <p class="text-xs text-amber-500 mt-1">Mendekati batas minimum</p>
        </div>

        <div class="bg-white rounded-xl border border-emerald-200 p-5">
            <p class="text-xs font-medium text-emerald-600 uppercase">Stok Aman</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $summary['safe'] }}</p>
            <p class="text-xs text-emerald-500 mt-1">Cukup untuk operasional</p>
        </div>
    </div>

    {{-- Tabel Pantauan Status Bahan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Pantauan Status Bahan Operasional</h2>
                <p class="text-xs text-slate-500">Diurutkan dari bahan paling kritis agar mudah diprioritaskan.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Nama Bahan</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Pemasok</th>
                        <th class="px-6 py-3 text-right">Stok / Min</th>
                        <th class="px-6 py-3 text-right">Est. Sisa Siklus</th>
                        <th class="px-6 py-3 text-center">Status</th>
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
                                @php
                                    // Batang penuh = stok sudah 2x batas minimum (atau lebih).
                                    $barPct = (float) $supply->min_stock > 0
                                        ? min(100, round(((float) $supply->current_stock / ((float) $supply->min_stock * 2)) * 100))
                                        : 100;
                                    $barColor = match ($supply->stock_status) {
                                        'critical' => 'bg-rose-500',
                                        'low' => 'bg-amber-500',
                                        default => 'bg-emerald-500',
                                    };
                                @endphp
                                <div class="mt-1.5 ml-auto h-1.5 w-28 rounded-full bg-[#EAE1D9] overflow-hidden"
                                     title="Stok {{ $barPct }}% dari target aman (2x batas minimum)">
                                    <div class="stock-bar h-full rounded-full {{ $barColor }}" style="--bar-w: {{ $barPct }}%"></div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-right text-slate-600">
                                @if (! is_null($supply->estimated_cycles))
                                    ~{{ $supply->estimated_cycles }} siklus
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-center">
                                @if ($supply->stock_status === 'critical')
                                    <span class="badge-pulse inline-flex rounded-full bg-rose-100 text-rose-800 px-2.5 py-0.5 text-xs font-semibold">Kritis</span>
                                @elseif ($supply->stock_status === 'low')
                                    <span class="inline-flex rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">Menipis</span>
                                @else
                                    <span class="inline-flex rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-xs font-semibold">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                Belum ada data bahan operasional.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel 5 Transaksi Terbaru --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-800">5 Transaksi Stok Terbaru</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Bahan</th>
                        <th class="px-6 py-3">Tipe</th>
                        <th class="px-6 py-3">Jalur Layanan</th>
                        <th class="px-6 py-3 text-right">Jumlah</th>
                        <th class="px-6 py-3 text-right">Saldo (Sebelum &rarr; Sesudah)</th>
                        <th class="px-6 py-3">Pencatat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentTransactions as $trx)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3 text-xs text-slate-500">{{ $trx->transaction_date->format('d M Y H:i') }}</td>
                            <td class="px-6 py-3 font-medium text-slate-800">{{ $trx->supply->name }}</td>
                            <td class="px-6 py-3">
                                @if ($trx->type === 'in')
                                    <span class="inline-flex rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 text-xs font-medium">Masuk</span>
                                @else
                                    <span class="inline-flex rounded-md bg-rose-50 text-rose-700 border border-rose-200 px-2 py-0.5 text-xs font-medium">Keluar</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-xs text-slate-600">
                                @if ($trx->service_channel === 'self_service')
                                    Self-Service
                                @elseif ($trx->service_channel === 'drop_off')
                                    Drop-Off
                                @elseif ($trx->service_channel === 'general')
                                    Umum
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-right font-medium {{ $trx->type === 'in' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $trx->type === 'in' ? '+' : '-' }}{{ number_format((float) $trx->quantity, 2) }} {{ $trx->supply->unit }}
                            </td>
                            <td class="px-6 py-3 text-right text-xs text-slate-600 font-mono">
                                {{ number_format((float) $trx->stock_before, 2) }} &rarr; {{ number_format((float) $trx->stock_after, 2) }}
                            </td>
                            <td class="px-6 py-3 text-slate-600">{{ $trx->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection