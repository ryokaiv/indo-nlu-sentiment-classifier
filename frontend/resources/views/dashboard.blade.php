<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisis Sentimen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Abu-abu netral */
            color: #111827;
        }
        
        .dashboard-container {
            max-width: 960px;
            margin: 0 auto;
            padding: 40px 15px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #111827;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        /* Panel Standard Minimalist */
        .panel {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        /* Form Input Clean */
        .form-control-custom {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 14px;
            font-size: 0.95rem;
            color: #374151;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.025);
            transition: border-color 0.15s ease-in-out;
            resize: vertical;
        }
        
        .form-control-custom:focus {
            border-color: #9ca3af;
            box-shadow: none;
            outline: 0;
        }

        /* Button Enterprise (Dark) */
        .btn-action {
            background-color: #111827;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 10px 24px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: background-color 0.2s;
        }
        
        .btn-action:hover {
            background-color: #374151;
            color: #ffffff;
        }

        /* Alert Box Minimalis */
        .result-box {
            border: 1px solid #d1fae5;
            background-color: #f0fdf4;
            border-radius: 6px;
            padding: 16px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .result-label {
            font-size: 0.8rem;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .result-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #047857;
        }

        /* Tabel Data Clean */
        .table-clean th {
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
            color: #6b7280;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e5e7eb;
            padding: 12px 16px;
            background-color: #f9fafb;
        }

        .table-clean td {
            font-size: 0.9rem;
            color: #4b5563;
            border-bottom: 1px solid #f3f4f6;
            padding: 16px;
            vertical-align: middle;
        }

        .table-clean tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badges */
        .status-badge {
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 9999px;
            display: inline-block;
        }
        .status-positive { background-color: #d1fae5; color: #065f46; }
        .status-negative { background-color: #fee2e2; color: #991b1b; }
        .status-neutral { background-color: #f3f4f6; color: #374151; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <div class="panel">
            <div class="section-title">Analisis Sentimen</div>
            
            <form action="{{ route('analisis.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="teks" rows="4" class="form-control form-control-custom" placeholder="Masukkan data teks ulasan untuk dianalisis..." required></textarea>
                </div>
                <button type="submit" class="btn btn-action">Proses Analisis</button>
            </form>

            @if(session('success'))
                <div class="result-box">
                    <div>
                        <div class="result-label">Prediksi Model</div>
                        <div class="result-value text-uppercase">{{ session('hasil')['label'] ?? 'N/A' }}</div>
                    </div>
                    <div class="text-end">
                        <div class="result-label">Confidence Score</div>
                        <div class="result-value" style="font-family: monospace;">{{ number_format(session('hasil')['confidence_score'] ?? 0, 4) }}</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="panel" style="padding: 0;">
            <div style="padding: 24px 24px 16px 24px;">
                <div class="section-title mb-0">Log Analisis</div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-clean w-100 mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 5%;">ID</th>
                            <th style="width: 45%;">Input Teks</th>
                            <th class="text-center" style="width: 15%;">Label Sentimen</th>
                            <th class="text-center" style="width: 15%;">Confidence</th>
                            <th class="text-center" style="width: 20%;">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $index => $history)
                        <tr>
                            <td class="text-center" style="color: #9ca3af;">{{ $index + 1 }}</td>
                            <td>{{ Str::limit($history->text_input, 70) }}</td>
                            <td class="text-center">
                                @php
                                    $labelLower = strtolower($history->label);
                                    $badgeClass = 'status-neutral';
                                    if (str_contains($labelLower, 'positif') || str_contains($labelLower, 'positive')) {
                                        $badgeClass = 'status-positive';
                                    } elseif (str_contains($labelLower, 'negatif') || str_contains($labelLower, 'negative')) {
                                        $badgeClass = 'status-negative';
                                    }
                                @endphp
                                <span class="status-badge {{ $badgeClass }}">
                                    {{ ucfirst($history->label) }}
                                </span>
                            </td>
                            <td class="text-center" style="font-family: monospace;">{{ number_format($history->confidence_score, 4) }}</td>
                            <td class="text-center" style="font-size: 0.8rem;">{{ $history->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Tidak ada data log yang ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>