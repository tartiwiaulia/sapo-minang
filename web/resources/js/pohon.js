// Pohon keluarga hidup: gambar pohon asli + papan nama yang tergantung di dahan.
// Gerak dibuat dari beberapa gelombang angin yang ditumpuk (tidak berulang kaku),
// embusan angin sesekali, daun berjatuhan, dan bayangan yang ikut bergerak.
import { animate } from 'motion';
import { HUBUNGAN, JALUR_KE_KODE, POSISI, BUKAN_SAPAAN } from './data/hubungan.js';
import { kurangiGerak, percikDari } from './gerak.js';

const LEBAR = 789;
const TINGGI = 977;

// Titik gantung tiap hubungan, dalam piksel gambar pohon (789 x 977).
// Kiri = pihak ibu, kanan = pihak ayah. Atas = generasi lebih tua. Akar = generasi lebih muda.
const POS = {
    // ditata ulang untuk 28 orang (papan ±140 x 66 px gambar, digantung 26 px di bawah titiknya) supaya tidak bertumpuk
    aku: [395, 700],
    // kakek-nenek di bawah atap gonjong
    nenek_ibu: [100, 146], kakek_ibu: [290, 146], kakek_ayah: [500, 146], nenek_ayah: [690, 146],
    // generasi orang tua: kiri pihak ibu, kanan pihak ayah
    saudara_lk_ibu: [130, 228], ibu: [305, 228], ayah: [488, 228], saudara_lk_ayah: [660, 228],
    istri_saudara_lk_ibu: [75, 312], saudara_pr_ibu: [215, 312], saudara_pr_ayah: [415, 312], istri_saudara_lk_ayah: [640, 312],
    suami_saudara_pr_ibu: [95, 396], mertua_lk: [322, 396], mertua_pr: [466, 396], suami_saudara_pr_ayah: [694, 396],
    // generasi kamu: sepupu di tepi, saudara kandung di tengah
    anak_saudara_lk_ibu: [70, 490], anak_saudara_pr_ibu: [205, 490], saudara_pr: [330, 490],
    saudara_lk: [462, 490], anak_saudara_pr_ayah: [590, 490], anak_saudara_lk_ayah: [722, 490],
    suami_saudara_pr: [230, 590], istri_saudara_lk: [560, 590],
    // generasi lebih muda di akar
    anak_saudara_pr: [180, 778], anak_saudara_lk: [610, 778],
    menantu: [300, 852], cucu: [490, 852],
};

const IKON = {
    // atap gonjong = satu suku (rumah gadang)
    sasuku: '<svg viewBox="0 0 16 16" class="size-3.5 shrink-0" aria-hidden="true"><path d="M1 9c1-1 1.5-3 1.2-6C4 5 5.5 6 8 6s4-1 5.8-3c-.3 3 .2 5 1.2 6M3 9v5h10V9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/></svg>',
    // daun pisang = bako (keluarga ayah, kita anak pisang)
    bako: '<svg viewBox="0 0 16 16" class="size-3.5 shrink-0" aria-hidden="true"><path d="M3 13C3 7 7 3 13 3c0 6-4 10-10 10zM3 13l6-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    // cincin = masuk lewat pernikahan
    suku_lain: '<svg viewBox="0 0 16 16" class="size-3.5 shrink-0" aria-hidden="true"><circle cx="8" cy="9.5" r="4.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6 3.5 8 2l2 1.5L8 5z" fill="currentColor"/></svg>',
};

const WARNA_DAUN = ['#7d9a3c', '#a3a83b', '#d08a2a', '#c4612a', '#e5a823'];

function induk(kode, ada) {
    const langkah = HUBUNGAN[kode].jalur.split(' > ');
    const akhir = langkah.at(-1);
    const jenis = akhir === 'suami' || akhir === 'istri' ? 'nikah' : 'darah';
    for (let i = langkah.length - 1; i >= 1; i--) {
        const k = JALUR_KE_KODE[langkah.slice(0, i).join(' > ')];
        if (k && ada.has(k)) return { induk: k, jenis };
    }
    return { induk: 'aku', jenis: langkah.length === 1 ? 'darah' : jenis };
}

function jalurGaris(dari, ke, jenis) {
    const [px, py] = POS[dari];
    const [cx, cy] = POS[ke];
    if (jenis === 'nikah') return `M${px} ${py} Q${(px + cx) / 2} ${Math.min(py, cy) - 40} ${cx} ${cy}`;
    return `M${px} ${py} Q${px} ${(py + cy) / 2} ${cx} ${cy}`;
}

export function buatPohon(ref, { onPilih } = {}) {
    const { panggung, kamera, bingkai, goyang, mahkota, bayangJatuh, bayangDasar, svg, lapisSimpul, lapisDaun } = ref;
    const ns = 'http://www.w3.org/2000/svg';
    const gGaris = svg.querySelector('[data-garis]');

    const simpul = new Map(); // kode -> { el, garis, denyut, fase }
    let anggota = [];
    let hantu = null;
    let jejak = []; // simpul perantara sementara (jalur menuju jawaban), belum disimpan
    let dipilih = null;

    // ---------- buat simpul ----------
    function buatElSimpul(kode) {
        const el = document.createElement('div');
        const [x, y] = POS[kode];
        el.style.left = `${(x / LEBAR) * 100}%`;
        el.style.top = `${(y / TINGGI) * 100}%`;
        if (kode === 'aku') {
            el.className = 'simpul aku';
            el.innerHTML = '<div class="simpul-papan" role="img" aria-label="Kamu">Kamu</div>';
        } else {
            const h = HUBUNGAN[kode];
            // yang disapa dengan nama saja ditampilkan dengan nama hubungannya di papan
            const label = BUKAN_SAPAAN.includes(h.sapaan[0]) ? h.pendek : h.sapaan[0];
            el.className = `simpul ${h.posisi}`;
            el.innerHTML = `<span class="simpul-tali"></span>
                <button type="button" class="simpul-papan" style="color:var(--warna)" aria-label="${label}, ${h.nama}, ${POSISI[h.posisi].nama}">
                    ${IKON[h.posisi]}<span class="text-arang">${label}</span>
                </button>`;
            el.querySelector('button').addEventListener('click', (e) => {
                e.stopPropagation();
                if (el.classList.contains('hantu')) return;
                onPilih?.(kode);
            });
        }
        lapisSimpul.appendChild(el);
        return el;
    }

    function buatGaris(kode, ada) {
        const { induk: dari, jenis } = induk(kode, ada);
        const d = jalurGaris(dari, kode, jenis);
        // alas gelap di bawah garis emas supaya garis tidak menyatu dengan warna kayu/daun
        const alas = document.createElementNS(ns, 'path');
        alas.setAttribute('d', d);
        alas.setAttribute('class', 'garis-alas');
        const garis = document.createElementNS(ns, 'path');
        garis.setAttribute('d', d);
        garis.setAttribute('class', 'garis-dasar');
        const denyut = document.createElementNS(ns, 'path');
        denyut.setAttribute('d', d);
        denyut.setAttribute('class', 'garis-denyut');
        denyut.style.animationDelay = `${-Math.random() * 3.6}s`;
        gGaris.append(alas, garis, denyut);
        return { alas, garis, denyut, dari };
    }

    function tumbuh(kode, info) {
        // garis menggambar dari induk ke anak, lalu papan muncul dengan pegas + pakis menggulung
        const p = info.garis;
        if (!kurangiGerak()) {
            const len = p.getTotalLength();
            p.style.strokeDasharray = `${len}`;
            p.style.strokeDashoffset = `${len}`;
            info.denyut.style.opacity = '0';
            if (info.alas) {
                info.alas.style.strokeDasharray = `${len}`;
                animate(info.alas, { strokeDashoffset: [len, 0] }, { duration: 0.9, ease: [0.22, 1, 0.36, 1] }).then(() => (info.alas.style.strokeDasharray = 'none'));
            }
            animate(p, { strokeDashoffset: [len, 0] }, { duration: 0.9, ease: [0.22, 1, 0.36, 1] }).then(() => {
                p.style.strokeDasharray = info.el.classList.contains('hantu') ? '' : 'none';
                info.denyut.style.opacity = '';
            });
            const papan = info.el.querySelector('.simpul-papan');
            papan.style.opacity = '0';
            setTimeout(() => {
                animate(papan, { scale: [0.4, 1], opacity: [0, 1], y: [-10, 0] }, { type: 'spring', bounce: 0.3, visualDuration: 0.6 });
                pakis(info.el);
            }, 700);
        }
    }

    function pakis(el) {
        const s = document.createElementNS(ns, 'svg');
        s.setAttribute('viewBox', '0 0 24 24');
        s.setAttribute('class', 'absolute -right-5 top-2 size-6 pointer-events-none');
        s.innerHTML = '<path d="M4 20c0-8 6-14 13-14 3 0 4 2 4 4 0 3-3 4-5 3-1.5-.7-1.5-2.6 0-3" fill="none" stroke="#5f8a3a" stroke-width="1.8" stroke-linecap="round"/>';
        el.appendChild(s);
        const p = s.querySelector('path');
        const len = p.getTotalLength();
        p.style.strokeDasharray = `${len}`;
        animate(p, { strokeDashoffset: [len, 0] }, { duration: 0.7, ease: 'easeOut' })
            .then(() => animate(s, { opacity: [1, 0] }, { duration: 0.6, delay: 0.4 }))
            .then(() => s.remove());
    }

    // ---------- gambar ----------
    function render({ tumbuhkan = [], tahan = new Set() } = {}) {
        const adaIsi = anggota.length > 0 || jejak.length > 0 || !!hantu;
        const target = adaIsi ? new Set(['aku', ...anggota, ...jejak, ...(hantu ? [hantu] : [])]) : new Set();
        // hapus yang tidak ada lagi
        for (const [kode, info] of simpul) {
            if (!target.has(kode)) {
                simpul.delete(kode);
                const lepas = [info.el, info.alas, info.garis, info.denyut].filter(Boolean);
                animate(lepas, { opacity: 0 }, { duration: 0.3 }).then(() => lepas.forEach((n) => n.remove()));
            }
        }
        // aku (hanya tampil kalau pohon sudah mulai terisi atau sedang pratinjau)
        if (adaIsi && !simpul.has('aku')) simpul.set('aku', { el: buatElSimpul('aku'), fase: 0 });
        // tambah / perbarui
        for (const kode of target) {
            if (kode === 'aku') continue;
            let info = simpul.get(kode);
            const adaSebelumnya = !!info;
            if (!info) {
                info = { el: buatElSimpul(kode), fase: Math.random() * Math.PI * 2, panjang: 0.7 + Math.random() * 0.6 };
                simpul.set(kode, info);
            }
            // garis selalu dihitung ulang (induk bisa berubah)
            info.alas?.remove();
            info.garis?.remove();
            info.denyut?.remove();
            Object.assign(info, buatGaris(kode, target));
            const sementara = kode === hantu || jejak.includes(kode);
            info.el.classList.toggle('hantu', sementara);
            info.el.classList.toggle('jejak', jejak.includes(kode));
            info.garis.classList.toggle('garis-bayangan', sementara);
            if (tahan.has(kode) && !adaSebelumnya) {
                // muncul nanti, saat cahaya alur sampai di simpul ini
                info.el.querySelector('.simpul-papan').style.opacity = '0';
                info.garis.style.opacity = '0';
                info.alas.style.opacity = '0';
                info.denyut.style.opacity = '0';
            } else if (!adaSebelumnya || tumbuhkan.includes(kode)) tumbuh(kode, info);
        }
        sorot(dipilih);
    }

    /** urutan simpul dari aku ke kode, lewat perantara yang punya posisi di pohon */
    function urutanJalur(kode) {
        const langkah = HUBUNGAN[kode].jalur.split(' > ');
        const urutan = ['aku'];
        for (let i = 1; i < langkah.length; i++) {
            const k = JALUR_KE_KODE[langkah.slice(0, i).join(' > ')];
            if (k && POS[k]) urutan.push(k);
        }
        urutan.push(kode);
        return urutan;
    }

    /** bingkai kamera supaya semua simpul di daftar terlihat */
    function bingkaiKe(daftar, sMaks = 1.9) {
        const w = panggung.clientWidth;
        const h = panggung.clientHeight;
        const titikLayar = daftar.map((k) => {
            const [x, y] = POS[k];
            return [bingkai.offsetLeft + (bingkai.offsetWidth * x) / LEBAR - w / 2, bingkai.offsetTop + (bingkai.offsetHeight * y) / TINGGI + 16 - h / 2];
        });
        const xs = titikLayar.map((t) => t[0]);
        const ys = titikLayar.map((t) => t[1]);
        const bw = Math.max(...xs) - Math.min(...xs) + 220;
        const bh = Math.max(...ys) - Math.min(...ys) + 160;
        const s = batasS(Math.min(sMaks, w / bw, h / bh));
        const cx = (Math.max(...xs) + Math.min(...xs)) / 2;
        const cy = (Math.max(...ys) + Math.min(...ys)) / 2;
        Object.assign(tuju, { s, x: -s * cx, y: -s * cy });
        batasGeser(tuju);
        gerakKamera();
    }

    /** cahaya emas mengalir dari aku ke jawaban; tiap simpul muncul saat dilewati */
    let idAlur = 0; // dinaikkan setiap pratinjau baru, supaya alur lama berhenti
    function alirkan(urutan, { tahan }) {
        const id = idAlur;
        const ruas = 0.42; // detik per ruas
        const kunang = document.createElementNS(ns, 'circle');
        kunang.setAttribute('r', '9');
        kunang.setAttribute('class', 'kunang-alur');
        gGaris.appendChild(kunang);
        const sisa = [];
        const tiba = (k) => {
            const info = simpul.get(k);
            if (!info) return;
            const papan = info.el.querySelector('.simpul-papan');
            if (tahan.has(k)) {
                if (info.garis) animate(info.garis, { opacity: [0, 1] }, { duration: 0.3 });
                if (info.alas) animate(info.alas, { opacity: [0, 1] }, { duration: 0.3 });
                if (info.denyut) info.denyut.style.opacity = '';
                animate(papan, { opacity: [0, 1], scale: [0.5, 1.08, 1], y: [-8, 0] }, { duration: 0.45, ease: [0.22, 1, 0.36, 1] });
            } else {
                animate(papan, { scale: [1, 1.12, 1] }, { duration: 0.4, ease: [0.22, 1, 0.36, 1] });
            }
            info.el.classList.add('menyala');
            setTimeout(() => info.el.classList.remove('menyala'), 1500);
        };
        tiba('aku');
        if (kurangiGerak()) {
            urutan.slice(1).forEach(tiba);
            kunang.remove();
            return Promise.resolve();
        }
        return urutan.slice(1).reduce((janji, ke, i) => janji.then(() => {
            if (id !== idAlur) return;
            const dari = urutan[i];
            const akhir = HUBUNGAN[ke].jalur.split(' > ').at(-1);
            const d = jalurGaris(dari, ke, akhir === 'suami' || akhir === 'istri' ? 'nikah' : 'darah');
            const jalur = document.createElementNS(ns, 'path');
            jalur.setAttribute('d', d);
            jalur.setAttribute('class', 'garis-alur');
            gGaris.insertBefore(jalur, kunang);
            sisa.push(jalur);
            const len = jalur.getTotalLength();
            jalur.style.strokeDasharray = `${len}`;
            animate(jalur, { strokeDashoffset: [len, 0] }, { duration: ruas, ease: 'easeInOut' });
            return new Promise((selesai) => {
                const t0 = performance.now();
                const langkah = (now) => {
                    const u = Math.min(1, (now - t0) / (ruas * 1000));
                    const e = u < 0.5 ? 2 * u * u : 1 - (-2 * u + 2) ** 2 / 2;
                    const pt = jalur.getPointAtLength(len * e);
                    kunang.setAttribute('cx', pt.x.toFixed(1));
                    kunang.setAttribute('cy', pt.y.toFixed(1));
                    if (u < 1) requestAnimationFrame(langkah);
                    else {
                        tiba(ke);
                        selesai();
                    }
                };
                requestAnimationFrame(langkah);
            });
        }), Promise.resolve()).then(() => {
            animate(kunang, { opacity: 0, r: 22 }, { duration: 0.5 }).then(() => kunang.remove());
            setTimeout(() => sisa.forEach((j) => animate(j, { opacity: 0 }, { duration: 0.8 }).then(() => j.remove())), 900);
        });
    }

    function sorot(kode) {
        dipilih = kode;
        for (const [k, info] of simpul) info.el.classList.toggle('dipilih', k === kode);
    }

    // ---------- angin ----------
    let t0 = performance.now();
    let embusan = 0; // 0..1
    let embusanBerikut = 8 + Math.random() * 10;
    let jalan = true;
    let terlihat = true;
    let rafId = null;

    let tLalu = performance.now();
    function langkahAngin(now) {
        const t = (now - t0) / 1000;
        langkahKamera(Math.min(0.05, (now - tLalu) / 1000));
        tLalu = now;
        // embusan angin sesekali: naik pelan, turun pelan
        if (t > embusanBerikut) {
            const u = t - embusanBerikut;
            embusan = u < 1.6 ? Math.sin((u / 1.6) * (Math.PI / 2)) : Math.max(0, 1 - (u - 1.6) / 2.4);
            if (u > 4) {
                embusan = 0;
                embusanBerikut = t + 14 + Math.random() * 12;
            }
            if (u < 0.05) for (let i = 0; i < 3; i++) setTimeout(jatuhkanDaun, i * 380);
        }
        const dasar = 0.62 * Math.sin(t * 0.55) + 0.28 * Math.sin(t * 1.27 + 1.3) + 0.1 * Math.sin(t * 2.9 + 0.4);
        const sudut = dasar * (0.7 + embusan * 1.3) + embusan * 0.7; // derajat
        const desir = Math.sin(t * 2.3) * (0.6 + embusan * 1.2);

        goyang.style.transform = `skewX(${sudut.toFixed(3)}deg)`;
        mahkota.style.transform = `translateX(${(desir + sudut * 1.1).toFixed(2)}px) rotate(${(sudut * 0.35).toFixed(3)}deg)`;
        bayangJatuh.style.transform = `skewX(${(-52 - sudut * 2.4).toFixed(2)}deg) scaleY(.2)`;
        bayangDasar.style.transform = `translateX(${(-sudut * 3).toFixed(2)}px) scaleX(${(1 + Math.abs(sudut) * 0.02).toFixed(3)})`;

        for (const [kode, info] of simpul) {
            if (kode === 'aku') continue;
            const ayun = -sudut * 2 * info.panjang + Math.sin(t * 1.25 + info.fase) * (0.8 + embusan * 2);
            const naik = Math.sin(t * 0.9 + info.fase) * 1.2;
            info.el.style.transform = `translate(-50%, ${naik.toFixed(2)}px) skewX(${(-sudut).toFixed(3)}deg) rotate(${ayun.toFixed(2)}deg)`;
        }
        rafId = jalan && terlihat && !document.hidden ? requestAnimationFrame(langkahAngin) : null;
    }

    function mulai() {
        if (kurangiGerak() || rafId) return;
        tLalu = performance.now();
        rafId = requestAnimationFrame(langkahAngin);
    }

    // daun jatuh (maks 7 sekaligus)
    let jumlahDaun = 0;
    function jatuhkanDaun() {
        if (kurangiGerak() || document.hidden || !terlihat || jumlahDaun >= 7) return;
        jumlahDaun++;
        const lebar = bingkai.clientWidth;
        const tinggi = bingkai.clientHeight;
        const x0 = (140 + Math.random() * 510) / LEBAR * lebar;
        const y0 = (90 + Math.random() * 380) / TINGGI * tinggi;
        const yAkhir = (0.86 + Math.random() * 0.06) * tinggi;
        const warna = WARNA_DAUN[Math.floor(Math.random() * WARNA_DAUN.length)];
        const d = document.createElement('div');
        d.className = 'daun';
        d.style.left = `${x0}px`;
        d.style.top = `${y0}px`;
        d.innerHTML = `<svg viewBox="0 0 20 20" class="size-full"><path d="M2 18C2 9 8 3 18 2c-1 9-7 16-16 16z" fill="${warna}"/><path d="M2 18 12 8" stroke="#5b3519" stroke-width=".8" opacity=".5"/></svg>`;
        lapisDaun.appendChild(d);
        const ayun = 20 + Math.random() * 30;
        const arah = Math.random() < 0.5 ? -1 : 1;
        const durasi = 6 + Math.random() * 3;
        animate(
            d,
            {
                x: [0, arah * ayun, -arah * ayun * 0.4, arah * ayun * 0.8, arah * ayun * 1.4],
                y: [0, (yAkhir - y0) * 0.25, (yAkhir - y0) * 0.5, (yAkhir - y0) * 0.78, yAkhir - y0],
                rotate: [0, arah * 70, -arah * 30, arah * 120, arah * 160],
                opacity: [0, 1, 1, 1, 0.9],
            },
            { duration: durasi, ease: 'linear' },
        )
            .then(() => animate(d, { opacity: 0 }, { duration: 1.2, delay: 0.6 }))
            .then(() => {
                d.remove();
                jumlahDaun--;
            });
    }
    let tDaun = null;
    function jadwalDaun() {
        tDaun = setTimeout(() => {
            jatuhkanDaun();
            jadwalDaun();
        }, 2600 + Math.random() * 3200);
    }

    // berhenti saat tidak terlihat
    const io = new IntersectionObserver(([e]) => {
        terlihat = e.isIntersecting;
        if (terlihat) mulai();
    });
    io.observe(panggung);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) mulai();
    });

    // ---------- kamera: geser, cubit, gulir (halus, mengejar target) ----------
    const kam = { x: 0, y: 0, s: 1 };
    const tuju = { x: 0, y: 0, s: 1 };
    const S_MIN = 0.85;
    const S_MAKS = 2.6;
    const batasS = (s) => Math.min(S_MAKS, Math.max(S_MIN, s));
    function batasGeser(o) {
        const w = panggung.clientWidth;
        const h = panggung.clientHeight;
        const mx = Math.max(0, (o.s - 0.6) * w * 0.5);
        const my = Math.max(0, (o.s - 0.6) * h * 0.5);
        o.x = Math.min(mx, Math.max(-mx, o.x));
        o.y = Math.min(my, Math.max(-my, o.y));
    }
    const terapkanKamera = () => (kamera.style.transform = `translate3d(${kam.x.toFixed(2)}px, ${kam.y.toFixed(2)}px, 0) scale(${kam.s.toFixed(4)})`);
    // selama kamera bergerak, lapisan dijadikan satu tekstur GPU (tidak digambar ulang tiap frame);
    // setelah diam, will-change dilepas supaya browser menggambar ulang dengan tajam
    let tDiam = null;
    function tandaiBergerak() {
        if (!kamera.style.willChange) kamera.style.willChange = 'transform';
        clearTimeout(tDiam);
    }
    function tandaiDiam() {
        clearTimeout(tDiam);
        tDiam = setTimeout(() => (kamera.style.willChange = ''), 180);
    }
    let langsung = false; // saat digeser, kamera menempel ke jari tanpa mengejar
    function langkahKamera(dt) {
        const k = 1 - Math.exp(-dt * 20);
        let gerakLagi = false;
        for (const c of ['x', 'y', 's']) {
            const beda = tuju[c] - kam[c];
            if (Math.abs(beda) > (c === 's' ? 0.0005 : 0.05)) {
                kam[c] += langsung && c !== 's' ? beda : beda * k;
                gerakLagi = true;
            } else kam[c] = tuju[c];
        }
        terapkanKamera();
        if (gerakLagi) tandaiBergerak();
        else if (kamera.style.willChange) tandaiDiam();
        return gerakLagi;
    }
    // kalau loop angin berhenti (gerak dikurangi), kamera tetap jalan lewat loop kecil ini
    let rafKam = null;
    let tKamLalu = 0;
    function gerakKamera() {
        if (kurangiGerak()) {
            Object.assign(kam, tuju);
            return terapkanKamera();
        }
        if (rafId || rafKam) return; // loop angin sudah mengurus kamera
        tKamLalu = performance.now();
        const jalan = (now) => {
            const lagi = langkahKamera(Math.min(0.05, (now - tKamLalu) / 1000));
            tKamLalu = now;
            rafKam = lagi && !rafId ? requestAnimationFrame(jalan) : null;
        };
        rafKam = requestAnimationFrame(jalan);
    }
    /** perbesar ke titik layar (cx, cy) relatif pusat panggung */
    function zoomKe(sBaru, cx = 0, cy = 0) {
        sBaru = batasS(sBaru);
        const px = (cx - tuju.x) / tuju.s;
        const py = (cy - tuju.y) / tuju.s;
        tuju.s = sBaru;
        tuju.x = cx - sBaru * px;
        tuju.y = cy - sBaru * py;
        if (sBaru <= 1.001) Object.assign(tuju, { x: tuju.x * 0.6, y: tuju.y * 0.6 });
        batasGeser(tuju);
        gerakKamera();
    }
    const relatifPusat = (e) => {
        const r = panggung.getBoundingClientRect();
        return [e.clientX - r.left - r.width / 2, e.clientY - r.top - r.height / 2];
    };
    /** arahkan kamera ke satu simpul (dipakai saat anggota baru muncul) */
    function fokus(kode, s = 1.75) {
        const [x, y] = POS[kode] ?? POS.aku;
        const px = bingkai.offsetLeft + (bingkai.offsetWidth * x) / LEBAR - panggung.clientWidth / 2;
        const py = bingkai.offsetTop + (bingkai.offsetHeight * y) / TINGGI + 22 - panggung.clientHeight / 2;
        tuju.s = batasS(s);
        tuju.x = -tuju.s * px;
        tuju.y = -tuju.s * py;
        batasGeser(tuju);
        gerakKamera();
    }
    function aturUlangKamera() {
        Object.assign(tuju, { x: 0, y: 0, s: 1 });
        gerakKamera();
    }

    const titik = new Map();
    let awalCubit = null;
    let geserAwal = null;
    let bergeser = false;

    panggung.addEventListener('pointerdown', (e) => {
        if (e.target.closest('button, a, [data-kontrol]')) return;
        panggung.setPointerCapture(e.pointerId);
        titik.set(e.pointerId, { x: e.clientX, y: e.clientY });
        bergeser = false;
        if (titik.size === 1) geserAwal = { x: e.clientX, y: e.clientY, tx: tuju.x, ty: tuju.y };
        langsung = true;
        if (titik.size === 2) {
            const [a, b] = [...titik.values()];
            awalCubit = { jarak: Math.hypot(a.x - b.x, a.y - b.y), s: tuju.s };
        }
        panggung.classList.add('menggeser');
    });
    panggung.addEventListener('pointermove', (e) => {
        if (!titik.has(e.pointerId)) return;
        titik.set(e.pointerId, { x: e.clientX, y: e.clientY });
        if (titik.size === 2 && awalCubit) {
            const [a, b] = [...titik.values()];
            const r = panggung.getBoundingClientRect();
            zoomKe(awalCubit.s * (Math.hypot(a.x - b.x, a.y - b.y) / awalCubit.jarak), (a.x + b.x) / 2 - r.left - r.width / 2, (a.y + b.y) / 2 - r.top - r.height / 2);
            bergeser = true;
        } else if (titik.size === 1 && geserAwal) {
            const dx = e.clientX - geserAwal.x;
            const dy = e.clientY - geserAwal.y;
            if (Math.abs(dx) + Math.abs(dy) > 4) bergeser = true;
            if (!bergeser) return;
            tuju.x = geserAwal.tx + dx;
            tuju.y = geserAwal.ty + dy;
            batasGeser(tuju);
            gerakKamera();
        }
    });
    const lepas = (e) => {
        titik.delete(e.pointerId);
        if (titik.size < 2) awalCubit = null;
        if (titik.size === 1) {
            const [a] = [...titik.values()];
            geserAwal = { x: a.x, y: a.y, tx: tuju.x, ty: tuju.y };
        }
        if (titik.size === 0) {
            langsung = false;
            panggung.classList.remove('menggeser');
            if (!bergeser && !e.target.closest('button')) onPilih?.(null);
        }
    };
    panggung.addEventListener('pointerup', lepas);
    panggung.addEventListener('pointercancel', lepas);
    panggung.addEventListener('wheel', (e) => {
        e.preventDefault();
        const [cx, cy] = relatifPusat(e);
        // trackpad mengirim deltaY kecil dan sering, mouse mengirim ~100 per klik roda
        const d = e.deltaMode === 1 ? e.deltaY * 33 : e.deltaY;
        zoomKe(tuju.s * Math.exp(-Math.max(-160, Math.min(160, d)) * (e.ctrlKey ? 0.01 : 0.003)), cx, cy);
    }, { passive: false });
    panggung.addEventListener('dblclick', (e) => {
        if (e.target.closest('button, [data-kontrol]')) return;
        aturUlangKamera();
    });

    // mulai
    render();
    mulai();
    jadwalDaun();
    setTimeout(jatuhkanDaun, 900);

    return {
        setAnggota(list) {
            anggota = list.filter((k) => POS[k]);
            if (hantu && anggota.includes(hantu)) hantu = null;
            render();
        },
        /** tampilkan simpul hantu dan nyalakan jalurnya (pohon belum berubah) */
        pratinjau(kode) {
            if (!POS[kode] || !HUBUNGAN[kode]) {
                if (hantu || jejak.length) {
                    idAlur++;
                    hantu = null;
                    jejak = [];
                    render();
                }
                return;
            }
            idAlur++;
            const urutan = urutanJalur(kode);
            const baru = urutan.filter((k) => k !== 'aku' && !anggota.includes(k) && !simpul.has(k));
            hantu = anggota.includes(kode) ? null : kode;
            jejak = urutan.filter((k) => k !== 'aku' && k !== kode && !anggota.includes(k));
            render({ tahan: new Set(baru) });
            bingkaiKe(urutan);
            const id = idAlur;
            setTimeout(() => {
                if (id !== idAlur) return;
                alirkan(urutan, { tahan: new Set(baru) }).then(() => {
                    if (id === idAlur) setTimeout(() => id === idAlur && fokus(kode, Math.max(tuju.s, 1.55)), 350);
                });
            }, 280);
        },
        fokus,
        zoom: (faktor) => zoomKe(tuju.s * faktor),
        aturUlangKamera,
        hapusPratinjau() {
            if (!hantu && !jejak.length) return;
            idAlur++;
            hantu = null;
            jejak = [];
            render();
        },
        /** hantu menjadi padat + percikan emas */
        simpan(kode) {
            hantu = null;
            jejak = [];
            if (!anggota.includes(kode)) anggota = [...anggota, kode];
            render();
            const info = simpul.get(kode);
            if (info) {
                info.garis.style.strokeDasharray = 'none';
                const papan = info.el.querySelector('.simpul-papan');
                animate(papan, { scale: [1, 1.18, 1] }, { duration: 0.6, ease: [0.22, 1, 0.36, 1] });
                percikDari(papan, 10);
            }
            return info?.el.querySelector('.simpul-papan');
        },
        sorot,
        elemen: (kode) => simpul.get(kode)?.el.querySelector('.simpul-papan'),
        ukurUlang(reset = true) {
            if (reset) {
                Object.assign(kam, { x: 0, y: 0, s: 1 });
                Object.assign(tuju, kam);
            } else {
                batasGeser(tuju);
                batasGeser(kam);
            }
            terapkanKamera();
        },
        hentikan() {
            jalan = false;
            clearTimeout(tDaun);
            io.disconnect();
        },
    };
}
