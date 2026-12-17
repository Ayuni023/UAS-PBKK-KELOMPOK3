@extends('layouts.app')

@section('title', 'Asisten Prioritas Restock Dinamis')
@section('subtitle', 'Analisis Days-of-Supply, kapasitas siklus mesin, proporsi jalur layanan, dan draf pesanan otomatis per pemasok.')

@section('content')
    {{-- Filter Periode Analisis --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-sm text-slate-600">
            Basis perhitungan rata-rata pemakaian: <strong class="text-slate-800">{{ $windowDays }} hari terakhir</strong> (target stok aman: lead time + 7 hari).
        </p>
        <form method="GET" action="{{ route('restock.index') }}" class="flex items-center gap-2">
            <label for="days" class="text-xs font-medium text-slate-500">Periode Analisis:</label>
            <select id="days"
                    name="days"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 focus:border-blue-500 focus:outline-none">
                <option value="7" @selected($windowDays === 7)>7 Hari Terakhir</option>
                <option value="14" @selected($windowDays === 14)>14 Hari Terakhir</option>
                <option value="30" @selected($windowDays === 30)>30 Hari Terakhir</option>
            </select>
        </form>
    </div>

    {{-- Kartu KPI & Proporsi Jalur Layanan (Wireframe Layar B) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-rose-200 p-5">
            <p class="text-xs font-medium text-rose-600 uppercase">Perlu Pesan Segera (Kritis)</p>
            <p class="text-3xl font-bold text-rose-600 mt-2">{{ $summary['critical'] }}</p>
            <p class="text-xs text-rose-500 mt-1">Stok &le; min atau DoS &le; lead time</p>
        </div>

        <div class="bg-white rounded-xl border border-amber-200 p-5">
            <p class="text-xs font-medium text-amber-600 uppercase">Perlu Dipantau (Menipis)</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ $summary['low'] }}</p>
            <p class="text-xs text-amber-500 mt-1">Mendekati batas / waktu kirim</p>
        </div>

        <div class="bg-white rounded-xl border border-blue-200 p-5">
            <p class="text-xs font-medium text-blue-600 uppercase">Pemasok Perlu Dihubungi</p>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $summary['suppliers_to_order'] }}</p>
            <p class="text-xs text-blue-500 mt-1">Dikelompokkan siap kirim WA</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-slate-600 uppercase">Proporsi Jalur ({{ $windowDays }}h)</p>
                <span class="text-[11px] text-slate-400">{{ $channelBreakdown['total_transactions'] }} trx</span>
            </div>

            <div class="mt-3 h-2.5 w-full rounded-full bg-slate-100 overflow-hidden flex">
                <div class="bg-blue-600 h-full" style="width: {{ $channelBreakdown['self_service']['percent'] }}%"></div>
                <div class="bg-violet-500 h-full" style="width: {{ $channelBreakdown['drop_off']['percent'] }}%"></div>
                <div class="bg-slate-400 h-full" style="width: {{ $channelBreakdown['general']['percent'] }}%"></div>
            </div>

            <div class="mt-3 space-y-1 text-xs text-slate-600">
                <div class="flex justify-between">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-600"></span>Self-Service</span>
                    <span class="font-semibold">{{ $channelBreakdown['self_service']['percent'] }}%</span>
                </div>
                <div class="flex justify-between">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-violet-500"></span>Drop-Off</span>
                    <span class="font-semibold">{{ $channelBreakdown['drop_off']['percent'] }}%</span>
                </div>
                <div class="flex justify-between">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-400"></span>Umum</span>
                    <span class="font-semibold">{{ $channelBreakdown['general']['percent'] }}%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Belanja Prioritas Dikelompokkan per Pemasok (Supplier Grouping) --}}
    <div class="space-y-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">Daftar Belanja Prioritas per Pemasok</h2>
            <p class="text-xs text-slate-500">Hanya menampilkan bahan berstatus Kritis atau Menipis. Klik tombol salin untuk langsung mengirim pesanan ke agen/pangkalan gas.</p>
        </div>

        @forelse ($supplierGroups as $group)
            @php $supplier = $group['supplier']; @endphp
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-sm font-bold text-slate-800">{{ $supplier->name }}</h3>
                            <span class="inline-flex rounded-full bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                                Lead Time: {{ $supplier->lead_time_days }} hari
                            </span>
                            @if ($group['critical_count'] > 0)
                                <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">
                                    {{ $group['critical_count'] }} Kritis
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Kontak / WA: <span class="font-mono text-slate-700">{{ $supplier->phone }}</span>
                            @if ($supplier->address)
                                &middot; {{ $supplier->address }}
                            @endif
                        </p>
                    </div>

                    <button type="button"
                            onclick="copyDraft('draft-{{ $supplier->id }}', this)"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition cursor-pointer shrink-0">
                        Salin Draf Pesanan WA
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-white text-xs uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3">Bahan</th>
                                <th class="px-6 py-3 text-right">Stok Saat Ini</th>
                                <th class="px-6 py-3 text-right">Days-of-Supply</th>
                                <th class="px-6 py-3 text-right">Est. Sisa Siklus</th>
                                <th class="px-6 py-3">Jalur Dominan</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-right">Rekomendasi Beli</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($group['items'] as $item)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-3.5">
                                        <p class="font-medium text-slate-800">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $item->status_reason }}</p>
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-medium">
                                        {{ number_format((float) $item->current_stock, 2) }}
                                        <span class="text-xs font-normal text-slate-500">{{ $item->unit }}</span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-semibold {{ $item->days_of_supply !== null && $item->days_of_supply <= $supplier->lead_time_days ? 'text-rose-600' : 'text-slate-700' }}">
                                        @if ($item->days_of_supply !== null)
                                            {{ number_format((float) $item->days_of_supply, 1) }} hari
                                        @else
                                            <span class="text-xs font-normal text-slate-400">Belum ada pemakaian</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-slate-600">
                                        @if ($item->estimated_cycles !== null)
                                            ~{{ $item->estimated_cycles }} siklus
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-xs text-slate-600">
                                        @if ($item->dominant_channel)
                                            {{ $item->dominant_channel['label'] }} ({{ $item->dominant_channel['percent'] }}%)
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if ($item->stock_status === 'critical')
                                            <span class="inline-flex rounded-full bg-rose-100 text-rose-800 px-2.5 py-0.5 text-xs font-semibold">Kritis</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">Menipis</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        <span class="inline-flex rounded-lg bg-blue-50 border border-blue-200 px-2.5 py-1 text-xs font-bold text-blue-700">
                                            +{{ $item->recommended_qty }} {{ $item->unit }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pratinjau Draf Pesanan (Bisa Dibuka & Disalin) --}}
                <div class="px-6 py-3 bg-slate-50/70 border-t border-slate-100">
                    <details>
                        <summary class="text-xs font-medium text-slate-600 cursor-pointer hover:text-blue-600">
                            Lihat pratinjau teks draf pesanan ke {{ $supplier->name }}
                        </summary>
                        <textarea id="draft-{{ $supplier->id }}"
                                  readonly
                                  rows="5"
                                  class="mt-2 w-full rounded-lg border border-slate-200 bg-white p-3 font-mono text-xs text-slate-700 focus:outline-none">{{ $group['order_draft'] }}</textarea>
                    </details>
                </div>
            </div>
        @empty
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 text-center">
                <p class="text-sm font-semibold text-emerald-800">Semua bahan operasional dalam kondisi Aman.</p>
                <p class="text-xs text-emerald-700 mt-1">Tidak ada bahan yang memerlukan pemesanan ulang untuk periode saat ini.</p>
            </div>
        @endforelse
    </div>

    {{-- Tabel Analisis Lengkap Semua Bahan --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-800">Ringkasan Analisis Seluruh Bahan ({{ $windowDays }} Hari Terakhir)</h2>
            <p class="text-xs text-slate-500">Perbandingan laju pemakaian harian, estimasi hari habis (DoS), dan lead time pemasok.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Bahan</th>
                        <th class="px-6 py-3 text-right">Stok / Min</th>
                        <th class="px-6 py-3 text-right">Pakai ({{ $windowDays }}h)</th>
                        <th class="px-6 py-3 text-right">Rata-rata / Hari</th>
                        <th class="px-6 py-3 text-right">Days-of-Supply</th>
                        <th class="px-6 py-3 text-center">Lead Time</th>
                        <th class="px-6 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($supplies as $supply)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3 font-medium text-slate-800">{{ $supply->name }}</td>
                            <td class="px-6 py-3 text-right text-slate-700">
                                {{ number_format((float) $supply->current_stock, 2) }} / {{ number_format((float) $supply->min_stock, 2) }}
                                <span class="text-xs text-slate-400">{{ $supply->unit }}</span>
                            </td>
                            <td class="px-6 py-3 text-right text-slate-600">
                                {{ number_format((float) $supply->total_out_window, 2) }} {{ $supply->unit }}
                            </td>
                            <td class="px-6 py-3 text-right text-slate-600">
                                {{ number_format((float) $supply->avg_daily_usage, 2) }} {{ $supply->unit }}/hari
                            </td>
                            <td class="px-6 py-3 text-right font-semibold text-slate-800">
                                {{ $supply->days_of_supply !== null ? number_format((float) $supply->days_of_supply, 1) . ' hari' : '-' }}
                            </td>
                            <td class="px-6 py-3 text-center text-xs text-slate-600">
                                {{ $supply->supplier->lead_time_days }} hari
                            </td>
                            <td class="px-6 py-3 text-center">
                                @if ($supply->stock_status === 'critical')
                                    <span class="inline-flex rounded-full bg-rose-100 text-rose-800 px-2.5 py-0.5 text-xs font-semibold">Kritis</span>
                                @elseif ($supply->stock_status === 'low')
                                    <span class="inline-flex rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold">Menipis</span>
                                @else
                                    <span class="inline-flex rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-xs font-semibold">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function copyDraft(textareaId, button) {
            const textarea = document.getElementById(textareaId);
            if (!textarea) return;

            const text = textarea.value;
            const originalLabel = button.textContent;

            const showCopied = () => {
                button.textContent = 'Tersalin!';
                button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                button.classList.add('bg-emerald-600', 'hover:bg-emerald-700');
                setTimeout(() => {
                    button.textContent = originalLabel;
                    button.classList.remove('bg-emerald-600', 'hover:bg-emerald-700');
                    button.classList.add('bg-blue-600', 'hover:bg-blue-700');
                }, 2000);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(showCopied);
            } else {
                const temp = document.createElement('textarea');
                temp.value = text;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
                showCopied();
            }
        }
    </script>
@endsection