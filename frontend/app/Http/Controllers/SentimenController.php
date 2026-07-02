<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\SentimentHistory;
use Illuminate\Support\Facades\Auth;

class SentimenController extends Controller
{
    public function analisis(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'teks' => 'required|string|max:1000',
        ]);

        $teksInput = $request->teks;

        // 2. Hit API FastAPI (sesuaikan URL dan Port jika perlu)
        $response = Http::post('http://127.0.0.1:8000/prediksi', [
            'teks' => $teksInput
        ]);

        if ($response->successful()) {
            // Tangkap JSON dari Python
            $hasil = $response->json();

            // 1. Ambil nilai label sentimennya
            $labelPrediksi = $hasil['sentimen_final'];

            // 2. Ambil nilai probabilitas khusus untuk kelas yang menang
            // (Karena Python mengirim format array/dictionary: {"positif": 0.8, "negatif": 0.2})
            $confidenceScore = $hasil['detail_keyakinan_model'][$labelPrediksi] ?? 0;

            // 3. Simpan ke Database
            SentimentHistory::create([
                // 'user_id' => Auth::id(), // Aktifkan ini HANYA jika kamu sudah mengimplementasikan fitur Login
                'text_input' => $teksInput, 
                'label' => $labelPrediksi,
                'confidence_score' => $confidenceScore,
            ]);

            // 4. Return ke view dengan mapping array yang sesuai dengan Blade HTML
            return back()->with('success', 'Analisis berhasil!')->with('hasil', [
                'label' => $labelPrediksi,
                'confidence_score' => $confidenceScore
            ]);
        }

        return back()->with('error', 'Gagal terhubung ke Engine AI.');
    }

    public function index()
    {
        // Mengambil semua riwayat, diurutkan dari yang terbaru
        $histories = SentimentHistory::latest()->get(); 
        
        return view('dashboard', compact('histories'));
    }
}