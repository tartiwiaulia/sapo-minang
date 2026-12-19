"""Layanan AI SapoMinang (FastAPI).

Menjalankan model AI 1 (IndoBERT: kalimat -> kode hubungan) dan AI 3 (NusaBERT + TF-IDF:
kalimat -> gaya kato nan ampek + saran) yang sudah dilatih tim.

Jalankan dari folder ai-service:
    uvicorn main:app --host 127.0.0.1 --port 8001

Model dimuat sekali saat server menyala (bukan per permintaan).
Endpoint (usulan BACA-DULU.md):
    POST /ai1/tanya   {"kalimat": "..."}
    POST /ai3/nilai   {"kalimat": "...", "posisi": "lebih tua", "sapaan": "Mak"}
    POST /suara       {"teks": "...", "tokoh": "paketek"} atau {"kode": "A27"} -> audio/wav (suara Etek)
    GET  /kesehatan
"""
from __future__ import annotations

import json
import os
import time
from contextlib import asynccontextmanager
from pathlib import Path

from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, Field

BASE = Path(__file__).resolve().parent
MODEL_AI1 = BASE / "models" / "model_ai1_indobert-base-p1"
MODEL_AI3 = BASE / "models" / "model_ai3_NusaBERT-base"
TFIDF = BASE / "tfidf_gabungan.joblib"
HUBUNGAN_JS = BASE / "ai2_data" / "hubungan.js"
KARTU_CSV = BASE / "ai4_data" / "kartu_adat_ai4.csv"
SUARA_DIR = BASE / "models" / "suara_etek"  # fitur_suara_etek.pt + rekaman_etek/

STATE: dict = {
    "ai1": None,
    "ai3": None,
    "ai4": None,
    "suara": None,
    "siap": False,
    "galat": None,
    "galat_detail": {},
    "mulai": None,
}


@asynccontextmanager
async def lifespan(app: FastAPI):
    t0 = time.time()
    STATE["mulai"] = t0
    galat_detail: dict[str, str] = {}

    try:
        from ai1_layanan import AI1

        STATE["ai1"] = AI1(str(MODEL_AI1))
    except Exception as e:  # noqa: BLE001
        galat_detail["ai1"] = f"{type(e).__name__}: {e}"

    try:
        from ai3_layanan import AI3

        STATE["ai3"] = AI3(str(MODEL_AI3), str(TFIDF))
    except Exception as e:  # noqa: BLE001
        galat_detail["ai3"] = f"{type(e).__name__}: {e}"

    try:
        from ai4_layanan import AI4

        STATE["ai4"] = AI4(KARTU_CSV)
    except Exception as e:  # noqa: BLE001
        galat_detail["ai4"] = f"{type(e).__name__}: {e}"

    # Suara Etek tidak wajib: kalau gagal, web memakai rekaman/ suara browser.
    if os.environ.get("SUARA_MATI") != "1":
        try:
            from tts_layanan import SuaraEtek

            STATE["suara"] = SuaraEtek(str(SUARA_DIR / "fitur_suara_etek.pt"), str(SUARA_DIR / "rekaman_etek"))
        except Exception as e:  # noqa: BLE001
            galat_detail["suara"] = f"{type(e).__name__}: {e}"

    STATE["galat_detail"] = galat_detail
    STATE["siap"] = all(STATE[k] is not None for k in ("ai1", "ai3", "ai4"))
    if galat_detail:
        STATE["galat"] = "; ".join(f"{k}: {v}" for k, v in galat_detail.items())
        print(f"[ai-service] sebagian model gagal dimuat: {STATE['galat']}", flush=True)
    else:
        print(f"[ai-service] semua model siap dalam {time.time() - t0:.1f} dtk", flush=True)
    yield


app = FastAPI(title="SapoMinang AI Service", version="1.0", lifespan=lifespan)
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)


class TanyaIn(BaseModel):
    kalimat: str = Field(min_length=1, max_length=500)


class SuaraIn(BaseModel):
    teks: str | None = Field(default=None, max_length=300)
    kode: str | None = Field(default=None, max_length=8)
    tokoh: str = "etek"
    jeda: bool = True


class NilaiIn(BaseModel):
    kalimat: str = Field(min_length=1, max_length=1000)
    posisi: str = "sebaya"  # lebih tua | lebih muda | sebaya | disegani
    sapaan: str | None = None


def _harus_siap(nama: str | None = None) -> None:
    if nama is not None:
        if STATE.get(nama) is None:
            from fastapi import HTTPException

            detail = STATE.get("galat_detail", {}).get(nama) or "model sedang dimuat atau belum tersedia"
            raise HTTPException(status_code=503, detail=f"Layanan {nama} belum siap: {detail}")
        return
    if not STATE["siap"]:
        from fastapi import HTTPException

        raise HTTPException(status_code=503, detail=f"Model belum siap: {STATE.get('galat') or 'sedang memuat'}")


@app.get("/kesehatan")
def kesehatan():
    return {
        "ok": STATE["siap"],
        "model": {
            "ai1": STATE["ai1"] is not None,
            "ai3": STATE["ai3"] is not None,
            "ai4": STATE["ai4"] is not None,
            "suara": STATE["suara"] is not None,
        },
        "galat": STATE["galat"],
        "galat_detail": STATE["galat_detail"],
        "detik_sejak_mulai": round(time.time() - (STATE["mulai"] or time.time()), 1),
    }


@app.post("/ai1/tanya")
def ai1_tanya(body: TanyaIn):
    _harus_siap("ai1")
    t0 = time.time()
    hasil = STATE["ai1"].tanya(body.kalimat)
    hasil["latensi_ms"] = round((time.time() - t0) * 1000)
    return hasil


@app.post("/ai3/nilai")
def ai3_nilai(body: NilaiIn):
    _harus_siap("ai3")
    posisi = body.posisi if body.posisi in ("lebih tua", "lebih muda", "sebaya", "disegani") else "sebaya"
    t0 = time.time()
    hasil = STATE["ai3"].nilai(body.kalimat, posisi, body.sapaan)
    hasil["latensi_ms"] = round((time.time() - t0) * 1000)
    return hasil


@app.post("/ai4/cari")
def ai4_cari(body: TanyaIn):
    _harus_siap("ai4")
    t0 = time.time()
    hasil = STATE["ai4"].cari(body.kalimat)
    hasil["niat_adat"] = STATE["ai4"].niat_adat(body.kalimat)
    hasil["latensi_ms"] = round((time.time() - t0) * 1000)
    return hasil


_CACHE_SUARA: dict[tuple, bytes] = {}


@app.post("/suara")
def suara(body: SuaraIn):
    """Teks Minang -> audio/wav dengan suara Etek (MMS-TTS + kNN-VC), atau rekaman asli per kode naskah."""
    from fastapi import HTTPException, Response

    _harus_siap("suara")
    if not (body.teks or body.kode):
        raise HTTPException(status_code=422, detail="Isi teks atau kode")
    tokoh = body.tokoh if body.tokoh else "etek"
    kunci = (body.teks, body.kode, tokoh, body.jeda)
    if kunci not in _CACHE_SUARA:
        if len(_CACHE_SUARA) > 300:
            _CACHE_SUARA.clear()
        _CACHE_SUARA[kunci] = STATE["suara"].ucapkan(body.teks, kode=body.kode, tokoh=tokoh, jeda=body.jeda)
    return Response(content=_CACHE_SUARA[kunci], media_type="audio/wav", headers={"Cache-Control": "public, max-age=86400"})
