// MOCK layanan AI untuk frontend (mode contoh).
// Bukan AI asli: hanya aturan kata kunci sederhana supaya layar bisa dicoba sebelum
// layanan FastAPI siap. Bentuk keluarannya mengikuti kontrak kartu JSON di
// PANGGIL-APO-LENGKAP.md (Bagian B, nomor 6). Ganti fungsi di sini dengan fetch ke
// Laravel (/api/tanya, /api/nada) saat API asli sudah ada.

import { HUBUNGAN, POSISI, MAKS_ANGGOTA } from '../data/hubungan.js';

const tunda = (ms) => new Promise((r) => setTimeout(r, ms));

// ---------- normalisasi ----------
function rapikan(teks) {
    return ` ${teks.toLowerCase()} `
        .replace(/[?!.,;:()"']/g, ' ')
        .replace(/\bdr\b/g, 'dari')
        .replace(/\bsdr\b/g, 'saudara')
        .replace(/\bpr\b/g, 'perempuan')
        .replace(/\blk\b/g, 'laki-laki')
        .replace(/laki laki/g, 'laki-laki')
        .replace(/\s+/g, ' ');
}

const IBU = String.raw`\b(?:ibu|amak|mama|mandeh|bunda|umi)(?:ku|nya|mu)?\b`;
const AYAH = String.raw`\b(?:ayah|bapak|papa|abak|apak|abah|abi|papi)(?:ku|nya|mu)?\b`;
const PR_TANTE = String.raw`\b(?:etek|tante|bibi|uwo|mak tuo)\b`;
const PR_SAUDARA = String.raw`\b(?:kakak|adik|saudara) perempuan\b|\bsaudari\b`;
const LK_SAUDARA = String.raw`\b(?:kakak|adik|saudara) laki-laki\b`;
const OM = String.raw`\b(?:om|paman|pakde)\b`;

const ada = (t, pola) => new RegExp(pola).test(t);
const semua = (t, ...pola) => pola.every((p) => ada(t, p));

const tb = (pertanyaan, chip) => ({ tanyaBalik: { pertanyaan, chip } });

// Urutan penting: yang paling spesifik dulu.
const ATURAN = [
    [(t) => ada(t, String.raw`\bmertua\b`), { belumDidukung: 'mertua' }],

    // suami ...
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, `${PR_TANTE}|${PR_SAUDARA}`) && ada(t, IBU), 'suami_saudara_pr_ibu'],
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, `${PR_TANTE}|${PR_SAUDARA}`) && ada(t, AYAH), 'suami_saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, `${PR_SAUDARA}|\\buni\\b`), 'suami_saudara_pr'],
    [(t) => ada(t, String.raw`\bsuami\b`) && ada(t, PR_TANTE), tb('Etek yang mana: dari pihak ibu atau ayah?', ['Suami etek dari pihak ibu', 'Suami etek dari pihak ayah'])],

    // istri ...
    [(t) => ada(t, String.raw`\bistri\b`) && (ada(t, String.raw`\bmamak\b`) || (ada(t, `${OM}|${LK_SAUDARA}`) && ada(t, IBU))), 'istri_saudara_lk_ibu'],
    [(t) => ada(t, String.raw`\bistri\b`) && ada(t, `${OM}|${LK_SAUDARA}`) && ada(t, AYAH), { belumDidukung: 'istri saudara laki-laki ayah' }],
    [(t) => ada(t, String.raw`\bistri\b`) && ada(t, `${LK_SAUDARA}|\\buda\\b|\\babang\\b`), 'istri_saudara_lk'],
    [(t) => ada(t, String.raw`\bistri\b`) && ada(t, OM), tb('Om yang mana: dari pihak ibu atau ayah?', ['Istri mamak (saudara laki-laki ibu)', 'Istri om dari pihak ayah'])],

    // anak ... / sepupu / keponakan
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, String.raw`\bmamak\b`), 'anak_saudara_lk_ibu'],
    [(t) => ada(t, String.raw`\banak bako\b`), 'anak_saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${PR_TANTE}|${PR_SAUDARA}`) && ada(t, IBU), 'anak_saudara_pr_ibu'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${PR_TANTE}|${PR_SAUDARA}`) && ada(t, AYAH), 'anak_saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\bsepupu\b`) || (ada(t, String.raw`\banak\b`) && ada(t, PR_TANTE)), tb('Sepupu dari mana?', ['Anak mamak', 'Anak etek dari pihak ibu', 'Anak etek dari pihak ayah'])],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${PR_SAUDARA}|\\buni\\b`), 'anak_saudara_pr'],
    [(t) => ada(t, String.raw`\banak\b`) && ada(t, `${LK_SAUDARA}|\\buda\\b|\\babang\\b`), 'anak_saudara_lk'],
    [(t) => ada(t, String.raw`\b(?:keponakan|ponakan|kamanakan)\b`), tb('Keponakan dari saudara yang mana?', ['Anak saudara perempuanku', 'Anak saudara laki-lakiku'])],

    // nenek dan kakek
    [(t) => ada(t, String.raw`\b(?:nenek|oma|anduang|anduik|nyiak)\b`) && ada(t, IBU), 'nenek_ibu'],
    [(t) => ada(t, String.raw`\b(?:nenek|oma|anduang|anduik|nyiak)\b`) && ada(t, AYAH), 'nenek_ayah'],
    [(t) => ada(t, String.raw`\b(?:nenek|oma|anduang|anduik)\b`), tb('Nenek dari pihak ibu atau ayah?', ['Nenek dari pihak ibu', 'Nenek dari pihak ayah'])],
    [(t) => ada(t, String.raw`\b(?:kakek|opa|inyiak|angku)\b`) && ada(t, IBU), 'kakek_ibu'],
    [(t) => ada(t, String.raw`\b(?:kakek|opa|inyiak|angku)\b`) && ada(t, AYAH), 'kakek_ayah'],
    [(t) => ada(t, String.raw`\b(?:kakek|opa|inyiak|angku)\b`), tb('Kakek dari pihak ibu atau ayah?', ['Kakek dari pihak ibu', 'Kakek dari pihak ayah'])],

    // saudara orang tua
    [(t) => ada(t, `${PR_TANTE}|${PR_SAUDARA}`) && ada(t, IBU), 'saudara_pr_ibu'],
    [(t) => ada(t, `${PR_TANTE}|${PR_SAUDARA}`) && ada(t, AYAH), 'saudara_pr_ayah'],
    [(t) => ada(t, String.raw`\buwo\b`), tb('Uwo yang mana? Sebutan uwo bisa untuk kakak perempuan ibu atau ayah, tergantung daerah.', ['Uwo kakak perempuan ibu', 'Uwo kakak perempuan ayah'])],
    [(t) => ada(t, PR_TANTE), tb('Etek dari pihak ibu atau ayah?', ['Etek dari pihak ibu', 'Etek dari pihak ayah'])],
    [(t) => ada(t, String.raw`\b(?:mamak|mak etek|mak dang|mak ngah|ongku|uwan)\b`), 'saudara_lk_ibu'],
    [(t) => ada(t, `${OM}|${LK_SAUDARA}`) && ada(t, IBU), 'saudara_lk_ibu'],
    [(t) => ada(t, `${OM}|${LK_SAUDARA}`) && ada(t, AYAH), 'saudara_lk_ayah'],
    [(t) => ada(t, OM), tb('Om dari pihak ibu atau ayah?', ['Om dari pihak ibu', 'Om dari pihak ayah'])],

    // saudara kandung
    [(t) => ada(t, `${LK_SAUDARA}|\\buda\\b|\\babang\\b`), 'saudara_lk'],
    [(t) => ada(t, `${PR_SAUDARA}|\\buni\\b`), 'saudara_pr'],
    [(t) => ada(t, String.raw`\b(?:kakak|adik)(?:ku)?\b`), tb('Laki-laki atau perempuan?', ['Kakak laki-laki', 'Kakak perempuan'])],

    // orang tua
    [(t) => ada(t, IBU), 'ibu'],
    [(t) => ada(t, AYAH), 'ayah'],
];

// ---------- kartu adat contoh (ringkasan dari isi Sheet, belum dicek penutur asli) ----------
const KARTU_ADAT = [
    {
        pola: String.raw`\bbako\b|anak pisang`,
        judul: 'Bako dan anak pisang',
        ringkas: 'Bako adalah keluarga pihak ayah. Kamu adalah anak pisang bagi mereka.',
        isi: 'Dalam adat Minangkabau, anak masuk ke suku ibunya. Keluarga ayah disebut bako, sedangkan anak disebut anak pisang oleh keluarga ayahnya. Walau berbeda suku, bako sangat menyayangi anak pisang dan ikut hadir pada momen penting kehidupannya.',
        sumber: ['S04', 'S10'],
    },
    {
        pola: String.raw`sumando`,
        judul: 'Urang sumando',
        ringkas: 'Laki-laki yang menikah masuk ke kaum istrinya.',
        isi: 'Urang sumando adalah laki-laki yang menikah dengan perempuan sebuah kaum. Ia tetap bersuku sendiri, tapi dihormati di rumah istrinya. Karena posisinya yang disegani, ia biasanya disapa dengan bahasa halus (kato malereang).',
        sumber: ['S01', 'S02', 'S06'],
    },
    {
        pola: String.raw`\bmamak\b|kamanakan`,
        judul: 'Mamak dan kamanakan',
        ringkas: 'Mamak (saudara laki-laki ibu) membimbing kamanakannya.',
        isi: 'Mamak adalah saudara laki-laki ibu, satu suku dengan kita. Dalam adat, mamak menjadi pembimbing dan pelindung kamanakan, serta ikut mengurus urusan adat dan harta pusaka tinggi kaum.',
        sumber: ['S01', 'S03'],
    },
    {
        pola: String.raw`kato nan ampek|mandaki|manurun|mandata|malereang`,
        judul: 'Kato nan ampek',
        ringkas: 'Empat cara bertutur menurut lawan bicara.',
        isi: 'Mandaki: kepada yang lebih tua atau dihormati. Manurun: kepada yang lebih muda, lembut dan membimbing. Mandata: kepada yang sebaya, santai dan akrab. Malereang: halus dan tidak langsung, kepada orang yang disegani seperti sumando, mertua, atau ipar.',
        sumber: ['S05', 'S06', 'S07'],
    },
    {
        pola: String.raw`matrilineal|garis ibu|\bsuku\b`,
        judul: 'Matrilineal',
        ringkas: 'Garis keturunan Minangkabau mengikuti ibu.',
        isi: 'Masyarakat Minangkabau menarik garis keturunan dari pihak ibu. Anak otomatis masuk suku ibunya, dan saudara perempuan meneruskan garis keturunan di dalam kaum.',
        sumber: ['S01', 'S02'],
    },
    {
        pola: String.raw`kawin sasuku|pulang ka mamak|pulang ka bako`,
        judul: 'Kawin sasuku, pulang ka mamak, pulang ka bako',
        ringkas: 'Aturan adat tentang menikah dengan sepupu.',
        isi: 'Menikah dengan orang satu suku (kawin sasuku) dilarang adat, termasuk dengan anak etek dari pihak ibu. Menikahi anak mamak disebut pulang ka mamak dan dulu dianggap ideal. Menikahi anak bako disebut pulang ka bako.',
        sumber: ['S58', 'S04', 'S64'],
    },
];

const POLA_ADAT = String.raw`apa itu|apa arti|artinya|maksudnya|jelaskan|ceritakan|kenapa|mengapa|tradisi|\badat\b`;
const POLA_SAPA = String.raw`panggil|manggil|sapa|sebut|apa ya|siapa`;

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
            depan: {
                sapaan: h.sapaan[0],
                ringkas: h.nama,
                variasi: h.sapaan.slice(1),
            },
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

function kartuTolak(ringkas) {
    return {
        jenis_kartu: 'tolak',
        kartu: { depan: { ringkas }, belakang: {} },
        chip: ['Suami etek aku panggil apa?', 'Apa itu bako?', 'Anak mamak itu satu suku denganku?'],
        boleh_simpan: false,
    };
}

function kartuAdat(t) {
    const k = KARTU_ADAT.find((k) => ada(t, k.pola));
    if (!k) {
        return {
            jenis_kartu: 'adat',
            kartu: { depan: { judul: 'Belum ada sumbernya', ringkas: 'Pertanyaan ini belum ada di kartu adat kami. Lebih baik jujur daripada menebak.' }, belakang: null },
            ditemukan: false,
            boleh_simpan: false,
        };
    }
    return {
        jenis_kartu: 'adat',
        ditemukan: true,
        kartu: {
            depan: { judul: k.judul, ringkas: k.ringkas },
            belakang: { isi: k.isi, sumber: k.sumber },
        },
        boleh_simpan: false,
    };
}

/**
 * Tiruan POST /api/tanya.
 * @param {string} teks
 * @param {string[]} pohon  kode hubungan yang sudah ada di pohon
 */
export async function tanya(teks, pohon = []) {
    const mulai = performance.now();
    await tunda(2200 + Math.random() * 400);
    const t = rapikan(teks);

    let hasil;
    if (ada(t, POLA_ADAT) && !ada(t, POLA_SAPA)) {
        hasil = kartuAdat(t);
    } else {
        const cocok = ATURAN.find(([uji]) => uji(t));
        if (!cocok) {
            hasil = ada(t, POLA_ADAT) ? kartuAdat(t) : kartuTolak('Aku cuma bisa bantu soal sapaan, nada, dan adat keluarga Minang.');
        } else {
            const [, aksi] = cocok;
            if (typeof aksi === 'string') hasil = kartuJalur(aksi, pohon);
            else if (aksi.tanyaBalik)
                hasil = {
                    jenis_kartu: 'tanya_balik',
                    jalur: [],
                    kartu: { depan: { pertanyaan: aksi.tanyaBalik.pertanyaan }, belakang: {} },
                    chip: aksi.tanyaBalik.chip,
                    boleh_simpan: false,
                };
            else hasil = kartuTolak(`Hubungan "${aksi.belumDidukung}" belum ada di daftar kami. Kami sedang menambahkannya.`);
        }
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
const GANTI_KAMU = ['ang', 'waang', 'kau', 'lu', 'kamu'];

export async function nilaiNada(teks, penerimaKode) {
    await tunda(2000 + Math.random() * 400);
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

    const kata_diganti = [];
    if (seharusnya === 'mandaki' || seharusnya === 'malereang') {
        for (const w of GANTI_DIRI) if (new RegExp(`\\b${w}\\b`).test(t)) kata_diganti.push({ dari: w, ke: 'ambo' });
        for (const w of GANTI_KAMU) if (new RegExp(`\\b${w}\\b`).test(t)) kata_diganti.push({ dari: w, ke: sapaan });
    }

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
        saran: cocok ? `Nadanya sudah pas untuk ${sapaan}.` : SARAN[seharusnya],
        kata_diganti,
        teks,
        meta: { mode: 'contoh' },
    };
}
