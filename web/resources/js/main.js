// Tab Main: Tebak Sapaan dan Sopan atau Tidak?
import { animate } from 'motion';
import { gerak, PEGAS, percikDari, kurangiGerak } from './gerak.js';
import { KALIMAT_SOPAN } from './mock/sopan.js';
import { LABEL_NADA } from './mock/ai.js';

// Q01–Q07 dari tab AI 2 (Tabel B) Google Sheet, ditambah satu soal dari Tabel A (A15).
export const SOAL_TEBAK = [
    { soal: 'Saudara laki-laki dari ibumu dalam adat Minangkabau dipanggil apa?', benar: 'Mamak', salah: ['Sumando', 'Bako', 'Inyiak'], kode: 'saudara_lk_ibu', jelas: 'Mamak satu suku denganmu dan jadi pembimbing kamanakannya.' },
    { soal: 'Adik perempuan dari ibumu biasa kamu panggil apa?', benar: 'Etek', salah: ['Bundo', 'Uni', 'Kamanakan'], kode: 'saudara_pr_ibu', jelas: 'Etek satu suku denganmu, seperti ibu kedua di dalam kaum.' },
    { soal: 'Suami dari saudara perempuan ibumu disebut apa di rumah kaum ibu?', benar: 'Urang Sumando', salah: ['Mamak', 'Anak Pisang', 'Inyiak'], kode: 'suami_saudara_pr_ibu', jelas: 'Ia menikah masuk ke kaum ibu, jadi disebut urang sumando.' },
    { soal: 'Saudara perempuan ayahmu dalam kekerabatan Minang disebut pihak apa?', benar: 'Induak Bako', salah: ['Kamanakan', 'Mamak', 'Mintuo'], kode: 'saudara_pr_ayah', jelas: 'Keluarga ayah disebut bako; saudara perempuan ayah disebut induak bako.' },
    { soal: 'Anak dari saudara perempuanmu (kalau kamu laki-laki) kamu panggil apa?', benar: 'Kamanakan', salah: ['Anak Pisang', 'Sumando', 'Bako'], kode: 'anak_saudara_pr', jelas: 'Anak saudara perempuan satu suku denganmu, jadi ia kamanakanmu.' },
    { soal: 'Anak dari saudara laki-lakimu disebut apa oleh keluargamu sebagai pihak ayah?', benar: 'Anak Pisang', salah: ['Kamanakan', 'Sumando', 'Etek'], kode: 'anak_saudara_lk', jelas: 'Sukunya mengikuti ibunya, jadi bagi kaummu ia anak pisang.' },
    { soal: 'Ibu kandungmu dalam bahasa Minangkabau umumnya disapa apa?', benar: 'Amak / Mandeh', salah: ['Etek', 'Uni', 'Mintuo'], kode: 'ibu', jelas: 'Amak atau Mandeh adalah sapaan umum untuk ibu.' },
    { soal: 'Kakak perempuanmu kamu panggil apa?', benar: 'Uni', salah: ['Uda', 'Etek', 'Adiak'], kode: 'saudara_pr', jelas: 'Uni untuk kakak perempuan, Uda untuk kakak laki-laki.' },
];

const acak = (arr) => arr.map((x) => [Math.random(), x]).sort((a, b) => a[0] - b[0]).map((x) => x[1]);

export function tebakSapaan() {
    let timer = null;
    return {
        aktif: false,
        selesai: false,
        soal: [],
        i: 0,
        pilihan: [],
        dijawab: null,
        sisa: 10,
        skor: 0,
        skorTampil: 0,
        benarJumlah: 0,
        xpSesi: 0,
        kerbau: 'diam',
        get s() {
            return this.soal[this.i];
        },
        get warnaWaktu() {
            return this.sisa > 6 ? '#e5a823' : this.sisa > 3 ? '#e8731a' : '#c8281e';
        },
        mulai() {
            this.soal = acak(SOAL_TEBAK);
            Object.assign(this, { aktif: true, selesai: false, i: 0, skor: 0, skorTampil: 0, benarJumlah: 0, xpSesi: 0 });
            this.muatSoal();
        },
        muatSoal() {
            this.pilihan = acak([this.s.benar, ...this.s.salah]);
            this.dijawab = null;
            this.kerbau = 'diam';
            this.sisa = 10;
            this.mulaiMs = performance.now();
            clearInterval(timer);
            timer = setInterval(() => {
                this.sisa = Math.max(0, 10 - (performance.now() - this.mulaiMs) / 1000);
                if (this.sisa <= 0) this.jawab(null);
            }, 100);
        },
        jawab(pil, el) {
            if (this.dijawab !== null) return;
            clearInterval(timer);
            const benar = pil === this.s.benar;
            this.dijawab = pil ?? '';
            const akun = this.$store.akun;
            if (benar) {
                const cepat = this.sisa > 5;
                const xp = 5 + (cepat ? 2 : 0);
                this.benarJumlah++;
                this.skor += 10 + Math.round(this.sisa);
                this.xpSesi += xp;
                this.kerbau = 'senang';
                percikDari(el, 10);
                akun.tambahXP(xp, el);
                akun.hitung.benarBeruntun++;
                akun.catat('beruntun');
            } else {
                this.kerbau = 'bingung';
                akun.hitung.benarBeruntun = 0;
                if (el && !kurangiGerak()) animate(el, { x: [0, -8, 8, -6, 6, 0] }, { duration: 0.45 });
            }
            akun.simpan();
        },
        lanjut() {
            if (this.i < this.soal.length - 1) {
                this.i++;
                this.muatSoal();
            } else this.akhiri();
        },
        akhiri() {
            clearInterval(timer);
            this.aktif = false;
            this.selesai = true;
            const akun = this.$store.akun;
            akun.catat('tebak');
            if (this.benarJumlah === this.soal.length) akun.beriLencana('mamak_sejati');
            akun.riwayat.unshift({ jenis: 'Tebak Sapaan', skor: this.skor, benar: this.benarJumlah, dari: this.soal.length, waktu: Date.now() });
            akun.riwayat = akun.riwayat.slice(0, 8);
            akun.tambahXP(10, this.$refs.skorAkhir);
            // skor berhitung naik
            const awal = performance.now();
            const tujuan = this.skor;
            const naik = (now) => {
                const u = Math.min(1, (now - awal) / 1200);
                this.skorTampil = Math.round(tujuan * (1 - Math.pow(1 - u, 3)));
                if (u < 1) requestAnimationFrame(naik);
            };
            requestAnimationFrame(naik);
        },
        keluar() {
            clearInterval(timer);
            this.aktif = false;
            this.selesai = false;
        },
    };
}

export function sopanTidak() {
    return {
        aktif: false,
        selesai: false,
        dek: [],
        i: 0,
        hasil: null,
        benarJumlah: 0,
        dx: 0,
        menyeret: false,
        LABEL_NADA,
        get k() {
            return this.dek[this.i];
        },
        mulai() {
            this.dek = acak(KALIMAT_SOPAN);
            Object.assign(this, { aktif: true, selesai: false, i: 0, hasil: null, benarJumlah: 0, dx: 0 });
            this.$nextTick(() => gerak(this.$refs.kartuGeser, { scale: [0.9, 1], opacity: [0, 1] }, PEGAS.kenyal));
        },
        tekan(e) {
            if (this.hasil) return;
            this.menyeret = true;
            this.x0 = e.clientX;
            e.currentTarget.setPointerCapture(e.pointerId);
        },
        seret(e) {
            if (!this.menyeret) return;
            this.dx = e.clientX - this.x0;
        },
        lepas() {
            if (!this.menyeret) return;
            this.menyeret = false;
            if (Math.abs(this.dx) > 90) this.pilih(this.dx > 0);
            else {
                const el = this.$refs.kartuGeser;
                animate(el, { x: 0, rotate: 0 }, PEGAS.kenyal);
                this.dx = 0;
            }
        },
        async pilih(sopan) {
            if (this.hasil) return;
            const el = this.$refs.kartuGeser;
            const benar = sopan === this.k.sopan;
            this.hasil = { benar, sopan };
            if (!kurangiGerak()) await animate(el, { x: sopan ? 520 : -520, rotate: sopan ? 18 : -18, opacity: 0 }, { type: 'spring', bounce: 0.1, visualDuration: 0.4 });
            const akun = this.$store.akun;
            if (benar) {
                this.benarJumlah++;
                akun.hitung.nadaBenar++;
                akun.tambahXP(5, this.$refs.umpan);
                if (akun.hitung.nadaBenar >= 10) akun.beriLencana('telinga_halus');
            }
            akun.simpan();
        },
        lanjut() {
            this.dx = 0;
            this.hasil = null;
            if (this.i < this.dek.length - 1) {
                this.i++;
                this.$nextTick(() => {
                    const el = this.$refs.kartuGeser;
                    el.style.transform = '';
                    gerak(el, { x: [0, 0], rotate: [0, 0], scale: [0.9, 1], opacity: [0, 1] }, PEGAS.kenyal);
                });
            } else {
                this.aktif = false;
                this.selesai = true;
                const akun = this.$store.akun;
                akun.catat('sopan');
                akun.riwayat.unshift({ jenis: 'Sopan atau Tidak?', skor: this.benarJumlah * 10, benar: this.benarJumlah, dari: this.dek.length, waktu: Date.now() });
                akun.riwayat = akun.riwayat.slice(0, 8);
                akun.tambahXP(10, this.$refs.umpan);
            }
        },
        keluar() {
            this.aktif = false;
            this.selesai = false;
        },
    };
}
