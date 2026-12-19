// Sistem gerak bersama (pengganti motion.ts di prompt React).
// Semua animasi memakai transform/opacity dan pegas, dan menghormati prefers-reduced-motion.
import { animate, inView, stagger } from 'motion';

export const kurangiGerak = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export const PEGAS = {
    lembut: { type: 'spring', bounce: 0.25, visualDuration: 0.45 },
    kenyal: { type: 'spring', bounce: 0.45, visualDuration: 0.5 },
    cepat: { type: 'spring', bounce: 0.2, visualDuration: 0.3 },
};

/** Jalankan animasi, atau langsung lompat ke akhir kalau gerak dikurangi. */
export function gerak(el, nilai, opsi = PEGAS.lembut) {
    if (!el) return Promise.resolve();
    if (kurangiGerak()) {
        const akhir = Object.fromEntries(Object.entries(nilai).map(([k, v]) => [k, Array.isArray(v) ? v[v.length - 1] : v]));
        return animate(el, akhir, { duration: 0.01 });
    }
    return animate(el, nilai, opsi);
}

/** Percikan belah ketupat emas dari satu titik (layar). */
export function percikEmas(x, y, jumlah = 9) {
    if (kurangiGerak()) return;
    for (let i = 0; i < jumlah; i++) {
        const p = document.createElement('span');
        p.className = 'percik';
        p.style.left = `${x - 3}px`;
        p.style.top = `${y - 3}px`;
        document.body.appendChild(p);
        const sudut = (Math.PI * 2 * i) / jumlah + Math.random() * 0.5;
        const jarak = 26 + Math.random() * 34;
        animate(
            p,
            { x: [0, Math.cos(sudut) * jarak], y: [0, Math.sin(sudut) * jarak], scale: [0.4, 1.1, 0], rotate: [45, 45 + Math.random() * 180] },
            { duration: 0.7 + Math.random() * 0.25, ease: [0.22, 1, 0.36, 1] },
        ).then(() => p.remove());
    }
}

export function percikDari(el, jumlah) {
    if (!el) return;
    const r = el.getBoundingClientRect();
    percikEmas(r.left + r.width / 2, r.top + r.height / 2, jumlah);
}

/** "+5 XP" melayang naik lalu memudar. */
export function xpApung(teks, el) {
    const r = el?.getBoundingClientRect() ?? { left: window.innerWidth / 2, top: window.innerHeight / 2, width: 0, height: 0 };
    const t = document.createElement('span');
    t.className = 'xp-apung text-xl';
    t.textContent = teks;
    t.style.left = `${r.left + r.width / 2}px`;
    t.style.top = `${r.top}px`;
    document.body.appendChild(t);
    percikEmas(r.left + r.width / 2, r.top + 6, 6);
    animate(t, { x: ['-50%', '-50%'], y: [0, -56], opacity: [0, 1, 1, 0], scale: [0.7, 1.1, 1, 1] }, { duration: kurangiGerak() ? 0.6 : 1.4, ease: 'easeOut' }).then(() => t.remove());
}

/** Konfeti belah ketupat songket + kelopak bunga emas. */
export function konfeti(jumlah = 34) {
    if (kurangiGerak()) return;
    const warna = ['#e5a823', '#c8281e', '#9b1c1c', '#e8731a', '#ffd56a'];
    for (let i = 0; i < jumlah; i++) {
        const k = document.createElement('span');
        const kelopak = i % 3 === 0;
        Object.assign(k.style, {
            position: 'fixed',
            zIndex: 90,
            left: `${Math.random() * 100}vw`,
            top: '-20px',
            width: kelopak ? '10px' : '8px',
            height: kelopak ? '14px' : '8px',
            background: warna[i % warna.length],
            borderRadius: kelopak ? '60% 60% 60% 0' : '1px',
            pointerEvents: 'none',
        });
        document.body.appendChild(k);
        const geser = (Math.random() - 0.5) * 160;
        animate(
            k,
            { y: [0, window.innerHeight + 40], x: [0, geser * 0.4, geser], rotate: [0, (Math.random() - 0.5) * 720] },
            { duration: 2.2 + Math.random() * 1.6, delay: Math.random() * 0.5, ease: [0.3, 0.1, 0.4, 1] },
        ).then(() => k.remove());
    }
}

/** Riak belah ketupat pada semua .tombol. */
function pasangRiak() {
    document.addEventListener('pointerdown', (e) => {
        const b = e.target.closest('.tombol');
        if (!b || kurangiGerak()) return;
        const r = b.getBoundingClientRect();
        const s = document.createElement('span');
        s.className = 'riak';
        s.style.left = `${e.clientX - r.left}px`;
        s.style.top = `${e.clientY - r.top}px`;
        b.appendChild(s);
        setTimeout(() => s.remove(), 560);
    });
}

/** Bagian muncul saat digulir + garis ukiran menggambar dirinya sendiri. */
function pasangUngkap() {
    document.querySelectorAll('[data-ungkap-grup]').forEach((grup) => {
        inView(grup, () => {
            const anak = grup.querySelectorAll('.ungkap');
            gerak(anak, { opacity: [0, 1], y: [18, 0] }, { ...PEGAS.lembut, delay: stagger(0.08) });
        }, { amount: 0.2 });
    });
    document.querySelectorAll('.ungkap:not([data-ungkap-grup] .ungkap)').forEach((el) => {
        inView(el, () => gerak(el, { opacity: [0, 1], y: [18, 0] }), { amount: 0.2 });
    });
    document.querySelectorAll('.garis-ukir').forEach((svg) => {
        const jalur = svg.querySelectorAll('path');
        jalur.forEach((p) => p.style.setProperty('--panjang', Math.ceil(p.getTotalLength())));
        inView(svg, () => {
            animate(jalur, { strokeDashoffset: 0 }, { duration: kurangiGerak() ? 0.01 : 1.6, ease: [0.22, 1, 0.36, 1], delay: stagger(0.15) });
        }, { amount: 0.5 });
    });
}

/** Loop CSS berhenti saat tab disembunyikan. */
function pasangJeda() {
    const atur = () => document.documentElement.classList.toggle('jeda', document.hidden);
    document.addEventListener('visibilitychange', atur);
    atur();
}

/** Transisi halaman: garis emas menyapu lalu pindah. */
function pasangTransisi() {
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[data-pindah]');
        if (!a || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank' || kurangiGerak()) return;
        e.preventDefault();
        const sapu = document.getElementById('sapu-emas');
        const isi = document.getElementById('isi-halaman');
        sessionStorage.setItem('pa:arah', a.dataset.pindah);
        const arah = a.dataset.pindah === 'kiri' ? 1 : -1;
        if (sapu) animate(sapu, { scaleX: [0, 1], opacity: [1, 1] }, { duration: 0.28, ease: [0.22, 1, 0.36, 1] });
        if (isi) animate(isi, { x: [0, arah * -40], opacity: [1, 0] }, { duration: 0.22, ease: 'easeIn' });
        setTimeout(() => (window.location.href = a.href), 230);
    });
    // masuk
    const isi = document.getElementById('isi-halaman');
    const arah = sessionStorage.getItem('pa:arah');
    sessionStorage.removeItem('pa:arah');
    if (isi && arah && !kurangiGerak()) {
        animate(isi, { x: [arah === 'kiri' ? 40 : -40, 0], opacity: [0, 1] }, PEGAS.lembut);
    }
}

export function pasangGerakGlobal() {
    pasangRiak();
    pasangUngkap();
    pasangJeda();
    pasangTransisi();
}

export { animate, inView, stagger };
