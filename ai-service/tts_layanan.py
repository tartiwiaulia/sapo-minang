"""Suara Etek SapoMinang: teks Minang -> audio (wav 16 kHz).

Cara kerja (versi 2, lebih jelas):
  1. MMS-TTS Minang asli (facebook/mms-tts-min) membacakan teks. Kejelasannya tinggi.
  2. kNN-VC (github.com/bshall/knn-vc, MIT) mengganti warna suara ke suara teman tim,
     memakai fitur rekamannya (suara_etek/fitur_suara_etek.pt). Tidak perlu latihan.
  3. Opsional: nada dilebarkan (logat lebih hidup) dan suara diubah jadi tokoh lain (Praat).
Kejelasan menurut Whisper: versi 2 ~0,88 vs model latih ulang ~0,63 (MMS asli 0,94).
Lisensi MMS: CC BY-NC 4.0 (non-komersial). Tandai di aplikasi sebagai "suara AI". Suara dipakai atas izin pemiliknya.

Pakai:
    from tts_layanan import SuaraEtek
    etek = SuaraEtek("suara_etek/fitur_suara_etek.pt", "suara_etek/rekaman_etek")
    etek.ucapkan("Mak, sadang manga?")                    # bytes WAV
    etek.ucapkan("Iyo, ambo Pak Etek-mu.", tokoh="paketek") # suara tokoh lain
    etek.ucapkan(kode="A27")                              # rekaman asli per kode naskah
    etek.ucapkan("...", jeda=False)                       # tanpa jeda di koma/titik
Butuh internet saat pertama dimuat (unduh MMS dari Hugging Face dan kNN-VC lewat torch.hub).
Model lama hasil latih ulang (suara_etek/model_tts_etek) tidak dipakai lagi.
"""
import io, os, re
import parselmouth
from parselmouth.praat import call

# (geser warna suara/formant, nada tengah Hz, rentang nada, kecepatan bicara) [Usulan, didengar dulu]
# Suara dasar Etek sekitar 203 Hz.
TOKOH = {
    'etek': None,
    'paketek': (0.86, 120, 1.0, 1.0), 'mamak': (0.88, 130, 1.0, 1.0), 'apak': (0.87, 125, 1.0, 1.0),
    'paktuo': (0.85, 115, 0.85, 1.05), 'inyiak': (0.84, 105, 0.8, 1.12), 'uda': (0.9, 140, 1.1, 0.97),
    'sumando': (0.9, 140, 1.05, 1.0), 'sepupulk': (0.92, 150, 1.1, 0.97), 'anakpisang': (1.15, 300, 1.2, 0.95),
    'amak': (0.95, 185, 0.9, 1.0), 'maktuo': (0.94, 170, 0.75, 1.06), 'etekbako': (0.97, 195, 0.95, 1.0),
    'mintuo': (0.93, 165, 0.7, 1.1), 'uwo': (0.97, 175, 0.8, 1.12), 'uni': (1.04, 225, 1.1, 1.0),
    'uniipar': (1.03, 220, 1.05, 1.0), 'sepupupr': (1.05, 235, 1.15, 0.97), 'kamanakan': (1.15, 300, 1.2, 0.95),
}


def ubah_suara(audio, sr, tokoh):
    p = TOKOH.get(tokoh)
    if p is None:
        return audio
    snd = parselmouth.Sound(np.asarray(audio, dtype='float64'), sr)
    return call(snd, 'Change gender', 75, 600, p[0], p[1], p[2], p[3]).values[0].astype(np.float32)
import numpy as np, soundfile as sf, torch
from transformers import VitsModel, AutoTokenizer

LAJU, LEBAR_NADA = 0.9, 1.25  # hasil uji: paling jelas dan paling hidup
# Jeda (detik) setelah tanda baca. Potongan < 3 kata digabung ke potongan berikutnya
# (MMS kurang jelas kalau membaca 1-2 kata sendirian, mis. "Mak,").
JEDA = {',': 0.25, ';': 0.3, ':': 0.3, '.': 0.5, '?': 0.5, '!': 0.5}


def potong(teks, minkata=3):
    ps = [(m.group(1).strip(), m.group(2)[:1]) for m in re.finditer(r'([^,;:.?!]+)([,;:.?!]*)', teks) if m.group(1).strip()]
    out = []
    for k, tb in ps:
        if out and len(out[-1][0].split()) < minkata and out[-1][1] in ',;:':
            out[-1] = (out[-1][0] + ' ' + k, tb)
        else:
            out.append((k, tb))
    return out


class SuaraEtek:
    def __init__(self, path_fitur, folder_rekaman=None, device=None):
        self.device = device or ('cuda' if torch.cuda.is_available() else 'cpu')
        self.tok = AutoTokenizer.from_pretrained('facebook/mms-tts-min')
        self.mms = VitsModel.from_pretrained('facebook/mms-tts-min').eval().to(self.device)
        self.mms.speaking_rate = LAJU
        self.knn = torch.hub.load('bshall/knn-vc', 'knn_vc', prematched=True, trust_repo=True,
                                  pretrained=True, device=self.device)
        self.fitur = torch.load(path_fitur).to(self.device)
        self.rekaman = folder_rekaman

    def _bacakan(self, teks):
        enc = self.tok(teks[:300], return_tensors='pt').to(self.device)
        with torch.no_grad():
            audio = self.mms(**enc).waveform[0].cpu().numpy()
        buf = io.BytesIO(); sf.write(buf, audio, 16000, format='WAV'); buf.seek(0)
        import tempfile
        with tempfile.NamedTemporaryFile(suffix='.wav', delete=False) as f:
            f.write(buf.read()); nama = f.name
        try:
            v = self.knn.match(self.knn.get_features(nama), self.fitur, topk=4).cpu().numpy()
        finally:
            os.remove(nama)
        snd = parselmouth.Sound(v.astype('float64'), 16000)
        return call(snd, 'Change gender', 75, 600, 1.0, 0, LEBAR_NADA, 1.0).values[0]

    def ucapkan(self, teks=None, kode=None, tokoh='etek', jeda=True):
        audio, sr = None, 16000
        if kode and self.rekaman:
            p = os.path.join(self.rekaman, f'{kode}.wav')
            if os.path.exists(p):
                if tokoh in (None, 'etek'):
                    return open(p, 'rb').read()
                audio, sr = sf.read(p)
        if audio is None:
            if jeda:
                bagian = []
                for k, tb in potong(teks[:300]):
                    bagian.append(np.asarray(self._bacakan(k), dtype=np.float32))
                    bagian.append(np.zeros(int(16000 * JEDA.get(tb, 0.15)), dtype=np.float32))
                audio = np.concatenate(bagian) if bagian else np.zeros(1600, dtype=np.float32)
            else:
                audio = self._bacakan(teks)
        audio = ubah_suara(audio, sr, tokoh)
        buf = io.BytesIO(); sf.write(buf, np.asarray(audio, dtype=np.float32), sr, format='WAV')
        return buf.getvalue()
