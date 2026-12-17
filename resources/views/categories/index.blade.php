@extends('layouts.app')

@section('title', 'Master Kategori')
@section('subtitle', 'Kelompokkan bahan operasional agar pencatatan dan pemantauan stok lebih teratur.')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">
            Total kategori terdaftar: <strong class="text-slate-800">{{ $categories->count() }}</strong>
        </p>
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 w-12">No</th>
                        <th class="px-6 py-3">Nama Kategori</th>
                        <th class="px-6 py-3">Deskripsi</th>
                        <th class="px-6 py-3 text-center">Jumlah Bahan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $index => $category)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3.5 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $category->name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $category->description ?: '-' }}</td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    {{ $category->supplies_count }} bahan
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="rounded-md bg-amber-50 border border-amber-200 px-3 py-1 text-xs font-medium text-amber-700 hover:bg-amber-100 transition">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('categories.destroy', $category) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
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
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                Belum ada kategori. Klik "+ Tambah Kategori" untuk mulai menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection