# 🚀 End-to-End Sentiment Analysis System

<p align="center">
  <b>Sistem analisis sentimen real-time untuk teks Bahasa Indonesia</b><br>
  Menggabungkan Machine Learning (FastAPI + Scikit-Learn) dengan antarmuka web modern (Laravel)
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Python-3.10%2B-blue?logo=python&logoColor=white" alt="Python">
  <img src="https://img.shields.io/badge/FastAPI-009688?logo=fastapi&logoColor=white" alt="FastAPI">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/scikit--learn-F7931E?logo=scikitlearn&logoColor=white" alt="scikit-learn">
  <img src="https://img.shields.io/badge/license-MIT-green" alt="License">
</p>

---

## 📌 Tentang Proyek

**End-to-End Sentiment Analysis System** adalah proyek data science lengkap yang mendemonstrasikan alur kerja dari pelatihan model *Machine Learning* hingga *deployment* dalam bentuk aplikasi web yang dapat digunakan secara *real-time*. Proyek ini dirancang khusus untuk menganalisis sentimen (positif, negatif, netral) dari teks berbahasa Indonesia.

Sistem menggunakan pendekatan **decoupled architecture**, di mana *engine* AI (Python) dan *interface* pengguna (PHP) berjalan secara terpisah dan saling berkomunikasi melalui protokol **REST API**. Pendekatan ini membuat sistem lebih modular, mudah di-*maintain*, dan setiap komponen dapat dikembangkan atau di-*scale* secara independen.

---

## 🏗️ Arsitektur Sistem

```
┌─────────────────────┐        REST API (HTTP/JSON)       ┌──────────────────────┐
│                      │  ───────────────────────────────▶ │                      │
│   Laravel Frontend   │                                    │   FastAPI Backend    │
│   (Dashboard Web)    │  ◀─────────────────────────────── │   (ML Engine)        │
│                      │        Hasil Prediksi Sentimen     │                      │
└─────────────────────┘                                    └──────────────────────┘
                                                                       │
                                                                       ▼
                                                          ┌──────────────────────┐
                                                          │  Logistic Regression  │
                                                          │  + TF-IDF Vectorizer  │
                                                          └──────────────────────┘
```

Alur kerja singkat:
1. Pengguna memasukkan teks melalui **dashboard Laravel**.
2. Laravel mengirim teks tersebut ke **FastAPI** melalui *endpoint* REST API.
3. FastAPI melakukan *preprocessing*, *vectorization* (TF-IDF), lalu memprediksi sentimen menggunakan model **Logistic Regression**.
4. Hasil prediksi dikembalikan ke Laravel dan ditampilkan secara *real-time* ke pengguna.

---

## 🛠️ Tech Stack

| Layer              | Teknologi                                              |
|--------------------|---------------------------------------------------------|
| **Engine (Backend)**   | Python, FastAPI, Scikit-Learn (Logistic Regression, TF-IDF) |
| **Interface (Frontend)** | Laravel (PHP), Tailwind CSS, Vite                    |
| **Infrastructure**     | Linux Environment (Crostini), Git                     |

---

## 📂 Struktur Proyek

```text
sistem-analisis-sentimen/
├── backend/                     # Engine Machine Learning & API
│   ├── main.py                  # FastAPI endpoint & routing
│   ├── model_sentimen.pkl       # Model Logistic Regression terlatih
│   └── vectorizer_sentimen.pkl  # TF-IDF vectorizer terlatih
│
└── frontend/                    # Web Dashboard
    ├── app/                     # Laravel Controller
    └── resources/views/         # Blade Templates
```

---

## ⚙️ Instalasi & Cara Menjalankan

### Prasyarat
- Python 3.10+
- PHP 8.1+ & Composer
- Node.js & npm

### 1️⃣ Menjalankan Backend (FastAPI)

```bash
cd backend

# Aktifkan virtual environment (jika belum)
source env/bin/activate

# Install dependencies (jika belum)
pip install -r requirements.txt

# Jalankan server
uvicorn main:app --reload
```

Server backend akan berjalan di `http://127.0.0.1:8000`.

### 2️⃣ Menjalankan Frontend (Laravel)

```bash
cd frontend

# Install dependencies PHP & JS
composer install
npm install

# Build assets frontend
npm run dev

# Jalankan server Laravel
php artisan serve
```

Dashboard web akan berjalan di `http://127.0.0.1:8000` (sesuaikan port jika terjadi bentrok dengan backend).

---

## 📊 Metodologi Machine Learning

Model dilatih menggunakan dataset **IndoNLU (SmSA)** dengan tahapan berikut:

| Tahap | Deskripsi |
|-------|-----------|
| **Preprocessing** | *Lowercasing* dan pembersihan karakter non-alfabet |
| **Feature Engineering** | TF-IDF dengan *n-gram range* (1, 2) untuk menangkap konteks *bi-gram* |
| **Modeling** | Logistic Regression dengan `class_weight='balanced'` untuk menangani ketidakseimbangan kelas sentimen |

---

## 🔮 Rencana Pengembangan

- [ ] Menambahkan visualisasi statistik sentimen (dashboard analitik)
- [ ] Dukungan analisis batch (upload file CSV)
- [ ] Peningkatan model dengan pendekatan *deep learning* (IndoBERT)
- [ ] Dockerisasi untuk kemudahan deployment

---

## 🤝 Kontributor

Dibuat sebagai proyek pengembangan sistem *data science* *end-to-end* oleh **Reza**.

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).
