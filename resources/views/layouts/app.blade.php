<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Andilyat Coin Laundry — Inventaris & Restock')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="theme-espresso antialiased min-h-screen text-[#2C1D13]">
<script>
    // Pulihkan pilihan sidebar sebelum halaman digambar (mencegah kedipan).
    try { if (localStorage.getItem('sidebar') === 'hidden' && window.innerWidth >= 1024) document.body.classList.add('sidebar-collapsed'); } catch (e) {}
</script>

<div class="min-h-screen flex">
    {{-- Overlay Mobile --}}
    <div id="sidebar-overlay" onclick="toggleSidebar()"
         class="fixed inset-0 bg-[#3E2616]/50 backdrop-blur-xs z-30 hidden lg:hidden"></div>

    {{-- SIDEBAR KIRI: Deep Espresso & Glass Pill Navigation --}}
    <aside id="app-sidebar"
           class="espresso-sidebar fixed lg:sticky top-0 left-0 z-40 h-screen w-72 shrink-0 flex flex-col justify-between text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-200 overflow-hidden">

        {{-- Dekorasi Lingkaran Tipis (Terinspirasi Gaya Referensi) --}}
        <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute bottom-24 -left-24 w-56 h-56 rounded-full border border-white/8"></div>

        <div class="relative z-10 flex flex-col h-full overflow-y-auto px-5 py-6">
            {{-- Brand Wordmark --}}
            <div class="flex items-center justify-between mb-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <span class="w-10 h-10 rounded-full bg-white/15 border border-white/25 backdrop-blur-md flex items-center justify-center shadow-sm group-hover:bg-white/25 transition">
                        <i class="ri-t-shirt-air-line text-xl text-white"></i>
                    </span>
                    <div>
                        <span class="block text-sm font-bold tracking-[0.22em] uppercase text-white leading-none">ANDILYAT</span>
                        <span class="block text-[11px] tracking-[0.14em] uppercase text-[#D8C9BF] mt-1">Coin Laundry</span>
                    </div>
                </a>
                <button type="button" onclick="toggleSidebar()" class="lg:hidden text-white/80 hover:text-white p-1">
                    <i class="ri-close-line text-xl"></i>
                </button>
            </div>

            {{-- Navigasi Utama --}}
            <nav class="space-y-2 flex-1">
                <a href="{{ route('dashboard') }}"
                   class="nav-pill {{ request()->routeIs('dashboard') ? 'nav-pill-active' : '' }}">
                    <span class="nav-icon-circle"><i class="ri-dashboard-3-line"></i></span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="nav-pill {{ request()->routeIs('transactions.*') ? 'nav-pill-active' : '' }}">
                    <span class="nav-icon-circle"><i class="ri-arrow-left-right-line"></i></span>
                    <span>Transaksi Stok</span>
                </a>

                @if (auth()->user()->isOwner())
                    {{-- Pemisah tipis tanpa teks "Khusus Pemilik" (Revisi P1 tetap terjaga) --}}
                    <div class="my-4 border-t border-white/15"></div>

                    <a href="{{ route('restock.index') }}"
                       class="nav-pill {{ request()->routeIs('restock.*') ? 'nav-pill-active' : '' }}">
                        <span class="nav-icon-circle"><i class="ri-sparkling-2-line"></i></span>
                        <span>Asisten Restock</span>
                    </a>

                    <a href="{{ route('supplies.index') }}"
                       class="nav-pill {{ request()->routeIs('supplies.*') ? 'nav-pill-active' : '' }}">
                        <span class="nav-icon-circle"><i class="ri-archive-drawer-line"></i></span>
                        <span>Master Bahan</span>
                    </a>

                    <a href="{{ route('suppliers.index') }}"
                       class="nav-pill {{ request()->routeIs('suppliers.*') ? 'nav-pill-active' : '' }}">
                        <span class="nav-icon-circle"><i class="ri-truck-line"></i></span>
                        <span>Master Pemasok</span>
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="nav-pill {{ request()->routeIs('categories.*') ? 'nav-pill-active' : '' }}">
                        <span class="nav-icon-circle"><i class="ri-price-tag-3-line"></i></span>
                        <span>Master Kategori</span>
                    </a>
                @endif
            </nav>

            {{-- Kartu Profil Pengguna & Logout --}}
            <div class="mt-6 pt-4 border-t border-white/15">
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md mb-3">
                    <span class="w-9 h-9 rounded-full bg-[#9D6E48] border border-white/25 flex items-center justify-center text-white font-semibold text-sm shrink-0">
                        <i class="{{ auth()->user()->isOwner() ? 'ri-vip-crown-2-line' : 'ri-user-3-line' }}"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-[#D8C9BF] truncate">
                            {{ auth()->user()->isOwner() ? 'Pemilik Usaha' : 'Penjaga Shift' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-full bg-white/12 hover:bg-white/22 border border-white/20 text-white text-xs font-semibold tracking-wide transition cursor-pointer">
                        <i class="ri-logout-circle-r-line text-sm"></i>
                        <span>Keluar Aplikasi</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar Glassmorphism --}}
        <header class="glass-topbar sticky top-0 z-20 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="sidebar-toggle" onclick="toggleSidebar()"
                        aria-controls="app-sidebar" aria-expanded="true" aria-label="Sembunyikan menu" title="Sembunyikan menu"
                        class="w-10 h-10 rounded-full bg-[#F6F1EC] border border-[#E5DCD5] text-[#613F27] flex items-center justify-center hover:bg-[#EAE1D9] transition cursor-pointer">
                    <i id="sidebar-toggle-icon" class="ri-menu-fold-line text-lg"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-[#4A2F1C] truncate">
                        @yield('title', 'Panel Operasional')
                    </h1>
                    <p class="text-xs text-[#84634D] hidden sm:block">
                        Sistem Inventaris &amp; Asisten Prioritas Restock Dinamis
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <span class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#F6F1EC] border border-[#E5DCD5] text-xs font-medium text-[#613F27]">
                    <i class="ri-calendar-event-line text-[#9D6E48]"></i>
                    {{ now()->translatedFormat('d M Y') }}
                </span>
                <a href="{{ route('transactions.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#613F27] hover:bg-[#9D6E48] text-white text-xs font-semibold shadow-sm transition">
                    <i class="ri-add-circle-line text-sm"></i>
                    <span class="hidden sm:inline">Catat Stok</span>
                </a>
            </div>
        </header>

        {{-- Area Halaman & Notifikasi Flash --}}
        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-5 flex items-start gap-3 px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-xs">
                    <i class="ri-checkbox-circle-fill text-xl text-emerald-600 shrink-0 mt-0.5"></i>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 flex items-start gap-3 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs">
                    <i class="ri-error-warning-fill text-xl text-rose-600 shrink-0 mt-0.5"></i>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 flex items-start gap-3 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs">
                    <i class="ri-alert-fill text-xl text-rose-600 shrink-0 mt-0.5"></i>
                    <div class="text-sm">
                        <p class="font-semibold mb-1">Periksa kembali isian formulir:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-800">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        {{-- Footer Halus --}}
        <footer class="px-6 py-4 text-center text-xs text-[#84634D] border-t border-[#E5DCD5]/70">
            &copy; {{ date('Y') }} UMKM Andilyat Coin Laundry &bull; Inventaris Operasional &amp; Restock Dinamis
        </footer>
    </div>
</div>

<script>
    const desktopMq = window.matchMedia('(min-width: 1024px)');

    // Sinkronkan ikon & label tombol dengan keadaan sidebar saat ini.
    function syncSidebarToggle() {
        const btn = document.getElementById('sidebar-toggle');
        const icon = document.getElementById('sidebar-toggle-icon');
        const open = desktopMq.matches
            ? !document.body.classList.contains('sidebar-collapsed')
            : !document.getElementById('app-sidebar').classList.contains('-translate-x-full');
        btn.setAttribute('aria-expanded', String(open));
        const label = open ? 'Sembunyikan menu' : 'Tampilkan menu';
        btn.setAttribute('aria-label', label);
        btn.title = label;
        icon.className = (open ? 'ri-menu-fold-line' : 'ri-menu-unfold-line') + ' text-lg';
    }

    function toggleSidebar() {
        // Desktop: sembunyikan/tampilkan sidebar dan ingat pilihannya.
        if (desktopMq.matches) {
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            try { localStorage.setItem('sidebar', collapsed ? 'hidden' : 'shown'); } catch (e) {}
            syncSidebarToggle();
            return;
        }
        // Mobile: geser masuk/keluar dengan overlay (perilaku lama).
        const sidebar = document.getElementById('app-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
        syncSidebarToggle();
    }

    desktopMq.addEventListener('change', syncSidebarToggle);
    syncSidebarToggle();
</script>

@stack('scripts')
</body>
</html>