// Animasi count-up untuk angka pada kartu KPI dashboard.
// Murni tambahan: markup Blade tidak diubah, angka akhir tetap sama dari server.
document.addEventListener('DOMContentLoaded', () => {
    // Hormati pengaturan "reduce motion" milik pengguna.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const targets = document.querySelectorAll('main > .grid > .bg-white p.text-3xl');

    targets.forEach((el) => {
        const raw = el.textContent.trim();
        // Hanya animasikan bilangan bulat murni (mis. "6"); selain itu biarkan.
        if (!/^\d+$/.test(raw)) return;

        const end = parseInt(raw, 10);
        if (end === 0) return;

        const duration = 900; // ms
        const start = performance.now();
        el.textContent = '0';

        const tick = (now) => {
            const t = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3); // ease-out cubic
            el.textContent = String(Math.round(end * eased));
            if (t < 1) requestAnimationFrame(tick);
            else el.textContent = String(end); // pastikan nilai akhir tepat
        };

        requestAnimationFrame(tick);
    });
});

// Anti klik-ganda: kunci form POST setelah dikirim + tampilkan spinner pada tombol.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[method="POST" i]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            // Batal jika validasi/konfirmasi (confirm) sudah menghentikan pengiriman.
            if (e.defaultPrevented) return;

            if (form.dataset.submitting === '1') {
                e.preventDefault(); // klik kedua diabaikan
                return;
            }
            form.dataset.submitting = '1';
            form.querySelectorAll('button[type="submit"]').forEach((b) => b.classList.add('is-submitting'));
        });
    });

    // Jika pengguna menekan tombol "Kembali" browser, pulihkan keadaan form.
    window.addEventListener('pageshow', (ev) => {
        if (!ev.persisted) return;
        document.querySelectorAll('form[data-submitting]').forEach((f) => delete f.dataset.submitting);
        document.querySelectorAll('.is-submitting').forEach((b) => b.classList.remove('is-submitting'));
    });

    // Notifikasi sukses hilang otomatis setelah 4 detik (pesan error tetap tampil).
    document.querySelectorAll('main > .mb-5.bg-emerald-50').forEach((el) => {
        setTimeout(() => {
            el.classList.add('flash-leaving');
            setTimeout(() => el.remove(), 450);
        }, 4000);
    });
});
