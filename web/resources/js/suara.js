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
    return 'speechSynthesis' in window || typeof Audio !== 'undefined';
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
    if (!('speechSynthesis' in window) || !teks) return false;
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
    berhentiAudio();
    if (dukungSuara()) window.speechSynthesis.cancel();
}

// ---------------------------------------------------------------------------
// Suara Etek (model SapoMinang): rekaman asli teman tim untuk kalimat tetap di naskah
// (public/audio/etek/<kode>.mp3), model suara Etek di ai-service untuk kalimat lain
// (POST /api/suara), lalu suara bawaan browser kalau layanan AI mati.
// Suara AI: MMS-TTS Minang (CC BY-NC 4.0) + kNN-VC, dipakai atas izin pemilik suara.

const REKAMAN = [
    ["A03", "Oo…"],
    ["A04", "Maaf yo…"],
    ["A05", "Rancak!"],
    ["A06", "Waduh…"],
    ["A07", "Sanang!"],
    ["A09", "Assalamualaikum! Ambo Etek. Ado nan nio ditanyoan soal keluarga?"],
    ["A10", "Itu ambo! Saudara padusi ibumu dipanggil Etek."],
    ["A11", "Nan mano dulu, yo? Pilih salah ciek."],
    ["A12", "Iko caritonyo. Balik kartunyo untuak mambaco lengkap."],
    ["A13", "Alun ado sumbernyo. Etek indak namuah manebak."],
    ["A14", "Etek cuma tahu soal keluarga jo adat Minang."],
    ["A15", "Nadanyo pas untuak kawanmu."],
    ["A16", "Ka kawan pun, kato kasar tu indak elok. Caliak sarannyo."],
    ["A17", "Itu Mamak namonyo!"],
    ["A18", "Itu Pak Etek namonyo!"],
    ["A19", "Itu Mak Tuo namonyo!"],
    ["A20", "Itu Pak Tuo namonyo!"],
    ["A21", "Itu Uwo namonyo!"],
    ["A23", "Itu Uda namonyo!"],
    ["A24", "Itu Uni namonyo!"],
    ["A25", "Itu Amai namonyo!"],
    ["A26", "Itu Mintuo namonyo!"],
    ["A27", "Iyo nak, elok bana caro bahasamu."],
    ["A28", "Ondeh, santun bana. Sanang hati mandanga."],
    ["A29", "Iyo, rancak! Lah paham ambo."],
    ["A30", "Iyo, tarimo kasih yo!"],
    ["A31", "Eh, baitu caro mangecek ka urang tuo?"],
    ["A32", "Hmm… kurang elok caro mangecek tu."],
    ["A33", "Eh, kasar bana kato-kato tu."],
    ["A34", "Kok bantuak itu mangecek ka ambo?"],
];
const normal = (t) => t.toLowerCase().replace(/[^a-z]+/g, ' ').trim();
const KODE_REKAMAN = new Map(REKAMAN.map(([k, t]) => [normal(t), k]));
export const kodeRekaman = (teks) => KODE_REKAMAN.get(normal(teks)) ?? null;

let audioAktif = null;
let urlAktif = null;

function berhentiAudio() {
    if (audioAktif) {
        audioAktif.onended = audioAktif.onerror = null;
        audioAktif.pause();
        audioAktif = null;
    }
    if (urlAktif) URL.revokeObjectURL(urlAktif);
    urlAktif = null;
}

function putar(src, onSelesai) {
    return new Promise((resolve, reject) => {
        const a = new Audio(src);
        audioAktif = a;
        a.onended = () => onSelesai?.();
        a.onerror = () => reject(new Error('audio gagal'));
        a.play().then(resolve, reject);
    });
}

let _petaTokoh = null;
function petaTokoh() {
    _petaTokoh ??= fetch('/audio/tokoh/peta.json')
        .then((r) => (r.ok ? r.json() : {}))
        .catch(() => ({}));
    return _petaTokoh;
}

async function ambilSuaraModel(isi) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const r = await fetch('/api/suara', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'audio/wav', ...(token ? { 'X-CSRF-TOKEN': token } : {}) },
        body: JSON.stringify(isi),
    });
    if (!r.ok) throw new Error('suara ' + r.status);
    return URL.createObjectURL(await r.blob());
}

/**
 * Bacakan teks dengan suara Etek. `tokoh` = nama tokoh komik (amak, mamak, paketek, uwo, ...);
 * suara Etek diubah nadanya supaya cocok dengan tokoh itu.
 * @param {string} teks
 * @param {{ tokoh?: string, gender?: 'p'|'l', onSelesai?: () => void }} opsi
 */
export async function ucapkanEtek(teks, opsi = {}) {
    hentikanSuara();
    const bersih = teks.replace(/^[^:"]{1,24}:\s*/, '').replace(/[“”"]/g, '').trim();
    if (!bersih) return false;
    const tokoh = opsi.tokoh || 'etek';
    const kode = kodeRekaman(bersih);
    // klip tokoh yang sudah dibuat sebelumnya (suara Etek diubah per tokoh), tanpa perlu layanan AI
    const klip = (await petaTokoh())[`${tokoh}|${bersih}`];
    if (klip && !(kode && tokoh === 'etek')) {
        try {
            await putar(`/audio/tokoh/${klip}.mp3`, opsi.onSelesai);
            return true;
        } catch {
            berhentiAudio();
        }
    }
    try {
        if (kode && tokoh === 'etek') {
            await putar(`/audio/etek/${kode}.mp3`, opsi.onSelesai);
        } else {
            urlAktif = await ambilSuaraModel(kode ? { kode, tokoh } : { teks: bersih, tokoh });
            await putar(urlAktif, opsi.onSelesai);
        }
        return true;
    } catch {
        berhentiAudio();
        if (kode && tokoh === 'etek') {
            // layanan AI mati: rekaman asli tetap bisa diputar (hanya untuk Etek; tokoh lain pakai suara browser sesuai gender)
            try {
                await putar(`/audio/etek/${kode}.mp3`, opsi.onSelesai);
                return true;
            } catch {
                berhentiAudio();
            }
        }
        return ucapkan(bersih, opsi);
    }
}
