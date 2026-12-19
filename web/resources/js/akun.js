// Data akun demo (XP, level, streak, lencana, misi, pohon, riwayat).
// Disimpan di localStorage selama belum ada backend Laravel.
import { xpApung, konfeti } from './gerak.js';

const KUNCI = 'panggil-apo:akun';

export const LENCANA = [
    { kode: 'pohon_pertama', nama: 'Pohon Pertama', syarat: 'Simpan 1 orang ke pohon' },
    { kode: 'keluarga_lengkap', nama: 'Keluarga Lengkap', syarat: 'Isi pohon sampai 10 orang' },
    { kode: 'mamak_sejati', nama: 'Mamak Sejati', syarat: 'Benar semua soal tentang mamak' },
    { kode: 'telinga_halus', nama: 'Telinga Halus', syarat: '10 jawaban nada benar' },
    { kode: 'rajin_bertanya', nama: 'Rajin Bertanya', syarat: 'Tanya 10 kali' },
    { kode: 'seminggu_beruntun', nama: 'Seminggu Beruntun', syarat: 'Main 7 hari berturut-turut' },
    { kode: 'pencari_sumber', nama: 'Pencari Sumber', syarat: 'Buka halaman Sumber' },
];

// [Usulan] 7 misi harian, diputar menurut tanggal
const MISI = [
    { jenis: 'tanya', judul: 'Tanya 3 hal soal keluarga', target: 3, xp: 20 },
    { jenis: 'simpan', judul: 'Simpan 1 orang ke pohon', target: 1, xp: 20 },
    { jenis: 'tebak', judul: 'Main Tebak Sapaan sekali', target: 1, xp: 20 },
    { jenis: 'beruntun', judul: 'Jawab benar 5 soal', target: 5, xp: 20 },
    { jenis: 'sapa', judul: 'Coba sapa 1 kerabat', target: 1, xp: 20 },
    { jenis: 'sopan', judul: 'Selesaikan 1 sesi Sopan atau Tidak?', target: 1, xp: 20 },
    { jenis: 'adat', judul: 'Baca 1 kartu adat', target: 1, xp: 20 },
];

const hariIni = () => new Date().toISOString().slice(0, 10);
export const xpUntukLevel = (lv) => 50 * lv; // [Usulan]

function awal() {
    return {
        xp: 35,
        level: 1,
        streak: 2,
        terakhir: null,
        lencana: [],
        pohon: ['ibu', 'ayah', 'saudara_pr_ibu', 'saudara_lk_ibu'], // 4 anggota demo
        hitung: { tanya: 0, nadaBenar: 0, benarBeruntun: 0 },
        misi: { tanggal: null, progres: 0, selesai: false },
        riwayat: [],
    };
}

export function buatStore() {
    let data;
    try {
        data = { ...awal(), ...JSON.parse(localStorage.getItem(KUNCI) || '{}') };
    } catch {
        data = awal();
    }

    return {
        ...data,
        LENCANA,

        init() {
            const h = hariIni();
            if (this.terakhir !== h) {
                const kemarin = new Date(Date.now() - 864e5).toISOString().slice(0, 10);
                if (this.terakhir && this.terakhir !== kemarin) this.streak = 0;
                if (this.terakhir) this.streak += 1;
                this.terakhir = h;
            }
            if (this.misi.tanggal !== h) this.misi = { tanggal: h, progres: 0, selesai: false };
            this.simpan();
        },

        get misiHariIni() {
            const i = Math.floor(Date.now() / 864e5) % MISI.length;
            return MISI[i];
        },
        get xpLevelIni() {
            return xpUntukLevel(this.level);
        },
        get persenLevel() {
            return Math.min(100, Math.round((this.xp / this.xpLevelIni) * 100));
        },

        tambahXP(n, el) {
            this.xp += n;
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

        catat(jenis, jumlah = 1, el) {
            const m = this.misiHariIni;
            if (m.jenis === jenis && !this.misi.selesai) {
                this.misi.progres = Math.min(m.target, this.misi.progres + jumlah);
                if (this.misi.progres >= m.target) {
                    this.misi.selesai = true;
                    setTimeout(() => this.tambahXP(m.xp, el), 700);
                }
            }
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
            const { xp, level, streak, terakhir, lencana, pohon, hitung, misi, riwayat } = this;
            localStorage.setItem(KUNCI, JSON.stringify({ xp, level, streak, terakhir, lencana, pohon, hitung, misi, riwayat }));
        },

        aturUlang() {
            Object.assign(this, awal());
            this.init();
        },
    };
}
