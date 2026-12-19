# Paket backend SapoMinang (model AI + data)

Folder ini berisi semua yang dibutuhkan backend (FastAPI) untuk memasang AI. **Jangan di-push ke GitHub**: model berukuran ±500 MB per folder. Taruh di server, misalnya `ai-service/models/`, lalu masukkan folder itu ke `.gitignore`.

## Isi
| File / folder | Untuk | Keterangan |
|---|---|---|
| `model_ai1_indobert-base-p1/` | AI 1 | Model IndoBERT: kalimat → kode hubungan (31 label). Berisi `ai1_config.json` (label, ambang 0,3) |
| `ai1_layanan.py` | AI 1 | Class `AI1(folder).tanya(kalimat)` |
| `model_ai3_NusaBERT-base/` | AI 3 | Model NusaBERT: kalimat → gaya kato nan ampek. Berisi `ai3_config.json` (label, tabel PAS) |
| `tfidf_gabungan.joblib` | AI 3 | Model pendamping (digabung 60:40 dengan NusaBERT) |
| `penulis_ulang.py` | AI 3 | Pembuat saran kalimat + komentar (aturan) |
| `ai3_layanan.py` | AI 3 | Class `AI3(folder, tfidf).nilai(kalimat, posisi, sapaan)` |
| `ai2_data/hubungan.js` | AI 2 | 28 hubungan: sapaan, posisi suku, peran. AI 2 = aturan (kode), **tidak dilatih** |
| `ai4_data/kartu_adat_ai4.csv` | AI 4 | 50 kartu adat bersumber. **Pencarian (RAG) belum dibuat** |
| `requirements.txt` | semua | Library Python |

## Cara pakai singkat
```python
from ai1_layanan import AI1
from ai3_layanan import AI3
ai1 = AI1("models/model_ai1_indobert-base-p1")
ai3 = AI3("models/model_ai3_NusaBERT-base", "models/tfidf_gabungan.joblib")

ai1.tanya("suami etek aku panggil apa?")
# {'hasil': 'ok', 'label': 'suami_saudara_pr_ibu', 'yakin': 0.97}  -> teruskan label ke AI 2 (hubungan.js)
ai3.nilai("oi, manga tu?", "lebih tua", "Mak")
# {'gaya': 'mandata', 'gaya_pas': 'mandaki', 'cocok': False, 'komentar': [...], 'saran': 'Mak, sadang manga?'}
```
Muat model **sekali** saat server menyala (bukan per permintaan). Cukup CPU, RAM ±4 GB untuk dua model.

Endpoint usulan: `POST /ai1/tanya {kalimat}` dan `POST /ai3/nilai {kalimat, posisi, sapaan}`. Laravel memanggilnya lewat HTTP. Bentuk JSON mengikuti mock di `web/resources/js/mock/ai.js`.

## Skor (data uji)
- AI 1: macro-F1 0,948, akurasi 96,1%, uji tantangan 37/38. Lemah di `di_luar_daftar`.
- AI 3: macro-F1 0,863, kalimat penelitian asli 0,745, keputusan cocok/tidak 88,9%.
- Semua data latih masih "Belum dicek" penutur asli.

## Lisensi model dasar
IndoBERT `indobenchmark/indobert-base-p1` (MIT), NusaBERT `LazarusNLP/NusaBERT-base` (Apache-2.0). Data korpus MinangNLP (MIT) dan NusaX (CC BY-SA 4.0). Cantumkan di README dan PDF.

## Suara Etek (POST /suara)
- File: `models/suara_etek/fitur_suara_etek.pt` (75 MB) dan `models/suara_etek/rekaman_etek/<kode>.wav`. Ambil dari Drive `SapoMinang_Backend/suara_etek_backend.zip` (folder `suara_etek/` di dalamnya) lalu taruh di `ai-service/models/`.
- Cara kerja: MMS-TTS Minang asli membacakan teks, kNN-VC (bshall/knn-vc, MIT, diunduh otomatis lewat torch.hub saat pertama jalan) mengganti suaranya ke suara teman tim, jeda di koma/titik, lalu nada diubah sesuai tokoh (`TOKOH` di `tts_layanan.py`).
- Tidak wajib: kalau gagal dimuat, `/kesehatan` tetap ok untuk AI 1/3/4 dan web memakai rekaman asli atau suara browser. Matikan dengan env `SUARA_MATI=1`.
- Contoh: `curl -X POST localhost:8001/suara -H "Content-Type: application/json" -d "{\"teks\":\"Mak, sadang manga?\",\"tokoh\":\"amak\"}" -o coba.wav`
- Lisensi: MMS CC BY-NC 4.0 (non-komersial). Suara dipakai atas izin pemiliknya; tampilkan label "suara AI".
