// Data akun (XP, level, streak, lencana, misi harian, pohon, rekor game, statistik).
// Disimpan di localStorage per akun (tamu atau id user login) selama belum ada API Laravel untuk progres.
import { xpApung, konfeti } from './gerak.js';

const idUser = document.querySelector('meta[name="pengguna"]')?.content || 'tamu';
const KUNCI = `sapominang:akun:${idUser}`;

function bacaKuotaTamu() {
    const h = new Date().toLocaleDateString('sv');
    try {
        const k = JSON.parse(localStorage.getItem('sm-kuota-tamu') || '{}');
        if (k.tanggal === h) return k;
    } catch { /* rusak: mulai baru */ }
    return { tanggal: h, tanya: 0, main: 0 };
}

export const LENCANA = [
    { kode: 'pohon_pertama', nama: 'Pohon Pertama', syarat: 'Simpan 1 orang ke pohon', ikon: 'pohon', target: 1, dari: (a) => a.pohon.length },
    { kode: 'keluarga_lengkap', nama: 'Keluarga Lengkap', syarat: 'Isi pohon sampai 10 orang', ikon: 'rumah', target: 10, dari: (a) => a.pohon.length },
    { kode: 'rajin_bertanya', nama: 'Rajin Bertanya', syarat: 'Tanya 10 kali', ikon: 'chat', target: 10, dari: (a) => a.hitung.tanya },
    { kode: 'mamak_sejati', nama: 'Mamak Sejati', syarat: 'Dapat 3 bintang di Tebak Sapaan', ikon: 'bintang', target: 1, dari: (a) => (Object.values(a.rekor.tebak).some((b) => b >= 3) ? 1 : 0) },
    { kode: 'telinga_halus', nama: 'Telinga Halus', syarat: '20 jawaban benar di Sopan atau Tidak?', ikon: 'telinga', target: 20, dari: (a) => a.statistik.sopanBenar },
    { kode: 'kombo_api', nama: 'Kombo Api', syarat: 'Benar 8 kali beruntun', ikon: 'api', target: 8, dari: (a) => a.statistik.komboTerbaik },
    { kode: 'seminggu_beruntun', nama: 'Seminggu Beruntun', syarat: 'Main 7 hari berturut-turut', ikon: 'kalender', target: 7, dari: (a) => a.streak },
    { kode: 'peti_pertama', nama: 'Peti Songket', syarat: 'Selesaikan semua misi harian', ikon: 'peti', target: 1, dari: (a) => a.statistik.peti },
    { kode: 'pencari_sumber', nama: 'Pencari Sumber', syarat: 'Buka halaman Sumber', ikon: 'buku', target: 1, dari: (a) => (a.lencana.includes('pencari_sumber') ? 1 : 0) },
];

// Kumpulan misi. Target naik mengikuti level (makin tinggi level, makin menantang).
const KUMPULAN_MISI = [
    { jenis: 'tanya', judul: (n) => `Tanya ${n} hal soal keluarga`, target: (lv) => 2 + Math.min(lv, 4), xp: 15 },
    { jenis: 'simpan', judul: (n) => `Simpan ${n} orang ke pohon`, target: (lv) => (lv < 4 ? 1 : 2), xp: 15 },
    { jenis: 'benar', judul: (n) => `Jawab benar ${n} soal di Bamain`, target: (lv) => 4 + lv * 2, xp: 20 },
    { jenis: 'tebak', judul: (n, lv) => `Selesaikan Tebak Sapaan tingkat ${TINGKAT_NAMA[tingkatUntuk(lv)]}`, target: () => 1, xp: 20, tingkat: true },
    { jenis: 'sopan', judul: (n, lv) => `Selesaikan Sopan atau Tidak? tingkat ${TINGKAT_NAMA[tingkatUntuk(lv)]}`, target: () => 1, xp: 20, tingkat: true },
    { jenis: 'kombo', judul: (n) => `Raih kombo ${n} beruntun`, target: (lv) => 3 + Math.min(lv, 5), xp: 20 },
    { jenis: 'sapa', judul: () => 'Coba sapa 1 kerabat di Batanyo', target: () => 1, xp: 15 },
    { jenis: 'adat', judul: () => 'Baca 1 kartu adat', target: () => 1, xp: 10 },
    { jenis: 'kamus', judul: (n) => `Balik ${n} kartu di Kamus`, target: (lv) => 3 + Math.min(lv, 3), xp: 10 },
];

export const TINGKAT = ['mudah', 'sedang', 'sulit'];
export const TINGKAT_NAMA = { mudah: 'Mudah', sedang: 'Sedang', sulit: 'Sulit' };
export const SYARAT_LEVEL = { mudah: 1, sedang: 3, sulit: 5 };
export const tingkatUntuk = (lv) => (lv >= SYARAT_LEVEL.sulit ? 'sulit' : lv >= SYARAT_LEVEL.sedang ? 'sedang' : 'mudah');

const hariIni = () => new Date().toLocaleDateString('sv');
export const xpUntukLevel = (lv) => 60 + 40 * lv; // [Usulan]
export const GELAR = ['Anak Bajang', 'Kamanakan', 'Urang Mudo', 'Dunsanak', 'Tuo Kampuang', 'Mamak Rumah', 'Panghulu Ketek'];

// pilih 3 misi untuk hari ini secara tetap (sama sepanjang hari)
function misiUntuk(tanggal, level) {
    let benih = [...tanggal].reduce((a, c) => a * 31 + c.charCodeAt(0), 7) >>> 0;
    const acak = () => ((benih = (benih * 1103515245 + 12345) >>> 0) / 2 ** 32);
    const sisa = [...KUMPULAN_MISI];
    const pilih = [];
    while (pilih.length < 3) pilih.push(sisa.splice(Math.floor(acak() * sisa.length), 1)[0]);
    return pilih.map((m) => {
        const target = m.target(level);
        return { jenis: m.jenis, judul: m.judul(target, level), target, xp: m.xp, progres: 0, selesai: false, tingkat: m.tingkat ? tingkatUntuk(level) : null };
    });
}

function awal() {
    return {
        xp: 20,
        level: 1,
        streak: 1,
        streakTerpanjang: 1,
        terakhir: null,
        avatar: 'etek',
        lencana: [],
        pohon: [], // pengguna baru: pohon masih kosong, hanya Aku
        hitung: { tanya: 0, kamus: 0 },
        statistik: { tebakBenar: 0, tebakTotal: 0, sopanBenar: 0, sopanTotal: 0, komboTerbaik: 0, peti: 0, xpTotal: 20 },
        rekor: { tebak: {}, sopan: {} },
        misi: { tanggal: null, daftar: [], peti: false },
        aktivitas: {},
        riwayat: [],
        sudahTur: false,
        sudahAturanSopan: false,
    };
}

export function buatStore() {
    let data = awal();
    try {
        const simpanan = JSON.parse(localStorage.getItem(KUNCI) || '{}');
        const a = awal();
        data = { ...a, ...simpanan, hitung: { ...a.hitung, ...simpanan.hitung }, statistik: { ...a.statistik, ...simpanan.statistik }, rekor: { ...a.rekor, ...simpanan.rekor } };
        if (!Array.isArray(data.misi?.daftar)) data.misi = a.misi;
    } catch {
        /* data rusak: mulai baru */
    }

    return {
        ...data,
        LENCANA,
        TINGKAT,
        TINGKAT_NAMA,
        SYARAT_LEVEL,
        masuk: idUser !== 'tamu',

        /**
         * Batas harian untuk tamu (belum login): 5 pertanyaan dan 3 kali main.
         * Mengembalikan true kalau boleh lanjut. Kalau habis, munculkan ajakan daftar.
         */
        BATAS_TAMU: { tanya: 5, main: 3 },
        sisaTamu(jenis) {
            if (this.masuk) return Infinity;
            const k = bacaKuotaTamu();
            return Math.max(0, this.BATAS_TAMU[jenis] - (k[jenis] ?? 0));
        },
        pakaiKuota(jenis) {
            if (this.masuk) return true;
            const k = bacaKuotaTamu();
            if ((k[jenis] ?? 0) >= this.BATAS_TAMU[jenis]) {
                window.dispatchEvent(new CustomEvent('batas-tamu', { detail: { jenis, batas: this.BATAS_TAMU[jenis] } }));
                return false;
            }
            k[jenis] = (k[jenis] ?? 0) + 1;
            localStorage.setItem('sm-kuota-tamu', JSON.stringify(k));
            return true;
        },

        init() {
            const h = hariIni();
            if (this.terakhir !== h) {
                const kemarin = new Date(Date.now() - 864e5).toLocaleDateString('sv');
                if (this.terakhir && this.terakhir !== kemarin) this.streak = 1;
                else if (this.terakhir) this.streak += 1;
                this.streakTerpanjang = Math.max(this.streakTerpanjang, this.streak);
                this.terakhir = h;
            }
            if (this.misi.tanggal !== h) this.misi = { tanggal: h, daftar: misiUntuk(h, this.level), peti: false };
            if (this.streak >= 7) this.beriLencana('seminggu_beruntun');
            this.simpan();
        },

        // ---------- turunan ----------
        get xpLevelIni() {
            return xpUntukLevel(this.level);
        },
        get persenLevel() {
            return Math.min(100, Math.round((this.xp / this.xpLevelIni) * 100));
        },
        get gelar() {
            return GELAR[Math.min(GELAR.length - 1, Math.floor((this.level - 1) / 2))];
        },
        get misiSelesai() {
            return this.misi.daftar.filter((m) => m.selesai).length;
        },
        get petiSiap() {
            return this.misiSelesai === this.misi.daftar.length && !this.misi.peti;
        },
        get tingkatDisarankan() {
            return tingkatUntuk(this.level);
        },
        terbuka(game, tingkat) {
            if (this.level >= SYARAT_LEVEL[tingkat]) return true;
            const i = TINGKAT.indexOf(tingkat);
            return i > 0 && (this.rekor[game][TINGKAT[i - 1]] ?? 0) >= 2; // atau 2 bintang di tingkat sebelumnya
        },
        akurasi(game) {
            const b = this.statistik[`${game}Benar`];
            const t = this.statistik[`${game}Total`];
            return t ? Math.round((b / t) * 100) : 0;
        },
        progresLencana(l) {
            return Math.max(0, Math.min(l.target, l.dari(this)));
        },

        // ---------- aksi ----------
        tambahXP(n, el) {
            if (!n) return;
            this.xp += n;
            this.statistik.xpTotal += n;
            xpApung(`+${n} XP`, el);
            let naik = false;
            while (this.xp >= this.xpLevelIni) {
                this.xp -= this.xpLevelIni;
                this.level += 1;
                naik = true;
            }
            if (naik) {
                setTimeout(() => {
                    konfeti();
                    window.dispatchEvent(new CustomEvent('naik-level', { detail: this.level }));
                }, 500);
            }
            this.simpan();
        },

        /** catat kemajuan misi; `info.tingkat` untuk misi yang butuh tingkat tertentu */
        catat(jenis, jumlah = 1, info = {}) {
            const h = hariIni();
            this.aktivitas[h] = (this.aktivitas[h] ?? 0) + jumlah;
            for (const m of this.misi.daftar) {
                if (m.selesai || m.jenis !== jenis) continue;
                if (m.tingkat && TINGKAT.indexOf(info.tingkat ?? 'mudah') < TINGKAT.indexOf(m.tingkat)) continue;
                m.progres = jenis === 'kombo' ? Math.max(m.progres, jumlah) : Math.min(m.target, m.progres + jumlah);
                if (m.progres >= m.target) {
                    m.progres = m.target;
                    m.selesai = true;
                    setTimeout(() => {
                        this.tambahXP(m.xp);
                        window.dispatchEvent(new CustomEvent('misi-selesai', { detail: m }));
                    }, 600);
                }
            }
            this.simpan();
        },

        bukaPeti(el) {
            if (!this.petiSiap) return 0;
            this.misi.peti = true;
            this.statistik.peti += 1;
            const hadiah = 30 + this.level * 5;
            konfeti(46);
            this.tambahXP(hadiah, el);
            this.beriLencana('peti_pertama');
            return hadiah;
        },

        catatRekor(game, tingkat, bintang) {
            this.rekor[game][tingkat] = Math.max(this.rekor[game][tingkat] ?? 0, bintang);
            if (game === 'tebak' && bintang >= 3) this.beriLencana('mamak_sejati');
            this.simpan();
        },

        beriLencana(kode) {
            if (this.lencana.includes(kode)) return false;
            this.lencana.push(kode);
            this.simpan();
            window.dispatchEvent(new CustomEvent('lencana-baru', { detail: LENCANA.find((l) => l.kode === kode) }));
            return true;
        },

        simpan() {
            const kunci = ['xp', 'level', 'streak', 'streakTerpanjang', 'terakhir', 'avatar', 'lencana', 'pohon', 'hitung', 'statistik', 'rekor', 'misi', 'aktivitas', 'riwayat', 'sudahTur', 'sudahAturanSopan'];
            localStorage.setItem(KUNCI, JSON.stringify(Object.fromEntries(kunci.map((k) => [k, this[k]]))));
        },

        aturUlang() {
            Object.assign(this, awal());
            this.init();
        },
    };
}
