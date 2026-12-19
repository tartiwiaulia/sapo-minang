// Halaman Kamus: 22 hubungan sebagai kartu yang bisa dibalik, dengan cari dan saring.
import { HUBUNGAN, POSISI } from './data/hubungan.js';
import { kurangiGerak } from './gerak.js';

const SEMUA = Object.entries(HUBUNGAN).map(([kode, h]) => ({ kode, ...h }));

export function kamus() {
    const sudahDibalik = new Set();
    return {
        POSISI,
        cari: '',
        saring: 'semua',
        terbalik: {},
        get daftar() {
            const q = this.cari.trim().toLowerCase();
            return SEMUA.filter((h) => (this.saring === 'semua' || h.posisi === this.saring) && (!q || [h.nama, ...h.sapaan, h.peran].join(' ').toLowerCase().includes(q)));
        },
        jumlah(p) {
            return p === 'semua' ? SEMUA.length : SEMUA.filter((h) => h.posisi === p).length;
        },
        balik(kode, el) {
            this.terbalik[kode] = !this.terbalik[kode];
            const putar = el.querySelector('.kartu-putar');
            if (putar) {
                const ke = this.terbalik[kode] ? 180 : 0;
                if (kurangiGerak()) putar.style.transform = `rotateY(${ke}deg)`;
                else putar.animate([{ transform: `rotateY(${180 - ke}deg)` }, { transform: `rotateY(${ke}deg)` }], { duration: 700, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'forwards' });
            }
            if (this.terbalik[kode] && !sudahDibalik.has(kode)) {
                sudahDibalik.add(kode);
                this.$store.akun.hitung.kamus++;
                this.$store.akun.catat('kamus');
            }
        },
    };
}
