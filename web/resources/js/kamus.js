// Halaman Kamus: dua cara baca.
//  - Per sapaan: satu kartu untuk tiap kata sapaan (tanpa kembar), berisi siapa saja yang dipanggil begitu.
//  - Per hubungan: satu kartu untuk tiap hubungan, judulnya nama hubungan.
import { HUBUNGAN, POSISI, BUKAN_SAPAAN } from './data/hubungan.js';
import { kurangiGerak } from './gerak.js';

// Keterangan pemakaian tiap sapaan, diringkas dari kolom catatan tab AI 2. Belum dicek penutur asli.
const KET = {
    ibu: { Amak: 'umum di Minang', Mandeh: 'halus, sering di pantun dan lagu', Ibu: 'umum di kota' },
    ayah: { Apak: 'umum di Minang', Abak: 'umum di Minang', Ayah: 'umum di kota' },
    saudara_lk_ibu: { Mamak: 'sebutan umum', 'Mak Etek': 'untuk adik ibu', 'Mok Su': 'untuk adik bungsu ibu', 'Mak Dang': 'untuk kakak tertua ibu', 'Mak Ngah': 'untuk kakak ibu (anak tengah)', Uwan: 'untuk kakak ibu', Ongku: 'di Solok' },
    saudara_pr_ibu: { Etek: 'untuk adik ibu', 'Mak Tuo': 'untuk kakak ibu', 'Mak Ngah': 'untuk kakak ibu (anak tengah)' },
    suami_saudara_pr_ibu: { 'Pak Etek': 'suami adik ibu', 'Pak Tuo': 'suami kakak ibu', Sumando: 'sebutan posisinya dalam adat' },
    istri_saudara_lk_ibu: { Mintuo: 'perlu sumber kedua', Pasaman: 'perlu sumber kedua', Tante: 'di kota' },
    saudara_pr_ayah: { 'Mak Tuo': 'untuk kakak ayah', Uwo: 'untuk kakak ayah', Etek: 'untuk adik ayah', Osu: 'untuk adik bungsu ayah', Uncu: 'untuk adik bungsu ayah' },
    saudara_lk_ayah: { 'Pak Tuo': 'untuk kakak ayah', 'Pak Uwo': 'untuk kakak ayah', 'Pak Etek': 'untuk adik ayah', 'Pak Osu': 'untuk adik bungsu ayah', Om: 'di kota' },
    suami_saudara_pr_ayah: { 'Pak Etek': 'suami adik ayah', 'Pak Tuo': 'suami kakak ayah' },
    saudara_lk: { Uda: 'kakak laki-laki', Adiak: 'adik' },
    saudara_pr: { Uni: 'kakak perempuan', Adiak: 'adik' },
    suami_saudara_pr: { Uda: 'suami kakak perempuan', 'Urang Sumando': 'sebutan posisinya dalam adat' },
    istri_saudara_lk: { Uni: 'istri kakak laki-laki', Kakak: 'istri kakak laki-laki, di kota' },
    anak_saudara_lk_ibu: { Uda: 'kalau dia laki-laki dan lebih tua', Uni: 'kalau dia perempuan dan lebih tua' },
    anak_saudara_pr_ibu: { Uda: 'kalau dia laki-laki dan lebih tua', Uni: 'kalau dia perempuan dan lebih tua' },
    anak_saudara_pr_ayah: { Uda: 'kalau dia laki-laki dan lebih tua', Uni: 'kalau dia perempuan dan lebih tua' },
};

const SEMUA_HUBUNGAN = Object.entries(HUBUNGAN).map(([kode, h]) => ({ kode, ...h }));

// indeks per sapaan (tanpa "sebut nama")
const PER_SAPAAN = (() => {
    const peta = new Map();
    for (const h of SEMUA_HUBUNGAN) {
        for (const s of h.sapaan) {
            if (BUKAN_SAPAAN.includes(s.toLowerCase())) continue;
            if (!peta.has(s)) peta.set(s, { sapaan: s, pakai: [], sumber: new Set(), revisi: false });
            const e = peta.get(s);
            e.pakai.push({ kode: h.kode, nama: h.nama, posisi: h.posisi, ket: KET[h.kode]?.[s] ?? null });
            h.sumber.forEach((x) => e.sumber.add(x));
            e.revisi ||= !!h.revisi;
        }
    }
    return [...peta.values()]
        .map((e) => ({ ...e, sumber: [...e.sumber].sort(), id: `s-${e.sapaan.toLowerCase().replace(/\s+/g, '-')}` }))
        .sort((a, b) => a.sapaan.localeCompare(b.sapaan, 'id'));
})();

export function kamus() {
    const sudahDibalik = new Set();
    return {
        POSISI,
        jumlahHubungan: SEMUA_HUBUNGAN.length,
        mode: 'sapaan',
        cari: '',
        saring: 'semua',
        terbalik: {},
        get daftar() {
            const q = this.cari.trim().toLowerCase();
            if (this.mode === 'sapaan') {
                return PER_SAPAAN.filter((e) => (this.saring === 'semua' || e.pakai.some((p) => p.posisi === this.saring))
                    && (!q || [e.sapaan, ...e.pakai.map((p) => `${p.nama} ${p.ket ?? ''}`)].join(' ').toLowerCase().includes(q)));
            }
            return SEMUA_HUBUNGAN.filter((h) => (this.saring === 'semua' || h.posisi === this.saring)
                && (!q || [h.nama, ...h.sapaan, h.peran].join(' ').toLowerCase().includes(q)))
                .map((h) => ({ ...h, aid: h.id, id: `h-${h.kode}` }));
        },
        get jumlahSapaan() {
            return PER_SAPAAN.length;
        },
        jumlah(p) {
            if (this.mode === 'sapaan') return p === 'semua' ? PER_SAPAAN.length : PER_SAPAAN.filter((e) => e.pakai.some((x) => x.posisi === p)).length;
            return p === 'semua' ? SEMUA_HUBUNGAN.length : SEMUA_HUBUNGAN.filter((h) => h.posisi === p).length;
        },
        gantiMode(m) {
            if (this.mode === m) return;
            this.mode = m;
            this.terbalik = {};
        },
        warnaPosisi(p) {
            return { sasuku: 'bg-suku-muda text-suku', bako: 'bg-bako-muda text-bako', suku_lain: 'bg-lain-muda text-lain' }[p];
        },
        garisPosisi(p) {
            return { sasuku: 'bg-suku', bako: 'bg-bako', suku_lain: 'bg-lain' }[p];
        },
        balik(id, el) {
            this.terbalik[id] = !this.terbalik[id];
            const putar = el.querySelector('.kartu-putar');
            if (putar) {
                const ke = this.terbalik[id] ? 180 : 0;
                if (kurangiGerak()) putar.style.transform = `rotateY(${ke}deg)`;
                else putar.animate([{ transform: `rotateY(${180 - ke}deg)` }, { transform: `rotateY(${ke}deg)` }], { duration: 480, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'forwards' });
            }
            if (this.terbalik[id] && !sudahDibalik.has(id)) {
                sudahDibalik.add(id);
                this.$store.akun.hitung.kamus++;
                this.$store.akun.catat('kamus');
            }
        },
    };
}
