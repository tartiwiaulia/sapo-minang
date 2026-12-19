// MOCK layanan AI untuk frontend (mode contoh).
// Bukan AI asli: aturan kata kunci supaya layar bisa dicoba sebelum layanan FastAPI siap.
// Bentuk keluarannya mengikuti kontrak kartu JSON di PANGGIL-APO-LENGKAP.md (Bagian B, nomor 6).
// Ganti fungsi di sini dengan fetch ke Laravel (/api/tanya, /api/nada) saat API asli sudah ada.

import { HUBUNGAN, POSISI, MAKS_ANGGOTA, BUKAN_SAPAAN } from '../data/hubungan.js';
import { KARTU_ADAT } from './adat.js';

// jeda singkat supaya animasi "sedang berpikir" sempat terlihat, tapi tidak terasa lambat
const tunda = (ms) => new Promise((r) => setTimeout(r, ms));
const JEDA = () => (globalThis.TANPA_JEDA ? 0 : 450 + Math.random() * 250);

// ---------- normalisasi: singkatan, bahasa gaul, typo umum, istilah Minang ----------
const GANTI = [
    [/\b(?:dr|dri)\b/g, 'dari'],
    [/\b(?:sdr|sodara|sudara|saudra)\b/g, 'saudara'],
    [/\b(?:pr|cewek|cewe|cw|wanita|padusi)\b/g, 'perempuan'],
    [/\b(?:lk|cowok|cowo|pria|lakilaki|laki2|lelaki)\b/g, 'laki-laki'],
    [/\b(?:kk|kak|kaka|kakk)\b/g, 'kakak'],
    [/\b(?:adk|dek|adek|adiak|adiek)\b/g, 'adik'],
    [/\b(?:ank|anaknya|anakny)\b/g, 'anak'],
    [/\b(?:nyokap|mak ku|amak den|induak|mande|umak|mamah|mami|bunda|ummi)\b/g, 'ibu'],
    [/\b(?:bokap|bapa|bapak|papah|abah|ayahanda)\b/g, 'ayah'],
    [/\b(?:bini|binik)\b/g, 'istri'],
    [/(?<!-)\b(?:laki|lakinyo|suami nyo)\b(?!-)/g, 'suami'], // "laki etek" = suami etek (Minang)
    [/\b(?:ponakan|kemenakan|kamanakan|keponakan)\b/g, 'keponakan'],
    [/\b(?:gmn|gimana|bagaimana|bgmn)\b/g, 'bagaimana'],
    [/\b(?:apa|ap|apo)\b/g, 'apa'],
    [/\b(?:manggilnya|memanggil|dipanggil|panggilnya|panggilan|imbau|imbaukan|baimbau)\b/g, 'panggil'],
    [/\b(?:nyebutnya|disebut|sebutan|sebutnya)\b/g, 'sebut'],
    [/\b(?:yg|nan)\b/g, 'yang'],
    [/\b(?:sm|samo)\b/g, 'sama'],
    [/\b(?:den|ambo|awak|gue|gw|aq|ak|sy|saya)\b/g, 'aku'],
    [/\b(kakak|adik|abang|saudara|anak|suami|istri|etek|mamak|uni|uda|nenek|kakek|ibu|ayah)(?:nya|ny|ku|mu|nyo)\b/g, '$1'],
    [/\b(?:sia|siapo)\b/g, 'siapa'],
];

function rapikan(teks) {
    let t = ` ${teks.toLowerCase()} `.replace(/[?!.,;:()"'’]/g, ' ').replace(/-/g, ' ').replace(/\s+/g, ' ');
    t = t.replace(/laki laki/g, 'laki-laki');
    for (const [re, ke] of GANTI) t = t.replace(re, ke);
    return t.replace(/\s+/g, ' ');
}

const IBU = String.raw`\b(?:ibu|amak|mama|mandeh|umi)(?:ku|nya|mu)?\b`;
const AYAH = String.raw`\b(?:ayah|papa|abak|apak|abi|papi|bapak)(?:ku|nya|mu)?\b`;
const PR_TANTE = String.raw`\b(?:etek|tante|bibi|uwo|mak tuo|mak uwo|osu|uncu|budhe|bude)\b`;
const PR_SAUDARA = String.raw`\b(?:kakak|adik|saudara) perempuan\b|\bsaudari\b|\buni\b`;
const LK_SAUDARA = String.raw`\b(?:kakak|adik|saudara) laki-laki\b|\buda\b|\babang\b|\bbang\b|\bmas\b`;
const OM = String.raw`\b(?:om|paman|pakde|pak etek|pak tuo|pak uwo|pak osu)\b`;
const SAUDARA_ORTU_NETRAL = String.raw`\b(?:kakak|adik|saudara)\b`;

const ada = (t, pola) => new RegExp(pola).test(t);
const tb = (pertanyaan, chip) => ({ tanyaBalik: { pertanyaan, chip } });

// Urutan penting: yang paling spesifik dulu.
const ATURAN = [
    [(t) => ada(t, String.raw`\b(?:mertua|mintuo laki|besan|cucu|menantu|minantu)\b`), (t) => ({ belumDidukung: t.match(/mertua|besan|cucu|menantu|minantu/)?.[0] ?? 'itu' })],

    // ipar (ambigu)
    [(t) => ada(t, String.raw`\bipar\b`), tb('Ipar yang mana?', ['Istri saudara laki-lakiku', 'Suami saudara perempuanku', 'Istri mamak'])],

    // suami ...
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, `${PR_TANTE}|\\b(?:kakak|adik|saudara) perempuan\\b`) && ada(t, IBU), 'suami_saudara_pr_ibu'],
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, `${PR_TANTE}|\\b(?:kakak|adik|saudara) perempuan\\b`) && ada(t, AYAH), 'suami_saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, String.raw`\b(?:induak bako|bako)\b`), 'suami_saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, PR_SAUDARA), 'suami_saudara_pr'],
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, PR_TANTE), tb('Etek yang mana: dari pihak ibu atau ayah?', ['Suami etek dari pihak ibu', 'Suami etek dari pihak ayah'])],
    [(t) => ada(t, String.raw`\bsumando\b`) && !ada(t, String.raw`apa itu|arti|peran|tugas`), tb('Urang sumando yang mana yang kamu maksud?', ['Suami etek dari pihak ibu', 'Suami kakak perempuanku', 'Apa itu urang sumando?'])],

    // istri ...
    [(t) => ada(t, String.raw`\bistri\b`) && (ada(t, String.raw`\bmamak\b`) || (ada(t, `${OM}|${LK_SAUDARA}`) && ada(t, IBU))), 'istri_saudara_lk_ibu'],
    [(t) => ada(t, String.raw`\bistri\b`) && ada(t, `${OM}|${LK_SAUDARA}`) && ada(t, AYAH), { belumDidukung: 'istri saudara laki-laki ayah' }],
    [(t) => ada(t, String.raw`\bistri\b`) && ada(t, LK_SAUDARA), 'istri_saudara_lk'],
    [(t) => ada(t, String.raw`\bistri\b`) && ada(t, OM), tb('Om yang mana: dari pihak ibu atau ayah?', ['Istri mamak (saudara laki-laki ibu)', 'Istri om dari pihak ayah'])],

    // anak ... / sepupu / keponakan
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, String.raw`\bmamak\b`), 'anak_saudara_lk_ibu'],
    [(t) => ada(t, String.raw`\banak bako\b|\banak induak bako\b`), 'anak_saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${OM}`) && ada(t, IBU), 'anak_saudara_lk_ibu'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${PR_TANTE}|\\b(?:kakak|adik|saudara) perempuan\\b`) && ada(t, IBU), 'anak_saudara_pr_ibu'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${PR_TANTE}|\\b(?:kakak|adik|saudara) perempuan\\b`) && ada(t, AYAH), 'anak_saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${OM}|\\b(?:kakak|adik|saudara) laki-laki\\b`) && ada(t, AYAH), { belumDidukung: 'anak saudara laki-laki ayah' }],
    [(t) => ada(t, String.raw`\bsepupu\b`) || (ada(t, String.raw`\banak\b`) && ada(t, `${PR_TANTE}|${OM}`)), tb('Sepupu dari mana?', ['Anak mamak', 'Anak etek dari pihak ibu', 'Anak etek dari pihak ayah'])],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, PR_SAUDARA), 'anak_saudara_pr'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, LK_SAUDARA), 'anak_saudara_lk'],
    [(t) => ada(t, String.raw`\bkeponakan\b|\banak pisang\b`) && ada(t, String.raw`\bpisang\b`), 'anak_saudara_lk'],
    [(t) => ada(t, String.raw`\bkeponakan\b`), tb('Keponakan dari saudara yang mana?', ['Anak saudara perempuanku', 'Anak saudara laki-lakiku'])],

    // nenek dan kakek
    [(t) => ada(t, String.raw`\b(?:nenek|oma|anduang|anduik|uci|nek)\b`) && ada(t, IBU), 'nenek_ibu'],
    [(t) => ada(t, String.raw`\b(?:nenek|oma|anduang|anduik|uci|nek)\b`) && ada(t, `${AYAH}|\\bbako\\b`), 'nenek_ayah'],
    [(t) => ada(t, String.raw`\b(?:nenek|oma|anduang|anduik|uci|nek)\b`), tb('Nenek dari pihak ibu atau ayah?', ['Nenek dari pihak ibu', 'Nenek dari pihak ayah'])],
    [(t) => ada(t, String.raw`\b(?:kakek|opa|inyiak|angku|atuk|kek)\b`) && ada(t, IBU), 'kakek_ibu'],
    [(t) => ada(t, String.raw`\b(?:kakek|opa|inyiak|angku|atuk|kek)\b`) && ada(t, `${AYAH}|\\bbako\\b`), 'kakek_ayah'],
    [(t) => ada(t, String.raw`\b(?:kakek|opa|inyiak|angku|atuk|kek)\b`), tb('Kakek dari pihak ibu atau ayah?', ['Kakek dari pihak ibu', 'Kakek dari pihak ayah'])],

    // saudara orang tua (jenis kelamin boleh disebut di mana saja: "kakak ibu yang perempuan")
    [(t) => ada(t, SAUDARA_ORTU_NETRAL) && ada(t, IBU) && ada(t, String.raw`\bperempuan\b`), 'saudara_pr_ibu'],
    [(t) => ada(t, SAUDARA_ORTU_NETRAL) && ada(t, IBU) && ada(t, String.raw`\blaki-laki\b`), 'saudara_lk_ibu'],
    [(t) => ada(t, SAUDARA_ORTU_NETRAL) && ada(t, AYAH) && ada(t, String.raw`\bperempuan\b`), 'saudara_pr_ayah'],
    [(t) => ada(t, SAUDARA_ORTU_NETRAL) && ada(t, AYAH) && ada(t, String.raw`\blaki-laki\b`), 'saudara_lk_ayah'],
    [(t) => ada(t, `${PR_TANTE}|\\b(?:kakak|adik|saudara) perempuan\\b`) && ada(t, IBU), 'saudara_pr_ibu'],
    [(t) => ada(t, `${PR_TANTE}|\\b(?:kakak|adik|saudara) perempuan\\b`) && ada(t, AYAH), 'saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\binduak bako\b`), 'saudara_pr_ayah'],
    [(t) => ada(t, `${OM}|\\b(?:kakak|adik|saudara) laki-laki\\b`) && ada(t, IBU), 'saudara_lk_ibu'],
    [(t) => ada(t, `${OM}|\\b(?:kakak|adik|saudara) laki-laki\\b`) && ada(t, AYAH), 'saudara_lk_ayah'],
    [(t) => ada(t, SAUDARA_ORTU_NETRAL) && ada(t, IBU), tb('Saudara ibu itu laki-laki atau perempuan?', ['Saudara laki-laki ibu', 'Saudara perempuan ibu'])],
    [(t) => ada(t, SAUDARA_ORTU_NETRAL) && ada(t, AYAH), tb('Saudara ayah itu laki-laki atau perempuan?', ['Saudara laki-laki ayah', 'Saudara perempuan ayah'])],
    [(t) => ada(t, String.raw`\buwo\b`), tb('Uwo yang mana? Sebutan uwo bisa untuk kakak perempuan ibu atau ayah, tergantung daerah.', ['Uwo kakak perempuan ibu', 'Uwo kakak perempuan ayah'])],
    [(t) => ada(t, PR_TANTE), tb('Etek atau tante dari pihak ibu atau ayah?', ['Etek dari pihak ibu', 'Etek dari pihak ayah'])],
    [(t) => ada(t, String.raw`\b(?:mamak|mak etek|mak dang|mak ngah|mok su|ongku|uwan)\b`), 'saudara_lk_ibu'],
    [(t) => ada(t, OM), tb('Om dari pihak ibu atau ayah?', ['Om dari pihak ibu', 'Om dari pihak ayah'])],

    // saudara kandung
    [(t) => ada(t, LK_SAUDARA), 'saudara_lk'],
    [(t) => ada(t, PR_SAUDARA), 'saudara_pr'],
    [(t) => ada(t, String.raw`\b(?:kakak|adik)(?:ku)?\b`), tb('Laki-laki atau perempuan?', ['Kakak laki-laki', 'Kakak perempuan'])],

    // orang tua
    [(t) => ada(t, IBU), 'ibu'],
    [(t) => ada(t, AYAH), 'ayah'],
];

// ---------- kamus kebalikan: sapaan -> hubungan ("uwo itu siapa?") ----------
const KATA_UMUM = ['apa', 'adi', 'ama', 'mak', 'yuang'];
const SAPAAN_KE_KODE = {};
for (const [kode, h] of Object.entries(HUBUNGAN)) {
    for (const s of h.sapaan) {
        const k = s.toLowerCase();
        // lewati yang bukan panggilan dan kata yang terlalu umum dalam kalimat biasa
        if (BUKAN_SAPAAN.includes(k) || k.length < 3 || KATA_UMUM.includes(k)) continue;
        (SAPAAN_KE_KODE[k] ??= []).push(kode);
    }
}
const DAFTAR_SAPAAN = Object.keys(SAPAAN_KE_KODE).sort((a, b) => b.length - a.length);

function cariSapaan(t) {
    for (const s of DAFTAR_SAPAAN) if (new RegExp(`\\b${s}\\b`).test(t)) return s;
    return null;
}

const POLA_ADAT = String.raw`apa itu|apaan|apa arti|arti|artinya|maksudnya|maksud|jelaskan|ceritakan|cerita|kenapa|mengapa|tradisi|\badat\b|peran|tugas|fungsi|sejarah|bagaimana|beda|perbedaan|aturan|boleh|dilarang|larangan|makna|asal`;
const POLA_SAPA = String.raw`panggil|sapa|\bsebut\b|siapa`;

// ---------- pencarian kartu adat: skor dari sebutan yang cocok ----------
function cariAdat(t) {
    // pertanyaan soal menikah dengan kerabat diarahkan ke kartu pernikahan, bukan kartu orangnya
    if (ada(t, String.raw`nikah|kawin|jodoh|pacaran`)) {
        const id = ada(t, String.raw`sasuku|satu suku|sesuku|anak etek`) ? 'A38' : ada(t, String.raw`anak mamak|anak bako|sepupu|pulang ka`) ? 'A39' : null;
        if (id) return KARTU_ADAT.find((k) => k.id === id);
    }
    let terbaik = null;
    let skor = 0;
    for (const k of KARTU_ADAT) {
        let s = 0;
        for (const kata of k.sebutan) {
            if (t.includes(` ${kata} `) || (kata.length > 6 && t.includes(kata))) s = Math.max(s, kata.length + (kata === k.judul.toLowerCase() ? 4 : 0));
        }
        if (s > skor) [terbaik, skor] = [k, s];
    }
    return skor >= 4 ? terbaik : null;
}

// ---------- pembentuk kartu ----------
const PERTAMA = { ibu: 'Ibumu', ayah: 'Ayahmu', saudara_lk: 'Saudara laki-lakimu', saudara_pr: 'Saudara perempuanmu' };
const LANJUT = { ibu: 'ibunya', ayah: 'ayahnya', saudara_lk: 'saudara laki-lakinya', saudara_pr: 'saudara perempuannya', anak: 'anaknya', suami: 'suaminya', istri: 'istrinya' };

const ALASAN = {
    sasuku: 'Dia satu suku denganmu, karena garis keturunan Minangkabau mengikuti ibu.',
    bako: 'Dia keluarga pihak ayahmu (bako). Sukunya mengikuti suku ayahmu, bukan sukumu.',
    suku_lain: 'Dia masuk ke keluarga lewat pernikahan atau garis lain, jadi sukunya berbeda denganmu.',
};

function kartuJalur(kode, pohon) {
    const h = HUBUNGAN[kode];
    const langkah = h.jalur.split(' > ');
    const sudahAda = pohon.includes(kode);
    const penuh = pohon.length >= MAKS_ANGGOTA;
    return {
        jenis_kartu: 'jalur',
        kode_hubungan: kode,
        jalur: langkah,
        kartu: {
            depan: { sapaan: h.sapaan[0], ringkas: h.nama, variasi: h.sapaan.slice(1) },
            belakang: {
                langkah: langkah.map((s, i) => (i === 0 ? PERTAMA[s] : LANJUT[s])),
                posisi_suku: h.posisi,
                posisi_nama: POSISI[h.posisi].nama,
                peran: h.peran,
                alasan: ALASAN[h.posisi],
                catatan: h.catatan ?? null,
                sumber: h.sumber,
                perlu_revisi: !!h.revisi,
            },
        },
        chip: [],
        boleh_simpan: !sudahAda && !penuh,
        alasan_tidak_simpan: sudahAda ? 'sudah_ada' : penuh ? 'pohon_penuh' : null,
    };
}

// ---------- basa-basi: salam, kabar, terima kasih. Dijawab ramah lalu diarahkan ke topik (tanpa model). ----------
const CHIP_MULAI = ['Suami etek aku panggil apa?', 'Apa itu bako?', 'Uwo itu siapa?', 'Coba sapa mamak'];
const BASA_BASI = [
    [/^(?:assalamu.?alaikum|assalamualaikum|asalamualaikum|assalamu'alaikum|ass?alam|salam)\b/, 'Waalaikumsalam!', 'Waalaikumsalam! Ambo Etek. Ado nan nio ditanyoan?', 'Waalaikumsalam! Mau tanya sapaan untuk siapa hari ini? Atau soal adat keluarga Minang?'],
    [/\b(?:apa kabar|apakabar|gimana kabar|kabar(?:nya)? (?:gimana|baik)|baa kaba|ba a kaba|sehat(?: kak| tek| etek)?\?)/, 'Sehat!', 'Alhamdulillah, Etek sehat. Baa jo awak?', 'Etek sehat, terima kasih sudah bertanya. Ada sapaan atau istilah keluarga yang mau kamu tanyakan?'],
    [/^(?:(?:makasih|makasi|terima ?kasih|trims|trimakasih|tengkyu|thanks|thank you|thx|tarimo kasih|tq|mksh|trmksh)\b)/, 'Samo-samo!', 'Samo-samo! Kok ado lai, tanyoan se.', 'Sama-sama! Kalau ada lagi yang membingungkan, tanya saja.'],
    [/^(?:(?:kamu|kau|ang|etek|lu) (?:siapa|sia|sia tu)|siapa (?:kamu|kau|etek|ini)|ini (?:apa|siapa)|ini aplikasi apa)\b/, 'Ambo Etek!', 'Ambo Etek. Etek bantu urusan sapaan keluarga Minang.', 'Aku Etek, teman tanya sapaan keluarga Minang. Tanyakan siapa yang mau kamu panggil, istilah adat, atau coba sapa kerabat untuk melihat nada pesanmu.'],
    [/^(?:halo+|hallo+|hai+|hay|hi+|hei+|hey+|helo|p|pagi|siang|sore|malam|selamat (?:pagi|siang|sore|malam)|permisi|misi|tes|test|cek|ping|oi+|woi+|tek|etek|kak|uni)\b/, 'Halo!', 'Halo juo! Ambo Etek. Nio batanyo apo?', 'Halo! Mau tanya sapaan untuk siapa? Atau ada istilah keluarga Minang yang ingin kamu ketahui?'],
    [/^(?:ok+|oke+|okey|sip+|siap|mantap|mantul|wkwk\w*|haha\w*|hehe\w*|iya+|iyo|ya|y|baik|nice|keren|good)\b/, 'Sip!', 'Sip! Ado lai nan nio ditanyoan?', 'Sip! Masih ada yang mau ditanyakan? Coba salah satu ini:'],
];
const KATA_KELUARGA = /\b(?:ibu|ayah|amak|apak|mamak|etek|tek|uni|uda|kakak|adik|nenek|kakek|uwo|inyiak|suami|istri|mertua|menantu|sepupu|anak|cucu|om|tante|paman|bibi|bako|sumando|adat|panggil|sapa|sebut)\b/;

/** Kembalikan kartu basa-basi kalau kalimatnya hanya salam/obrolan ringan, selain itu null. */
export function basaBasi(teks) {
    const t = teks.toLowerCase().replace(/[^\p{L}\p{N}' ]/gu, ' ').replace(/\s+/g, ' ').trim();
    if (!t || t.split(' ').length > 7) return null;
    for (const [pola, bunyi, ucapan, ringkas] of BASA_BASI) {
        if (!pola.test(t)) continue;
        // "halo tek, suami etek aku panggil apa" = tetap pertanyaan; hanya salam murni yang dijawab di sini
        // sapaan pembuka ("halo tek", "makasih uni") bukan pertanyaan
        const sisa = t.replace(pola, '').replace(/\b(?:tek|etek|mak|amak|uni|ni|uda|da|kak|kakak|bu|pak|bro|sis|min|ya+|yo|yaa+|dong|deh|nih|banyak|bana|sekali|banget|lah|ko|juga|juo)\b/g, '').trim();
        if (sisa && KATA_KELUARGA.test(sisa)) return null;
        return { jenis_kartu: 'tolak', basa_basi: { bunyi, ucapan }, kartu: { depan: { ringkas }, belakang: {} }, chip: CHIP_MULAI, boleh_simpan: false, meta: { mode: 'basa_basi' } };
    }
    return null;
}

const CHIP_CONTOH = ['Suami etek aku panggil apa?', 'Apa itu bako?', 'Uwo itu siapa?', 'Peran mamak apa?'];

function kartuTolak(ringkas, chip = CHIP_CONTOH) {
    return { jenis_kartu: 'tolak', kartu: { depan: { ringkas }, belakang: {} }, chip, boleh_simpan: false };
}

function kartuAdatDari(k) {
    return {
        jenis_kartu: 'adat',
        ditemukan: true,
        kartu: {
            depan: { judul: k.judul, ringkas: k.isi[0] },
            belakang: { paragraf: k.isi.slice(1), sumber: k.sumber, perlu_revisi: k.revisi },
        },
        boleh_simpan: false,
    };
}

const kartuAdatKosong = () => ({
    jenis_kartu: 'adat',
    ditemukan: false,
    kartu: { depan: { judul: 'Belum ada sumbernya', ringkas: 'Topik ini belum ada di 50 kartu adat kami. Lebih baik jujur daripada menebak.' }, belakang: null },
    boleh_simpan: false,
});

const kartuTanyaBalik = (pertanyaan, chip) => ({ jenis_kartu: 'tanya_balik', jalur: [], kartu: { depan: { pertanyaan }, belakang: {} }, chip, boleh_simpan: false });

/**
 * Tiruan POST /api/tanya.
 * @param {string} teks
 * @param {string[]} pohon  kode hubungan yang sudah ada di pohon
 */
export async function tanya(teks, pohon = []) {
    const mulai = performance.now();
    await tunda(JEDA());
    const t = rapikan(teks);
    const bb = basaBasi(teks);
    if (bb) return bb;

    const niatAdat = ada(t, POLA_ADAT) && !ada(t, String.raw`panggil|sapa`);
    const cocok = ATURAN.find(([uji]) => uji(t));
    const adat = cariAdat(t);
    const sapaan = cariSapaan(t);

    // "pak tuo itu siapa?": sapaan disebut tanpa kata hubungan lain -> cari dari kamus kebalikan dulu
    const tanpaKataHubungan = !ada(t, String.raw`\b(?:ibu|ayah|suami|istri|anak|kakak|adik|saudara|dari)\b`);
    const tanyaSapaan = sapaan && tanpaKataHubungan && ada(t, String.raw`\bsiapa\b|itu apa|artinya|maksudnya|\bitu\b`);

    let hasil;
    if (tanyaSapaan && !(niatAdat && adat && ada(t, String.raw`peran|tugas|fungsi|sejarah`))) {
        const kode = SAPAAN_KE_KODE[sapaan];
        hasil = kode.length === 1 ? kartuJalur(kode[0], pohon) : kartuTanyaBalik(`"${sapaan[0].toUpperCase() + sapaan.slice(1)}" dipakai untuk beberapa orang. Yang mana maksudmu?`, kode.slice(0, 4).map((k) => HUBUNGAN[k].nama));
    } else if (niatAdat && adat && !(cocok && ada(t, String.raw`\bsiapa\b`))) {
        hasil = kartuAdatDari(adat);
    } else if (cocok) {
        let [, aksi] = cocok;
        if (typeof aksi === 'function') aksi = aksi(t);
        if (typeof aksi === 'string') hasil = kartuJalur(aksi, pohon);
        else if (aksi.tanyaBalik) hasil = kartuTanyaBalik(aksi.tanyaBalik.pertanyaan, aksi.tanyaBalik.chip);
        else hasil = kartuTolak(`Hubungan "${aksi.belumDidukung}" belum ada di daftar kami (baru 28 hubungan). Kami sedang menambahkannya.`);
    } else if (sapaan) {
        // pertanyaan kebalikan: "uwo itu siapa?", "pak tuo tu sia?"
        const kode = SAPAAN_KE_KODE[sapaan];
        if (kode.length === 1) hasil = kartuJalur(kode[0], pohon);
        else hasil = kartuTanyaBalik(`"${sapaan[0].toUpperCase() + sapaan.slice(1)}" dipakai untuk beberapa orang. Yang mana maksudmu?`, kode.slice(0, 4).map((k) => HUBUNGAN[k].nama));
    } else if (adat) {
        hasil = kartuAdatDari(adat);
    } else if (niatAdat) {
        hasil = kartuAdatKosong();
    } else {
        hasil = kartuTolak('Etek cuma bisa bantu soal sapaan, nada bicara, dan adat keluarga Minang. Coba salah satu ini:');
    }
    hasil.meta = { waktu_ms: Math.round(performance.now() - mulai), mode: 'contoh' };
    return hasil;
}

// ---------- meter nada (tiruan POST /api/nada) ----------
export const LABEL_NADA = {
    mandaki: { nama: 'Mandaki', ket: 'ke yang lebih tua' },
    manurun: { nama: 'Manurun', ket: 'ke yang lebih muda' },
    mandata: { nama: 'Mandata', ket: 'ke yang sebaya' },
    malereang: { nama: 'Malereang', ket: 'halus, ke yang disegani' },
};

// [Usulan] penerima -> gaya yang seharusnya. Perlu dicek penutur asli.
const SEHARUSNYA = {
    ibu: 'mandaki', ayah: 'mandaki', saudara_lk_ibu: 'mandaki', saudara_pr_ibu: 'mandaki',
    saudara_pr_ayah: 'mandaki', saudara_lk_ayah: 'mandaki', nenek_ibu: 'mandaki', kakek_ibu: 'mandaki',
    nenek_ayah: 'mandaki', kakek_ayah: 'mandaki',
    suami_saudara_pr_ibu: 'malereang', suami_saudara_pr_ayah: 'malereang', istri_saudara_lk_ibu: 'malereang',
    suami_saudara_pr: 'malereang', istri_saudara_lk: 'malereang',
    saudara_lk: 'mandata', saudara_pr: 'mandata', anak_saudara_lk_ibu: 'mandata', anak_saudara_pr_ibu: 'mandata',
    anak_saudara_pr_ayah: 'mandata', teman: 'mandata',
    anak_saudara_pr: 'manurun', anak_saudara_lk: 'manurun',
};

const CIRI = {
    mandaki: [/\bambo\b/, /\bmohon\b/, /kok buliah/, /\bizin\b/, /\btolong\b/, /tarimo kasih|terima kasih/, /assalamualaikum/, /^\s*(?:mak|amak|pak|apak|tek|etek|mamak|nyiak|inyiak|bu|ibu|ayah|mak tuo|uwo)\b/, /\b(?:yo|dih)\s*$/],
    manurun: [/\bnak\b/, /\bdiak\b/, /yo nak/, /\bjan\b/, /\bbeko\b/],
    mandata: [/\bden\b/, /\baden\b/, /\baku\b/, /\bang\b/, /\bwaang\b/, /\bkau\b/, /\blu\b/, /\bgue\b/, /\bgw\b/, /\bbro\b/, /\bwoi\b/, /\bcuy\b/],
    malereang: [/barangkali/, /\bmungkin\b/, /kiro-kiro/, /rasonyo/, /\belok\b/, /\bmintuo\b/, /\bangku\b/, /\bbesan\b/, /kok lai/],
};

const GANTI_DIRI = ['den', 'aden', 'aku', 'gue', 'gw'];
const GANTI_KAMU = ['ang', 'waang', 'kau', 'lu', 'lo', 'elu', 'kamu'];

// ---------- penilai susunan kata (kesopanan) ----------
// [Usulan] aturan sederhana; bobot dan daftar kata belum dicek penutur asli.
const KATA_KASAR = ['anjir', 'anjay', 'anjing', 'bego', 'goblok', 'goblog', 'tolol', 'bangsat', 'sialan', 'kampret', 'bodoh', 'brengsek', 'bajingan', 'jancok', 'kurang ajar', 'babi', 'setan', 'tai', 'pantek', 'kalera', 'bangkek'];
const PANGGIL_KASAR = ['woi', 'woy', 'oi', 'oy', 'heh', 'hoi', 'hei'];
const PARTIKEL_KETUS = ['dong', 'sih', 'deh', 'buruan', 'cepetan', 'buru-buru', 'cepat-cepat'];
const KATA_MINTA = /\b(?:minta|kirim\w*|beli\w*|bantu\w*|ambil\w*|transfer\w*|pinjam\w*|pinjem\w*|kasih|antar\w*|jemput\w*|bawa\w*|tolong)\b/i;
const KATA_HALUS = /\b(?:tolong|mohon|kok buliah|boleh|bisakah|bisa kah|kalau tidak keberatan|izin|minta tolong)\b/i;
const SAPAAN_UMUM = ['amak', 'mak', 'apak', 'pak', 'abak', 'etek', 'tek', 'mamak', 'mak etek', 'uda', 'da', 'uni', 'ni', 'nyiak', 'inyiak', 'uwo', 'mak tuo', 'pak tuo', 'pak etek', 'bu', 'ibu', 'ayah', 'om', 'tante', 'mintuo', 'diak', 'nak'];
const re = (w) => new RegExp(`(?<![\\w-])${w.replace(/-/g, '\\-')}(?![\\w-])`, 'i');
const kapital = (s) => (s ? s[0].toUpperCase() + s.slice(1) : s);

function nilaiKesopanan(teks, penerimaKode, seharusnya, sapaan) {
    const t = teks.toLowerCase();
    const keTua = seharusnya === 'mandaki' || seharusnya === 'malereang';
    const keTeman = penerimaKode === 'teman';
    const temuan = [];
    let potong = 0;
    const catat = (kata, alasan, ke, kurang) => {
        temuan.push({ kata, alasan, ke, kurang });
        potong += kurang;
    };

    for (const w of KATA_KASAR) if (re(w).test(t)) catat(w, 'Kata kasar, sebaiknya dihapus.', '', 35);
    for (const w of PANGGIL_KASAR) if (re(w).test(t)) catat(w, keTeman ? 'Panggilan ini terdengar membentak.' : 'Panggilan kasar untuk keluarga.', '', keTeman ? 10 : 25);
    if (!keTeman) for (const w of PARTIKEL_KETUS) if (re(w).test(t)) catat(w, 'Terdengar ketus atau memerintah.', '', 10);
    if (keTua) {
        for (const w of GANTI_DIRI) if (re(w).test(t)) catat(w, `Ke ${sapaan}, sebut dirimu "ambo".`, 'ambo', 15);
        for (const w of GANTI_KAMU) if (re(w).test(t)) catat(w, `Ke ${sapaan}, ganti "${w}" dengan sapaannya.`, sapaan, 15);
    }
    const minta = KATA_MINTA.test(t);
    const halus = KATA_HALUS.test(t);
    if (!keTeman && minta && !halus) catat(null, 'Permintaan tanpa "tolong", "mohon", atau "kok buliah".', null, 15);
    const semuaSapaan = [...(HUBUNGAN[penerimaKode]?.sapaan ?? []).map((s) => s.toLowerCase()), ...SAPAAN_UMUM];
    if (!keTeman && seharusnya !== 'manurun' && !semuaSapaan.some((s) => re(s).test(t))) catat(null, `Belum menyebut sapaan "${sapaan}".`, null, 10);
    const huruf = teks.replace(/[^a-zA-Z]/g, '');
    if ((huruf.length >= 6 && huruf.replace(/[^A-Z]/g, '').length / huruf.length > 0.7) || /!{2,}/.test(teks)) catat(null, 'HURUF BESAR atau "!!" terasa seperti berteriak.', null, 15);

    const skor = Math.max(0, 100 - potong);
    const tingkat = skor >= 75 ? 'sopan' : skor >= 45 ? 'kurang' : 'tidak';
    return { skor, tingkat, temuan, perbaikan: susunPerbaikan(teks, temuan, seharusnya, sapaan, minta, keTeman, penerimaKode) };
}

/** susun ulang kalimat: buang kata kasar/ketus, ganti kata ganti, lalu bungkus dengan templat per gaya */
function susunPerbaikan(teks, temuan, gaya, sapaan, minta, keTeman, penerimaKode) {
    let inti = ` ${teks} `;
    inti = inti.replace(/assalamu'?alaikum\w*|terima ?kasih\w*|makasih\w*|tarimo ?kasih\w*|thanks|thx/gi, ' ');
    for (const f of temuan) if (f.kata) inti = inti.replace(new RegExp(re(f.kata).source, 'gi'), f.ke ?? '');
    // sapaan di awal kalimat dibuang dulu, nanti dipasang lagi oleh templat
    const semuaSapaan = [...(HUBUNGAN[penerimaKode]?.sapaan ?? []), ...SAPAAN_UMUM].sort((a, b) => b.length - a.length);
    inti = inti.replace(/[!?.]+/g, ' ').replace(/\s+/g, ' ').trim().replace(/^[,\s]+/, '');
    for (let i = 0; i < 2; i++) for (const s of semuaSapaan) inti = inti.replace(new RegExp(`^${s}(?![\\w-])[,\\s]*`, 'i'), '');
    inti = inti
        .replace(/\b(\w+?)in\b/g, (m, akar) => (/^(kirim|beli|ambil|bantu|antar|jemput|bawa|ajar|bikin|cari|bukak|buka)$/.test(akar) ? (akar === 'bantu' ? 'bantu' : `${akar}kan`) : m))
        .replace(/\bpinjem\b/gi, 'pinjam')
        .replace(/(?:[,\s]+(?:ya|yo|yah|yaa|ok|oke|deh|dong))+\s*$/i, '')
        .replace(/\s+,/g, ',').replace(/,\s*,+/g, ',').replace(/\s+/g, ' ').replace(/^[,\s]+|[,\s]+$/g, '');
    if (!inti) return null;
    if (inti === inti.toUpperCase()) inti = inti.toLowerCase(); // jangan berteriak
    const Sapaan = kapital(sapaan);
    const perlu = minta && !KATA_HALUS.test(inti);
    if (perlu && !/\bambo\b/i.test(inti)) inti = gaya === 'mandata' || keTeman ? `tolong ${inti.replace(/^minta\s+/i, '')}` : `ambo minta tolong ${inti.replace(/^minta\s+/i, '')}`;
    if (keTeman) return `${kapital(inti)}, yo.`;
    switch (gaya) {
        case 'manurun':
            return `Nak, ${inti}, yo. Tarimo kasih.`;
        case 'mandata':
            return `${Sapaan}, ${inti}, yo.`;
        case 'malereang':
            return `Maaf, ${Sapaan}. Kok buliah, barangkali ${inti}. Tarimo kasih banyak, ${Sapaan}.`;
        default:
            return `Assalamualaikum, ${Sapaan}. ${perlu ? `Kok buliah, ${inti}` : kapital(inti)}. Tarimo kasih, ${Sapaan}.`;
    }
}

export async function nilaiNada(teks, penerimaKode) {
    await tunda(JEDA());
    const t = rapikan(teks);
    const skor = {};
    for (const [label, ciri] of Object.entries(CIRI)) {
        // kata ganti diri (den/aku/kau) lebih menentukan gaya daripada sapaan di awal kalimat
        skor[label] = 1 + ciri.filter((re) => re.test(t)).length * (label === 'mandata' ? 3.5 : 2.5);
    }
    const total = Object.values(skor).reduce((a, b) => a + b, 0);
    for (const k in skor) skor[k] = +(skor[k] / total).toFixed(2);
    const label = Object.entries(skor).sort((a, b) => b[1] - a[1])[0][0];
    const seharusnya = SEHARUSNYA[penerimaKode] ?? 'mandaki';
    const sapaan = penerimaKode === 'teman' ? 'temanmu' : HUBUNGAN[penerimaKode]?.sapaan[0] ?? 'dia';
    const cocok = label === seharusnya;
    const yakin = skor[label] >= 0.4;

    const kesopanan = nilaiKesopanan(teks, penerimaKode, seharusnya, sapaan);
    // kata yang ditandai di kalimat: dari temuan kesopanan (ke '' = dihapus)
    const kata_diganti = kesopanan.temuan.filter((f) => f.kata).map((f) => ({ dari: f.kata, ke: f.ke }));

    const SARAN = {
        mandaki: `Untuk ${sapaan}, pakai gaya mandaki: sebut "${sapaan}" sebagai pengganti "kamu", pakai "ambo", dan sampaikan sambil minta izin atau memohon.`,
        manurun: `Untuk ${sapaan}, pakai gaya manurun: lembut dan membimbing, boleh pakai "nak" atau "diak", dan sertakan alasannya.`,
        mandata: `Untuk ${sapaan}, gaya mandata (santai dan akrab) sudah wajar.`,
        malereang: `Untuk ${sapaan}, pakai gaya malereang: sampaikan maksud dengan halus atau tidak langsung, pakai "ambo" dan kata seperti "barangkali" atau "kok buliah".`,
    };

    return {
        jenis_kartu: 'nada',
        penerima_kode: penerimaKode,
        penerima_sapaan: sapaan,
        label,
        skor,
        label_seharusnya: seharusnya,
        cocok,
        yakin,
        saran: cocok ? (kesopanan.tingkat === 'sopan' ? `Nadanya sudah pas untuk ${sapaan}.` : `Gayanya sudah pas untuk ${sapaan}, tapi susunan katanya masih perlu dirapikan.`) : SARAN[seharusnya],
        kata_diganti,
        kesopanan,
        teks,
        meta: { mode: 'contoh' },
    };
}
