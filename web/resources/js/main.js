import { tantangTeman, tantanganDariUrl } from './bagikan.js';

const kabari = (pesan) => pesan && window.dispatchEvent(new CustomEvent('kabar', { detail: pesan }));
// Tab Main: Tebak Sapaan dan Sopan atau Tidak?
// Keduanya punya 3 tingkat (Mudah/Sedang/Sulit), 3 nyawa, kombo, bintang, dan hadiah XP.
import { animate } from 'motion';
import { percikDari, kurangiGerak, konfeti } from './gerak.js';
import { KALIMAT_SOPAN } from './mock/sopan.js';
import { LABEL_NADA } from './mock/ai.js';
import { HUBUNGAN, POSISI, BUKAN_SAPAAN } from './data/hubungan.js';
import { TINGKAT_NAMA } from './akun.js';

const acak = (arr) => arr.map((x) => [Math.random(), x]).sort((a, b) => a[0] - b[0]).map((x) => x[1]);
const ambil = (arr) => arr[Math.floor(Math.random() * arr.length)];

// ================= TEBAK SAPAAN =================
export const ATURAN_TEBAK = {
    mudah: { soal: 8, detik: 15, xp: 3, ket: 'Keluarga inti dan saudara ibu' },
    sedang: { soal: 10, detik: 11, xp: 5, ket: 'Ditambah bako, sumando, dan posisi suku' },
    sulit: { soal: 12, detik: 8, xp: 8, ket: 'Semua hubungan, kebalikan, dan peran adat' },
};

const KELOMPOK = {
    mudah: ['ibu', 'ayah', 'saudara_lk', 'saudara_pr', 'saudara_lk_ibu', 'saudara_pr_ibu', 'kakek_ibu', 'anak_saudara_pr'],
    sedang: ['saudara_pr_ayah', 'saudara_lk_ayah', 'suami_saudara_pr_ibu', 'suami_saudara_pr', 'nenek_ayah', 'kakek_ayah', 'anak_saudara_lk', 'anak_saudara_pr_ibu'],
    sulit: ['suami_saudara_pr_ayah', 'istri_saudara_lk', 'anak_saudara_lk_ibu', 'anak_saudara_pr_ayah'],
};
// hubungan berstatus "Perlu revisi" (istri mamak, nenek dari ibu) tidak dipakai sebagai jawaban
const BISA = Object.keys(HUBUNGAN).filter((k) => !HUBUNGAN[k].revisi);
for (const t of Object.keys(KELOMPOK)) KELOMPOK[t] = KELOMPOK[t].filter((k) => BISA.includes(k));
const sapaanJelas = (k) => HUBUNGAN[k].sapaan.filter((s) => !BUKAN_SAPAAN.includes(s));
const SEMUA_SAPAAN = [...new Set(BISA.flatMap(sapaanJelas))];
// sapaan yang hanya dimiliki satu hubungan (aman untuk soal kebalikan)
const PEMILIK = {};
for (const k of BISA) for (const s of sapaanJelas(k)) (PEMILIK[s] ??= []).push(k);
const UNIK = Object.entries(PEMILIK).filter(([, v]) => v.length === 1).map(([s, [k]]) => ({ s, k }));

// istilah adat (dari tab AI 2 Tabel B, Q03–Q06)
const ISTILAH = [
    { soal: 'Suami etek yang menikah masuk ke kaum ibumu disebut…', benar: 'Urang Sumando', salah: ['Mamak', 'Anak Pisang', 'Kamanakan'], jelas: 'Ia menikah masuk ke kaum ibu, jadi disebut urang sumando.', kode: 'suami_saudara_pr_ibu' },
    { soal: 'Keluarga besar dari pihak ayah disebut…', benar: 'Bako', salah: ['Kaum', 'Sumando', 'Kamanakan'], jelas: 'Keluarga ayah disebut bako, dan kamu anak pisang bagi mereka.', kode: 'saudara_pr_ayah' },
    { soal: 'Kamu adalah ____ bagi keluarga ayahmu.', benar: 'Anak Pisang', salah: ['Kamanakan', 'Urang Sumando', 'Mamak'], jelas: 'Bagi keluarga ayah (bako), kamu disebut anak pisang.', kode: 'ayah' },
    { soal: 'Anak saudara perempuan, yang dibimbing mamaknya, disebut…', benar: 'Kamanakan', salah: ['Anak Pisang', 'Sumando', 'Bako'], jelas: 'Anak saudara perempuan satu suku dengan mamaknya, jadi ia kamanakan.', kode: 'anak_saudara_pr' },
    { soal: 'Saudara perempuan ayah juga disebut…', benar: 'Induak Bako', salah: ['Mintuo', 'Mamak', 'Etek Kandung'], jelas: 'Saudara perempuan ayah disebut induak bako.', kode: 'saudara_pr_ayah' },
];

function soalSapaan(k) {
    const h = HUBUNGAN[k];
    // hubungan yang disapa dengan nama saja (kamanakan, anak pisang) diberi soal posisi suku
    if (!sapaanJelas(k).length) return soalPosisi(k);
    const benar = ambil(sapaanJelas(k).slice(0, 2));
    const salah = acak(SEMUA_SAPAAN.filter((s) => !h.sapaan.includes(s))).slice(0, 3);
    const tanya = ambil([`${h.nama} kamu panggil apa?`, `Bagaimana kamu menyapa ${h.nama.toLowerCase()}?`, `Sapaan untuk ${h.nama.toLowerCase()} adalah…`]);
    return { jenis: 'Sapaan', soal: tanya, benar, salah, kode: k, jelas: `${h.nama}: ${sapaanJelas(k).join(', ')}. ${h.catatan ?? ''}`.trim() };
}

function soalKebalikan(tingkat) {
    const kandidat = UNIK.filter(({ k }) => tingkat === 'sulit' || !KELOMPOK.sulit.includes(k));
    const { s, k } = ambil(kandidat);
    const salah = acak(BISA.filter((x) => x !== k && !HUBUNGAN[x].sapaan.includes(s))).slice(0, 3).map((x) => HUBUNGAN[x].nama);
    return { jenis: 'Kebalikan', soal: `Kalau kamu memanggil seseorang “${s}”, siapa dia?`, benar: HUBUNGAN[k].nama, salah, kode: k, jelas: `“${s}” dipakai untuk ${HUBUNGAN[k].nama.toLowerCase()}.` };
}

function soalPosisi(k) {
    const h = HUBUNGAN[k];
    return {
        jenis: 'Posisi suku',
        soal: `${h.nama}: apa posisinya terhadap sukumu?`,
        benar: POSISI[h.posisi].nama,
        salah: Object.entries(POSISI).filter(([p]) => p !== h.posisi).map(([, v]) => v.nama),
        kode: k,
        jelas: `${POSISI[h.posisi].nama} (${POSISI[h.posisi].ket}). ${h.peran}`,
    };
}

function soalPeran(k) {
    const h = HUBUNGAN[k];
    const salah = acak(BISA.filter((x) => x !== k)).slice(0, 3).map((x) => HUBUNGAN[x].nama);
    return { jenis: 'Peran adat', soal: `Siapa yang perannya: “${h.peran}”`, benar: h.nama, salah, kode: k, jelas: `Itu peran ${h.nama.toLowerCase()}.` };
}

export function buatSoalTebak(tingkat) {
    const a = ATURAN_TEBAK[tingkat];
    const kolam = tingkat === 'mudah' ? KELOMPOK.mudah : tingkat === 'sedang' ? [...KELOMPOK.mudah, ...KELOMPOK.sedang] : BISA;
    const pembuat =
        tingkat === 'mudah'
            ? [() => soalSapaan(ambil(kolam)), () => soalSapaan(ambil(kolam)), () => soalSapaan(ambil(kolam)), () => ambil(ISTILAH.slice(2))]
            : tingkat === 'sedang'
              ? [() => soalSapaan(ambil(kolam)), () => soalSapaan(ambil(KELOMPOK.sedang)), () => soalKebalikan(tingkat), () => soalPosisi(ambil(kolam)), () => ambil(ISTILAH)]
              : [() => soalKebalikan(tingkat), () => soalPosisi(ambil(kolam)), () => soalPeran(ambil(kolam)), () => soalSapaan(ambil([...KELOMPOK.sedang, ...KELOMPOK.sulit])), () => ambil(ISTILAH)];
    const hasil = [];
    const sudah = new Set();
    let coba = 0;
    while (hasil.length < a.soal && coba++ < 200) {
        const s = ambil(pembuat)();
        if (sudah.has(s.soal)) continue;
        sudah.add(s.soal);
        hasil.push({ ...s, pilihan: acak([s.benar, ...s.salah]) });
    }
    return hasil;
}

const bintangDari = (benar, total) => (benar === total ? 3 : benar / total >= 0.8 ? 2 : benar / total >= 0.6 ? 1 : 0);

/** penghitung angka naik halus */
function hitungNaik(obj, kunci, tujuan, ms = 1100) {
    const awal = performance.now();
    const dari = obj[kunci] ?? 0;
    const langkah = (now) => {
        const u = Math.min(1, (now - awal) / ms);
        obj[kunci] = Math.round(dari + (tujuan - dari) * (1 - Math.pow(1 - u, 3)));
        if (u < 1) requestAnimationFrame(langkah);
    };
    requestAnimationFrame(langkah);
}

export function tebakSapaan() {
    let raf = null;
    return {
        ATURAN: ATURAN_TEBAK,
        TINGKAT_NAMA,
        layar: 'pilih', // pilih | main | hasil
        tingkat: 'mudah',
        soal: [],
        i: 0,
        dijawab: null,
        dibuang: [],
        sisa: 0,
        nyawa: 3,
        kombo: 0,
        komboTerbaik: 0,
        petunjuk: 1,
        skor: 0,
        skorTampil: 0,
        benarJumlah: 0,
        xpSesi: 0,
        bintang: 0,
        kerbau: 'diam',
        get s() {
            return this.soal[this.i];
        },
        get persenWaktu() {
            return (this.sisa / ATURAN_TEBAK[this.tingkat].detik) * 100;
        },
        get warnaWaktu() {
            const p = this.persenWaktu;
            return p > 55 ? '#2f6b3f' : p > 25 ? '#e8731a' : '#c8281e';
        },
        get pengali() {
            return this.kombo >= 6 ? 3 : this.kombo >= 3 ? 2 : 1;
        },
        init() {
            this.tingkat = this.$store.akun.tingkatDisarankan;
        },
        pilihTingkat(t) {
            if (this.$store.akun.terbuka('tebak', t)) this.tingkat = t;
        },
        tantang() {
            tantangTeman('tebak', this.skor, `${this.skor} poin (${this.benarJumlah}/${this.soal.length} benar)`).then(kabari);
        },
        mulai() {
            if (!this.$store.akun.pakaiKuota('main')) return;
            this.soal = buatSoalTebak(this.tingkat);
            Object.assign(this, { layar: 'main', i: 0, skor: 0, skorTampil: 0, benarJumlah: 0, xpSesi: 0, nyawa: 3, kombo: 0, komboTerbaik: 0, petunjuk: 1, bintang: 0 });
            this.muatSoal();
        },
        muatSoal() {
            this.dijawab = null;
            this.dibuang = [];
            this.kerbau = 'diam';
            const total = ATURAN_TEBAK[this.tingkat].detik;
            this.sisa = total;
            const mulaiMs = performance.now() + 450; // beri jeda saat kartu soal masuk
            cancelAnimationFrame(raf);
            const jalan = (now) => {
                if (this.dijawab !== null || this.layar !== 'main') return;
                this.sisa = Math.max(0, Math.min(total, total - (now - mulaiMs) / 1000));
                if (this.sisa <= 0) return this.jawab(null);
                raf = requestAnimationFrame(jalan);
            };
            raf = requestAnimationFrame(jalan);
            this.$nextTick(() => {
                const kartu = this.$refs.kartuSoal;
                if (kartu && !kurangiGerak()) {
                    kartu.animate([{ opacity: 0, transform: 'translateX(40px) rotate(2deg)' }, { opacity: 1, transform: 'none' }], { duration: 480, easing: 'cubic-bezier(.22,1,.36,1)' });
                    kartu.querySelectorAll('[data-pilihan]').forEach((b, n) =>
                        b.animate([{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }], { duration: 420, delay: 160 + n * 70, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' }),
                    );
                }
            });
        },
        pakaiPetunjuk() {
            if (!this.petunjuk || this.dijawab !== null) return;
            this.petunjuk--;
            this.dibuang = acak(this.s.salah).slice(0, 2);
        },
        jawab(pil, el) {
            if (this.dijawab !== null || this.layar !== 'main') return;
            cancelAnimationFrame(raf);
            const benar = pil === this.s.benar;
            this.dijawab = pil ?? '';
            const akun = this.$store.akun;
            akun.statistik.tebakTotal++;
            if (benar) {
                this.kombo++;
                this.komboTerbaik = Math.max(this.komboTerbaik, this.kombo);
                const dasar = ATURAN_TEBAK[this.tingkat].xp;
                const cepat = this.persenWaktu > 50 ? 2 : 0;
                const xp = (dasar + cepat) * this.pengali;
                this.benarJumlah++;
                this.skor += Math.round((100 + this.sisa * 10) * this.pengali);
                this.xpSesi += xp;
                this.kerbau = 'senang';
                percikDari(el, 12);
                akun.tambahXP(xp, el);
                akun.statistik.tebakBenar++;
                akun.statistik.komboTerbaik = Math.max(akun.statistik.komboTerbaik, this.kombo);
                if (this.kombo >= 8) akun.beriLencana('kombo_api');
                akun.catat('benar');
                akun.catat('kombo', this.kombo);
            } else {
                this.kombo = 0;
                this.nyawa--;
                this.kerbau = 'bingung';
                if (el && !kurangiGerak()) animate(el, { x: [0, -7, 7, -5, 5, 0] }, { duration: 0.5, ease: 'easeInOut' });
            }
            akun.simpan();
        },
        lanjut() {
            // hanya boleh sekali per soal yang sudah dijawab (cegah klik/Enter ganda)
            if (this.layar !== 'main' || this.dijawab === null) return;
            if (this.nyawa <= 0 || this.i >= this.soal.length - 1) return this.akhiri();
            this.i++;
            this.muatSoal();
        },
        akhiri() {
            if (this.layar !== 'main') return;
            cancelAnimationFrame(raf);
            const akun = this.$store.akun;
            this.bintang = this.nyawa > 0 ? bintangDari(this.benarJumlah, this.soal.length) : 0;
            const bonus = this.bintang * 5;
            this.layar = 'hasil';
            akun.catatRekor('tebak', this.tingkat, this.bintang);
            if (this.nyawa > 0) akun.catat('tebak', 1, { tingkat: this.tingkat });
            akun.riwayat.unshift({ jenis: 'Tebak Sapaan', tingkat: this.tingkat, skor: this.skor, benar: this.benarJumlah, dari: this.soal.length, bintang: this.bintang, waktu: Date.now() });
            akun.riwayat = akun.riwayat.slice(0, 12);
            this.$nextTick(() => {
                if (bonus) akun.tambahXP(bonus, this.$refs.skorAkhir);
                this.xpSesi += bonus;
                hitungNaik(this, 'skorTampil', this.skor);
                if (this.bintang === 3) konfeti();
            });
        },
        keluar() {
            cancelAnimationFrame(raf);
            this.layar = 'pilih';
        },
    };
}

// ================= SOPAN ATAU TIDAK? =================
export const ATURAN_SOPAN = {
    mudah: { kartu: 8, detik: 0, xp: 3, ket: 'Kalimat pendek, ada petunjuk gaya yang pas' },
    sedang: { kartu: 10, detik: 0, xp: 5, ket: 'Kalimat lebih panjang, tanpa petunjuk' },
    sulit: { kartu: 12, detik: 12, xp: 8, ket: 'Malereang ke mertua dan sumando, ada waktu' },
};

export function sopanTidak() {
    let raf = null;
    return {
        ATURAN: ATURAN_SOPAN,
        TINGKAT_NAMA,
        LABEL_NADA,
        layar: 'pilih', // pilih | main | hasil
        aturan: false,
        tingkat: 'mudah',
        dek: [],
        i: 0,
        hasil: null,
        benarJumlah: 0,
        nyawa: 3,
        kombo: 0,
        xpSesi: 0,
        bintang: 0,
        sisa: 0,
        dx: 0,
        menyeret: false,
        sibuk: false,
        get k() {
            return this.dek[this.i];
        },
        init() {
            this.tingkat = this.$store.akun.tingkatDisarankan;
        },
        pilihTingkat(t) {
            if (this.$store.akun.terbuka('sopan', t)) this.tingkat = t;
        },
        mulai() {
            const akun = this.$store.akun;
            if (!akun.sudahAturanSopan) {
                this.aturan = true;
                return;
            }
            if (!akun.pakaiKuota('main')) return;
            const n = ATURAN_SOPAN[this.tingkat].kartu;
            // satu kalimat hanya sekali per permainan (versi asli dan versi penerima-pengganti tidak bersamaan)
            const kolam = acak(KALIMAT_SOPAN.filter((x) => x.tingkat === this.tingkat)).filter(
                (x, i, arr) => arr.findIndex((y) => y.teks === x.teks) === i,
            );
            // seimbangkan: kira-kira setengah sopan, setengah tidak
            const tidak = acak(kolam.filter((x) => !x.sopan)).slice(0, Math.ceil(n / 2));
            const ya = acak(kolam.filter((x) => x.sopan)).slice(0, n - tidak.length);
            this.dek = acak([...tidak, ...ya]);
            Object.assign(this, { layar: 'main', i: 0, hasil: null, benarJumlah: 0, dx: 0, nyawa: 3, kombo: 0, xpSesi: 0, bintang: 0 });
            this.masukKartu();
        },
        tantang() {
            tantangTeman('sopan', this.benarJumlah, `${this.benarJumlah}/${this.dek.length} jawaban benar`).then(kabari);
        },
        tutupAturan() {
            this.aturan = false;
            if (!this.$store.akun.sudahAturanSopan) {
                this.$store.akun.sudahAturanSopan = true;
                this.$store.akun.simpan();
                this.mulai();
            }
        },
        masukKartu() {
            this.$nextTick(() => {
                const el = this.$refs.kartuGeser;
                el?.getAnimations().forEach((x) => x.cancel()); // buang sisa animasi terbang kartu sebelumnya
                if (el && !kurangiGerak()) el.animate([{ opacity: 0, transform: 'translateY(30px) scale(.94)' }, { opacity: 1, transform: 'none' }], { duration: 460, easing: 'cubic-bezier(.22,1,.36,1)' });
                const total = ATURAN_SOPAN[this.tingkat].detik;
                cancelAnimationFrame(raf);
                if (!total) return;
                this.sisa = total;
                const mulaiMs = performance.now() + 400;
                const jalan = (now) => {
                    if (this.hasil || this.layar !== 'main') return;
                    this.sisa = Math.max(0, Math.min(total, total - (now - mulaiMs) / 1000));
                    if (this.sisa <= 0) return this.pilih(null);
                    raf = requestAnimationFrame(jalan);
                };
                raf = requestAnimationFrame(jalan);
            });
        },
        tekan(e) {
            if (this.hasil) return;
            this.menyeret = true;
            this.x0 = e.clientX;
            e.currentTarget.setPointerCapture(e.pointerId);
        },
        seret(e) {
            if (this.menyeret) this.dx = e.clientX - this.x0;
        },
        lepas() {
            if (!this.menyeret) return;
            this.menyeret = false;
            if (Math.abs(this.dx) > 90) this.pilih(this.dx > 0);
            else {
                const el = this.$refs.kartuGeser;
                const dari = this.dx;
                this.dx = 0;
                if (el && !kurangiGerak()) el.animate([{ transform: `translateX(${dari}px) rotate(${dari / 14}deg)` }, { transform: 'none' }], { duration: 380, easing: 'cubic-bezier(.22,1,.36,1)' });
            }
        },
        tombolKey(e) {
            if (this.layar !== 'main' || this.aturan) return;
            // Enter/spasi pada tombol sudah memicu klik sendiri, jangan dobel
            if (this.hasil && (e.key === 'Enter' || e.key === ' ')) {
                if (e.target?.closest?.('button')) return;
                e.preventDefault();
                return this.lanjut();
            }
            if (e.key === 'ArrowRight') this.pilih(true);
            if (e.key === 'ArrowLeft') this.pilih(false);
        },
        async pilih(sopan) {
            if (this.hasil || this.sibuk || this.layar !== 'main') return;
            this.sibuk = true;
            cancelAnimationFrame(raf);
            const el = this.$refs.kartuGeser;
            const benar = sopan !== null && sopan === this.k.sopan;
            const akun = this.$store.akun;
            akun.statistik.sopanTotal++;
            if (el && !kurangiGerak() && sopan !== null) {
                const arah = sopan ? 1 : -1;
                await el.animate([{ transform: `translateX(${this.dx}px) rotate(${this.dx / 14}deg)`, opacity: 1 }, { transform: `translateX(${arah * 460}px) rotate(${arah * 16}deg)`, opacity: 0 }], { duration: 420, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'forwards' }).finished;
            }
            this.sibuk = false;
            if (this.layar !== 'main') return;
            this.hasil = { benar, sopan, waktuHabis: sopan === null };
            if (benar) {
                this.kombo++;
                this.benarJumlah++;
                const xp = ATURAN_SOPAN[this.tingkat].xp * (this.kombo >= 5 ? 2 : 1);
                this.xpSesi += xp;
                akun.statistik.sopanBenar++;
                akun.statistik.komboTerbaik = Math.max(akun.statistik.komboTerbaik, this.kombo);
                this.$nextTick(() => akun.tambahXP(xp, this.$refs.umpan));
                if (akun.statistik.sopanBenar >= 20) akun.beriLencana('telinga_halus');
                if (this.kombo >= 8) akun.beriLencana('kombo_api');
                akun.catat('benar');
                akun.catat('kombo', this.kombo);
            } else {
                this.kombo = 0;
                this.nyawa--;
            }
            akun.simpan();
        },
        lanjut() {
            if (this.layar !== 'main' || !this.hasil) return;
            this.dx = 0;
            this.hasil = null;
            if (this.nyawa <= 0 || this.i >= this.dek.length - 1) return this.akhiri();
            this.i++;
            this.masukKartu();
        },
        akhiri() {
            if (this.layar !== 'main') return;
            cancelAnimationFrame(raf);
            const akun = this.$store.akun;
            this.bintang = this.nyawa > 0 ? bintangDari(this.benarJumlah, this.dek.length) : 0;
            this.layar = 'hasil';
            akun.catatRekor('sopan', this.tingkat, this.bintang);
            if (this.nyawa > 0) akun.catat('sopan', 1, { tingkat: this.tingkat });
            akun.riwayat.unshift({ jenis: 'Sopan atau Tidak?', tingkat: this.tingkat, skor: this.benarJumlah * 10, benar: this.benarJumlah, dari: this.dek.length, bintang: this.bintang, waktu: Date.now() });
            akun.riwayat = akun.riwayat.slice(0, 12);
            const bonus = this.bintang * 5;
            this.$nextTick(() => {
                if (bonus) akun.tambahXP(bonus, this.$refs.hasilSopan);
                this.xpSesi += bonus;
                if (this.bintang === 3) konfeti();
            });
        },
        keluar() {
            cancelAnimationFrame(raf);
            this.layar = 'pilih';
        },
    };
}

window.tantanganWA = tantanganDariUrl();
