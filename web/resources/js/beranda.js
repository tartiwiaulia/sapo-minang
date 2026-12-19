// Beranda: tirai songket, parallax Bukit Barisan, judul ditenun, jejak benang emas.
import { animate, stagger } from 'motion';
import { gerak, kurangiGerak } from './gerak.js';

export function beranda() {
    return {
        tiraiTerbuka: false,
        init() {
            const pakaiTirai = this.bukaTirai();
            this.$nextTick(() => {
                this.pasangParallax();
                // animasi judul dan jejak benang menunggu tirai terbuka, supaya tirai bergerak mulus
                const lanjut = () => {
                    this.tenunJudul(pakaiTirai);
                    this.pasangJejak();
                };
                pakaiTirai ? pakaiTirai.then(lanjut) : lanjut();
            });
        },
        /** Buka tirai sekali per sesi. Mengembalikan Promise yang selesai saat tirai terbuka (null kalau tanpa tirai). */
        bukaTirai() {
            const kiri = this.$refs.tiraiKiri;
            const kanan = this.$refs.tiraiKanan;
            if (sessionStorage.getItem('sm:tirai') || kurangiGerak() || !kiri) {
                this.tiraiTerbuka = true;
                return null;
            }
            sessionStorage.setItem('sm:tirai', '1');
            const siap = Promise.race([
                Promise.all([
                    document.fonts?.ready ?? Promise.resolve(),
                    new Promise((r) => (document.readyState === 'complete' ? r() : addEventListener('load', r, { once: true }))),
                    // gambar hero di-decode dulu, supaya tidak ada jeda saat halaman tersingkap
                    ...[...this.$el.querySelectorAll('section img')].slice(0, 12).map((img) => img.decode?.().catch(() => {})),
                ]),
                new Promise((r) => setTimeout(r, 1200)),
            ]);
            return siap.then(
                () =>
                    new Promise((selesai) => {
                        // dua frame kosong dulu supaya browser selesai melukis halaman, lalu transisi CSS (berjalan di GPU)
                        requestAnimationFrame(() =>
                            requestAnimationFrame(() => {
                                kiri.classList.add('tirai-buka');
                                kanan.classList.add('tirai-buka');
                                kanan.addEventListener(
                                    'transitionend',
                                    () => {
                                        this.tiraiTerbuka = true;
                                        selesai();
                                    },
                                    { once: true },
                                );
                                setTimeout(() => {
                                    this.tiraiTerbuka = true;
                                    selesai();
                                }, 1700);
                            }),
                        );
                    }),
            );
        },
        tenunJudul(setelahTirai) {
            const huruf = this.$el.querySelectorAll('[data-huruf]');
            gerak(huruf, { opacity: [0, 1], y: [18, 0], rotateX: [55, 0] }, { duration: 0.6, ease: [0.22, 1, 0.36, 1], delay: stagger(0.03, { startDelay: setelahTirai ? 0 : 0.05 }) });
        },
        pasangParallax() {
            if (kurangiGerak()) return;
            const lapis = [...this.$el.querySelectorAll('[data-kedalaman]')];
            let mx = 0;
            let my = 0;
            let tx = 0;
            let ty = 0;
            let raf = null;
            const jalan = () => {
                tx += (mx - tx) * 0.06;
                ty += (my - ty) * 0.06;
                const gulir = window.scrollY;
                for (const el of lapis) {
                    const d = +el.dataset.kedalaman;
                    el.style.transform = `translate3d(${(tx * d).toFixed(2)}px, ${(ty * d * 0.5 + gulir * d * 0.04).toFixed(2)}px, 0)`;
                }
                raf = Math.abs(mx - tx) + Math.abs(my - ty) > 0.05 ? requestAnimationFrame(jalan) : null;
            };
            const picu = () => {
                if (!raf) raf = requestAnimationFrame(jalan);
            };
            window.addEventListener('pointermove', (e) => {
                mx = (e.clientX / window.innerWidth - 0.5) * 24;
                my = (e.clientY / window.innerHeight - 0.5) * 16;
                picu();
            });
            window.addEventListener('scroll', picu, { passive: true });
        },
        pasangJejak() {
            const kanvas = this.$refs.jejak;
            if (!kanvas || kurangiGerak() || !window.matchMedia('(pointer: fine)').matches) return;
            const ctx = kanvas.getContext('2d');
            const titik = [];
            const ukur = () => {
                const r = kanvas.getBoundingClientRect();
                kanvas.width = r.width * devicePixelRatio;
                kanvas.height = r.height * devicePixelRatio;
                ctx.setTransform(devicePixelRatio, 0, 0, devicePixelRatio, 0, 0);
            };
            ukur();
            window.addEventListener('resize', ukur);
            kanvas.parentElement.addEventListener('pointermove', (e) => {
                const r = kanvas.getBoundingClientRect();
                titik.push({ x: e.clientX - r.left, y: e.clientY - r.top, umur: 1 });
                if (titik.length > 28) titik.shift();
            });
            const gambar = () => {
                ctx.clearRect(0, 0, kanvas.width, kanvas.height);
                for (let i = 1; i < titik.length; i++) {
                    const a = titik[i - 1];
                    const b = titik[i];
                    b.umur *= 0.94;
                    ctx.strokeStyle = `rgba(229,168,35,${(b.umur * 0.55).toFixed(3)})`;
                    ctx.lineWidth = 1.6 * b.umur;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();
                }
                while (titik.length && titik[0].umur < 0.03) titik.shift();
                if (!document.hidden) requestAnimationFrame(gambar);
                else document.addEventListener('visibilitychange', () => requestAnimationFrame(gambar), { once: true });
            };
            requestAnimationFrame(gambar);
        },
    };
}

/**
 * Etek: pemandu. Berganti pose dengan transisi singkat (diam <-> melambai),
 * mengambang pelan, suntiang berkilau, melambai saat disentuh atau sesekali.
 * Pose tambahan (menunjuk, berpikir, senang) tinggal ditambah ke POSE.
 */
const POSE = {
    diam: '/img/etek.webp',
    lambai: '/img/etek-lambai.webp',
};

export function etek(opsi = {}) {
    let tLambai = null;
    return {
        pose: 'diam',
        gelembung: false,
        teks: opsi.teks ?? 'Mau manggil siapa hari ini?',
        POSE,
        init() {
            Object.values(POSE).forEach((src) => (new Image().src = src)); // muat lebih dulu supaya ganti pose mulus
            if (opsi.sapa !== false) setTimeout(() => this.lambai(), opsi.jeda ?? 1800);
            if (opsi.sesekali !== false && !kurangiGerak()) {
                const ulang = () => {
                    tLambai = setTimeout(() => {
                        if (!document.hidden) this.lambai(false);
                        ulang();
                    }, 9000 + Math.random() * 6000);
                };
                ulang();
            }
        },
        lambai(denganGelembung = true) {
            if (this.pose === 'lambai') return;
            this.pose = 'lambai';
            if (denganGelembung) this.gelembung = true;
            const badan = this.$refs.badan;
            if (badan && !kurangiGerak()) animate(badan, { y: [0, -8, 0], rotate: [0, -1.5, 1, 0] }, { duration: 1.1, ease: [0.37, 0, 0.63, 1] });
            if (this.$refs.gelembungEl && denganGelembung) gerak(this.$refs.gelembungEl, { scale: [0.85, 1], opacity: [0, 1], y: [6, 0] }, { duration: 0.6, ease: [0.22, 1, 0.36, 1] });
            setTimeout(() => (this.pose = 'diam'), 1900);
            setTimeout(() => (this.gelembung = false), 3200);
        },
        destroy() {
            clearTimeout(tLambai);
        },
    };
}

/**
 * Demo "Cara kerjanya" di beranda: 4 langkah berganti sendiri (berhenti saat disorot mouse).
 * Langkah 1 mengetik, 2 menyalakan jalur, 3 membalik kartu, 4 menumbuhkan simpul di pohon kecil.
 */
const DURASI_LANGKAH = [3200, 3000, 3600, 3400];
const KALIMAT_DEMO = 'suami etek dari pihak ibu aku panggil apa?';

export function caraKerja() {
    let tAkhir = 0;
    let sisa = DURASI_LANGKAH[0];
    let raf = null;
    let timer = [];
    return {
        langkah: 0,
        progres: 0,
        jeda: false,
        ketikan: '',
        nyala: -1,
        dibalik: false,
        tumbuh: false,
        init() {
            // mulai hanya saat bagian ini terlihat
            const io = new IntersectionObserver(([e]) => {
                if (e.isIntersecting && !raf) this.mulaiLangkah(this.langkah);
                else if (!e.isIntersecting) this.berhenti();
            }, { threshold: 0.25 });
            io.observe(this.$el);
        },
        berhenti() {
            cancelAnimationFrame(raf);
            raf = null;
            timer.forEach(clearTimeout);
            timer = [];
        },
        pilih(i) {
            this.berhenti();
            this.mulaiLangkah(i);
        },
        mulaiLangkah(i) {
            this.berhenti();
            this.langkah = i;
            this.progres = 0;
            sisa = DURASI_LANGKAH[i];
            this.jalankanIsi(i);
            let tLalu = performance.now();
            const jalan = (now) => {
                if (!this.jeda) sisa -= now - tLalu;
                tLalu = now;
                this.progres = Math.min(1, 1 - sisa / DURASI_LANGKAH[i]);
                if (sisa <= 0) return this.mulaiLangkah((i + 1) % 4);
                raf = requestAnimationFrame(jalan);
            };
            raf = requestAnimationFrame(jalan);
        },
        nanti(fn, ms) {
            timer.push(setTimeout(fn, kurangiGerak() ? 0 : ms));
        },
        jalankanIsi(i) {
            if (i === 0) {
                this.ketikan = '';
                [...KALIMAT_DEMO].forEach((_, k) => this.nanti(() => (this.ketikan = KALIMAT_DEMO.slice(0, k + 1)), 300 + k * 45));
            }
            if (i === 1) {
                this.nyala = -1;
                [0, 1, 2, 3].forEach((k) => this.nanti(() => (this.nyala = k), 250 + k * 380));
            }
            if (i === 2) {
                this.dibalik = false;
                this.nanti(() => (this.dibalik = true), 1500);
            }
            if (i === 3) {
                this.tumbuh = false;
                this.nanti(() => this.alirkanKunang(), 300);
            }
        },
        alirkanKunang() {
            const jalur = this.$refs.jalurDemo;
            const kunang = this.$refs.kunangDemo;
            if (!jalur || !kunang) return (this.tumbuh = true);
            const len = jalur.getTotalLength();
            const t0 = performance.now();
            const lama = kurangiGerak() ? 1 : 1400;
            kunang.setAttribute('opacity', '1');
            const f = (now) => {
                const u = Math.min(1, (now - t0) / lama);
                const e = u < 0.5 ? 2 * u * u : 1 - (-2 * u + 2) ** 2 / 2;
                const pt = jalur.getPointAtLength(len * e);
                kunang.setAttribute('cx', pt.x.toFixed(1));
                kunang.setAttribute('cy', pt.y.toFixed(1));
                if (u > 0.72) this.tumbuh = true;
                if (u < 1) requestAnimationFrame(f);
                else animate(kunang, { opacity: 0 }, { duration: 0.5 });
            };
            requestAnimationFrame(f);
        },
        destroy() {
            this.berhenti();
        },
    };
}

