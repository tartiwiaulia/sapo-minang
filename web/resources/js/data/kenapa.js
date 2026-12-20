// Jawaban "Kenapa sapaannya begitu?" per hubungan (sisi belakang kartu jalur).
// Disusun dari kolom sapaan + catatan tab "AI 1 Silsilah" (sumber S22, S58, S77, S78) dan arti kata Minang umum
// (tuo = tua, etek = kecil, gadang = besar, uncu = bungsu). Status: Belum dicek penutur asli.
import { HUBUNGAN, BUKAN_SAPAAN } from './hubungan.js';

const KENAPA = {
    ibu: 'Amak adalah sapaan sehari-hari untuk ibu di Minangkabau, dari kata "mak". Ibu juga yang menentukan sukumu, jadi dialah pusat keluargamu.',
    ayah: 'Apak adalah sapaan Minang untuk ayah, dari kata "pak". Di sebagian nagari ayah dipanggil Abak atau Apa, artinya sama saja.',
    saudara_lk_ibu: 'Saudara laki-laki ibu disebut mamak, jadi kamu memanggilnya Mamak. Kalau ada beberapa, sapaannya mengikuti urutan lahir: Mak Dang (gadang, paling tua), Mak Angah (tengah), Mak Etek (lebih muda), Mak Uncu (bungsu).',
    saudara_pr_ibu: 'Etek berasal dari kata "ketek" (kecil), jadi Etek dipakai untuk adik perempuan ibu. Kalau dia kakak ibu, panggilannya Mak Tuo atau Mak Uwo (tuo = tua).',
    suami_saudara_pr_ibu: 'Sapaannya mengikuti istrinya: suami Etek dipanggil Pak Etek, suami Mak Tuo dipanggil Pak Tuo. Dia urang sumando, jadi disapa dengan hormat.',
    istri_saudara_lk_ibu: 'Istri mamak dipanggil Amai, menurut sumber dari Tanah Datar (S78). Di daerah lain sapaannya bisa berbeda, jadi ikuti kebiasaan keluargamu.',
    saudara_pr_ayah: 'Kakak perempuan ayah dipanggil Mak Tuo atau Uwo (tuo = tua), adiknya dipanggil Etek atau Uncu. Dia induak bako, keluarga ayah yang paling dekat denganmu.',
    saudara_lk_ayah: 'Sapaannya "Pak" ditambah urutan lahirnya dibanding ayahmu: Pak Tuo untuk kakak ayah, Pak Etek untuk adik ayah, Pak Dang untuk yang paling tua.',
    suami_saudara_pr_ayah: 'Sapaannya mengikuti istrinya: suami Mak Tuo dipanggil Pak Tuo, suami Etek dipanggil Pak Etek. Sumbernya belum ditemukan, jadi tanyakan juga ke keluargamu.',
    nenek_ibu: 'Anduang atau Uwo adalah sapaan untuk nenek. Sapaan nenek paling beragam antardaerah (Niniak, Enek, Gaek, dan lainnya), jadi pakailah yang biasa dipakai di keluargamu.',
    kakek_ibu: 'Inyiak adalah sapaan hormat untuk kakek. Di beberapa daerah kakek dipanggil Angku, Gaek, atau Atuak.',
    nenek_ayah: 'Nenek dari pihak ayah juga dipanggil Anduang atau Uwo, sama seperti nenek dari pihak ibu. Yang berbeda hanya posisinya: dia keluarga bako.',
    kakek_ayah: 'Kakek dari pihak ayah juga dipanggil Inyiak (atau Angku, Gaek), sama seperti kakek dari pihak ibu.',
    saudara_lk: 'Uda adalah sapaan untuk kakak laki-laki. Kalau dia adikmu, cukup sebut namanya.',
    saudara_pr: 'Uni adalah sapaan untuk kakak perempuan. Kalau dia adikmu, cukup sebut namanya.',
    anak_saudara_pr: 'Dia kamanakanmu dan lebih muda, jadi cukup dipanggil dengan namanya.',
    anak_saudara_lk: 'Dia anak pisang bagi keluargamu dan lebih muda, jadi cukup dipanggil dengan namanya.',
    suami_saudara_pr: 'Suami kakak perempuan dipanggil Uda, seperti memanggil kakak laki-laki. Kalau dia suami adikmu, ia biasanya disapa dengan gelarnya.',
    istri_saudara_lk: 'Istri kakak laki-laki dipanggil Uni, seperti memanggil kakak perempuan. Kalau dia istri adikmu, cukup sebut namanya.',
    anak_saudara_lk_ibu: 'Sepupu dipanggil seperti kakak sendiri: Uda kalau laki-laki dan lebih tua, Uni kalau perempuan dan lebih tua. Kalau lebih muda, sebut namanya.',
    anak_saudara_pr_ibu: 'Sepupu dipanggil seperti kakak sendiri: Uda kalau laki-laki dan lebih tua, Uni kalau perempuan dan lebih tua. Kalau lebih muda, sebut namanya.',
    anak_saudara_pr_ayah: 'Sepupu dipanggil seperti kakak sendiri: Uda kalau laki-laki dan lebih tua, Uni kalau perempuan dan lebih tua. Kalau lebih muda, sebut namanya.',
    anak_saudara_lk_ayah: 'Sepupu dipanggil seperti kakak sendiri: Uda kalau laki-laki dan lebih tua, Uni kalau perempuan dan lebih tua. Kalau lebih muda, sebut namanya.',
    istri_saudara_lk_ayah: 'Sapaan untuk istri saudara laki-laki ayah belum ditemukan di sumber yang kami baca. Tanyakan ke keluargamu bagaimana biasanya ia dipanggil.',
    mertua_lk: 'Ayah mertua dipanggil seperti ayah sendiri, Apak (atau Abak). Ini tanda hormat: orang tua pasangan dianggap orang tuamu juga.',
    mertua_pr: 'Ibu mertua dipanggil seperti ibu sendiri, Amak (atau Amai). Ini tanda hormat: orang tua pasangan dianggap orang tuamu juga.',
    menantu: 'Menantu laki-laki biasanya disapa dengan gelarnya, menantu perempuan dengan namanya. Memanggil gelar adalah cara menghormati urang sumando.',
    cucu: 'Cucu cukup dipanggil dengan namanya. Ada juga panggilan sayang seperti Cucuang, Buyuang (laki-laki), atau Upiak (perempuan).',
};

/** { jawab, variasi[] } untuk sisi belakang kartu jalur. */
export function kenapaSapaan(kode, sapaanDipakai) {
    const h = HUBUNGAN[kode];
    if (!h) return { jawab: '', variasi: [] };
    const variasi = h.sapaan.filter((s) => !BUKAN_SAPAAN.includes(s.toLowerCase()) && s !== sapaanDipakai).slice(0, 5);
    return { jawab: KENAPA[kode] ?? '', variasi };
}
