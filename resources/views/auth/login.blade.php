<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Andilyat Coin Laundry</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased flex items-center justify-center p-4 sm:p-8 relative overflow-hidden"
      style="background: radial-gradient(circle at 18% 20%, #9D6E48 0%, #613F27 42%, #3B2314 100%);">

    {{-- Motif Lengkung & Cahaya Halus (Terinspirasi Referensi UI) --}}
    <div id="login-bg" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[780px] h-[780px] rounded-full border border-white/12"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[540px] h-[540px] rounded-full border border-white/8"></div>
        <div class="absolute -bottom-32 -right-24 w-96 h-96 rounded-full bg-[#B9B8C0]/15 blur-3xl"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-[#AE9E98]/20 blur-3xl"></div>
        {{-- Gelembung sabun & koin melayang (klik untuk memecahkan) --}}
        <div class="float-item" style="--x:3%;--s:38px;--d:29s;--delay:-17s"><div class="float-sway" style="--sway:28px;--sd:8s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:8%;--s:46px;--d:29s;--delay:-18s"><div class="float-sway" style="--sway:20px;--sd:6s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:13%;--s:64px;--d:24s;--delay:-15s"><div class="float-sway" style="--sway:34px;--sd:9s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:19%;--s:64px;--d:18s;--delay:-3s"><div class="float-sway" style="--sway:28px;--sd:7s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:27%;--s:24px;--d:17s;--delay:-17s"><div class="float-sway" style="--sway:36px;--sd:5s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:36%;--s:46px;--d:22s;--delay:-14s"><div class="float-sway" style="--sway:34px;--sd:9s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:48%;--s:58px;--d:18s;--delay:0s"><div class="float-sway" style="--sway:30px;--sd:5s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:57%;--s:18px;--d:16s;--delay:-6s"><div class="float-sway" style="--sway:21px;--sd:9s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:66%;--s:18px;--d:28s;--delay:-14s"><div class="float-sway" style="--sway:24px;--sd:8s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:74%;--s:46px;--d:29s;--delay:-6s"><div class="float-sway" style="--sway:30px;--sd:6s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:81%;--s:58px;--d:20s;--delay:-15s"><div class="float-sway" style="--sway:14px;--sd:5s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:87%;--s:38px;--d:26s;--delay:-8s"><div class="float-sway" style="--sway:27px;--sd:9s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:92%;--s:64px;--d:17s;--delay:-8s"><div class="float-sway" style="--sway:24px;--sd:6s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:96%;--s:46px;--d:20s;--delay:0s"><div class="float-sway" style="--sway:16px;--sd:9s"><div class="float-body float-bubble"></div></div></div>
        <div class="float-item" style="--x:11%;--s:30px;--d:26s;--delay:-24s"><div class="float-sway" style="--sway:13px;--sd:9s"><div class="float-body float-coin"><span>A</span></div></div></div>
        <div class="float-item" style="--x:52%;--s:26px;--d:32s;--delay:-6s"><div class="float-sway" style="--sway:25px;--sd:8s"><div class="float-body float-coin"><span>A</span></div></div></div>
        <div class="float-item" style="--x:90%;--s:34px;--d:22s;--delay:-12s"><div class="float-sway" style="--sway:13px;--sd:6s"><div class="float-body float-coin"><span>A</span></div></div></div>
    </div>

    {{-- Bingkai Utama Bergaya Editorial --}}
    <div class="relative z-10 w-full max-w-5xl rounded-[2rem] border border-white/20 bg-white/10 backdrop-blur-xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        {{-- Sisi Kiri: Hero Editorial & 3 Kapsul Fitur Bulat --}}
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-between text-white relative">
            {{-- Header Brand --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-white/15 border border-white/30 backdrop-blur-md flex items-center justify-center">
                        <i class="ri-t-shirt-air-line text-xl text-white"></i>
                    </span>
                    <span class="text-sm font-bold tracking-[0.26em] uppercase">ANDILYAT</span>
                </div>
                <span class="px-3.5 py-1 rounded-full bg-white/12 border border-white/25 text-[11px] tracking-widest uppercase text-[#EFE7E1]">
                    Coin Laundry
                </span>
            </div>

            {{-- Headline Editorial --}}
            <div class="my-10 lg:my-12">
                <h1 class="font-editorial text-4xl sm:text-5xl font-semibold leading-[1.12] text-white">
                    Kendali Stok<br>Cermat &amp; Terukur.
                </h1>
                <p class="mt-4 text-sm sm:text-base text-[#E7DDD6] max-w-md leading-relaxed">
                    Kelola persediaan bahan operasional layanan <span class="text-white font-medium">Self-Service</span> &amp; <span class="text-white font-medium">Drop-Off</span> dengan analisis <span class="italic">Days-of-Supply</span> otomatis.
                </p>

                {{-- 3 Kapsul Fitur (klik untuk mencoba simulasi langsung) --}}
                <div id="feature-accordion" class="mt-8 space-y-3 max-w-sm">

                    {{-- 1) Validasi Anti-Minus --}}
                    <div class="login-item" data-feature>
                        <div class="login-pill flex items-center gap-3.5 p-2 pr-4 rounded-full bg-white/12 border border-white/20 backdrop-blur-md cursor-pointer"
                             role="button" tabindex="0" aria-expanded="false" aria-controls="panel-anti" data-toggle>
                            <span class="w-10 h-10 rounded-full bg-white text-[#613F27] flex items-center justify-center shrink-0 shadow-sm">
                                <i class="ri-shield-check-line text-lg"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-white">Validasi Anti-Minus</p>
                                <p class="text-[11px] text-[#DED2C9]">Transaksi atomik &amp; jejak saldo permanen</p>
                            </div>
                            <i class="chev ri-arrow-down-s-line ml-auto text-lg text-white/70"></i>
                        </div>
                        <div id="panel-anti" class="feature-panel">
                            <div class="feature-panel-inner">
                                <div class="mt-2 p-4 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md text-white text-xs space-y-3">
                                    <p class="text-[11px] text-[#E7DDD6]">Coba catat pemakaian <span class="font-semibold text-white">Gas LPG 12kg</span>. Stok saat ini <span class="font-semibold text-white">5,00 tabung</span>.</p>
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <label for="am-qty" class="font-medium">Stok keluar</label>
                                            <span id="am-qty-label" class="font-mono">3,00 tabung</span>
                                        </div>
                                        <input id="am-qty" type="range" min="0" max="8" step="0.5" value="3" class="w-full accent-[#F3D9BC]">
                                    </div>
                                    <div class="h-2 rounded-full bg-white/15 overflow-hidden">
                                        <div id="am-bar" class="h-full rounded-full bg-emerald-400 transition-all duration-300" style="width: 40%"></div>
                                    </div>
                                    <p id="am-result" class="flex items-start gap-1.5 px-3 py-2 rounded-xl bg-emerald-100 text-emerald-900 font-medium" aria-live="polite"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2) Asisten Restock Dinamis --}}
                    <div class="login-item" data-feature>
                        <div class="login-pill flex items-center gap-3.5 p-2 pr-4 rounded-full bg-white/12 border border-white/20 backdrop-blur-md cursor-pointer"
                             role="button" tabindex="0" aria-expanded="false" aria-controls="panel-restock" data-toggle>
                            <span class="w-10 h-10 rounded-full bg-[#9D6E48] text-white border border-white/25 flex items-center justify-center shrink-0">
                                <i class="ri-sparkling-2-line text-lg"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-white">Asisten Restock Dinamis</p>
                                <p class="text-[11px] text-[#DED2C9]">Deteksi kritis berbasis lead time pemasok</p>
                            </div>
                            <i class="chev ri-arrow-down-s-line ml-auto text-lg text-white/70"></i>
                        </div>
                        <div id="panel-restock" class="feature-panel">
                            <div class="feature-panel-inner">
                                <div class="mt-2 p-4 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md text-white text-xs space-y-3">
                                    <p class="text-[11px] text-[#E7DDD6]">Simulasi dengan aturan yang sama seperti Asisten Restock. Contoh: <span class="font-semibold text-white">Gas LPG 12kg</span>, stok minimum 2, lead time pemasok 2 hari.</p>
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <label for="sim-stock" class="font-medium">Stok saat ini</label>
                                            <span id="sim-stock-label" class="font-mono"></span>
                                        </div>
                                        <input id="sim-stock" type="range" min="0" max="20" step="0.5" value="6" class="w-full accent-[#F3D9BC]">
                                    </div>
                                    <div>
                                        <div class="flex justify-between mb-1">
                                            <label for="sim-usage" class="font-medium">Pemakaian rata-rata per hari</label>
                                            <span id="sim-usage-label" class="font-mono"></span>
                                        </div>
                                        <input id="sim-usage" type="range" min="0.5" max="4" step="0.5" value="1.5" class="w-full accent-[#F3D9BC]">
                                    </div>
                                    <div class="grid grid-cols-3 gap-2 text-center">
                                        <div class="rounded-xl bg-white/10 border border-white/15 py-2">
                                            <p class="text-[10px] text-[#DED2C9]">Sisa hari</p>
                                            <p id="sim-dos" class="text-base font-bold"></p>
                                        </div>
                                        <div class="rounded-xl bg-white/10 border border-white/15 py-2">
                                            <p class="text-[10px] text-[#DED2C9]">Status</p>
                                            <p class="mt-0.5"><span id="sim-status" class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold"></span></p>
                                        </div>
                                        <div class="rounded-xl bg-white/10 border border-white/15 py-2">
                                            <p class="text-[10px] text-[#DED2C9]">Saran beli</p>
                                            <p id="sim-rec" class="text-base font-bold"></p>
                                        </div>
                                    </div>
                                    <p id="sim-reason" class="text-[11px] text-[#E7DDD6]" aria-live="polite"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3) Draf Pesanan 1-Klik --}}
                    <div class="login-item" data-feature>
                        <div class="login-pill flex items-center gap-3.5 p-2 pr-4 rounded-full bg-white/12 border border-white/20 backdrop-blur-md cursor-pointer"
                             role="button" tabindex="0" aria-expanded="false" aria-controls="panel-draft" data-toggle>
                            <span class="w-10 h-10 rounded-full bg-[#AE9E98]/40 text-white border border-white/25 flex items-center justify-center shrink-0">
                                <i class="ri-whatsapp-line text-lg"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-white">Draf Pesanan 1-Klik</p>
                                <p class="text-[11px] text-[#DED2C9]">Otomatis dikelompokkan per pemasok</p>
                            </div>
                            <i class="chev ri-arrow-down-s-line ml-auto text-lg text-white/70"></i>
                        </div>
                        <div id="panel-draft" class="feature-panel">
                            <div class="feature-panel-inner">
                                <div class="mt-2 p-4 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md text-white text-xs space-y-3">
                                    <p class="text-[11px] text-[#E7DDD6]">Draf ini mengikuti angka di simulasi Asisten Restock. Ubah slider di atas dan lihat isinya berubah.</p>
                                    <pre id="draft-text" class="whitespace-pre-wrap font-sans text-[11.5px] leading-relaxed p-3 rounded-xl bg-[#FAF7F4] text-[#3E2616] border border-white/30"></pre>
                                    <button type="button" id="draft-copy"
                                            class="w-full py-2 rounded-full bg-white/90 hover:bg-white text-[#613F27] text-xs font-semibold transition cursor-pointer flex items-center justify-center gap-1.5">
                                        <i class="ri-file-copy-line"></i> <span>Salin draf</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Mesin Cuci Koin: klik koin untuk menyalakan mesin (interaktif, murni dekorasi) --}}
                <div id="coin-machine" class="mt-5 max-w-sm flex items-center gap-3 p-3 rounded-3xl bg-white/10 border border-white/20 backdrop-blur-md">
                    <svg id="cm-machine" class="cm-machine w-14 h-14 shrink-0" viewBox="0 0 64 64" aria-hidden="true">
                        <rect x="6" y="4" width="52" height="56" rx="10" fill="rgba(255,255,255,0.14)" stroke="rgba(255,255,255,0.55)" stroke-width="1.5"/>
                        <line x1="6" y1="19" x2="58" y2="19" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                        <circle cx="16" cy="11.5" r="2.2" fill="rgba(255,255,255,0.65)"/>
                        <circle cx="23" cy="11.5" r="2.2" fill="rgba(255,255,255,0.4)"/>
                        <rect class="cm-slot" x="38" y="9.5" width="12" height="4" rx="2" fill="rgba(40,22,10,0.75)"/>
                        <circle cx="32" cy="40" r="15" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.8)" stroke-width="2"/>
                        <clipPath id="cm-clip"><circle cx="32" cy="40" r="11.5"/></clipPath>
                        <g clip-path="url(#cm-clip)">
                            <rect x="20" y="40" width="24" height="14" fill="rgba(160,205,255,0.5)" class="cm-water"/>
                            <g class="cm-drum">
                                <circle cx="27" cy="37" r="3.4" fill="#F3D9BC"/>
                                <circle cx="37" cy="43" r="3.4" fill="#9D6E48"/>
                                <rect x="30" y="31" width="5" height="4" rx="1.2" fill="#FFFFFF"/>
                            </g>
                            <circle class="cm-bubble cm-b1" cx="26" cy="46" r="1.6" fill="rgba(255,255,255,0.85)"/>
                            <circle class="cm-bubble cm-b2" cx="33" cy="47" r="1.2" fill="rgba(255,255,255,0.85)"/>
                            <circle class="cm-bubble cm-b3" cx="38" cy="46" r="1.8" fill="rgba(255,255,255,0.85)"/>
                        </g>
                    </svg>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-white">Mesin Cuci Koin</p>
                        <p id="cm-status" class="text-[11px] text-[#DED2C9]" aria-live="polite">Siap. Klik koin untuk menyalakan mesin.</p>
                        <div class="mt-1.5 h-1 rounded-full bg-white/15 overflow-hidden">
                            <div id="cm-bar" class="h-full rounded-full bg-[#F3D9BC]" style="width: 0%"></div>
                        </div>
                        <p class="mt-1 text-[10px] text-[#D5C6BC]">Siklus dijalankan: <span id="cm-count" class="font-semibold text-white">0</span></p>
                    </div>

                    <button type="button" id="cm-coin" class="coin" aria-label="Masukkan koin ke mesin cuci">
                        <span class="coin-inner">
                            <span class="coin-face coin-front">A</span>
                            <span class="coin-face coin-back"><i class="ri-star-fill"></i></span>
                        </span>
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-xs text-[#D5C6BC] pt-4 border-t border-white/15">
                <span>UMKM Andilyat Coin Laundry</span>
                <span class="flex items-center gap-3">
                    <span id="login-clock" class="inline-flex items-center gap-1 tabular-nums" title="Waktu perangkat">
                        <i class="ri-time-line"></i><span id="login-clock-text">--:--:--</span>
                    </span>
                    <span class="tracking-widest">01 / INVENTARIS</span>
                </span>
            </div>
        </div>

        {{-- Sisi Kanan: Kartu Form Login Bersih --}}
        <div class="lg:col-span-5 bg-[#FAF7F4]/95 backdrop-blur-xl p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-7">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EFE6DE] text-[#613F27] text-xs font-semibold mb-3">
                    <i class="ri-lock-2-line"></i> Akses Sistem
                </span>
                <h2 class="text-2xl font-bold text-[#3E2616]">Selamat Datang</h2>
                <p class="text-xs text-[#84634D] mt-1">Masuk menggunakan akun Pemilik atau Penjaga Shift.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 flex items-start gap-2.5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <i class="ri-error-warning-fill text-base text-rose-600 shrink-0 mt-0.5"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4 {{ $errors->any() ? 'login-shake' : '' }}">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#613F27] mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <i class="ri-mail-line absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9D6E48] text-base"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="owner@andilyat.test"
                               class="w-full pl-10 pr-4 py-2.5 text-sm rounded-full bg-white border border-[#D9CEC7] text-[#2C1D13] placeholder-[#AE9E98] focus:outline-none focus:border-[#9D6E48] focus:ring-3 focus:ring-[#9D6E48]/20 transition">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#613F27] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <i class="ri-key-2-line absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9D6E48] text-base"></i>
                        <input id="password" type="password" name="password" required
                               placeholder="Masukkan kata sandi"
                               class="w-full pl-10 pr-11 py-2.5 text-sm rounded-full bg-white border border-[#D9CEC7] text-[#2C1D13] placeholder-[#AE9E98] focus:outline-none focus:border-[#9D6E48] focus:ring-3 focus:ring-[#9D6E48]/20 transition">
                        <button type="button" onclick="togglePassword()"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#84634D] hover:text-[#613F27]">
                            <i id="pwd-eye" class="ri-eye-line text-base"></i>
                        </button>
                    </div>
                    <p id="caps-warning" class="hidden mt-1.5 pl-1 text-[11px] font-medium text-amber-700 items-center gap-1" role="status">
                        <i class="ri-error-warning-line"></i> Caps Lock sedang aktif
                    </p>
                </div>

                <label class="flex items-center gap-2 text-xs text-[#613F27] cursor-pointer select-none">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-[#D9CEC7] accent-[#613F27]">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit"
                        class="w-full mt-2 py-3 px-6 rounded-full bg-[#613F27] hover:bg-[#9D6E48] text-white text-sm font-semibold shadow-lg shadow-[#613F27]/25 flex items-center justify-center gap-2 transition cursor-pointer">
                    <span>Masuk ke Aplikasi</span>
                    <i class="ri-arrow-right-line text-base"></i>
                </button>
            </form>

            {{-- Info Akun Demo (klik untuk mengisi otomatis; disembunyikan di production) --}}
            @unless (app()->isProduction())
                <div id="demo-accounts" class="mt-7 p-4 rounded-2xl bg-[#F2EBE4] border border-[#E3D7CC] text-xs text-[#613F27]">
                    <p class="font-semibold flex items-center gap-1.5 text-[#4A2F1C]">
                        <i class="ri-information-line text-[#9D6E48]"></i> Akun Demo Pengujian
                        <span class="ml-auto text-[10px] font-normal text-[#84634D]">Klik untuk isi otomatis</span>
                    </p>

                    <div class="mt-2.5 space-y-1.5">
                        <button type="button" data-demo-email="owner@andilyat.test" data-demo-password="password123"
                                class="group w-full flex items-center gap-3 px-3 py-2 rounded-xl bg-white/60 border border-[#E3D7CC] text-left hover:bg-white hover:border-[#9D6E48] transition cursor-pointer">
                            <span class="w-7 h-7 rounded-full bg-[#613F27] text-white flex items-center justify-center shrink-0">
                                <i class="ri-vip-crown-2-line text-sm"></i>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[11px] font-semibold text-[#4A2F1C] leading-tight">Pemilik</span>
                                <span class="block font-mono text-[12.5px] text-[#613F27] truncate">owner@andilyat.test</span>
                            </span>
                            <i class="ri-corner-down-right-line ml-auto text-[#9D6E48] opacity-0 group-hover:opacity-100 transition"></i>
                        </button>

                        <button type="button" data-demo-email="operator@andilyat.test" data-demo-password="password123"
                                class="group w-full flex items-center gap-3 px-3 py-2 rounded-xl bg-white/60 border border-[#E3D7CC] text-left hover:bg-white hover:border-[#9D6E48] transition cursor-pointer">
                            <span class="w-7 h-7 rounded-full bg-[#9D6E48] text-white flex items-center justify-center shrink-0">
                                <i class="ri-user-3-line text-sm"></i>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[11px] font-semibold text-[#4A2F1C] leading-tight">Penjaga Shift</span>
                                <span class="block font-mono text-[12.5px] text-[#613F27] truncate">operator@andilyat.test</span>
                            </span>
                            <i class="ri-corner-down-right-line ml-auto text-[#9D6E48] opacity-0 group-hover:opacity-100 transition"></i>
                        </button>
                    </div>

                    <p class="mt-2.5 flex items-center gap-1.5">
                        Sandi (kedua akun):
                        <span class="font-mono text-[12.5px] bg-white/70 border border-[#E3D7CC] rounded-md px-1.5 py-0.5">password123</span>
                    </p>
                </div>
            @endunless
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eye = document.getElementById('pwd-eye');
            if (input.type === 'password') {
                input.type = 'text';
                eye.className = 'ri-eye-off-line text-base';
            } else {
                input.type = 'password';
                eye.className = 'ri-eye-line text-base';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const caps = document.getElementById('caps-warning');

            // 1) Klik akun demo -> isi email & sandi otomatis
            document.querySelectorAll('[data-demo-email]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    email.value = btn.dataset.demoEmail;
                    password.value = btn.dataset.demoPassword;
                    [email, password].forEach((el) => {
                        el.classList.remove('field-invalid');
                        el.classList.remove('fill-flash');
                        void el.offsetWidth; // restart animasi
                        el.classList.add('fill-flash');
                    });
                    email.classList.add('field-valid');
                });
            });

            // 2) Peringatan Caps Lock
            const checkCaps = (e) => {
                if (!e.getModifierState) return;
                caps.classList.toggle('hidden', !e.getModifierState('CapsLock'));
                caps.classList.toggle('flex', e.getModifierState('CapsLock'));
            };
            password.addEventListener('keydown', checkCaps);
            password.addEventListener('keyup', checkCaps);
            password.addEventListener('blur', () => { caps.classList.add('hidden'); caps.classList.remove('flex'); });

            // 3) Validasi email langsung (hanya umpan balik visual; validasi asli tetap di server)
            email.addEventListener('blur', () => {
                email.classList.remove('field-valid', 'field-invalid');
                if (email.value.trim() === '') return;
                const looksValid = email.checkValidity() && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
                email.classList.add(looksValid ? 'field-valid' : 'field-invalid');
            });
            email.addEventListener('input', () => email.classList.remove('field-invalid'));

            // 5) Akordeon fitur + simulasi interaktif
            const fmt = (n) => Number(n).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const items = document.querySelectorAll('#feature-accordion .login-item');

            const setOpen = (item, open) => {
                const head = item.querySelector('[data-toggle]');
                item.classList.toggle('is-open', open);
                item.querySelector('.feature-panel').classList.toggle('open', open);
                head.setAttribute('aria-expanded', open ? 'true' : 'false');
            };
            items.forEach((item) => {
                const head = item.querySelector('[data-toggle]');
                const toggle = () => {
                    const willOpen = !item.classList.contains('is-open');
                    items.forEach((other) => setOpen(other, false));
                    setOpen(item, willOpen);
                };
                head.addEventListener('click', toggle);
                head.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
                });
            });

            // 5a) Anti-Minus: stok awal 5, tolak jika pemakaian melebihi stok
            const amQty = document.getElementById('am-qty');
            const renderAnti = () => {
                const STOCK = 5;
                const qty = parseFloat(amQty.value);
                document.getElementById('am-qty-label').textContent = fmt(qty) + ' tabung';
                const ok = qty <= STOCK;
                const bar = document.getElementById('am-bar');
                const res = document.getElementById('am-result');
                bar.style.width = Math.min(100, (qty / STOCK) * 100) + '%';
                bar.className = 'h-full rounded-full transition-all duration-300 ' + (ok ? 'bg-emerald-400' : 'bg-rose-400');
                res.className = 'flex items-start gap-1.5 px-3 py-2 rounded-xl font-medium ' + (ok ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900');
                res.innerHTML = ok
                    ? '<i class="ri-checkbox-circle-fill mt-0.5"></i><span>Diterima. Saldo ' + fmt(STOCK) + ' &rarr; ' + fmt(STOCK - qty) + ' tabung.</span>'
                    : '<i class="ri-close-circle-fill mt-0.5"></i><span>Ditolak: melebihi stok. Tersedia hanya ' + fmt(STOCK) + ' tabung.</span>';
            };
            amQty.addEventListener('input', renderAnti);
            renderAnti();

            // 5b) Simulasi Asisten Restock (aturan sama dengan RestockAnalyticsService)
            const MIN = 2, LEAD = 2, COVER = 7;
            const simStock = document.getElementById('sim-stock');
            const simUsage = document.getElementById('sim-usage');
            const draftEl = document.getElementById('draft-text');
            const statusStyle = {
                critical: ['Kritis', 'bg-rose-100 text-rose-800'],
                low: ['Menipis', 'bg-amber-100 text-amber-800'],
                safe: ['Aman', 'bg-emerald-100 text-emerald-800'],
            };
            const renderSim = () => {
                const stock = parseFloat(simStock.value);
                const usage = parseFloat(simUsage.value);
                const dos = Math.round((stock / usage) * 10) / 10;

                const belowMin = stock <= MIN, belowLead = dos <= LEAD;
                const nearMin = stock <= MIN * 1.5, nearLead = dos <= LEAD + 2;
                let status, reason;
                if (belowMin || belowLead) {
                    status = 'critical';
                    reason = belowMin && belowLead ? 'Stok <= minimum & sisa hari <= lead time'
                        : belowLead ? 'Estimasi habis <= lead time pemasok' : 'Stok <= batas minimum';
                } else if (nearMin || nearLead) {
                    status = 'low';
                    reason = nearLead ? 'Estimasi habis mendekati lead time' : 'Stok mendekati batas minimum';
                } else {
                    status = 'safe';
                    reason = 'Stok aman untuk operasional';
                }
                const qty = status === 'safe' ? 0
                    : Math.max(1, Math.ceil(Math.max(MIN * 1.5, usage * (LEAD + COVER)) - stock));

                document.getElementById('sim-stock-label').textContent = fmt(stock) + ' tabung';
                document.getElementById('sim-usage-label').textContent = fmt(usage) + ' /hari';
                document.getElementById('sim-dos').textContent = dos.toLocaleString('id-ID') + ' hr';
                document.getElementById('sim-rec').textContent = qty > 0 ? qty + ' tbg' : '-';
                document.getElementById('sim-reason').textContent = reason + '.';
                const badge = document.getElementById('sim-status');
                badge.textContent = statusStyle[status][0];
                badge.className = 'inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold ' + statusStyle[status][1];

                draftEl.textContent = qty > 0
                    ? 'Halo Pangkalan Gas Jaya,\n'
                      + 'Kami dari UMKM Andilyat Coin Laundry ingin memesan bahan operasional berikut:\n'
                      + '1. Gas LPG 12kg (INV-001): ' + qty + ' tabung (sisa stok: ' + fmt(stock) + ' tabung)\n'
                      + 'Mohon konfirmasi ketersediaan dan estimasi jadwal pengirimannya. Terima kasih.'
                    : 'Stok masih aman, belum ada draf pesanan.\nGeser slider stok ke kiri atau pemakaian ke kanan untuk melihat draf muncul.';
            };
            simStock.addEventListener('input', renderSim);
            simUsage.addEventListener('input', renderSim);
            renderSim();

            // 5c) Salin draf
            const copyBtn = document.getElementById('draft-copy');
            copyBtn.addEventListener('click', async () => {
                const label = copyBtn.querySelector('span');
                const done = () => { label.textContent = 'Tersalin!'; setTimeout(() => (label.textContent = 'Salin draf'), 1800); };
                try {
                    await navigator.clipboard.writeText(draftEl.textContent);
                    done();
                } catch (err) {
                    const r = document.createRange(); r.selectNodeContents(draftEl);
                    const sel = window.getSelection(); sel.removeAllRanges(); sel.addRange(r);
                    label.textContent = 'Teks terpilih, tekan Ctrl+C';
                    setTimeout(() => (label.textContent = 'Salin draf'), 2500);
                }
            });

            // 6) Mesin Cuci Koin
            const coin = document.getElementById('cm-coin');
            const machine = document.getElementById('cm-machine');
            if (coin && machine) {
                const status = document.getElementById('cm-status');
                const bar = document.getElementById('cm-bar');
                const count = document.getElementById('cm-count');
                const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const phases = ['Mengisi air...', 'Mencuci...', 'Membilas...', 'Memeras...'];
                const PHASE_MS = 1100;
                let running = false;
                let cycles = 0;

                coin.addEventListener('click', () => {
                    if (running) return;
                    running = true;

                    // Koin terbang menuju slot mesin
                    const slot = machine.querySelector('.cm-slot').getBoundingClientRect();
                    const c = coin.getBoundingClientRect();
                    coin.style.setProperty('--dx', (slot.left + slot.width / 2 - (c.left + c.width / 2)) + 'px');
                    coin.style.setProperty('--dy', (slot.top + slot.height / 2 - (c.top + c.height / 2)) + 'px');

                    const startMachine = () => {
                        coin.classList.remove('flying');
                        coin.classList.add('coin-hidden');
                        machine.classList.add('cm-running');
                        bar.style.transition = 'width ' + (phases.length * PHASE_MS) + 'ms linear';
                        bar.style.width = '100%';

                        phases.forEach((text, i) => setTimeout(() => { status.textContent = text; }, i * PHASE_MS));
                        setTimeout(() => {
                            machine.classList.remove('cm-running');
                            cycles += 1;
                            count.textContent = cycles;
                            status.textContent = 'Selesai! Cucian bersih.';
                        }, phases.length * PHASE_MS);
                        setTimeout(() => {
                            bar.style.transition = 'none';
                            bar.style.width = '0%';
                            status.textContent = 'Siap. Klik koin untuk menyalakan mesin.';
                            coin.classList.remove('coin-hidden');
                            coin.classList.add('coin-return');
                            setTimeout(() => coin.classList.remove('coin-return'), 600);
                            running = false;
                        }, phases.length * PHASE_MS + 1800);
                    };

                    if (reduce) {
                        startMachine();
                    } else {
                        coin.classList.add('flying');
                        setTimeout(startMachine, 700);
                    }
                    status.textContent = 'Koin diterima...';
                });
            }

            // 4) Jam digital di footer (waktu perangkat)
            const clockText = document.getElementById('login-clock-text');
            if (clockText) {
                const pad = (n) => String(n).padStart(2, '0');
                const tickClock = () => {
                    const t = new Date();
                    clockText.textContent = pad(t.getHours()) + ':' + pad(t.getMinutes()) + ':' + pad(t.getSeconds());
                };
                tickClock();
                setInterval(tickClock, 1000);
            }

            // 4b) Gelembung & koin melayang: klik untuk memecahkan, muncul lagi beberapa detik kemudian
            document.querySelectorAll('.float-item').forEach((item) => {
                item.addEventListener('click', () => {
                    const body = item.querySelector('.float-body');
                    if (body.classList.contains('is-popping') || body.classList.contains('is-gone')) return;
                    body.classList.add('is-popping');
                    setTimeout(() => {
                        body.classList.remove('is-popping');
                        body.classList.add('is-gone');
                        setTimeout(() => body.classList.remove('is-gone'), 2500);
                    }, 300);
                });
            });
        });
    </script>
</body>
</html>