@extends('layouts.app')

@section('title', 'Master Pemasok')
@section('subtitle', 'Kelola data agen bahan laundry, pangkalan gas, dan estimasi waktu kirim (lead time).')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">
            Total pemasok terdaftar: <strong class="text-slate-800">{{ $suppliers->count() }}</strong>
        </p>
        <a href="{{ route('suppliers.create') }}"
           class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
            + Tambah Pemasok
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 w-12">No</th>
                        <th class="px-6 py-3">Nama Pemasok</th>
                        <th class="px-6 py-3">Kontak / WA</th>
                        <th class="px-6 py-3">Alamat</th>
                        <th class="px-6 py-3 text-center">Lead Time</th>
                        <th class="px-6 py-3 text-center">Jumlah Bahan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($suppliers as $index => $supplier)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3.5 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $supplier->name }}</td>
                            <td class="px-6 py-3.5 font-mono text-xs text-slate-600">{{ $supplier->phone }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $supplier->address ?: '-' }}</td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="inline-flex rounded-full bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                                    {{ $supplier->lead_time_days }} hari
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    {{ $supplier->supplies_count }} bahan
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                       class="rounded-md bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-medium text-amber-700 hover:bg-amber-100 transition">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('suppliers.destroy', $supplier) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus pemasok {{ $supplier->name }}?')">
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
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                                Belum ada data pemasok. Klik "+ Tambah Pemasok" untuk mulai menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection