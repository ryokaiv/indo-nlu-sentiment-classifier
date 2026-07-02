<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SentimenController extends Controller
{
    // Menampilkan halaman utama/dashboard form
    public function index()
    {
        return view('dashboard');
    }

    // Mengirim teks ke API FastAPI dan menangkap hasilnya
    public function analisa(Request $request)
    {
        $request->validate([
            'teks' => 'required|string'
        ]);

        try {
            // Menembak endpoint FastAPI lokal yang sedang berjalan di port 8000
            $response = Http::post('http://127.0.0.1:8000/prediksi', [
                'teks' => $request->teks
            ]);

            if ($response->successful()) {
                $hasil = $response->json();
                
                return view('dashboard', [
                    'sukses' => true,
                    'teks_asli' => $hasil['teks_asli'],
                    'sentimen' => $hasil['sentimen_final'],
                    'probabilitas' => $hasil['detail_keyakinan_model']
                ]);
            }

            return view('dashboard', ['error' => 'Gagal mendapatkan respon dari server AI.']);

        } catch (\Exception $e) {
            return view('dashboard', ['error' => 'Tidak dapat terhubung ke API FastAPI. Pastikan server python Anda menyala.']);
        }
    }
}