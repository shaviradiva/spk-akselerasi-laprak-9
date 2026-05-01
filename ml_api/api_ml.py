from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import numpy as np
import os

# Inisialisasi aplikasi FastAPI
app = FastAPI(
    title="SPK Akselerasi SMA — ML API",
    description="REST API prediksi kelayakan siswa kelas akselerasi menggunakan Random Forest",
    version="1.0.0"
)

# Load model dan scaler yang sudah dilatih (train_model.py)
BASE_DIR    = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH  = os.path.join(BASE_DIR, "model_siswa.pkl")
SCALER_PATH = os.path.join(BASE_DIR, "scaler_siswa.pkl")

model  = joblib.load(MODEL_PATH)
scaler = joblib.load(SCALER_PATH)

# Schema input: struktur data yang diterima API
class SiswaInput(BaseModel):
    nama        : str
    nilai_rapor : float   # skala 70-100  (C1)
    tes_iq      : float   # skala 100-140 (C2)
    potensi_ak  : float   # skala 70-100  (C3)
    psikotes    : float   # skala 1-4     (C4)
    prestasi    : float   # skala 1-5     (C5)

# Schema output prediksi satu siswa
class PrediksiOutput(BaseModel):
    nama         : str
    label        : int    # 1 = LAYAK, 0 = TIDAK LAYAK
    probabilitas : float  # seberapa yakin model (0.0 - 1.0)
    keterangan   : str

# ROUTE 1 - Health Check
@app.get("/")
def root():
    return {
        "message"   : "SPK Akselerasi SMA — ML API aktif",
        "model"     : "Random Forest Classifier",
        "fitur"     : ["nilai_rapor", "tes_iq", "potensi_ak", "psikotes", "prestasi"],
        "endpoints" : ["/prediksi", "/prediksi-batch"]
    }

# ROUTE 2 - Prediksi Satu Siswa
@app.post("/prediksi", response_model=PrediksiOutput)
def prediksi(data: SiswaInput):
    # 1. Bentuk array input sesuai urutan fitur saat training
    X = np.array([[
        data.nilai_rapor,
        data.tes_iq,
        data.potensi_ak,
        data.psikotes,
        data.prestasi
    ]])

    # 2. Scaling menggunakan scaler yang sama saat training
    X_scaled = scaler.transform(X)

    # 3. Prediksi label (0 atau 1)
    label = int(model.predict(X_scaled)[0])

    # 4. Probabilitas prediksi
    proba      = float(model.predict_proba(X_scaled)[0][1])
    keterangan = "LAYAK" if label == 1 else "TIDAK LAYAK"

    return {
        "nama"        : data.nama,
        "label"       : label,
        "probabilitas": round(proba, 4),
        "keterangan"  : keterangan,
    }

# ROUTE 3 - Prediksi Batch (banyak siswa sekaligus)
@app.post("/prediksi-batch")
def prediksi_batch(items: list[SiswaInput]):
    # Prediksi semua siswa sekaligus
    hasil = []
    for item in items:
        X = np.array([[
            item.nilai_rapor,
            item.tes_iq,
            item.potensi_ak,
            item.psikotes,
            item.prestasi
        ]])
        X_scaled = scaler.transform(X)
        label    = int(model.predict(X_scaled)[0])
        proba    = float(model.predict_proba(X_scaled)[0][1])

        hasil.append({
            "nama"       : item.nama,
            "label"      : label,
            "proba"      : round(proba, 4),
            "keterangan" : "LAYAK" if label == 1 else "TIDAK LAYAK"
        })

    return {"hasil": hasil}
