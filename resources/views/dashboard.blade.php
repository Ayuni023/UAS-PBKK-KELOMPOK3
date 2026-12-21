@extends('layouts.app')

@section('title', 'Dashboard Ringkasan Stok')

@section('content')
    {{-- Banner Insight: satu baris, hanya muncul bila ada bahan kritis --}}
    @php
        $urgent = $supplies->firstWhere('stock_status', 'critical');
        $isOwner = auth()->user()->isOwner();
    @endphp
    @if ($urgent)
        <div class="insight-banner" role="status">
            <span class="insight-dot" aria-hidden="true"></span>
            <p class="text-sm text-[#4A2F1C]">
                <strong>{{ $summary['critical'] }} bahan kritis.</strong>
                <span class="text-[#84634D]">
                    {{ $urgent->name }} paling mendesak
                    @if (! is_null($urgent->estimated_cycles))
                        &mdash; sisa &plusmn;{{ $urgent->estimated_cycles }} siklus.
                    @else
                        &mdash; stok di bawah batas minimum.
                    @endif
                </span>
            </p>
            @if ($isOwner)
                <a href="{{ route('restock.index') }}" class="insight-link">
                    Lihat Draf Pesanan <i class="ri-arrow-right-line"></i>
                </a>
            @endif
        </div>
    @endif

    {{-- 4 Kartu Ringkasan (klik untuk menyaring tabel) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <button type="button" data-filter="all" aria-pressed="true" style="--kpi-ring:#9D6E48"
                class="kpi-card bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500 uppercase">Total Bahan</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $summary['total'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Item operasional terdaftar</p>
        </button>

        <button type="button" data-filter="critical" aria-pressed="false" style="--kpi-ring:#e11d48"
                class="kpi-card bg-white rounded-xl border border-rose-200 p-5">
            <p class="text-xs font-medium text-rose-600 uppercase">Stok Kritis</p>
            <p class="text-3xl font-bold text-rose-600 mt-2">{{ $summary['critical'] }}</p>
            <p class="text-xs text-rose-500 mt-1">Stok &le; batas minimum</p>
        </button>

        <button type="button" data-filter="low" aria-pressed="false" style="--kpi-ring:#d97706"
                class="kpi-card bg-white rounded-xl border border-amber-200 p-5">
            <p class="text-xs font-medium text-amber-600 uppercase">Stok Menipis</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $summary['low'] }}</p>
            <p class="text-xs text-amber-500 mt-1">Mendekati batas minimum</p>
        </button>

        <button type="button" data-filter="safe" aria-pressed="false" style="--kpi-ring:#059669"
                class="kpi-card bg-white rounded-xl border border-emerald-200 p-5">
            <p class="text-xs font-medium text-emerald-600 uppercase">Stok Aman</p>
            <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $summary['safe'] }}</p>
            <p class="text-xs text-emerald-500 mt-1">Cukup untuk operasional</p>
        </button>
    </div>

    {{-- Tabel Pantauan Status Bahan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Pantauan Status Bahan Operasional</h2>
                    <p class="text-xs text-slate-500">Diurutkan dari bahan paling kritis agar mudah diprioritaskan.</p>
                </div>
                <label class="table-search">
                    <i class="ri-search-line" aria-hidden="true"></i>
                    <input id="supply-search" type="search" placeholder="Cari bahan, kategori, pemasok" autocomplete="off"
                           aria-label="Cari bahan">
                    <kbd class="search-kbd" aria-hidden="true">/</kbd>
                </label>
            </div>

            @php $tot = max(1, $summary['total']); @endphp
            <div class="mt-3 flex h-1.5 w-full overflow-hidden rounded-full bg-[#EAE1D9]" aria-hidden="true"
                 title="Komposisi: {{ $summary['critical'] }} kritis, {{ $summary['low'] }} menipis, {{ $summary['safe'] }} aman">
                <span class="bg-rose-500" style="width: {{ round($summary['critical'] / $tot * 100, 1) }}%"></span>
                <span class="bg-amber-500" style="width: {{ round($summary['low'] / $tot * 100, 1) }}%"></span>
                <span class="bg-emerald-500" style="width: {{ round($summary['safe'] / $tot * 100, 1) }}%"></span>
            </div>

            <div class="mt-3 flex flex-wrap items-center gap-2">
                <button type="button" class="filter-chip" data-filter="all" aria-pressed="true">Semua <b>{{ $summary['total'] }}</b></button>
                <button type="button" class="filter-chip" data-filter="critical" aria-pressed="false">Kritis <b>{{ $summary['critical'] }}</b></button>
                <button type="button" class="filter-chip" data-filter="low" aria-pressed="false">Menipis <b>{{ $summary['low'] }}</b></button>
                <button type="button" class="filter-chip" data-filter="safe" aria-pressed="false">Aman <b>{{ $summary['safe'] }}</b></button>
                <span id="filter-count" class="ml-auto text-xs text-slate-500" aria-live="polite"></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="supply-table" class="zebra-js w-full text-sm text-left">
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
                        <tr class="supply-row group" data-id="{{ $supply->id }}" data-zebra="{{ $loop->index % 2 }}" data-status="{{ $supply->stock_status }}"
                            data-search="{{ \Illuminate\Support\Str::lower($supply->code.' '.$supply->name.' '.$supply->category->name.' '.$supply->supplier->name) }}">
                            <td class="px-6 py-3.5 font-mono text-xs text-slate-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <button type="button" class="row-toggle" aria-expanded="false" aria-controls="detail-{{ $supply->id }}"
                                            aria-label="Lihat detail {{ $supply->name }}"><i class="ri-arrow-right-s-line"></i></button>
                                    {{ $supply->code }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 font-medium text-slate-800">
                                <span class="inline-flex items-center gap-2">
                                    {{ $supply->name }}
                                    @if ($isOwner && $supply->stock_status === 'critical')
                                        <a href="{{ route('restock.index') }}" class="row-action">Buat Pesanan</a>
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $supply->category->name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">
                                {{ $supply->supplier->name }}
                                <span class="text-xs text-slate-500">({{ $supply->supplier->lead_time_days }}h)</span>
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
                                <div class="tip mt-1.5 ml-auto w-28" data-tip="Stok {{ number_format((float) $supply->current_stock, 2) }} dari min {{ number_format((float) $supply->min_stock, 2) }} &middot; {{ $barPct }}% dari target aman (2x minimum)">
                                    <div class="h-1.5 w-full rounded-full bg-[#EAE1D9] overflow-hidden">
                                        <div class="stock-bar h-full rounded-full {{ $barColor }}" style="--bar-w: {{ $barPct }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-right text-slate-600">
                                @if (! is_null($supply->estimated_cycles))
                                    <span class="tip" data-tip="Dihitung dari rata-rata pemakaian per siklus">~{{ $supply->estimated_cycles }} siklus</span>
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
                        <tr class="detail-row" id="detail-{{ $supply->id }}" data-detail-for="{{ $supply->id }}" hidden>
                            <td colspan="7" class="px-6 py-4">
                                @php
                                    $dos = $supply->days_of_supply;
                                    $gap = (float) $supply->current_stock - (float) $supply->min_stock;
                                    $dom = $supply->dominant_channel;
                                @endphp
                                <p class="detail-reason detail-{{ $supply->stock_status }}">{{ $supply->status_reason }}</p>
                                <div class="detail-grid">
                                    <div>
                                        <span class="detail-label">Sisa hari pemakaian</span>
                                        <span class="detail-value">{{ is_null($dos) ? '-' : number_format((float) $dos, 1).' hari' }}</span>
                                    </div>
                                    <div>
                                        <span class="detail-label">Rata-rata pakai / hari</span>
                                        <span class="detail-value">{{ number_format((float) $supply->avg_daily_usage, 2) }} {{ $supply->unit }}</span>
                                    </div>
                                    <div>
                                        <span class="detail-label">Selisih ke batas min</span>
                                        <span class="detail-value {{ $gap < 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ $gap >= 0 ? '+' : '' }}{{ number_format($gap, 2) }} {{ $supply->unit }}</span>
                                    </div>
                                    <div>
                                        <span class="detail-label">Jalur dominan</span>
                                        <span class="detail-value">{{ $dom ? $dom['label'].' ('.$dom['percent'].'%)' : '-' }}</span>
                                    </div>
                                    <div>
                                        <span class="detail-label">Pemasok</span>
                                        <span class="detail-value">{{ $supply->supplier->name }}</span>
                                        <span class="text-xs text-slate-600">{{ $supply->supplier->phone }} &middot; {{ $supply->supplier->lead_time_days }} hari kirim</span>
                                    </div>
                                    <div>
                                        <span class="detail-label">Saran beli</span>
                                        @if ($supply->recommended_qty > 0)
                                            <span class="detail-value">{{ $supply->recommended_qty }} {{ $supply->unit }}</span>
                                            @if ($isOwner)
                                                <a href="{{ route('restock.index') }}" class="detail-link">Buat pesanan <i class="ri-arrow-right-line"></i></a>
                                            @endif
                                        @else
                                            <span class="detail-value text-emerald-700">Belum perlu</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data bahan operasional.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="filter-empty" hidden>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                            Tidak ada bahan yang cocok dengan filter ini.
                            <button type="button" id="filter-reset" class="underline text-[#613F27] font-medium">Tampilkan semua</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel 5 Transaksi Terbaru --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-bold text-slate-800">5 Transaksi Stok Terbaru</h2>
            <div class="flex items-center gap-2" role="group" aria-label="Saring transaksi">
                <button type="button" class="filter-chip" data-trx="all" aria-pressed="true">Semua</button>
                <button type="button" class="filter-chip" data-trx="in" aria-pressed="false"><i class="ri-arrow-down-line"></i> Masuk</button>
                <button type="button" class="filter-chip" data-trx="out" aria-pressed="false"><i class="ri-arrow-up-line"></i> Keluar</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="trx-table" class="zebra-js w-full text-sm text-left">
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
                        <tr data-type="{{ $trx->type }}" data-zebra="{{ $loop->index % 2 }}">
                            <td class="px-6 py-3 text-xs text-slate-600">
                                <time datetime="{{ $trx->transaction_date->toIso8601String() }}"
                                      title="{{ $trx->transaction_date->format('d M Y H:i') }}">{{ $trx->transaction_date->locale('id')->diffForHumans() }}</time>
                            </td>
                            <td class="px-6 py-3 font-medium text-slate-800">{{ $trx->supply->name }}</td>
                            <td class="px-6 py-3">
                                @if ($trx->type === 'in')
                                    <span class="inline-flex rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 text-xs font-medium gap-1 items-center"><i class="ri-arrow-down-line"></i>Masuk</span>
                                @else
                                    <span class="inline-flex rounded-md bg-rose-50 text-rose-700 border border-rose-200 px-2 py-0.5 text-xs font-medium gap-1 items-center"><i class="ri-arrow-up-line"></i>Keluar</span>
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
                                {{ number_format((float) $trx->stock_before, 2) }} &rarr; <span class="font-semibold {{ $trx->type === 'in' ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format((float) $trx->stock_after, 2) }}</span>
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

@push('scripts')
<script>
    (function () {
        // ---------- Zebra: selang-seling hanya untuk baris yang tampil ----------
        function zebra(selector) {
            let n = 0;
            document.querySelectorAll(selector).forEach((tr) => {
                if (tr.hidden) return;
                tr.dataset.zebra = String(n++ % 2);
            });
        }

        // ---------- Tabel bahan: filter + pencarian + detail baris ----------
        const rows = Array.from(document.querySelectorAll('.supply-row'));
        const triggers = document.querySelectorAll('[data-filter]');
        const search = document.getElementById('supply-search');
        const empty = document.getElementById('filter-empty');
        const counter = document.getElementById('filter-count');
        let status = 'all';

        const detailOf = (tr) => document.getElementById('detail-' + tr.dataset.id);

        function syncDetail(tr) {
            const open = tr.dataset.open === '1';
            const det = detailOf(tr);
            if (det) det.hidden = tr.hidden || !open;
            const btn = tr.querySelector('.row-toggle');
            if (btn) btn.setAttribute('aria-expanded', String(open));
        }

        function apply() {
            const q = (search.value || '').trim().toLowerCase();
            let shown = 0;
            rows.forEach((tr) => {
                const ok = (status === 'all' || tr.dataset.status === status)
                    && (q === '' || tr.dataset.search.includes(q));
                tr.hidden = !ok;
                if (ok) shown++;
                syncDetail(tr);
            });
            if (empty) empty.hidden = rows.length === 0 || shown > 0;
            if (counter) counter.textContent = (status === 'all' && !q) ? '' : 'Menampilkan ' + shown + ' dari ' + rows.length + ' bahan';
            triggers.forEach((el) => el.setAttribute('aria-pressed', String(el.dataset.filter === status)));
            zebra('.supply-row');
        }

        triggers.forEach((el) => el.addEventListener('click', () => {
            // Klik kartu/chip yang sedang aktif = kembali ke semua.
            status = (status === el.dataset.filter) ? 'all' : el.dataset.filter;
            apply();
        }));
        search.addEventListener('input', apply);
        const reset = document.getElementById('filter-reset');
        if (reset) reset.addEventListener('click', () => { status = 'all'; search.value = ''; apply(); });

        // Klik baris (atau panah) membuka detail; tautan & tombol lain tidak ikut memicu.
        rows.forEach((tr) => tr.addEventListener('click', (e) => {
            if (e.target.closest('a')) return;
            tr.dataset.open = tr.dataset.open === '1' ? '0' : '1';
            syncDetail(tr);
        }));

        // Pintasan: tekan "/" untuk langsung mencari, Esc untuk menghapus pencarian.
        document.addEventListener('keydown', (e) => {
            const tag = (e.target.tagName || '').toLowerCase();
            if (e.key === '/' && !['input', 'textarea', 'select'].includes(tag)) {
                e.preventDefault();
                search.focus();
            } else if (e.key === 'Escape' && e.target === search) {
                search.value = '';
                apply();
                search.blur();
            }
        });

        // ---------- Tabel transaksi: saring Masuk / Keluar ----------
        const trxRows = Array.from(document.querySelectorAll('#trx-table tbody tr[data-type]'));
        const trxChips = document.querySelectorAll('[data-trx]');
        trxChips.forEach((chip) => chip.addEventListener('click', () => {
            const t = chip.dataset.trx;
            trxRows.forEach((tr) => { tr.hidden = !(t === 'all' || tr.dataset.type === t); });
            trxChips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
            zebra('#trx-table tbody tr[data-type]');
        }));

        apply();
    })();
</script>
@endpush
