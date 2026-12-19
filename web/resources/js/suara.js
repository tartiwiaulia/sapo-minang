// Fitur suara di browser: Speech-to-Text (rekam ucapan) & Text-to-Speech (dengarkan ucapan).
// Memakai Web Speech API bawaan browser (Chrome / Edge).

const PADANAN_MINANG = [
    [/\b(?:hamba|ambon|amboh)\b/gi, 'ambo'],
    [/\b(?:kok boleh|ko buliah)\b/gi, 'kok buliah'],
    [/\b(?:terima kasih|tarima kasih)\b/gi, 'tarimo kasih'],
    [/\b(?:inyak|inyik)\b/gi, 'inyiak'],
    [/\b(?:mintua|mintuwo)\b/gi, 'mintuo'],
    [/\b(?:sumanda|sumando)\b/gi, 'sumando'],
    [/\b(?:pak etik|pak etek)\b/gi, 'pak etek'],
    [/\b(?:mak tuo|mak tua)\b/gi, 'mak tuo'],
    [/\b(?:pak tuo|pak tua)\b/gi, 'pak tuo'],
];

/** Perbaiki kata Minang yang sering salah tangkap oleh STT bahasa Indonesia. */
export function rapikanTranskripSuara(teks) {
    let t = teks.trim();
    for (const [pola, ganti] of PADANAN_MINANG) t = t.replace(pola, ganti);
    return t;
}

export function dukungRekam() {
    return !!(window.SpeechRecognition || window.webkitSpeechRecognition);
}

export function dukungSuara() {
    return 'speechSynthesis' in window;
}

/**
 * Buat pengenal suara satu-sesi.
 * @param {{ onHasil: (teks: string, final: boolean) => void, onSelesai: () => void, onGalat: (pesan: string) => void }} cb
 */
export function buatPengenalSuara(cb) {
    const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SR) return null;
    const rec = new SR();
    rec.lang = 'id-ID';
    rec.interimResults = true;
    rec.continuous = false;
    rec.maxAlternatives = 1;

    rec.onresult = (e) => {
        let gabung = '';
        let adaFinal = false;
        for (let i = 0; i < e.results.length; i++) {
            gabung += e.results[i][0].transcript;
            if (e.results[i].isFinal) adaFinal = true;
        }
        cb.onHasil?.(rapikanTranskripSuara(gabung), adaFinal);
    };
    rec.onerror = (e) => {
        const pesan = {
            'not-allowed': 'Izin mikrofon ditolak. Aktifkan mikrofon di pengaturan browser.',
            'no-speech': 'Suara tidak terdengar. Coba ucapkan lebih dekat ke mikrofon.',
            network: 'Rekam suara butuh koneksi internet di browser.',
            aborted: '',
        }[e.error] ?? 'Gagal merekam suara. Coba lagi.';
        if (pesan) cb.onGalat?.(pesan);
    };
    rec.onend = () => cb.onSelesai?.();
    return rec;
}

const PENERIMA_LAKI = new Set([
    'ayah', 'saudara_lk_ibu', 'suami_saudara_pr_ibu', 'saudara_lk_ayah',
    'suami_saudara_pr_ayah', 'kakek_ibu', 'kakek_ayah', 'saudara_lk',
    'anak_saudara_lk', 'suami_saudara_pr', 'anak_saudara_lk_ibu',
]);

export const genderUntukPenerima = (kode) => (PENERIMA_LAKI.has(kode) ? 'l' : 'p');

/**
 * Bacakan teks dengan Text-to-Speech browser.
 * @param {string} teks
 * @param {{ gender?: 'p'|'l', onSelesai?: () => void }} opsi
 */
export function ucapkan(teks, opsi = {}) {
    if (!dukungSuara() || !teks) return false;
    window.speechSynthesis.cancel();
    // buang label pembicara di depan (misal `Mamak: "..."`)
    const bersih = teks.replace(/^[^:]{1,24}:\s*/, '').replace(/[“”"]/g, '').trim();
    const u = new SpeechSynthesisUtterance(bersih);
    u.lang = 'id-ID';
    const suara = window.speechSynthesis.getVoices().filter((v) => v.lang.toLowerCase().startsWith('id'));
    if (suara.length) {
        const cari = opsi.gender === 'l' ? /ardi|male|pria/i : /gadis|female|wanita/i;
        u.voice = suara.find((v) => cari.test(v.name)) ?? suara[0];
    }
    u.rate = 0.96;
    u.pitch = opsi.gender === 'l' ? 0.9 : 1.06;
    u.onend = () => opsi.onSelesai?.();
    u.onerror = () => opsi.onSelesai?.();
    window.speechSynthesis.speak(u);
    return true;
}

export function hentikanSuara() {
    if (dukungSuara()) window.speechSynthesis.cancel();
}
