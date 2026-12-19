// Bagikan ke WhatsApp: membuka aplikasi/web WhatsApp dengan pesan yang sudah terisi.
import { HUBUNGAN, sapaanUtama } from './data/hubungan.js';

export function bukaWA(teks) {
    window.open(`https://wa.me/?text=${encodeURIComponent(teks)}`, '_blank', 'noopener');
}

// ---------- gambar kartu untuk dibagikan (dibuat di browser dengan canvas) ----------
function muatGambar(src) {
    return new Promise((r) => {
        const i = new Image();
        i.onload = () => r(i);
        i.onerror = () => r(null);
        i.src = src;
    });
}

function bungkus(ctx, teks, lebar) {
    const kata = teks.split(' ');
    const baris = [];
    let b = '';
    for (const k of kata) {
        const coba = b ? `${b} ${k}` : k;
        if (ctx.measureText(coba).width > lebar && b) {
            baris.push(b);
            b = k;
        } else b = coba;
    }
    if (b) baris.push(b);
    return baris;
}

/** Kartu 1080x1080 bergaya SapoMinang: judul kecil, judul besar, daftar baris, Etek di kanan bawah. */
async function buatKartu({ label, judul, baris = [], gambar = '/img/etek-lambai.webp' }) {
    const S = 1080;
    const c = document.createElement('canvas');
    c.width = c.height = S;
    const ctx = c.getContext('2d');
    const cs = getComputedStyle(document.documentElement);
    const serif = cs.getPropertyValue('--font-display').trim() || 'Georgia, serif';
    const sans = getComputedStyle(document.body).fontFamily || 'sans-serif';
    await document.fonts?.ready;

    // latar marun dengan cahaya emas
    const g = ctx.createLinearGradient(0, 0, S, S);
    g.addColorStop(0, '#b3241c');
    g.addColorStop(1, '#5c0e0e');
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, S, S);
    const cahaya = ctx.createRadialGradient(S * 0.85, S * 0.1, 0, S * 0.85, S * 0.1, S * 0.6);
    cahaya.addColorStop(0, 'rgba(255,210,80,0.35)');
    cahaya.addColorStop(1, 'rgba(255,210,80,0)');
    ctx.fillStyle = cahaya;
    ctx.fillRect(0, 0, S, S);
    // bingkai emas
    ctx.strokeStyle = '#e5a823';
    ctx.lineWidth = 10;
    ctx.strokeRect(36, 36, S - 72, S - 72);

    const etek = await muatGambar(gambar);
    if (etek) {
        const h = 560;
        const w = (etek.width / etek.height) * h;
        ctx.drawImage(etek, S - w - 50, S - h - 90, w, h);
    }

    ctx.fillStyle = '#ffd56a';
    ctx.font = `700 34px ${sans}`;
    ctx.fillText(label.toUpperCase(), 96, 150);
    ctx.fillStyle = '#fbf6ec';
    ctx.font = `600 86px ${serif}`;
    let y = 250;
    for (const l of bungkus(ctx, judul, S - 192).slice(0, 3)) {
        ctx.fillText(l, 96, y);
        y += 96;
    }
    y += 20;
    ctx.font = `500 40px ${sans}`;
    for (const l of baris.slice(0, 9)) {
        ctx.fillStyle = 'rgba(251,246,236,0.92)';
        ctx.fillText(l, 96, y);
        y += 58;
    }
    // kaki: merek
    ctx.fillStyle = '#fbf6ec';
    ctx.font = `600 52px ${serif}`;
    ctx.fillText('Sapo', 96, S - 96);
    const w1 = ctx.measureText('Sapo').width;
    ctx.fillStyle = '#ffd56a';
    ctx.fillText('Minang', 96 + w1, S - 96);
    return new Promise((r) => c.toBlob(r, 'image/png'));
}

/**
 * Bagikan dengan gambar. Ponsel: menu berbagi bawaan (pilih WhatsApp, gambar ikut terkirim).
 * Laptop: gambar disalin ke papan klip lalu WhatsApp Web dibuka (tinggal tempel Ctrl+V).
 * Mengembalikan pesan singkat untuk ditampilkan, atau null.
 */
export async function bagikanDenganGambar(kartu, teks, namaFile = 'sapominang.png') {
    let blob = null;
    try {
        blob = await buatKartu(kartu);
    } catch {
        blob = null;
    }
    const ponsel = matchMedia('(pointer: coarse)').matches;
    if (blob && ponsel && navigator.canShare) {
        const file = new File([blob], namaFile, { type: 'image/png' });
        if (navigator.canShare({ files: [file] })) {
            try {
                await navigator.share({ files: [file], text: teks });
                return null;
            } catch (e) {
                if (e?.name === 'AbortError') return null;
            }
        }
    }
    let disalin = false;
    if (blob && navigator.clipboard?.write && typeof ClipboardItem !== 'undefined') {
        try {
            await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
            disalin = true;
        } catch {
            disalin = false;
        }
    }
    bukaWA(teks);
    return disalin ? 'Gambar sudah disalin. Di WhatsApp, tempel (Ctrl+V) di chat sebelum mengirim.' : null;
}

const asal = () => location.origin;

/** Tantangan game: temanmu membuka tautan dan langsung melihat skor yang harus dikalahkan. */
export function tantangTeman(game, skor, keterangan) {
    const nama = game === 'tebak' ? 'Tebak Sapaan' : 'Sopan atau Tidak?';
    const url = `${asal()}/main?tantang=${game}&skor=${encodeURIComponent(skor)}`;
    return bagikanDenganGambar(
        { label: `Tantangan ${nama}`, judul: `Aku dapat ${keterangan}!`, baris: ['Berani adu denganku?', 'Kalahkan skorku di SapoMinang.'], gambar: '/img/etek-lambai.webp' },
        `Aku dapat ${keterangan} di ${nama} SapoMinang. Berani adu? Kalahkan skorku di sini 👉 ${url}`,
        'tantangan-sapominang.png',
    );
}

/** Pohon keluarga: daftar sapaan + tautan yang membuka pohon yang sama di halaman Batanyo. */
export function bagikanPohon(kode) {
    const valid = kode.filter((k) => HUBUNGAN[k]);
    const daftar = valid.map((k) => `• ${sapaanUtama(k)} (${HUBUNGAN[k].nama.toLowerCase()})`).join('\n');
    const url = `${asal()}/tanya?pohon=${valid.join(',')}`;
    const baris = valid.map((k) => `•  ${sapaanUtama(k)} — ${HUBUNGAN[k].nama.toLowerCase()}`);
    if (baris.length > 8) baris.splice(7, baris.length - 7, `…dan ${valid.length - 7} orang lagi`);
    return bagikanDenganGambar(
        { label: 'Pohon keluargaku', judul: `${valid.length} orang, ${valid.length} sapaan`, baris, gambar: '/img/etek.webp' },
        `Ini pohon keluargaku di SapoMinang 🌳\n${daftar}\n\nLihat pohonnya dan buat punyamu sendiri 👉 ${url}`,
        'pohon-sapominang.png',
    );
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
