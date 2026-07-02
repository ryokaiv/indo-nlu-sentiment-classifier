from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import re

app = FastAPI(title="API Analisis Sentimen (Debug Mode)")

model = joblib.load('model_sentimen.pkl')
vectorizer = joblib.load('vectorizer_sentimen.pkl')

class UlasanInput(BaseModel):
    teks: str

def bersihkan_teks(teks):
    teks = teks.lower()
    teks = re.sub(r'[^a-z]+', ' ', teks)
    return teks.strip()

@app.post("/prediksi")
def prediksi_sentimen(data: UlasanInput):
    # 1. Bersihkan teks
    teks_bersih = bersihkan_teks(data.teks)
    
    # 2. Ubah ke vektor
    teks_vec = vectorizer.transform([teks_bersih])
    
    # 3. Prediksi kelas
    hasil_prediksi = model.predict(teks_vec)[0]
    
    # 4. DEBUGGING: Ambil nilai persentase keyakinan algoritma
    probabilitas = model.predict_proba(teks_vec)[0]
    daftar_kelas = model.classes_
    
    # Gabungkan kelas dan probabilitasnya ke dalam format dictionary (contoh: {"positif": 0.8, "negatif": 0.2})
    detail_probabilitas = dict(zip(daftar_kelas, [round(p, 4) for p in probabilitas]))
    
    return {
        "status": "sukses",
        "teks_asli": data.teks,
        "teks_bersih_yg_dibaca_mesin": teks_bersih, # Kita cek apakah ada kata yang hilang
        "sentimen_final": hasil_prediksi,
        "detail_keyakinan_model": detail_probabilitas # Kita lihat seberapa yakin modelnya
    }