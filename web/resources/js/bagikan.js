// Bagikan ke WhatsApp: membuka aplikasi/web WhatsApp dengan pesan yang sudah terisi.
import { HUBUNGAN, sapaanUtama } from './data/hubungan.js';

export function bukaWA(teks) {
    window.open(`https://wa.me/?text=${encodeURIComponent(teks)}`, '_blank', 'noopener');
}

const asal = () => location.origin;

/** Tantangan game: temanmu membuka tautan dan langsung melihat skor yang harus dikalahkan. */
export function tantangTeman(game, skor, keterangan) {
    const nama = game === 'tebak' ? 'Tebak Sapaan' : 'Sopan atau Tidak?';
    const url = `${asal()}/main?tantang=${game}&skor=${encodeURIComponent(skor)}`;
    bukaWA(`Aku dapat ${keterangan} di ${nama} SapoMinang. Berani adu? Kalahkan skorku di sini 👉 ${url}`);
}

/** Pohon keluarga: daftar sapaan + tautan yang membuka pohon yang sama di halaman Batanyo. */
export function bagikanPohon(kode) {
    const valid = kode.filter((k) => HUBUNGAN[k]);
    const daftar = valid.map((k) => `• ${sapaanUtama(k)} (${HUBUNGAN[k].nama.toLowerCase()})`).join('\n');
    const url = `${asal()}/tanya?pohon=${valid.join(',')}`;
    bukaWA(`Ini pohon keluargaku di SapoMinang 🌳\n${daftar}\n\nLihat pohonnya dan buat punyamu sendiri 👉 ${url}`);
}

/** Baca ?pohon=a,b dari URL (hanya kode hubungan yang dikenal). */
export function pohonDariUrl(maks) {
    const q = new URLSearchParams(location.search).get('pohon');
    if (!q) return null;
    const kode = [...new Set(q.split(',').map((s) => s.trim()).filter((k) => HUBUNGAN[k]))].slice(0, maks);
    return kode.length ? kode : null;
}

/** Baca ?tantang=tebak&skor=120 dari URL. */
export function tantanganDariUrl() {
    const p = new URLSearchParams(location.search);
    const game = p.get('tantang');
    const skor = parseInt(p.get('skor') ?? '', 10);
    if (!['tebak', 'sopan'].includes(game) || !Number.isFinite(skor) || skor < 0 || skor > 100000) return null;
    return { game, skor };
}
