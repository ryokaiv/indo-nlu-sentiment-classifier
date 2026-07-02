<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisis Sentimen</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-2 text-center">Analisis Sentimen Ulasan</h1>
        <p class="text-gray-600 text-sm mb-6 text-center">Integrasi Laravel (Web) + FastAPI (Logistic Regression Model)</p>

        <form action="{{ route('sentimen.analisa') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Masukkan Teks Ulasan:</label>
                <textarea name="teks" rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: aplikasinya sering error, sangat mengecewakan" required></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200">
                Analisis Sentimen
            </button>
        </form>

        @if(isset($error))
            <div class="mt-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
                {{ $error }}
            </div>
        @endif

        @if(isset($sukses))
            <div class="mt-8 border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Hasil Analisis Real-Time:</h3>
                
                <div class="bg-gray-50 p-4 rounded-lg space-y-2 mb-4">
                    <p class="text-sm text-gray-600"><strong>Teks:</strong> "{{ $teks_asli }}"</p>
                    <p class="text-md">
                        <strong>Sentimen:</strong> 
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $sentimen == 'positive' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ strtoupper($sentimen) }}
                        </span>
                    </p>
                </div>

                <h4 class="text-sm font-medium text-gray-700 mb-2">Skor Keyakinan Model:</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Positif</span>
                            <span>{{ $probabilitas['positive'] * 100 }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $probabilitas['positive'] * 100 }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>Negatif</span>
                            <span>{{ $probabilitas['negative'] * 100 }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: {{ $probabilitas['negative'] * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

</body>
</html>