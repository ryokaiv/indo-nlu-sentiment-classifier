<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sentiment_histories', function (Blueprint $table) {
            $table->id();
            // Jika aplikasi menggunakan fitur login, hubungkan dengan tabel users (opsional/nullable)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            
            // Menyimpan teks yang dianalisis
            $table->text('text_input');
            
            // Menyimpan hasil label (misal: positif, negatif, netral)
            $table->string('label', 20);
            
            // Menyimpan nilai probabilitas/confidence score dari model (misal: 0.85)
            $table->float('confidence_score');
            
            $table->timestamps(); // Menyimpan created_at sebagai waktu analisis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sentiment_histories');
    }
};