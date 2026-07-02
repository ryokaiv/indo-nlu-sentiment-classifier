# 🚀 End-to-End Sentiment Analysis System

Sistem analisis sentimen *real-time* untuk teks Bahasa Indonesia. Proyek ini mengintegrasikan model *Machine Learning* berbasis **Logistic Regression** yang di-*serve* melalui **FastAPI** dan ditampilkan melalui antarmuka web modern menggunakan **Laravel**.

---

## 🏗️ Arsitektur Sistem

Sistem ini menggunakan pendekatan *decoupled architecture*, di mana *engine* AI (Python) dan *interface* (PHP) berkomunikasi melalui protokol REST API.

```text
┌──────────────────┐       REST API       ┌──────────────────┐
│    FRONTEND      │─────────────────────>│     BACKEND      │
│  Laravel (PHP)   │<─────────────────────│  FastAPI (Python)│
└──────────────────┘                      └──────────────────┘
🛠️ Tech Stack
Engine (Backend)
Python - Bahasa pemrograman utama untuk pengolahan data.

FastAPI - Framework API berkinerja tinggi dan cepat untuk serving model.

Scikit-Learn - Library ML untuk implementasi Logistic Regression & TF-IDF Vectorizer.

Interface (Frontend)
Laravel (PHP) - Framework MVC tangguh untuk mengelola web dashboard.

Tailwind CSS - Framework CSS berbasis utilitas untuk desain antarmuka yang modern dan responsif.

Vite - Build tool cepat untuk manajemen aset frontend.

Infrastructure & Tools
Linux Environment (Crostini) - Lingkungan sistem operasi pengembangan.

Git - Sistem pengontrol versi (Version Control System).

📂 Struktur Proyek
Plaintext


/sistem-analisis-sentimen
├── backend/                 # Engine Machine Learning & API
│   ├── main.py              # FastAPI Endpoint & Routing
│   ├── model_sentimen.pkl   # Model Logistic Regression yang sudah dilatih
│   └── vectorizer_sentimen.pkl # TF-IDF Vectorizer untuk transformasi teks
└── frontend/                # Web Dashboard (Laravel)
    ├── app/                 # Laravel Controller & Logika Bisnis
    └── resources/views/     # Blade Templates untuk Tampilan Antarmuka (UI)
🚀 Cara Menjalankan
1. Menjalankan Backend (FastAPI)
Masuk ke direktori backend, aktifkan virtual environment, lalu jalankan server Uvicorn:

Bash


cd backend

# Aktifkan virtual environment jika belum
source env/bin/activate

# Jalankan server FastAPI
uvicorn main:app --reload
Backend akan berjalan secara default di http://127.0.0.1:8000.

2. Menjalankan Frontend (Laravel)
Buka terminal baru, masuk ke direktori frontend, instal dependensi node, lakukan kompilasi aset, dan jalankan server PHP Laravel:

Bash


cd frontend

# Install dependencies & build assets
npm install && npm run dev

# Jalankan server PHP Laravel (di terminal terpisah)
php artisan serve
Frontend akan berjalan secara default di port web yang diberikan (misal: http://127.0.0.1:8000 atau http://127.0.0.1:8001).

📊 Metodologi Machine Learning
Model dilatih menggunakan dataset IndoNLU (SmSA) dengan menerapkan teknik berikut:

Preprocessing: Melakukan lowercasing (mengubah teks menjadi huruf kecil) dan pembersihan karakter non-alfabet (menghapus angka, simbol, dan tanda baca).

Feature Engineering: Menggunakan TF-IDF dengan ngram range (1, 2) untuk menangkap konteks kata tunggal (unigram) maupun pasangan kata (bigram).

Modeling: Menggunakan algoritma Logistic Regression dengan konfigurasi class_weight='balanced' untuk menangani masalah ketidakseimbangan data (class imbalance) pada dataset sentimen.

🤝 Kontributor
Dibuat sebagai proyek pengembangan sistem data science end-to-end oleh Reza.
