// Halaman Profil: statistik, peta aktivitas, lencana.
import { HUBUNGAN, POSISI } from './data/hubungan.js';
import { TINGKAT_NAMA } from './akun.js';

const IKON = {
    pohon: 'M12 21v-6M12 15c-4 0-7-2.6-7-6a7 7 0 0 1 14 0c0 3.4-3 6-7 6z',
    rumah: 'M3 11 12 4l9 7M5 10v10h14V10M10 20v-5h4v5',
    chat: 'M4 5h16v10H9l-5 4z',
    bintang: 'M12 3l2.6 5.5 6 .8-4.4 4.2 1.1 6L12 16.6 6.7 19.5l1.1-6L3.4 9.3l6-.8z',
    telinga: 'M8 18c0 1.7 1.3 3 3 3 2.5 0 3-2 4-4 1.2-2.3 3-3.5 3-7a6 6 0 0 0-12 0M10 10a2 2 0 0 1 4 0c0 1.5-2 2-2 4',
    api: 'M12 3c3 4 6 6.5 6 11a6 6 0 0 1-12 0c0-3 1.5-5 3-6.5 0 2 1 3 2 3.5C11 8 11 5.5 12 3z',
    kalender: 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4',
    peti: 'M4 10h16v10H4zM4 10c0-3 3-5 8-5s8 2 8 5M10 13h4',
    buku: 'M5 4h10a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3zM9 8h6',
};

export function profil() {
    return {
        HUBUNGAN,
        POSISI,
        IKON,
        TINGKAT_NAMA,
        yakinUlang: false,
        get statistik() {
            const a = this.$store.akun;
            return [
                { label: 'Total XP', nilai: a.statistik.xpTotal, ikon: 'M12 3l2.6 5.5 6 .8-4.4 4.2 1.1 6L12 16.6 6.7 19.5l1.1-6L3.4 9.3l6-.8z', warna: 'bg-emas/20 text-emas-tua' },
                { label: 'Pertanyaan', nilai: a.hitung.tanya, ikon: 'M4 5h16v10H9l-5 4z', warna: 'bg-marun/10 text-marun' },
                { label: 'Orang di pohon', nilai: a.pohon.length, ikon: 'M12 21v-6M12 15c-4 0-7-2.6-7-6a7 7 0 0 1 14 0c0 3.4-3 6-7 6z', warna: 'bg-suku-muda text-suku' },
                { label: 'Akurasi Tebak', nilai: `${a.akurasi('tebak')}%`, ikon: 'M12 21a9 9 0 1 1 0-18 9 9 0 0 1 0 18zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8z', warna: 'bg-suku-muda text-suku' },
                { label: 'Akurasi Sopan', nilai: `${a.akurasi('sopan')}%`, ikon: 'M4 16a8 8 0 0 1 16 0M12 16l4-5', warna: 'bg-bako-muda text-bako' },
                { label: 'Kombo terbaik', nilai: a.statistik.komboTerbaik, ikon: 'M12 3c3 4 6 6.5 6 11a6 6 0 0 1-12 0c0-3 1.5-5 3-6.5 0 2 1 3 2 3.5C11 8 11 5.5 12 3z', warna: 'bg-oranye/15 text-oranye' },
            ];
        },
        /** 5 minggu terakhir, kolom Senin–Minggu */
        get hari() {
            const akt = this.$store.akun.aktivitas;
            const kini = new Date();
            kini.setHours(12, 0, 0, 0);
            const geserSenin = (kini.getDay() + 6) % 7;
            const awal = new Date(kini);
            awal.setDate(kini.getDate() - geserSenin - 28);
            const hasil = [];
            for (let i = 0; i < 35; i++) {
                const d = new Date(awal);
                d.setDate(awal.getDate() + i);
                const t = d.toLocaleDateString('sv');
                hasil.push({ tanggal: t, n: akt[t] ?? 0, kosong: d > kini, label: d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) });
            }
            return hasil;
        },
        punya(l) {
            return this.$store.akun.lencana.includes(l.kode);
        },
        /** lencana yang sudah didapat di depan, sisanya diurutkan dari yang paling dekat selesai */
        get lencanaUrut() {
            const a = this.$store.akun;
            const sisa = (l) => (this.punya(l) ? -1 : 1 - a.progresLencana(l) / l.target);
            return [...a.LENCANA].sort((x, y) => sisa(x) - sisa(y));
        },
        gantiAvatar(a) {
            this.$store.akun.avatar = a;
            this.$store.akun.simpan();
        },
    };
}
