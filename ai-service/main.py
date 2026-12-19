"""Layanan AI SapoMinang (FastAPI).

Menjalankan model AI 1 (IndoBERT: kalimat -> kode hubungan) dan AI 3 (NusaBERT + TF-IDF:
kalimat -> gaya kato nan ampek + saran) yang sudah dilatih tim.

Jalankan dari folder ai-service:
    uvicorn main:app --host 127.0.0.1 --port 8001

Model dimuat sekali saat server menyala (bukan per permintaan).
Endpoint (usulan BACA-DULU.md):
    POST /ai1/tanya   {"kalimat": "..."}
    POST /ai3/nilai   {"kalimat": "...", "posisi": "lebih tua", "sapaan": "Mak"}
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

STATE: dict = {"ai1": None, "ai3": None, "ai4": None, "siap": False, "galat": None, "mulai": None}


@asynccontextmanager
async def lifespan(app: FastAPI):
    t0 = time.time()
    STATE["mulai"] = t0
    try:
        from ai1_layanan import AI1
        from ai3_layanan import AI3
        from ai4_layanan import AI4

        STATE["ai1"] = AI1(str(MODEL_AI1))
        STATE["ai3"] = AI3(str(MODEL_AI3), str(TFIDF))
        STATE["ai4"] = AI4(KARTU_CSV)
        STATE["siap"] = True
        print(f"[ai-service] model siap dalam {time.time() - t0:.1f} dtk", flush=True)
    except Exception as e:  # noqa: BLE001
        STATE["galat"] = f"{type(e).__name__}: {e}"
        print(f"[ai-service] GAGAL memuat model: {STATE['galat']}", flush=True)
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


class NilaiIn(BaseModel):
    kalimat: str = Field(min_length=1, max_length=1000)
    posisi: str = "sebaya"  # lebih tua | lebih muda | sebaya | disegani
    sapaan: str | None = None


def _harus_siap() -> None:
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
        },
        "galat": STATE["galat"],
        "detik_sejak_mulai": round(time.time() - (STATE["mulai"] or time.time()), 1),
    }


@app.post("/ai1/tanya")
def ai1_tanya(body: TanyaIn):
    _harus_siap()
    t0 = time.time()
    hasil = STATE["ai1"].tanya(body.kalimat)
    hasil["latensi_ms"] = round((time.time() - t0) * 1000)
    return hasil


@app.post("/ai3/nilai")
def ai3_nilai(body: NilaiIn):
    _harus_siap()
    posisi = body.posisi if body.posisi in ("lebih tua", "lebih muda", "sebaya", "disegani") else "sebaya"
    t0 = time.time()
    hasil = STATE["ai3"].nilai(body.kalimat, posisi, body.sapaan)
    hasil["latensi_ms"] = round((time.time() - t0) * 1000)
    return hasil


@app.post("/ai4/cari")
def ai4_cari(body: TanyaIn):
    _harus_siap()
    t0 = time.time()
    hasil = STATE["ai4"].cari(body.kalimat)
    hasil["niat_adat"] = STATE["ai4"].niat_adat(body.kalimat)
    hasil["latensi_ms"] = round((time.time() - t0) * 1000)
    return hasil
