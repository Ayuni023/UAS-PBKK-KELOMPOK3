@extends('layouts.app')

@section('title', 'Transaksi Stok Harian')
@section('subtitle', 'Catat pemakaian bahan keluar (Self-Service / Drop-Off) maupun barang masuk dari pemasok.')

@section('content')
    {{-- Bagian Atas: Split Layout (Form Cepat di Kiri + Info Stok Real-time di Kanan) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {{-- Form Input Cepat --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-sm font-bold text-slate-800 mb-4">Form Input Cepat Transaksi</h2>

            <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                @csrf

                {{-- Pilihan Tipe Transaksi --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tipe Transaksi <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="out" class="peer sr-only"
                                   @checked(old('type', 'out') === 'out')>
                            <div class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-600 peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 transition">
                                Barang Keluar (Pemakaian)
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="in" class="peer sr-only"
                                   @checked(old('type') === 'in')>
                            <div class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">
                                Barang Masuk (Restock)
                            </div>
                        </label>
                    </div>
                    @error('type')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Bahan & Jumlah --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label for="supply_id" class="block text-sm font-medium text-slate-700 mb-1">
                            Bahan Operasional <span class="text-rose-500">*</span>
                        </label>
                        <select id="supply_id"
                                name="supply_id"
                                required
                                class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('supply_id') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}">
                            <option value="">-- Pilih Bahan --</option>
                            @foreach ($supplies as $supply)
                                <option value="{{ $supply->id }}" @selected((string) old('supply_id') === (string) $supply->id)>
                                    {{ $supply->name }} (Stok: {{ number_format((float) $supply->current_stock, 2) }} {{ $supply->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('supply_id')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">
                            Jumlah <span id="unit-label" class="text-slate-400 font-normal"></span> <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            id="quantity"
                            name="quantity"
                            value="{{ old('quantity') }}"
                            required
                            placeholder="0.00"
                            class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 {{ $errors->has('quantity') ? 'border-rose-400 focus:border-rose-500' : 'border-slate-300 focus:border-blue-500' }}"
                        >
                        @error('quantity')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Jalur Layanan (khusus Barang Keluar) --}}
                <div id="channel-wrapper">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Jalur Layanan <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="service_channel" value="self_service" class="peer sr-only"
                                   @checked(old('service_channel', 'self_service') === 'self_service')>
                            <div class="rounded-lg border border-slate-300 px-3 py-2 text-center text-xs sm:text-sm font-medium text-slate-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition">
                                Self-Service
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="service_channel" value="drop_off" class="peer sr-only"
                                   @checked(old('service_channel') === 'drop_off')>
                            <div class="rounded-lg border border-slate-300 px-3 py-2 text-center text-xs sm:text-sm font-medium text-slate-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition">
                                Drop-Off
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="service_channel" value="general" class="peer sr-only"
                                   @checked(old('service_channel') === 'general')>
                            <div class="rounded-lg border border-slate-300 px-3 py-2 text-center text-xs sm:text-sm font-medium text-slate-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition">
                                Umum
                            </div>
                        </label>
                    </div>
                    @error('service_channel')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catatan --}}
                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">
                        Catatan <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input
                        type="text"
                        id="notes"
                        name="notes"
                        value="{{ old('notes') }}"
                        placeholder="Misal: Shift pagi / pengisian mesin dryer / pengiriman agen"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    >
                    @error('notes')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="w-full sm:w-auto rounded-lg bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition cursor-pointer">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>

        {{-- Kartu Status Bahan Dipilih (Real-time Preview) --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-sm font-bold text-slate-800 mb-4">Status Bahan Dipilih</h2>

            <div id="info-empty" class="rounded-lg bg-slate-50 border border-dashed border-slate-200 p-6 text-center text-xs text-slate-500">
                Pilih bahan operasional di sebelah kiri untuk melihat stok saat ini, batas minimum, dan estimasi sisa siklus.
            </div>

            <div id="info-card" class="hidden space-y-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p id="info-code" class="font-mono text-xs text-slate-400"></p>
                        <p id="info-name" class="text-base font-bold text-slate-800"></p>
                    </div>
                    <span id="info-badge" class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"></span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                        <p class="text-[11px] text-slate-500 uppercase">Stok Saat Ini</p>
                        <p id="info-stock" class="text-lg font-bold text-slate-800 mt-1"></p>
                    </div>
                    <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                        <p class="text-[11px] text-slate-500 uppercase">Batas Minimum</p>
                        <p id="info-min" class="text-lg font-bold text-slate-800 mt-1"></p>
                    </div>
                </div>

                <div class="rounded-lg bg-blue-50/70 border border-blue-100 p-3 flex items-center justify-between">
                    <span class="text-xs text-blue-700">Estimasi Sisa Siklus</span>
                    <span id="info-cycles" class="text-sm font-bold text-blue-800"></span>
                </div>

                <div id="info-overstock-warning" class="hidden rounded-lg bg-rose-50 border border-rose-200 p-3 text-xs text-rose-700 font-medium">
                    Peringatan: Jumlah barang keluar melebihi stok tersedia. Transaksi akan ditolak sistem.
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Bawah: Tabel Riwayat Transaksi --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Riwayat Transaksi Stok</h2>
                <p class="text-xs text-slate-500">Jejak pencatatan keluar-masuk permanen beserta perubahan saldo.</p>
            </div>

            <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="type"
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                    <option value="">Semua Tipe</option>
                    <option value="out" @selected($typeFilter === 'out')>Barang Keluar</option>
                    <option value="in" @selected($typeFilter === 'in')>Barang Masuk</option>
                </select>

                <select name="supply_id"
                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-700 focus:border-blue-500 focus:outline-none">
                    <option value="">Semua Bahan</option>
                    @foreach ($supplies as $supply)
                        <option value="{{ $supply->id }}" @selected((string) $supplyFilter === (string) $supply->id)>
                            {{ $supply->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-medium text-white hover:bg-slate-900 transition cursor-pointer">
                    Filter
                </button>

                @if (! empty($typeFilter) || ! empty($supplyFilter))
                    <a href="{{ route('transactions.index') }}"
                       class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-200 transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Waktu</th>
                        <th class="px-6 py-3">Bahan</th>
                        <th class="px-6 py-3">Tipe</th>
                        <th class="px-6 py-3">Jalur</th>
                        <th class="px-6 py-3 text-right">Jumlah</th>
                        <th class="px-6 py-3 text-right">Saldo (Sebelum &rarr; Sesudah)</th>
                        <th class="px-6 py-3">Pencatat</th>
                        <th class="px-6 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $trx)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3 text-xs text-slate-500 whitespace-nowrap">
                                {{ $trx->transaction_date->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-3 font-medium text-slate-800 whitespace-nowrap">
                                {{ $trx->supply->name }}
                            </td>
                            <td class="px-6 py-3">
                                @if ($trx->type === 'in')
                                    <span class="inline-flex rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 text-xs font-medium">Masuk</span>
                                @else
                                    <span class="inline-flex rounded-md bg-rose-50 text-rose-700 border border-rose-200 px-2 py-0.5 text-xs font-medium">Keluar</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-xs text-slate-600 whitespace-nowrap">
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
                            <td class="px-6 py-3 text-right font-medium whitespace-nowrap {{ $trx->type === 'in' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $trx->type === 'in' ? '+' : '-' }}{{ number_format((float) $trx->quantity, 2) }} {{ $trx->supply->unit }}
                            </td>
                            <td class="px-6 py-3 text-right text-xs text-slate-600 font-mono whitespace-nowrap">
                                {{ number_format((float) $trx->stock_before, 2) }} &rarr; {{ number_format((float) $trx->stock_after, 2) }}
                            </td>
                            <td class="px-6 py-3 text-xs text-slate-700 whitespace-nowrap">{{ $trx->user->name }}</td>
                            <td class="px-6 py-3 text-xs text-slate-500">{{ $trx->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">
                                Belum ada riwayat transaksi yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    {{-- Script Ringan untuk Kartu Preview Stok Real-Time & Toggle Jalur Layanan --}}
    <script>
        const suppliesData = @json($suppliesPayload);
        const supplySelect = document.getElementById('supply_id');
        const quantityInput = document.getElementById('quantity');
        const unitLabel = document.getElementById('unit-label');
        const typeRadios = document.querySelectorAll('input[name="type"]');
        const channelWrapper = document.getElementById('channel-wrapper');

        const infoEmpty = document.getElementById('info-empty');
        const infoCard = document.getElementById('info-card');
        const infoCode = document.getElementById('info-code');
        const infoName = document.getElementById('info-name');
        const infoBadge = document.getElementById('info-badge');
        const infoStock = document.getElementById('info-stock');
        const infoMin = document.getElementById('info-min');
        const infoCycles = document.getElementById('info-cycles');
        const infoWarning = document.getElementById('info-overstock-warning');

        function getSelectedType() {
            const checked = document.querySelector('input[name="type"]:checked');
            return checked ? checked.value : 'out';
        }

        function updateUI() {
            const type = getSelectedType();
            channelWrapper.classList.toggle('hidden', type === 'in');

            const item = suppliesData[supplySelect.value];
            if (!item) {
                unitLabel.textContent = '';
                infoEmpty.classList.remove('hidden');
                infoCard.classList.add('hidden');
                return;
            }

            unitLabel.textContent = `(${item.unit})`;
            infoEmpty.classList.add('hidden');
            infoCard.classList.remove('hidden');

            infoCode.textContent = item.code;
            infoName.textContent = item.name;
            infoStock.textContent = `${item.current_stock.toFixed(2)} ${item.unit}`;
            infoMin.textContent = `${item.min_stock.toFixed(2)} ${item.unit}`;
            infoCycles.textContent = item.estimated_cycles !== null ? `~${item.estimated_cycles} siklus` : 'Tidak diatur';

            infoBadge.className = 'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ';
            if (item.status === 'critical') {
                infoBadge.textContent = 'Kritis';
                infoBadge.className += 'bg-rose-100 text-rose-800';
            } else if (item.status === 'low') {
                infoBadge.textContent = 'Menipis';
                infoBadge.className += 'bg-amber-100 text-amber-800';
            } else {
                infoBadge.textContent = 'Aman';
                infoBadge.className += 'bg-emerald-100 text-emerald-800';
            }

            const qty = parseFloat(quantityInput.value);
            const isOver = type === 'out' && !isNaN(qty) && qty > item.current_stock;
            infoWarning.classList.toggle('hidden', !isOver);
        }

        supplySelect.addEventListener('change', updateUI);
        quantityInput.addEventListener('input', updateUI);
        typeRadios.forEach((radio) => radio.addEventListener('change', updateUI));
        updateUI();
    </script>
@endsection