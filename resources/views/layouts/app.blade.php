<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Andilyat Coin Laundry</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <div class="min-h-screen flex">
        {{-- Sidebar Kiri --}}
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col shrink-0">
            <div class="px-6 py-5 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center text-sm">
                        AL
                    </div>
                    <div>
                        <p class="font-bold text-white leading-tight text-sm">Andilyat Laundry</p>
                        <p class="text-xs text-slate-400">Inventaris & Restock</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                <p class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Operasional
                </p>

                <a href="{{ route('dashboard') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span>Dashboard Stok</span>
                </a>

                @php $hasTransactions = Route::has('transactions.index'); @endphp
                <a href="{{ $hasTransactions ? route('transactions.index') : '#' }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('transactions.*') ? 'bg-blue-600 text-white font-medium' : ($hasTransactions ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}">
                    <span>Transaksi Stok</span>
                    @unless ($hasTransactions)
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">5F</span>
                    @endunless
                </a>

                @if (auth()->user()->isOwner())
                    <p class="px-3 pt-5 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Khusus Pemilik
                    </p>

                    @php $hasRestock = Route::has('restock.index'); @endphp
                    <a href="{{ $hasRestock ? route('restock.index') : '#' }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('restock.*') ? 'bg-blue-600 text-white font-medium' : ($hasRestock ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}">
                        <span>Asisten Restock</span>
                        @unless ($hasRestock)
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">5G</span>
                        @endunless
                    </a>

                    @php $hasSupplies = Route::has('supplies.index'); @endphp
                    <a href="{{ $hasSupplies ? route('supplies.index') : '#' }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('supplies.*') ? 'bg-blue-600 text-white font-medium' : ($hasSupplies ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}">
                        <span>Master Bahan</span>
                    </a>

                    @php $hasCategories = Route::has('categories.index'); @endphp
                    <a href="{{ $hasCategories ? route('categories.index') : '#' }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white font-medium' : ($hasCategories ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}">
                        <span>Master Kategori</span>
                        @unless ($hasCategories)
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">5E</span>
                        @endunless
                    </a>

                    @php $hasSuppliers = Route::has('suppliers.index'); @endphp
                    <a href="{{ $hasSuppliers ? route('suppliers.index') : '#' }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('suppliers.*') ? 'bg-blue-600 text-white font-medium' : ($hasSuppliers ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-500 cursor-not-allowed') }}">
                        <span>Master Pemasok</span>
                        @unless ($hasSuppliers)
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">5E</span>
                        @endunless
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
                <p class="font-medium text-slate-200">{{ auth()->user()->name }}</p>
                <p class="mt-0.5 capitalize">Peran: {{ auth()->user()->isOwner() ? 'Pemilik (Owner)' : 'Penjaga (Operator)' }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg bg-slate-800 hover:bg-rose-600 hover:text-white text-slate-300 py-2 text-xs font-medium transition cursor-pointer">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-bold text-slate-800">@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')
                        <p class="text-xs text-slate-500 mt-0.5">@yield('subtitle')</p>
                    @endif
                </div>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ auth()->user()->isOwner() ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                    {{ auth()->user()->isOwner() ? 'Mode Pemilik' : 'Mode Penjaga' }}
                </span>
            </header>

            <main class="flex-1 p-8 space-y-6">
                @if (session('success'))
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>