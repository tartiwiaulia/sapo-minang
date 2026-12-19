// Beranda: tirai songket, parallax Bukit Barisan, judul ditenun, jejak benang emas.
import { animate, stagger } from 'motion';
import { gerak, kurangiGerak } from './gerak.js';

export function beranda() {
    return {
        tiraiTerbuka: false,
        init() {
            this.bukaTirai();
            this.$nextTick(() => {
                this.tenunJudul();
                this.pasangParallax();
                this.pasangJejak();
            });
        },
        bukaTirai() {
            const sudah = sessionStorage.getItem('sm:tirai');
            const kiri = this.$refs.tiraiKiri;
            const kanan = this.$refs.tiraiKanan;
            if (sudah || kurangiGerak() || !kiri) {
                this.tiraiTerbuka = true;
                return;
            }
            sessionStorage.setItem('sm:tirai', '1');
            animate(this.$refs.kilauTirai, { x: ['-100%', '100%'] }, { duration: 0.6, ease: 'easeInOut' });
            setTimeout(() => {
                animate(kiri, { x: '-101%' }, { duration: 1.1, ease: [0.65, 0, 0.35, 1] });
                animate(kanan, { x: '101%' }, { duration: 1.1, ease: [0.65, 0, 0.35, 1] }).then(() => (this.tiraiTerbuka = true));
            }, 450);
        },
        tenunJudul() {
            const huruf = this.$el.querySelectorAll('[data-huruf]');
            gerak(huruf, { opacity: [0, 1], y: [18, 0], rotateX: [55, 0] }, { duration: 0.9, ease: [0.22, 1, 0.36, 1], delay: stagger(0.04, { startDelay: sessionStorage.getItem('sm:tirai') ? 0.9 : 0.1 }) });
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
