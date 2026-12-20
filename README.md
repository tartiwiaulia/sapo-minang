# SapoMinang

**Tahu cara memanggil keluarga Minang, dan tahu kenapa.**

SapoMinang adalah asisten sapaan dan kekerabatan Minangkabau. Pengguna menulis pertanyaan seperti "suami etek aku panggil apa?" atau "apo panggilan untuak kakak padusi apak?", lalu SapoMinang menjawab dengan sapaan yang tepat, jalur hubungan keluarganya, posisinya dalam adat, dan sumbernya. Setiap jawaban langsung tergambar di pohon keluarga pengguna.

Dibuat untuk Tekinfo Hackathon 2026, kategori Web.

## Masalah

Sapaan Minang tidak bisa ditebak dari bahasa Indonesia. Satu kata seperti *Uda* dipakai untuk beberapa orang. Sapaan juga mengikuti garis ibu (matrilineal), jadi saudara ibu dan saudara ayah disapa berbeda dan punya posisi adat yang berbeda. Generasi muda, terutama yang besar di rantau, makin jarang mendapat pengetahuan ini langsung dari keluarga. Salah sapa di acara keluarga atau baralek bisa dianggap tidak tahu adat.

## Fitur utama

| Fitur | Isi |
|---|---|
| **Batanyo** | Tanya dengan bahasa Indonesia, Minang, atau campuran, diketik atau diucapkan. Jawaban berupa kartu yang bisa dibalik: depan = sapaan, belakang = jalur dan alasan. Kalau pertanyaannya ambigu ("om"), Etek bertanya balik dulu. Pertanyaan di luar topik ditolak dengan sopan. |
| **Kartu adat** | Istilah adat (bako, mamak, sumando, baralek, dan lainnya) dijelaskan dari 50 kartu bersumber. Kalau topiknya belum ada, SapoMinang mengatakannya terus terang. |
| **Coba sapa dia** | Tulis pesan untuk kerabat dan pilih penerimanya (28 hubungan atau teman sebaya). Pesan dinilai gaya bahasanya menurut *kato nan ampek* (mandaki, manurun, mandata, malereang), diberi skor kesopanan, dan dibuatkan contoh kalimat yang lebih pas. |
| **Pohon keluarga** | Setiap jawaban yang disimpan tumbuh di pohon, sampai 28 orang. Rumah gadang untuk garis ibu, rumah bako untuk pihak ayah. Setiap obrolan punya pohonnya sendiri. Pohon bisa dibagikan ke WhatsApp sebagai gambar atau tautan. |
| **Suara Etek** | Jawaban bisa didengar dalam suara Etek berbahasa Minang. Pertanyaan bisa diucapkan lewat mikrofon. |
| **Bamain** | *Tebak Sapaan* dan *Sopan atau Tidak?*, dengan XP, level, misi harian, lencana, dan tingkat kesulitan. |
| **Kamus** | Semua sapaan per kata dan per hubungan, lengkap dengan sumbernya. |
| **Profil & riwayat** | Riwayat obrolan tersimpan per akun, beserta keluargaku, aktivitas, dan lencana. |

## Cara kerja AI

SapoMinang memakai beberapa komponen. Masing-masing punya tugas sendiri, dan jawaban akhir tidak dibiarkan ditebak model.

| Komponen | Tugas | Teknik | Hasil uji |
|---|---|---|---|
| **AI 1: pemahaman pertanyaan** | Kalimat bebas → salah satu dari 28 hubungan, *tanya balik*, *di luar topik*, atau *di luar daftar* | IndoBERT (`indobenchmark/indobert-base-p1`) di-fine-tune pada 3.798 kalimat | macro-F1 **0,948** (pembanding TF-IDF 0,627); 37/38 uji tantangan |
| **AI 2: mesin aturan adat** | Menghitung sapaan, posisi suku (sasuku, bako, suku lain), dan peran dari jalur hubungan | Aturan kode dari tabel silsilah bersumber (sengaja tidak dilatih) | Deterministik |
| **AI 3: penilai nada** | Menilai gaya bahasa pesan menurut kato nan ampek, lalu dibandingkan dengan penerimanya | NusaBERT-base di-fine-tune + TF-IDF (gabungan) pada 2.329 kalimat | macro-F1 **0,863**; keputusan cocok/tidak cocok **88,9%** |
| **AI 4: kartu adat** | Menjawab pertanyaan adat hanya dari 50 kartu bersumber | Pencarian kartu (retrieval) | 60 pertanyaan uji |
| **Suara Etek** | Teks Minang → suara | MMS-TTS Minang (`facebook/mms-tts-min`) + kNN-VC dengan rekaman penutur | Kejelasan (Whisper) 0,88 |
| **Pengenal suara** | Ucapan → teks | Web Speech API di browser, dengan perbaikan ejaan kata Minang | - |

Pengaman yang dibuat di kode (bukan di prompt):
- Ambang keyakinan: kalau AI 1 kurang yakin, Etek bertanya balik dan tidak menebak.
- Keluaran AI 1 dikunci ke daftar 28 hubungan.
- Pertanyaan dibatasi 200 karakter, dan pohon dibatasi 28 orang.
- Kalau layanan AI mati, Laravel memakai aturan cadangan, jadi aplikasi tetap bisa dipakai.

### Dari data sampai model
1. Kumpulkan sumber: jurnal, skripsi, dan kamus sapaan Minang (77 sumber), ditambah korpus MinangNLP dan NusaX Minang.
2. Susun data di Google Sheets: tabel silsilah 28 hubungan, kalimat berlabel untuk AI 1 dan AI 3, serta 50 kartu adat.
3. Perbanyak variasi kalimat dari benih (Indonesia, Minang, campuran, gaul, singkatan, salah ketik).
4. Bagi data per benih (latih 70 / validasi 15 / uji 15), supaya variasi dari satu kalimat tidak bocor ke data uji.
5. Latih pembanding TF-IDF + Logistic Regression, lalu fine-tune IndoBERT/NusaBERT di Google Colab (GPU T4) dengan early stopping.
6. Uji per bahasa dan dengan kalimat tantangan. Kalimat yang masih salah ditambah ke data, lalu dilatih ulang (AI 1 dan AI 3 sampai versi 3).

Kode pelatihan dan pipeline data ada di `training/` (lokal tim). Model besar disimpan di Google Drive dan tidak dimasukkan ke repo.

## Arsitektur

```
Browser (Blade + Alpine.js)
   │
   ▼
Laravel 13 + MySQL ── akun, riwayat obrolan, pohon per obrolan, log AI
   │  HTTP
   ▼
ai-service (FastAPI, Python)
   ├─ /ai1/tanya   pemahaman pertanyaan (IndoBERT)
   ├─ /ai3/nilai   penilai nada (NusaBERT + TF-IDF)
   ├─ /ai4/cari    kartu adat
   └─ /suara       suara Etek (MMS-TTS + kNN-VC)
```

## Tools yang dipakai

- **Web:** Laravel 13, PHP 8.3+, MySQL/MariaDB, Blade, Tailwind CSS v4, Alpine.js, Motion, Vite
- **AI:** Python, FastAPI, PyTorch, Hugging Face Transformers, scikit-learn, IndoBERT, NusaBERT, MMS-TTS, kNN-VC, Praat (parselmouth), Whisper (evaluasi suara)
- **Data dan pelatihan:** Google Sheets, Google Colab (GPU T4), Google Drive
- **Desain:** Gemini (ilustrasi karakter), Canva
- **Pengembangan:** GitHub, Claude Code, Antigravity

## Menjalankan secara lokal

```bash
# Web
cd web
composer install
npm install
cp .env.example .env        # isi koneksi database
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve           # http://127.0.0.1:8000

# Layanan AI (tidak wajib; tanpa ini web memakai aturan cadangan)
cd ai-service
pip install -r requirements.txt
uvicorn main:app --port 8001
```

Model AI 1 dan AI 3 diunduh terpisah dan diletakkan di `ai-service/models/`. Panduannya ada di `ai-service/BACA-DULU.md`.

Pengujian: `cd web && php artisan test`.

## Sumber, lisensi, dan catatan jujur

- Sapaan dan kartu adat disusun dari 77 sumber (jurnal, skripsi, kamus). Daftarnya ada di halaman **Sumber** aplikasi.
- Korpus: MinangNLP (Koto & Koto 2020, MIT) dan NusaX-senti Minang (CC BY-SA 4.0).
- Model: IndoBERT (MIT), NusaBERT, MMS-TTS (CC BY-NC 4.0, hanya untuk penggunaan non-komersial), kNN-VC (MIT).
- Rekaman suara penutur tidak disertakan di repo ini.
- Sebagian besar data belum dicek penutur asli. Sapaan yang belum ditemukan di sumber ditandai **[?]**, dan aplikasi menampilkannya sebagai "belum dicek".

## Tim

Tazkiyah, Tartiwi, Gadiza, Silvana.
