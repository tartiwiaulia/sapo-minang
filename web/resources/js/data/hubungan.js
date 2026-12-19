// Data 22 hubungan, disalin dari tab AI 2 (Tabel A) Google Sheet tim per 19 Des 2026.
// Status semua data: Belum dicek penutur asli. A06 dan A10 berstatus Perlu revisi.
// Nanti di produksi, data ini datang dari layanan AI (endpoint /sapaan), bukan dari file ini.

export const POSISI = {
    sasuku: { nama: 'Satu suku', ket: 'garis ibu' },
    bako: { nama: 'Bako', ket: 'keluarga ayah' },
    suku_lain: { nama: 'Suku lain', ket: 'lewat pernikahan' },
};

export const HUBUNGAN = {
    ibu: { id: 'A01', jalur: 'ibu', nama: 'Ibu', pendek: 'ibu', sapaan: ['Amak', 'Mandeh', 'Ibu'], posisi: 'sasuku', generasi: 1, peran: 'Penentu garis keturunan matrilineal; anak otomatis masuk ke dalam suku ibunya.', sumber: ['S01', 'S02'] },
    ayah: { id: 'A02', jalur: 'ayah', nama: 'Ayah', pendek: 'ayah', sapaan: ['Apak', 'Abak', 'Ayah'], posisi: 'bako', generasi: 1, peran: 'Kepala keluarga inti yang berasal dari suku berbeda dan menghubungkan anak dengan kaum bako.', sumber: ['S01', 'S04'] },
    saudara_lk_ibu: { id: 'A03', jalur: 'ibu > saudara_lk', nama: 'Saudara laki-laki ibu', pendek: 'sdr. lk ibu', sapaan: ['Mamak', 'Mak Etek', 'Mok Su', 'Mak Dang', 'Mak Ngah', 'Uwan', 'Ongku'], posisi: 'sasuku', generasi: 1, peran: 'Pembimbing, pelindung, serta pengurus urusan adat dan harta pusaka tinggi bagi kamanakannya.', sumber: ['S01', 'S03', 'S58'], catatan: 'Mak Etek dan Mok Su untuk adik ibu; Mak Dang, Mak Ngah, Uwan untuk kakak ibu; Ongku di Solok.' },
    saudara_pr_ibu: { id: 'A04', jalur: 'ibu > saudara_pr', nama: 'Saudara perempuan ibu', pendek: 'sdr. pr ibu', sapaan: ['Etek', 'Mak Tuo', 'Mak Ngah'], posisi: 'sasuku', generasi: 1, peran: 'Kerabat perempuan satu suku; berperan sebagai figur ibu kedua di dalam kaum.', sumber: ['S02', 'S10'] },
    suami_saudara_pr_ibu: { id: 'A05', jalur: 'ibu > saudara_pr > suami', nama: 'Suami saudara perempuan ibu', pendek: 'suami etek (ibu)', sapaan: ['Pak Etek', 'Pak Tuo', 'Sumando'], posisi: 'suku_lain', generasi: 1, peran: 'Urang sumando yang menikah masuk ke kaum ibu; dihormati di rumah istrinya meski bukan sesuku.', sumber: ['S01', 'S02'] },
    istri_saudara_lk_ibu: { id: 'A06', jalur: 'ibu > saudara_lk > istri', nama: 'Istri saudara laki-laki ibu', pendek: 'istri mamak', sapaan: ['Mintuo', 'Pasaman', 'Tante'], posisi: 'suku_lain', generasi: 1, peran: 'Pasangan dari mamak yang berasal dari suku lain dan dihormati melalui hubungan pernikahan.', sumber: ['S01', 'S10'], revisi: true },
    saudara_pr_ayah: { id: 'A07', jalur: 'ayah > saudara_pr', nama: 'Saudara perempuan ayah', pendek: 'sdr. pr ayah', sapaan: ['Mak Tuo', 'Uwo', 'Etek', 'Osu', 'Uncu'], posisi: 'bako', generasi: 1, peran: 'Kerabat perempuan inti dari pihak ayah (bako) yang sangat menyayangi anak pisang dalam adat.', sumber: ['S04', 'S10', 'S58'], catatan: 'Mak Tuo dan Uwo untuk kakak ayah; Etek, Osu, Uncu untuk adik ayah. Disebut juga Induak Bako.' },
    saudara_lk_ayah: { id: 'A08', jalur: 'ayah > saudara_lk', nama: 'Saudara laki-laki ayah', pendek: 'sdr. lk ayah', sapaan: ['Pak Tuo', 'Pak Uwo', 'Pak Etek', 'Pak Osu', 'Om'], posisi: 'bako', generasi: 1, peran: 'Kerabat laki-laki pihak ayah (bako) yang ikut mendukung anak pisang pada momen penting kehidupan.', sumber: ['S04', 'S11', 'S58'], catatan: 'Pak Tuo dan Pak Uwo untuk kakak ayah; Pak Etek dan Pak Osu untuk adik ayah; Om di kota.' },
    suami_saudara_pr_ayah: { id: 'A09', jalur: 'ayah > saudara_pr > suami', nama: 'Suami saudara perempuan ayah', pendek: 'suami etek (ayah)', sapaan: ['Pak Etek', 'Pak Tuo'], posisi: 'suku_lain', generasi: 1, peran: 'Urang sumando di keluarga bako; disapa menurut urutan usianya terhadap ayah.', sumber: ['S04', 'S10'] },
    nenek_ibu: { id: 'A10', jalur: 'ibu > ibu', nama: 'Nenek dari ibu', pendek: 'nenek (ibu)', sapaan: ['Anduik', 'Nyiak', 'Anduang'], posisi: 'sasuku', generasi: 2, peran: 'Tetua perempuan satu suku yang menjadi rujukan utama garis keturunan dan tradisi kaum.', sumber: ['S02', 'S10'], revisi: true },
    kakek_ibu: { id: 'A11', jalur: 'ibu > ayah', nama: 'Kakek dari ibu', pendek: 'kakek (ibu)', sapaan: ['Inyiak', 'Angku'], posisi: 'suku_lain', generasi: 2, peran: 'Ayah dari ibu (sumando pada generasi nenek); dihormati sebagai tetua dalam keluarga besar.', sumber: ['S01', 'S10'] },
    nenek_ayah: { id: 'A12', jalur: 'ayah > ibu', nama: 'Nenek dari ayah', pendek: 'nenek (ayah)', sapaan: ['Anduik Bako', 'Nyiak'], posisi: 'bako', generasi: 2, peran: 'Tetua perempuan di keluarga bako yang mencurahkan kasih sayang kepada cucu sebagai anak pisang.', sumber: ['S04', 'S11'] },
    kakek_ayah: { id: 'A13', jalur: 'ayah > ayah', nama: 'Kakek dari ayah', pendek: 'kakek (ayah)', sapaan: ['Inyiak Bako', 'Angku'], posisi: 'bako', generasi: 2, peran: 'Tetua laki-laki dari pihak ayah yang dihormati sebagai orang tua dalam garis keluarga ayah.', sumber: ['S04', 'S11'] },
    saudara_lk: { id: 'A14', jalur: 'saudara_lk', nama: 'Saudara laki-laki', pendek: 'sdr. lk', sapaan: ['Uda', 'Adiak'], posisi: 'sasuku', generasi: 0, peran: 'Saudara laki-laki sesuku; kelak menjadi mamak bagi anak-anak saudara perempuannya.', sumber: ['S03', 'S10'], catatan: 'Uda untuk kakak, Adiak untuk adik.' },
    saudara_pr: { id: 'A15', jalur: 'saudara_pr', nama: 'Saudara perempuan', pendek: 'sdr. pr', sapaan: ['Uni', 'Adiak'], posisi: 'sasuku', generasi: 0, peran: 'Saudara perempuan sesuku yang meneruskan garis keturunan matrilineal di dalam kaum.', sumber: ['S02', 'S10'], catatan: 'Uni untuk kakak, Adiak untuk adik.' },
    anak_saudara_pr: { id: 'A16', jalur: 'saudara_pr > anak', nama: 'Anak saudara perempuan', pendek: 'anak sdr. pr', sapaan: ['Kamanakan'], posisi: 'sasuku', generasi: -1, peran: 'Kamanakan satu suku yang dibimbing dan dilindungi oleh mamaknya dalam urusan adat dan harta pusaka.', sumber: ['S01', 'S03'] },
    anak_saudara_lk: { id: 'A17', jalur: 'saudara_lk > anak', nama: 'Anak saudara laki-laki', pendek: 'anak sdr. lk', sapaan: ['Anak Pisang'], posisi: 'suku_lain', generasi: -1, peran: 'Anak pisang bagi kaum kita (sukunya mengikuti ibunya); mendapat perhatian khusus dari keluarga ayah.', sumber: ['S04', 'S10'] },
    suami_saudara_pr: { id: 'A18', jalur: 'saudara_pr > suami', nama: 'Suami saudara perempuan', pendek: 'suami sdr. pr', sapaan: ['Uda', 'Urang Sumando'], posisi: 'suku_lain', generasi: 0, peran: 'Urang sumando di rumah keluarga; dihormati dan disapa dengan bahasa halus (kato malereang).', sumber: ['S01', 'S06'] },
    istri_saudara_lk: { id: 'A19', jalur: 'saudara_lk > istri', nama: 'Istri saudara laki-laki', pendek: 'istri sdr. lk', sapaan: ['Uni', 'Kakak', 'sebut nama'], posisi: 'suku_lain', generasi: 0, peran: 'Ipar perempuan yang masuk lewat pernikahan dan tetap bersuku sendiri; anak-anaknya menjadi anak pisang bagi kaum kita.', sumber: ['S58', 'S26'], catatan: 'Uni atau Kakak untuk istri kakak laki-laki; sebut nama untuk istri adik.' },
    anak_saudara_lk_ibu: { id: 'A20', jalur: 'ibu > saudara_lk > anak', nama: 'Anak mamak', pendek: 'anak mamak', sapaan: ['Uda', 'Uni', 'sebut nama'], posisi: 'suku_lain', generasi: 0, peran: 'Anak mamak bersuku sama dengan ibunya (istri mamak), bukan dengan kita. Dulu menikahi anak mamak (pulang ka mamak) dianggap perkawinan ideal.', sumber: ['S58', 'S02'], catatan: 'Uda/Uni kalau lebih tua, sebut nama kalau lebih muda.' },
    anak_saudara_pr_ibu: { id: 'A21', jalur: 'ibu > saudara_pr > anak', nama: 'Anak etek (pihak ibu)', pendek: 'anak etek (ibu)', sapaan: ['Uda', 'Uni', 'sebut nama'], posisi: 'sasuku', generasi: 0, peran: 'Sepupu satu suku dan satu kaum, dianggap dunsanak dekat. Menikah dengannya termasuk kawin sasuku yang dilarang adat.', sumber: ['S58', 'S64'], catatan: 'Uda/Uni kalau lebih tua, sebut nama kalau lebih muda.' },
    anak_saudara_pr_ayah: { id: 'A22', jalur: 'ayah > saudara_pr > anak', nama: 'Anak bako (anak saudara pr. ayah)', pendek: 'anak bako', sapaan: ['Uda', 'Uni', 'sebut nama'], posisi: 'bako', generasi: 0, peran: 'Sepupu dari keluarga bako, sesuku dengan ayah. Menikah dengannya disebut pulang ka bako.', sumber: ['S58', 'S04'], catatan: 'Uda/Uni kalau lebih tua, sebut nama kalau lebih muda.' },
};

// jalur "ibu > saudara_pr" -> kode hubungan
export const JALUR_KE_KODE = Object.fromEntries(Object.entries(HUBUNGAN).map(([kode, h]) => [h.jalur, kode]));

export const MAKS_ANGGOTA = 15;

export function sapaanUtama(kode) {
    return HUBUNGAN[kode]?.sapaan[0] ?? kode;
}
