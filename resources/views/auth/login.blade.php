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
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[780px] h-[780px] rounded-full border border-white/12"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[540px] h-[540px] rounded-full border border-white/8"></div>
        <div class="absolute -bottom-32 -right-24 w-96 h-96 rounded-full bg-[#B9B8C0]/15 blur-3xl"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-[#AE9E98]/20 blur-3xl"></div>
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

                {{-- 3 Kapsul Ikon Bulat (Adaptasi Referensi UI) --}}
                <div class="mt-8 space-y-3 max-w-sm">
                    <div class="flex items-center gap-3.5 p-2 pr-5 rounded-full bg-white/12 border border-white/20 backdrop-blur-md">
                        <span class="w-10 h-10 rounded-full bg-white text-[#613F27] flex items-center justify-center shrink-0 shadow-sm">
                            <i class="ri-shield-check-line text-lg"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-white">Validasi Anti-Minus</p>
                            <p class="text-[11px] text-[#DED2C9]">Transaksi atomik &amp; jejak saldo permanen</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-2 pr-5 rounded-full bg-white/12 border border-white/20 backdrop-blur-md">
                        <span class="w-10 h-10 rounded-full bg-[#9D6E48] text-white border border-white/25 flex items-center justify-center shrink-0">
                            <i class="ri-sparkling-2-line text-lg"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-white">Asisten Restock Dinamis</p>
                            <p class="text-[11px] text-[#DED2C9]">Deteksi kritis berbasis lead time pemasok</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 p-2 pr-5 rounded-full bg-white/12 border border-white/20 backdrop-blur-md">
                        <span class="w-10 h-10 rounded-full bg-[#AE9E98]/40 text-white border border-white/25 flex items-center justify-center shrink-0">
                            <i class="ri-whatsapp-line text-lg"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-white">Draf Pesanan 1-Klik</p>
                            <p class="text-[11px] text-[#DED2C9]">Otomatis dikelompokkan per pemasok</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-[#D5C6BC] pt-4 border-t border-white/15">
                <span>UMKM Andilyat Coin Laundry</span>
                <span class="tracking-widest">01 / INVENTARIS</span>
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

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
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
                </div>

                <button type="submit"
                        class="w-full mt-2 py-3 px-6 rounded-full bg-[#613F27] hover:bg-[#9D6E48] text-white text-sm font-semibold shadow-lg shadow-[#613F27]/25 flex items-center justify-center gap-2 transition cursor-pointer">
                    <span>Masuk ke Aplikasi</span>
                    <i class="ri-arrow-right-line text-base"></i>
                </button>
            </form>

            {{-- Info Akun Demo Ringkas --}}
            <div class="mt-7 p-4 rounded-2xl bg-[#F2EBE4] border border-[#E3D7CC] text-xs text-[#613F27] space-y-1">
                <p class="font-semibold flex items-center gap-1.5 text-[#4A2F1C]">
                    <i class="ri-information-line text-[#9D6E48]"></i> Akun Demo Pengujian
                </p>
                <p>Pemilik: <span class="font-mono">owner@andilyat.test</span></p>
                <p>Penjaga: <span class="font-mono">operator@andilyat.test</span></p>
                <p>Sandi: <span class="font-mono">password123</span></p>
            </div>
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
    </script>
</body>
</html>