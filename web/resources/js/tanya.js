// Halaman Tanya: chat + kartu + pohon hidup + Coba sapa dia.
// Jawaban datang dari API Laravel (/api/tanya, /api/nada) yang meneruskan ke layanan AI (ai-service).
// Kalau layanan AI gagal, jatuh ke mock (./mock/ai.js) supaya halaman tetap bisa dipakai.
import { tanya as tanyaMock, nilaiNada as nadaMock, basaBasi, LABEL_NADA } from './mock/ai.js';
import { buatPohon } from './pohon.js';
import { HUBUNGAN, POSISI, MAKS_ANGGOTA, BUKAN_SAPAAN, sapaanUtama } from './data/hubungan.js';
import { kenapaSapaan } from './data/kenapa.js';
import { animate, gerak, PEGAS, percikDari, kurangiGerak } from './gerak.js';
import { bagikanPohon, pohonDariUrl } from './bagikan.js';
import { buatPengenalSuara, dukungRekam, dukungSuara, genderUntukPenerima, hentikanSuara, ucapkanEtek } from './suara.js';

const BATAS = 200;
const BATAS_WAKTU = 9000;
const LANGKAH = ['Etek membaca pertanyaanmu…', 'Etek menelusuri silsilahnya…', 'Sebentar, hampir ketemu…'];
const LANGKAH_NADA = ['Etek membaca pesanmu…', 'Etek menimbang kato nan ampek…', 'Sebentar, Etek siapkan sarannya…'];

const denganBatasWaktu = (janji) =>
    Promise.race([janji, new Promise((_, gagal) => setTimeout(() => gagal(new Error('waktu_habis')), BATAS_WAKTU))]);

const panggilApi = async (jalur, data) => {
    const r = await fetch(`/api/${jalur}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(data),
    });
    if (!r.ok) throw new Error(`api ${jalur}: HTTP ${r.status}`);
    const j = await r.json();
    if (j.galat) throw new Error('layanan AI gagal');
    return j;
};

// Pertanyaan yang sama selalu mendapat jawaban yang sama dalam satu sesi browser
// (kalau tidak, jawaban model dan jawaban cadangan bisa bergantian dan membingungkan).
const kunciTanya = (teks) => 'sm-tanya:' + teks.toLowerCase().replace(/[^\p{L}\p{N} ]/gu, ' ').replace(/\s+/g, ' ').trim();
const ingatTanya = {
    ambil(teks) {
        try { return JSON.parse(sessionStorage.getItem(kunciTanya(teks)) || 'null'); } catch { return null; }
    },
    simpan(teks, hasil) {
        try { sessionStorage.setItem(kunciTanya(teks), JSON.stringify(hasil)); } catch { /* penuh: abaikan */ }
    },
};

const api = {
    tanya: async (teks, pohon) => {
        const bb = basaBasi(teks);
        if (bb) {
            await new Promise((r) => setTimeout(r, 450));
            return bb;
        }
        const lama = ingatTanya.ambil(teks);
        let hasil;
        if (lama) {
            // status "sudah ada di pohon" tetap dihitung ulang dari pohon sekarang
            hasil = lama;
            if (hasil.jenis_kartu === 'jalur' && hasil.kode_hubungan) {
                const ada = pohon.includes(hasil.kode_hubungan);
                hasil.boleh_simpan = !ada && pohon.length < MAKS_ANGGOTA;
                hasil.alasan_tidak_simpan = ada ? 'sudah_ada' : pohon.length >= MAKS_ANGGOTA ? 'pohon_penuh' : null;
            }
            await new Promise((r) => setTimeout(r, 350));
            return hasil;
        }
        try {
            hasil = await denganBatasWaktu(panggilApi('tanya', { teks, pohon }));
        } catch (e) {
            console.warn('API tanya gagal, pakai cadangan:', e.message);
            hasil = await denganBatasWaktu(tanyaMock(teks, pohon));
        }
        ingatTanya.simpan(teks, hasil);
        return hasil;
    },
    nada: async (teks, penerima) => {
        try {
            return await denganBatasWaktu(panggilApi('nada', { teks, penerima }));
        } catch (e) {
            console.warn('API nada gagal, pakai mock:', e.message);
            return denganBatasWaktu(nadaMock(teks, penerima));
        }
    },
};

let nomor = 0;
const idBaru = () => ++nomor;

// ---------- riwayat chat: daftar obrolan seperti ChatGPT ----------
// Login: disimpan di server (/api/riwayat). Tamu: localStorage (hilang kalau data browser dihapus).
const MAKS_RIWAYAT = 40; // pesan per obrolan
const MAKS_OBROLAN_TAMU = 20;
const ID_PENGGUNA = document.querySelector('meta[name="pengguna"]')?.content || 'tamu';
const KUNCI_OBROLAN = `sapominang:obrolan:${ID_PENGGUNA}`;
const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';
const judulDari = (pesan) => (pesan.find((m) => m.peran === 'user')?.teks || 'Obrolan').slice(0, 115);

const tamuObrolan = {
    baca() {
        try {
            const d = JSON.parse(localStorage.getItem(KUNCI_OBROLAN) || '[]');
            if (Array.isArray(d) && d.length) return d;
        } catch {
            /* rusak: mulai kosong */
        }
        // pindahkan format lama (satu obrolan) kalau ada
        try {
            const lama = JSON.parse(localStorage.getItem(`sapominang:chat:${ID_PENGGUNA}`) || '[]');
            localStorage.removeItem(`sapominang:chat:${ID_PENGGUNA}`);
            if (Array.isArray(lama) && lama.length) return [{ id: `L${Date.now()}`, judul: judulDari(lama), diubah: new Date().toISOString(), pesan: lama }];
        } catch {
            /* abaikan */
        }
        return [];
    },
    tulis(daftar) {
        try {
            localStorage.setItem(KUNCI_OBROLAN, JSON.stringify(daftar.slice(0, MAKS_OBROLAN_TAMU)));
        } catch {
            /* penuh: abaikan */
        }
    },
};

async function apiRiwayat(metode, url, isi) {
    const r = await fetch(url, {
        method: metode,
        headers: { Accept: 'application/json', ...(isi ? { 'Content-Type': 'application/json' } : {}), 'X-CSRF-TOKEN': csrf() },
        body: isi ? JSON.stringify(isi) : undefined,
    });
    if (!r.ok) throw new Error(`riwayat ${r.status}`);
    return r.json();
}

// ---------- panel komik: mimik Etek, balon kata, dan tokoh tamu ----------
// Kalimat Minang di balon sengaja pendek; belum dicek penutur asli.
const IMG = (n) => `/img/komik/${n}.webp`;
// kode hubungan -> nama tokoh (berkas: tokoh-<nama>.webp, reaksi: <nama>-senang/-tersinggung.webp)
// saudara_pr_ibu = Etek sendiri, jadi tidak ada tokoh tamu.
const TOKOH_TAMU = {
    ibu: 'amak',
    ayah: 'apak',
    saudara_lk_ibu: 'mamak',
    suami_saudara_pr_ibu: 'paketek',
    istri_saudara_lk_ibu: 'mintuo',
    saudara_pr_ayah: 'maktuo',
    saudara_lk_ayah: 'paktuo',
    suami_saudara_pr_ayah: 'paketek',
    nenek_ibu: 'uwo',
    kakek_ibu: 'inyiak',
    nenek_ayah: 'uwo',
    kakek_ayah: 'inyiak',
    saudara_lk: 'uda',
    saudara_pr: 'uni',
    anak_saudara_pr: 'kamanakan',
    anak_saudara_lk: 'anakpisang',
    suami_saudara_pr: 'sumando',
    istri_saudara_lk: 'uniipar',
    anak_saudara_lk_ibu: 'sepupulk',
    anak_saudara_pr_ibu: 'sepupupr',
    anak_saudara_pr_ayah: 'sepupulk',
};
// tokoh yang sudah punya gambar reaksi senang/tersinggung
const ADA_REAKSI = new Set(['etek', 'amak', 'apak', 'mamak', 'uwo', 'inyiak', 'paketek', 'mintuo', 'maktuo', 'paktuo', 'etekbako', 'uda', 'uni']);

// balon reaksi penerima di "Coba sapa dia", dibedakan menurut gaya yang seharusnya (belum dicek penutur asli)
const UCAPAN_REAKSI = {
    senang: {
        mandaki: 'Iyo nak, elok bana caro bahasamu.',
        malereang: 'Ondeh, santun bana. Sanang hati mandanga.',
        mandata: 'Iyo, rancak! Lah paham ambo.',
        manurun: 'Iyo, tarimo kasih yo!',
    },
    tersinggung: {
        mandaki: 'Eh, baitu caro mangecek ka urang tuo?',
        malereang: 'Hmm… kurang elok caro mangecek tu.',
        mandata: 'Eh, kasar bana kato-kato tu.',
        manurun: 'Kok bantuak itu mangecek ka ambo?',
    },
};

function adeganNada(p) {
    const s = p.kesopanan;
    const senang = p.cocok && (!s || s.tingkat === 'sopan');
    const reaksi = senang ? 'senang' : 'tersinggung';
    const gaya = p.label_seharusnya ?? 'mandaki';
    // teman sebaya atau etek pihak ibu: Etek sendiri yang bereaksi
    if (p.penerima_kode === 'teman') {
        return senang
            ? { mimik: IMG('etek-senang'), bunyi: 'Rancak!', ucapan: 'Nadanyo pas untuak kawanmu.', tamu: null }
            : { mimik: IMG('etek-tersinggung'), bunyi: 'Waduh…', ucapan: 'Ka kawan pun, kato kasar tu indak elok. Caliak sarannyo.', tamu: null };
    }
    const nama = p.penerima_kode === 'saudara_pr_ibu' ? 'etek' : TOKOH_TAMU[p.penerima_kode];
    const img = !nama ? IMG(senang ? 'etek-senang' : 'etek-tersinggung') : ADA_REAKSI.has(nama) ? IMG(`${nama}-${reaksi}`) : IMG(`tokoh-${nama}`);
    return {
        mimik: img,
        penerima: true,
        bunyi: senang ? 'Sanang!' : 'Hmph!',
        ucapan: `${p.penerima_sapaan}: "${UCAPAN_REAKSI[reaksi][gaya]}"`,
        tamu: null,
    };
}

// kartu adat -> orang di pohon yang paling mewakili topiknya (untuk disorot)
const ADAT_KE_HUBUNGAN = [
    [/pasumandan/, 'istri_saudara_lk_ibu'],
    [/sumando/, 'suami_saudara_pr_ibu'],
    [/anak pisang/, 'anak_saudara_lk'],
    [/\bbako|babako|baki\b/, 'saudara_pr_ayah'],
    [/mamak|kamanakan|kemenakan|pusako|pusaka|gala|datuak|penghulu/, 'saudara_lk_ibu'],
    [/mintuo|mertua|minantu|menantu/, 'mertua_pr'],
    [/\buwo\b|inyiak|nenek|kakek|gaek/, 'nenek_ibu'],
    [/etek|mak tuo|uncu|bundo kanduang/, 'saudara_pr_ibu'],
    [/sepupu|dunsanak/, 'anak_saudara_pr_ibu'],
    [/matrilineal|garis ibu|suku|kaum|sasuku|rumah gadang|paruik/, 'ibu'],
];
function hubunganDariAdat(p) {
    const teks = `${p.kartu?.depan?.judul ?? ''} ${p.kartu?.depan?.ringkas ?? ''}`.toLowerCase();
    const judul = (p.kartu?.depan?.judul ?? '').toLowerCase();
    // utamakan judul, baru isi
    for (const sumber of [judul, teks]) {
        const ketemu = ADAT_KE_HUBUNGAN.find(([pola, kode]) => pola.test(sumber) && HUBUNGAN[kode]);
        if (ketemu) return ketemu[1];
    }
    return null;
}

export function adeganKomik(p) {
    const k = p.kartu?.depan ?? {};
    switch (p.jenis_kartu) {
        case 'jalur': {
            const sendiri = p.kode_hubungan === 'saudara_pr_ibu';
            const namaSaja = !k.sapaan || BUKAN_SAPAAN.includes(String(k.sapaan).toLowerCase());
            // sepupu: tokoh laki-laki atau perempuan mengikuti sapaannya (Uda / Uni)
            let tokohTamu = TOKOH_TAMU[p.kode_hubungan];
            if (tokohTamu?.startsWith('sepupu')) tokohTamu = k.sapaan === 'Uni' ? 'sepupupr' : 'sepupulk';
            return {
                mimik: IMG('etek-tunjuk'),
                bunyi: 'Ndeh!',
                ucapan: sendiri ? 'Itu ambo! Saudara padusi ibumu dipanggil Etek.' : namaSaja ? 'Ka inyo, cukuik sabuik namonyo se.' : `Itu ${k.sapaan} namonyo!`,
                tamu: tokohTamu ? { img: IMG(`tokoh-${tokohTamu}`), tokoh: tokohTamu, ucapan: namaSaja ? 'Panggia namo ambo se, yo!' : `Iyo, ambo ${k.sapaan}-mu!` } : null,
            };
        }
        case 'tanya_balik':
            return { mimik: IMG('etek-pikir'), bunyi: 'Hmm…', ucapan: 'Nan mano dulu, yo? Pilih salah ciek.', tamu: null };
        case 'adat':
            return p.ditemukan
                ? { mimik: IMG('etek-jelaskan'), bunyi: 'Oo…', ucapan: 'Iko caritonyo. Balik kartunyo untuak mambaco lengkap.', tamu: null }
                : { mimik: IMG('etek-maaf'), bunyi: 'Maaf…', ucapan: 'Alun ado sumbernyo. Etek indak namuah manebak.', tamu: null };
        case 'nada':
            return adeganNada(p);
        default:
            if (p.basa_basi) return { mimik: IMG('etek-senang'), bunyi: p.basa_basi.bunyi, ucapan: p.basa_basi.ucapan, tamu: null };
            return { mimik: IMG('etek-maaf'), bunyi: 'Maaf yo', ucapan: 'Etek cuma tahu soal keluarga jo adat Minang.', tamu: null };
    }
}

export function tanya() {
    let pohon = null; // instance pohon di luar data reaktif Alpine

    return {
        BATAS,
        MAKS_ANGGOTA,
        HUBUNGAN,
        POSISI,
        LABEL_NADA,
        pesan: [],
        teks: '',
        memuat: false,
        langkah: 0,
        langkahTeks: LANGKAH,
        dipilih: null,
        panelPohon: false,
        adaHantu: false,
        modeSapa: false,
        penerima: '',
        teksSapa: '',
        notifikasi: '',
        merekam: false,
        suaraAktifId: null,
        bisaRekam: dukungRekam(),
        bisaSuara: dukungSuara(),
        lebarTanya: Math.min(72, Math.max(28, Number(localStorage.getItem('sapominang:lebarTanya')) || 45)),
        get akun() {
            return this.$store.akun;
        },
        adegan(p) {
            return adeganKomik(p);
        },

        init() {
            this.penerima = this.akun.pohon[0] ?? 'teman';
            this.$nextTick(() => {
                pohon = buatPohon(
                    {
                        panggung: this.$refs.panggung,
                        kamera: this.$refs.kamera,
                        bingkai: this.$refs.bingkai,
                        goyang: this.$refs.goyang,
                        mahkota: this.$refs.mahkota,
                        bayangJatuh: this.$refs.bayangJatuh,
                        bayangDasar: this.$refs.bayangDasar,
                        svg: this.$refs.svgPohon,
                        lapisSimpul: this.$refs.lapisSimpul,
                        lapisDaun: this.$refs.lapisDaun,
                    },
                    { onPilih: (kode) => (this.dipilih = kode) },
                );
                pohon.setAnggota(this.pohonObrolan);
                // tautan dari WhatsApp: tampilkan pohon kiriman teman (tidak menimpa pohon sendiri)
                const kiriman = pohonDariUrl(MAKS_ANGGOTA);
                if (kiriman) {
                    this.pohonTeman = kiriman;
                    pohon.setAnggota(kiriman);
                    if (window.innerWidth < 1024) this.panelPohon = true;
                }
                if (typeof ResizeObserver !== 'undefined' && this.$refs.panggung) {
                    new ResizeObserver(() => pohon?.ukurUlang(false)).observe(this.$refs.panggung);
                }
                // user login: pohon disimpan di server (tabel pohon/anggota_pohon)
                if (this.akun.masuk) this.muatPohonServer();
                this.muatRiwayat();
                addEventListener('pagehide', () => this._tundaRiwayat && this.simpanSekarang());
                const q = new URLSearchParams(location.search).get('q');
                if (q) setTimeout(() => this.kirim(q), 250);
            });
            this.$watch('dipilih', (k) => pohon?.sorot(k));
        },

        pohonTeman: null,
        /** pohon milik obrolan yang sedang dibuka (tiap obrolan punya pohonnya sendiri) */
        pohonObrolan: [],
        /** anggota yang sedang tampil di pohon (milik teman kalau sedang melihat kiriman) */
        get isiPohon() {
            return this.pohonTeman ?? this.pohonObrolan;
        },
        /** ganti isi pohon obrolan ini dan gambar ulang */
        pasangPohon(kode) {
            this.pohonObrolan = [...new Set((kode ?? []).filter((k) => HUBUNGAN[k]))].slice(0, MAKS_ANGGOTA);
            if (!this.pohonTeman) pohon?.setAnggota(this.pohonObrolan);
        },
        /** orang yang disimpan di obrolan mana pun juga masuk "Keluargaku" di akun (dipakai Profil dan Bamain) */
        tambahKeAkun(kode) {
            if (this.akun.pohon.includes(kode)) return;
            this.akun.pohon = [...this.akun.pohon, kode];
            this.akun.simpan();
            this.kirimPohonServer('simpan', kode);
        },
        /** keluarkan dari akun hanya kalau tidak ada lagi di pohon obrolan lain */
        lepasDariAkun(kode, kecuali = this.idObrolan) {
            const masihAda =
                this.daftarObrolan.some((o) => o.id !== kecuali && o.id !== this.idObrolan && (o.pohon ?? []).includes(kode)) ||
                (kecuali !== this.idObrolan && this.pohonObrolan.includes(kode));
            if (masihAda || !this.akun.pohon.includes(kode)) return;
            this.akun.pohon = this.akun.pohon.filter((k) => k !== kode);
            this.akun.simpan();
            this.kirimPohonServer('hapus', kode);
        },
        bagikanPohon() {
            const isi = this.pohonTeman ?? this.pohonObrolan;
            if (!isi.length) return this.tampilkan('Simpan dulu minimal satu orang ke pohonmu, baru bisa dibagikan.');
            bagikanPohon(isi).then((m) => m && this.tampilkan(m));
        },
        lihatPohonku() {
            this.pohonTeman = null;
            history.replaceState(null, '', location.pathname);
            pohon?.setAnggota(this.pohonObrolan);
        },
        /** salin anggota pohon teman ke pohon sendiri (yang belum ada saja) */
        pakaiPohonTeman() {
            const baru = this.pohonTeman.filter((k) => !this.pohonObrolan.includes(k));
            const muat = baru.slice(0, Math.max(0, MAKS_ANGGOTA - this.pohonObrolan.length));
            this.pohonObrolan = [...this.pohonObrolan, ...muat];
            muat.forEach((k) => this.tambahKeAkun(k));
            this.lihatPohonku();
            this.segarkanStatusKartu();
            this.simpanRiwayat();
            this.tampilkan(muat.length ? `${muat.length} orang ditambahkan ke pohonmu.` : 'Semua orang di pohon itu sudah ada di pohonmu.');
        },

        // ---------- riwayat chat ----------
        daftarObrolan: [], // [{id, judul, diubah, pohon}]
        idObrolan: null, // id obrolan yang sedang dibuka (null = obrolan baru, belum tersimpan)
        panelRiwayat: false,
        mauHapus: null,
        _token: { id: null },
        _antrian: Promise.resolve(),

        /** Pasang pesan tersimpan; status "sudah di pohon" dihitung ulang dari pohon sekarang. */
        pasangPesan(daftar) {
            const pohonKu = this.pohonObrolan;
            this.pesan = (Array.isArray(daftar) ? daftar : []).slice(-MAKS_RIWAYAT).map((m) => {
                const p = { ...m, id: idBaru() };
                if (p.peran === 'ai' && p.jenis_kartu === 'jalur' && p.kode_hubungan) {
                    const ada = pohonKu.includes(p.kode_hubungan);
                    p.tersimpan = ada;
                    p.boleh_simpan = !ada && pohonKu.length < MAKS_ANGGOTA && !!HUBUNGAN[p.kode_hubungan];
                }
                return p;
            });
            this.$nextTick(() => {
                const el = this.$refs.riwayat;
                if (el) el.scrollTop = el.scrollHeight;
            });
        },

        /** Saat halaman dibuka: ambil daftar obrolan dan lanjutkan obrolan terakhir. */
        async muatRiwayat() {
            try {
                if (this.akun.masuk) {
                    this.daftarObrolan = await apiRiwayat('GET', '/api/riwayat');
                } else {
                    this.daftarObrolan = tamuObrolan.baca().map(({ id, judul, diubah, pohon: ph }) => ({ id, judul, diubah, pohon: ph ?? null }));
                }
            } catch {
                this.daftarObrolan = [];
            }
            const terakhir = this.daftarObrolan[0];
            if (terakhir && !this.pesan.length && !this.memuat) await this.bukaObrolan(terakhir.id, false);
        },

        async bukaObrolan(id, tutupPanel = true) {
            if (this.memuat) return;
            if (tutupPanel) this.panelRiwayat = false;
            if (id === this.idObrolan && this.pesan.length) return;
            this.simpanSekarang();
            let isi = null;
            let ph = null;
            try {
                const o = this.akun.masuk ? await apiRiwayat('GET', `/api/riwayat/${id}`) : tamuObrolan.baca().find((x) => x.id === id);
                isi = o?.pesan;
                ph = o?.pohon ?? null;
            } catch {
                isi = null;
            }
            if (!isi) return this.tampilkan('Obrolan itu tidak bisa dibuka.');
            // obrolan lama (sebelum pohon per obrolan): pohonnya diambil dari kartu yang dulu disimpan
            if (!Array.isArray(ph)) ph = isi.filter((m) => m.jenis_kartu === 'jalur' && m.tersimpan && m.kode_hubungan).map((m) => m.kode_hubungan);
            this.mulaiBersih();
            this.idObrolan = id;
            this._token = { id };
            this.pasangPohon(ph);
            this.pasangPesan(isi);
        },

        obrolanBaru() {
            if (this.memuat) return;
            this.simpanSekarang();
            this.mulaiBersih();
            this.idObrolan = null;
            this._token = { id: null };
            this.pasangPohon([]);
            this.panelRiwayat = false;
            this.$nextTick(() => this.$refs.kolom?.focus());
        },

        mulaiBersih() {
            this.pesan = [];
            this.modeSapa = false;
            this.dipilih = null;
            this.adaHantu = false;
            pohon?.hapusPratinjau();
        },

        async hapusObrolan(id) {
            if (this.mauHapus !== id) {
                this.mauHapus = id; // ketuk sekali lagi untuk memastikan
                setTimeout(() => this.mauHapus === id && (this.mauHapus = null), 3000);
                return;
            }
            this.mauHapus = null;
            try {
                if (this.akun.masuk) await apiRiwayat('DELETE', `/api/riwayat/${id}`);
                else tamuObrolan.tulis(tamuObrolan.baca().filter((o) => o.id !== id));
            } catch {
                return this.tampilkan('Gagal menghapus obrolan. Coba lagi.');
            }
            const pohonDihapus = id === this.idObrolan ? [...this.pohonObrolan] : (this.daftarObrolan.find((o) => o.id === id)?.pohon ?? []);
            this.daftarObrolan = this.daftarObrolan.filter((o) => o.id !== id);
            pohonDihapus.forEach((k) => this.lepasDariAkun(k, id));
            if (id === this.idObrolan) {
                clearTimeout(this._tundaRiwayat);
                this.mulaiBersih();
                this.idObrolan = null;
                this._token = { id: null };
                this.pasangPohon([]);
            }
        },

        /** Simpan obrolan (ditunda sebentar supaya tidak mengirim terlalu sering). */
        simpanRiwayat() {
            clearTimeout(this._tundaRiwayat);
            this._tundaRiwayat = setTimeout(() => this.simpanSekarang(), 400);
        },

        /** Simpan sekarang juga. Isi dan obrolannya dicatat saat ini, jadi aman walau user pindah obrolan. */
        simpanSekarang() {
            clearTimeout(this._tundaRiwayat);
            this._tundaRiwayat = null;
            if (!this.pesan.length) return;
            const token = this._token;
            const pesan = JSON.parse(JSON.stringify(this.pesan.slice(-MAKS_RIWAYAT))).map(({ id, ...m }) => m);
            const judul = judulDari(pesan);
            const diubah = new Date().toISOString();
            const pohonIni = [...this.pohonObrolan];
            const catatDaftar = (id) => {
                this.daftarObrolan = [{ id, judul, diubah, pohon: pohonIni }, ...this.daftarObrolan.filter((o) => o.id !== id)];
                if (token === this._token) this.idObrolan = id;
            };

            if (!this.akun.masuk) {
                token.id ??= `L${Date.now()}`;
                tamuObrolan.tulis([{ id: token.id, judul, diubah, pesan, pohon: pohonIni }, ...tamuObrolan.baca().filter((o) => o.id !== token.id)]);
                catatDaftar(token.id);
                return;
            }
            // berurutan, supaya obrolan baru tidak terbuat dua kali
            this._antrian = this._antrian.then(async () => {
                try {
                    const r = await apiRiwayat('PUT', '/api/riwayat', { id: token.id, pesan, pohon: pohonIni });
                    token.id = r.id;
                    catatDaftar(r.id);
                } catch {
                    /* offline: dicoba lagi saat pesan berikutnya */
                }
            });
        },

        waktuObrolan(iso) {
            if (!iso) return '';
            const d = new Date(iso);
            const hari = Math.floor((new Date().setHours(0, 0, 0, 0) - new Date(d).setHours(0, 0, 0, 0)) / 864e5);
            if (hari <= 0) return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            if (hari === 1) return 'Kemarin';
            if (hari < 7) return `${hari} hari lalu`;
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        },

        /** Ambil pohon milik user dari server (kalau login); gagal -> tetap pakai localStorage. */
        async muatPohonServer() {
            try {
                const r = await fetch('/api/pohon', { headers: { Accept: 'application/json' } });
                if (!r.ok) return;
                const kode = await r.json();
                if (Array.isArray(kode) && kode.length) {
                    this.akun.pohon = kode;
                    this.akun.simpan();
                }
            } catch {
                /* offline: pakai yang di localStorage */
            }
        },

        /** Simpan/hapus anggota pohon di server (kalau login). */
        kirimPohonServer(metode, kode) {
            if (!this.akun.masuk) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            fetch(metode === 'hapus' ? `/api/pohon/${encodeURIComponent(kode)}` : '/api/pohon', {
                method: metode === 'hapus' ? 'DELETE' : 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                body: metode === 'hapus' ? undefined : JSON.stringify({ kode }),
            }).catch(() => {});
        },

        // ---------- turunan ----------
        get panjang() {
            return (this.modeSapa ? this.teksSapa : this.teks).length;
        },
        /** semua penerima "Coba sapa dia": orang di pohon dulu, lalu keluarga lain, lalu teman sebaya */
        get kelompokPenerima() {
            const label = (k) => `${sapaanUtama(k)} · ${HUBUNGAN[k].nama.toLowerCase()}`;
            const diPohon = this.pohonObrolan.filter((k) => HUBUNGAN[k]);
            const lain = Object.keys(HUBUNGAN).filter((k) => !diPohon.includes(k));
            return [
                { judul: 'Di pohonmu', isi: diPohon.map((k) => ({ kode: k, label: label(k) })) },
                { judul: diPohon.length ? 'Keluarga lain' : 'Keluarga', isi: lain.map((k) => ({ kode: k, label: label(k) })) },
                { judul: 'Lainnya', isi: [{ kode: 'teman', label: 'Teman sebaya' }] },
            ].filter((g) => g.isi.length);
        },
        get daftarPenerima() {
            return this.kelompokPenerima.flatMap((g) => g.isi);
        },
        /** saran awal tampil sampai pesan pertama dikirim (mengetik saja tidak menyembunyikannya) */
        get tampilSambutan() {
            return !this.pesan.length && !this.memuat;
        },
        SARAN: [
            { teks: 'suami etek aku panggil apa?', ket: 'Kartu jalur + pohon', ikon: 'jalur' },
            { teks: 'apa itu bako?', ket: 'Kartu adat bersumber', ikon: 'adat' },
            { teks: 'uwo itu siapa?', ket: 'Sapaan yang ambigu', ikon: 'tanya' },
            { teks: 'coba sapa mamak', ket: 'Nilai nada pesanmu', ikon: 'nada' },
        ],
        get infoDipilih() {
            return this.dipilih ? HUBUNGAN[this.dipilih] : null;
        },

        // ---------- kirim ----------
        async kirim(teksLangsung) {
            const teks = (teksLangsung ?? this.teks).trim();
            if (!teks || this.memuat) return;
            if (teks.length > BATAS) return this.tampilkan(`Maksimal ${BATAS} karakter, ya.`);
            if (/^coba sapa/i.test(teks)) {
                this.bukaSapa(teks);
                return;
            }
            if (!this.akun.pakaiKuota('tanya')) return;
            this.teks = '';
            this.tambahPesan({ peran: 'user', teks });
            this.akun.hitung.tanya++;
            this.akun.catat('tanya');
            if (this.akun.hitung.tanya >= 10) this.akun.beriLencana('rajin_bertanya');

            const hasil = await this.denganMuat(LANGKAH, () => api.tanya(teks, this.pohonObrolan), teks);
            const p = this.tambahPesan({ peran: 'ai', tersimpan: false, ...hasil });

            this.simpanRiwayat();
            if (p.jenis_kartu === 'adat' && p.ditemukan) this.akun.catat('adat');
            const kodeAdat = p.jenis_kartu === 'adat' && p.ditemukan ? hubunganDariAdat(p) : null;
            if (kodeAdat) {
                // kartu adat ikut menyalakan pohon: tunjukkan orang/pihak yang dibicarakan (tidak disimpan)
                this.dipilih = null;
                pohon?.pratinjau(kodeAdat);
                this.adaHantu = false;
            } else if (p.jenis_kartu === 'jalur' && p.kode_hubungan) {
                this.dipilih = null;
                pohon?.pratinjau(p.kode_hubungan);
                this.adaHantu = p.boleh_simpan;
            } else {
                pohon?.hapusPratinjau();
                this.adaHantu = false;
            }
        },

        bukaSapa(teks) {
            const m = teks.toLowerCase();
            // cari penerima dari kata di kalimat ("coba sapa mamak"): orang di pohon dulu, lalu semua hubungan
            const urut = [...new Set([...this.pohonObrolan, ...Object.keys(HUBUNGAN)])].filter((k) => HUBUNGAN[k]);
            const kata = (k) => sapaanUtama(k).toLowerCase().replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const cocok = urut.find((k) => !BUKAN_SAPAAN.includes(sapaanUtama(k)) && new RegExp(`(^|[^a-z])${kata(k)}([^a-z]|$)`).test(m));
            if (cocok) this.penerima = cocok;
            this.teks = '';
            this.modeSapa = true;
            this.$nextTick(() => this.$refs.kolom?.focus());
        },

        async kirimSapa() {
            const teks = this.teksSapa.trim();
            if (!teks || this.memuat) return;
            if (teks.length > BATAS) return this.tampilkan(`Maksimal ${BATAS} karakter, ya.`);
            if (!this.akun.pakaiKuota('tanya')) return;
            const r = this.daftarPenerima.find((x) => x.kode === this.penerima);
            this.tambahPesan({ peran: 'user', teks, untuk: r?.label });
            this.teksSapa = '';
            this.modeSapa = false;
            const hasil = await this.denganMuat(LANGKAH_NADA, () => api.nada(teks, this.penerima));
            this.tambahPesan({ peran: 'ai', ...hasil });
            this.simpanRiwayat();
            this.akun.catat('sapa');
        },

        /** chip terbang ke kolom ketik dulu, baru dikirim */
        async pilihChip(chip, el) {
            if (this.memuat) return;
            const kolom = this.$refs.kolom;
            if (el && kolom && !kurangiGerak()) {
                const a = el.getBoundingClientRect();
                const b = kolom.getBoundingClientRect();
                const klon = el.cloneNode(true);
                // buang atribut Alpine supaya salinan tidak diinisialisasi ulang tanpa konteks x-for
                [klon, ...klon.querySelectorAll('*')].forEach((n) => [...n.attributes].forEach((at) => /^(x-|:|@)/.test(at.name) && n.removeAttribute(at.name)));
                klon.setAttribute('x-ignore', '');
                Object.assign(klon.style, { position: 'fixed', left: `${a.left}px`, top: `${a.top}px`, margin: 0, zIndex: 70, pointerEvents: 'none' });
                document.body.appendChild(klon);
                el.style.visibility = 'hidden';
                await animate(klon, { x: [0, b.left + 16 - a.left], y: [0, b.top + 8 - a.top], scale: [1, 0.85], opacity: [1, 0.2] }, { duration: 0.28, ease: [0.22, 1, 0.36, 1] });
                klon.remove();
                el.style.visibility = '';
            }
            this.kirim(chip);
        },

        // ---------- pohon ----------
        simpan(p, el) {
            if (!p.boleh_simpan || p.tersimpan) return;
            if (this.pohonTeman) this.lihatPohonku();
            if (this.pohonObrolan.length >= MAKS_ANGGOTA) return this.tampilkan(`Pohonmu sudah penuh (maks ${MAKS_ANGGOTA} orang).`);
            this.pohonObrolan = [...this.pohonObrolan, p.kode_hubungan];
            this.tambahKeAkun(p.kode_hubungan);
            p.tersimpan = true;
            this.pesan.forEach((q) => {
                if (q.kode_hubungan === p.kode_hubungan) q.boleh_simpan = false;
            });
            this.adaHantu = false;
            const papan = pohon?.simpan(p.kode_hubungan);
            percikDari(el, 8);
            setTimeout(() => this.akun.tambahXP(5, papan?.offsetParent ? papan : el), 250);
            this.akun.catat('simpan');
            this.akun.beriLencana('pohon_pertama');
            if (this.akun.pohon.length >= 10) this.akun.beriLencana('keluarga_lengkap');
            this.tampilkan(`${p.kartu.depan.sapaan} sudah masuk pohonmu.`);
            this.simpanRiwayat();
        },

        hapusAnggota(kode) {
            this.pohonObrolan = this.pohonObrolan.filter((k) => k !== kode);
            this.lepasDariAkun(kode);
            this.dipilih = null;
            this.pesan.forEach((q) => {
                if (q.kode_hubungan === kode) Object.assign(q, { tersimpan: false, boleh_simpan: true, alasan_tidak_simpan: null });
            });
            pohon?.setAnggota(this.pohonObrolan);
            this.simpanRiwayat();
        },

        aturUlangPohon() {
            const lama = [...this.pohonObrolan];
            this.pohonObrolan = [];
            lama.forEach((k) => this.lepasDariAkun(k));
            this.dipilih = null;
            this.segarkanStatusKartu();
            pohon?.setAnggota(this.pohonObrolan);
            this.simpanRiwayat();
        },

        /** status tombol "Simpan ke pohon" di kartu jalur mengikuti pohon obrolan ini */
        segarkanStatusKartu() {
            const ph = this.pohonObrolan;
            this.pesan.forEach((q) => {
                if (q.peran !== 'ai' || q.jenis_kartu !== 'jalur' || !q.kode_hubungan) return;
                const ada = ph.includes(q.kode_hubungan);
                const penuh = ph.length >= MAKS_ANGGOTA;
                Object.assign(q, { tersimpan: ada, boleh_simpan: !ada && !penuh && !!HUBUNGAN[q.kode_hubungan], alasan_tidak_simpan: ada ? 'sudah_ada' : penuh ? 'pohon_penuh' : null });
            });
        },

        pakaiKalimat(kalimat, penerima) {
            this.teksSapa = kalimat;
            this.penerima = penerima;
            this.modeSapa = true;
            this.$nextTick(() => this.$refs.kolom?.focus());
        },

        zoomPohon(f) {
            pohon?.zoom(f);
        },
        resetKamera() {
            pohon?.aturUlangKamera();
        },
        fokusAnggota(kode) {
            pohon?.fokus(kode);
        },

        bukaPohon() {
            this.panelPohon = true;
            this.$nextTick(() => pohon?.ukurUlang());
        },

        mulaiGeserPembagi(e) {
            const wadah = this.$refs.wadah;
            if (!wadah) return;
            e.preventDefault();
            const r = wadah.getBoundingClientRect();
            const gerak = (ev) => {
                const persen = Math.min(72, Math.max(28, ((ev.clientX - r.left) / r.width) * 100));
                this.lebarTanya = Math.round(persen * 10) / 10;
            };
            const lepas = () => {
                window.removeEventListener('pointermove', gerak);
                window.removeEventListener('pointerup', lepas);
                localStorage.setItem('sapominang:lebarTanya', String(this.lebarTanya));
            };
            window.addEventListener('pointermove', gerak);
            window.addEventListener('pointerup', lepas);
        },

        resetPembagi() {
            this.lebarTanya = 45;
            localStorage.removeItem('sapominang:lebarTanya');
        },

        // ---------- bantuan ----------
        tambahPesan(isi) {
            const p = { id: idBaru(), ...isi };
            this.pesan.push(p);
            this.$nextTick(() => {
                const el = this.$refs.riwayat;
                el?.scrollTo({ top: el.scrollHeight, behavior: kurangiGerak() ? 'auto' : 'smooth' });
            });
            return this.pesan[this.pesan.length - 1];
        },

        async denganMuat(langkah, kerja, teksAsli) {
            this.memuat = true;
            this.langkahTeks = langkah;
            this.langkah = 0;
            const t = setInterval(() => (this.langkah = Math.min(this.langkah + 1, langkah.length - 1)), 260);
            try {
                return await kerja();
            } catch (e) {
                return {
                    jenis_kartu: 'tolak',
                    kartu: {
                        depan: { ringkas: e.message === 'waktu_habis' ? 'Jawabannya kelamaan. Coba kirim lagi, ya.' : 'Maaf, ada gangguan. Coba lagi sebentar lagi.' },
                        belakang: {},
                    },
                    chip: teksAsli ? [teksAsli] : [],
                    boleh_simpan: false,
                };
            } finally {
                clearInterval(t);
                this.memuat = false;
            }
        },

        tampilkan(teks) {
            this.notifikasi = teks;
            clearTimeout(this._tNotif);
            this._tNotif = setTimeout(() => (this.notifikasi = ''), 2600);
        },

        toggleRekam() {
            if (!this.bisaRekam) return this.tampilkan('Browser ini belum mendukung rekam suara. Pakai Chrome atau Edge.');
            if (this.merekam) {
                this._pengenal?.stop();
                this.merekam = false;
                return;
            }
            hentikanSuara();
            this.suaraAktifId = null;
            const targetSapa = this.modeSapa;
            this._pengenal = buatPengenalSuara({
                onHasil: (hasil) => {
                    if (targetSapa) this.teksSapa = hasil;
                    else this.teks = hasil;
                },
                onSelesai: () => {
                    this.merekam = false;
                    this.$nextTick(() => this.$refs.kolom?.focus());
                },
                onGalat: (pesan) => this.tampilkan(pesan),
            });
            if (!this._pengenal) return;
            this.merekam = true;
            try {
                this._pengenal.start();
            } catch {
                this.merekam = false;
            }
        },

        // kodePenerima: kode hubungan tokoh yang berbicara (null = Etek). Suara Etek diubah sesuai tokoh.
        kenapa(p) {
            return kenapaSapaan(p.kode_hubungan, p.kartu?.depan?.sapaan);
        },

        bacakan(id, teks, kodePenerima = null, tokohPaksa = null) {
            if (!this.bisaSuara) return this.tampilkan('Browser ini belum mendukung suara.');
            if (this.suaraAktifId === id) {
                hentikanSuara();
                this.suaraAktifId = null;
                return;
            }
            this.suaraAktifId = id;
            const gender = kodePenerima ? genderUntukPenerima(kodePenerima) : 'p';
            const tokoh = tokohPaksa || (kodePenerima && kodePenerima !== 'teman' ? (TOKOH_TAMU[kodePenerima] ?? 'etek') : 'etek');
            ucapkanEtek(teks, {
                tokoh,
                gender,
                onSelesai: () => {
                    if (this.suaraAktifId === id) this.suaraAktifId = null;
                },
            }).then((ok) => {
                if (!ok && this.suaraAktifId === id) this.suaraAktifId = null;
            });
        },
    };
}

/** Kartu yang bisa dibalik: pegas 3D, percikan, geser atas/bawah, Enter/Spasi. */
export function kartu() {
    let sudut = 0;
    let awalY = null;
    return {
        terbalik: false,
        init() {
            const el = this.$el;
            const jenis = el.dataset.jenis;
            if (jenis === 'adat') setTimeout(() => el.querySelector('.halaman-kipas')?.classList.add('terbuka'), 350);
            gerak(el, { opacity: [0, 1], y: [18, 0], scale: [0.97, 1] }, { duration: 0.35, ease: [0.22, 1, 0.36, 1] });
            // "mengintip": kartu sedikit berputar lalu kembali, tanda bisa dibalik
            if ((jenis === 'jalur' || jenis === 'adat') && !kurangiGerak()) {
                setTimeout(() => {
                    const putar = this.$refs.putar;
                    if (putar && !this.terbalik) animate(putar, { rotateY: [0, -18, 0] }, { duration: 0.7, ease: [0.45, 0, 0.25, 1] });
                }, 1500);
            }
        },
        /** ketuk di mana saja pada kartu (selain tombol/tautan) untuk membalik */
        ketuk(e) {
            if (e.target.closest('button, a, select, input, textarea')) return;
            if (window.getSelection()?.toString()) return;
            this.balik();
        },
        balik() {
            const putar = this.$refs.putar;
            if (!putar) return;
            this.terbalik = !this.terbalik;
            sudut += 180;
            if (kurangiGerak()) {
                putar.style.transform = `rotateY(${sudut}deg)`;
            } else {
                animate(putar, { rotateY: sudut }, { type: 'spring', bounce: 0.12, visualDuration: 0.42 });
                setTimeout(() => percikDari(putar, 7), 260);
            }
            this.$nextTick(() => (this.terbalik ? this.$refs.belakang : this.$refs.depan)?.focus({ preventScroll: true }));
        },
        tekan(e) {
            if (e.target.closest('button, a')) return;
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.balik();
            }
        },
        mulaiGeser(e) {
            awalY = e.touches?.[0]?.clientY ?? null;
        },
        akhirGeser(e) {
            if (awalY == null) return;
            const dy = (e.changedTouches?.[0]?.clientY ?? awalY) - awalY;
            if (Math.abs(dy) > 45) this.balik();
            awalY = null;
        },
    };
}

/** Meter kato nan ampek: jarum berayun dengan pegas, segmen terisi gelombang emas. */
export function meterNada(p) {
    const URUT = ['mandaki', 'manurun', 'mandata', 'malereang'];
    return {
        URUT,
        diterapkan: false,
        sudutLabel(label) {
            return -67.5 + URUT.indexOf(label) * 45;
        },
        busur(i, r1 = 62, r2 = 92) {
            // segmen setengah lingkaran (kiri ke kanan), pusat (100,100)
            const a0 = Math.PI + (i * Math.PI) / 4 + 0.025;
            const a1 = Math.PI + ((i + 1) * Math.PI) / 4 - 0.025;
            const t = (r, a) => `${(100 + r * Math.cos(a)).toFixed(2)} ${(100 + r * Math.sin(a)).toFixed(2)}`;
            return `M${t(r2, a0)} A${r2} ${r2} 0 0 1 ${t(r2, a1)} L${t(r1, a1)} A${r1} ${r1} 0 0 0 ${t(r1, a0)} Z`;
        },
        titikBendera(label) {
            const a = Math.PI + (URUT.indexOf(label) + 0.5) * (Math.PI / 4);
            return { x: 100 + 100 * Math.cos(a), y: 100 + 100 * Math.sin(a) };
        },
        p,
        init() {
            // SVG: pakai Web Animations dengan titik putar tetap (0,0) supaya jarum berputar dari porosnya
            const cepat = kurangiGerak();
            const target = this.sudutLabel(p.label);
            const jarum = this.$refs.jarum;
            if (jarum) {
                jarum.style.transformOrigin = '0 0';
                jarum.animate(
                    [-90, target + 14, target - 6, target + 2.5, target - 1, target].map((d) => ({ transform: `rotate(${d}deg)` })),
                    { duration: cepat ? 1 : 1300, delay: cepat ? 0 : 250, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'forwards' },
                );
            }
            this.$refs.air?.animate([{ transform: 'translateY(60px)' }, { transform: 'translateY(0)' }], { duration: cepat ? 1 : 1100, delay: cepat ? 0 : 400, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'both' });
            this.$refs.bendera?.animate(
                [{ transform: 'translateY(-30px)', opacity: 0 }, { transform: 'translateY(3px)', opacity: 1, offset: 0.7 }, { transform: 'none', opacity: 1 }],
                { duration: cepat ? 1 : 550, delay: cepat ? 0 : 950, easing: 'ease-out', fill: 'both' },
            );
        },
        tokens() {
            // pecah kalimat jadi potongan; tandai kata yang perlu diganti
            if (!p.kata_diganti?.length) return [{ teks: p.teks }];
            const pola = new RegExp(`\\b(${p.kata_diganti.map((k) => k.dari).join('|')})\\b`, 'gi');
            const hasil = [];
            let akhir = 0;
            for (const m of p.teks.matchAll(pola)) {
                if (m.index > akhir) hasil.push({ teks: p.teks.slice(akhir, m.index) });
                const g = p.kata_diganti.find((k) => k.dari.toLowerCase() === m[0].toLowerCase());
                hasil.push({ teks: m[0], baru: g?.ke ?? '' });
                akhir = m.index + m[0].length;
            }
            if (akhir < p.teks.length) hasil.push({ teks: p.teks.slice(akhir) });
            return hasil;
        },
        terapkan() {
            this.diterapkan = true;
        },
        kalimatBaru() {
            return this.tokens()
                .map((t) => (t.baru !== undefined ? t.baru : t.teks))
                .join('')
                .replace(/\s+([,.!?])/g, '$1')
                .replace(/,\s*,+/g, ',')
                .replace(/\s+/g, ' ')
                .replace(/^[,\s]+|[,\s]+$/g, '');
        },
    };
}
