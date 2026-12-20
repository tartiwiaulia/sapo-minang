"""AI 4 SapoMinang: pencarian kartu adat (RAG tanpa LLM).

Bukan model yang dilatih: kartu ditulis tim, lalu dicocokkan dengan skor kata kunci.
Dipakai untuk pertanyaan "apa itu ...?" / "kenapa ...?" yang bukan pertanyaan sapaan.

    from ai4_layanan import AI4
    ai4 = AI4("ai4_data/kartu_adat_ai4.csv")
    ai4.cari("apa itu bako?")
    # -> {'kartu': {'id': 'A05', 'judul': 'Bako', ...}, 'skor': 0.42}  atau {'kartu': None, ...}
"""
from __future__ import annotations

import csv
import re
from pathlib import Path

# kata umum yang tidak membantu pencarian
STOP = set(
    """apa itu adalah di ke dari dan atau yang untuk pada dengan dalam akan bisa
    aku saya kamu kau kita kami mereka dia ia ini itu tu dong sih ya yah kah lah
    gimana bagaimana kenapa mengapa apa2 aja saja juga sudah belum masih
    minang minangkabau adat orang urang sih kok lah toh pun tu nih""".split()
)

TANDA_TANYA_ADAT = re.compile(
    r"apa itu|apaan|apa arti|artinya|maksudnya|maksud|jelaskan|ceritakan|cerita|"
    r"kenapa|mengapa|tradisi|peran|tugas|fungsi|sejarah|bagaimana|beda|perbedaan|"
    r"aturan|dilarang|larangan|makna|asal|punya siapa|buat apa|dipake buat|kegunaan|"
    r"\b(?:itu|tu|ni|nih)\s+(?:apa|apo)\b",
    re.I,
)

# kata sapaan di pertanyaan -> sinyal "ini pertanyaan hubungan, bukan adat"
KATA_HUBUNGAN = re.compile(
    r"\b(?:panggil\w*|dipanggil|manggil\w*|sapa\w*|memanggil|sebut\w*|aku\s+panggil|kupanggil|namanya)\b",
    re.I,
)


def _tokens(teks: str) -> list[str]:
    teks = teks.lower()
    teks = re.sub(r"[^a-z0-9\s]", " ", teks)
    return [t for t in teks.split() if len(t) > 2 and t not in STOP]


class AI4:
    def __init__(self, path_csv: str | Path):
        self.kartu: list[dict] = []
        self._muat(path_csv)
        # indeks token -> daftar (indeks kartu, bobot)
        self._indeks: dict[str, list[tuple[int, float]]] = {}
        for i, k in enumerate(self.kartu):
            for tok in set(k["_token"]):
                self._indeks.setdefault(tok, []).append((i, 1.0))
            for frasa in k["_frasa"]:
                self._indeks.setdefault(frasa, []).append((i, 2.5))

    def _muat(self, path_csv: str | Path) -> None:
        rows = list(csv.reader(open(path_csv, encoding="utf-8")))
        # cari header tabel A: baris dengan kolom ID, Topik, Sebutan lain ...
        mulai = None
        for i, r in enumerate(rows):
            if r and r[0].strip() == "ID" and len(r) > 6 and "Topik" in r[1]:
                mulai = i + 1
                break
        if mulai is None:
            raise ValueError("Tabel A (kartu adat) tidak ditemukan di CSV")
        for r in rows[mulai:]:
            if not r or not r[0].strip().startswith("A"):
                continue
            if len(r) < 6:
                continue
            kode = r[0].strip()
            judul = r[1].strip()
            sebutan = [s.strip().lower() for s in r[2].split(";") if s.strip()]
            isi = r[3].strip()
            kata_kunci = [s.strip().lower() for s in r[4].split(";") if s.strip()]
            sumber = [s.strip() for s in r[5].split(",") if s.strip()]
            nagari = r[6].strip() if len(r) > 6 else ""
            status = r[7].strip() if len(r) > 7 else ""
            frasa = {judul.lower(), *kata_kunci, *sebutan}
            frasa = {f for f in frasa if len(f) >= 4}
            token = _tokens(" ".join([judul, *kata_kunci, *sebutan, isi[:400]]))
            self.kartu.append(
                {
                    "id": kode,
                    "judul": judul,
                    "sebutan": sebutan,
                    "isi": isi,
                    "kata_kunci": kata_kunci,
                    "sumber": sumber,
                    "nagari": nagari,
                    "status": status,
                    "_token": token,
                    "_frasa": frasa,
                }
            )

    def _skor(self, pertanyaan: str) -> list[tuple[float, int]]:
        q = pertanyaan.lower()
        q_tok = set(_tokens(q))
        skor: dict[int, float] = {}
        for tok in q_tok:
            for i, w in self._indeks.get(tok, []):
                skor[i] = skor.get(i, 0.0) + w
        # frasa yang muncul utuh di pertanyaan dapat bobot besar
        for i, k in enumerate(self.kartu):
            for f in k["_frasa"]:
                if f in q:
                    skor[i] = skor.get(i, 0.0) + 2.5 + min(len(f), 30) * 0.02
        # normalisasi ringan supaya skor tidak meledak untuk pertanyaan panjang
        n = max(1, len(q_tok))
        return sorted(((s / (1 + 0.15 * n), i) for i, s in skor.items()), reverse=True)

    def cari(self, pertanyaan: str, ambang: float = 1.2) -> dict:
        """Cari satu kartu adat yang paling cocok. Tidak ada yang cocok -> kartu None (jujur)."""
        urut = self._skor(pertanyaan)
        if not urut or urut[0][0] < ambang:
            return {"kartu": None, "skor": round(urut[0][0], 2) if urut else 0.0}
        skor, i = urut[0]
        k = {kk: vv for kk, vv in self.kartu[i].items() if not kk.startswith("_")}
        return {"kartu": k, "skor": round(skor, 2)}

    def niat_adat(self, pertanyaan: str) -> bool:
        """Apakah pertanyaan ini bertipe 'apa itu/kenapa' (bukan 'aku panggil apa')."""
        return bool(TANDA_TANYA_ADAT.search(pertanyaan)) and not bool(KATA_HUBUNGAN.search(pertanyaan))
