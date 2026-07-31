<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan_Kepatuhan_VM_{{ \Illuminate\Support\Str::slug($theme->name) }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            background-color: #ffffff;
            color: #1e293b;
            padding: 2rem;
            font-family: 'Inter', sans-serif;
        }

        .print-header {
            border-bottom: 3px double #0f4c81;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .no-print {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            @page {
                size: A4 portrait;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>

    <!-- ACTION BUTTONS FOR BROWSER -->
    <div class="no-print" style="display: flex; gap: 0.75rem; align-items: center;">
        <button onclick="window.print()" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Cetak / Simpan Laporan PDF
        </button>
        <a href="{{ route('archives.show', $theme->id) }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Detail Arsip
        </a>
    </div>

    <!-- CORPORATE PRINT HEADER -->
    <div class="print-header">
        <div>
            <h2 style="margin: 0; color: #0f4c81; font-family: 'Outfit', sans-serif; font-size: 1.5rem; text-transform: uppercase;">YOGYA & GRIYA GROUP</h2>
            <h3 style="margin: 4px 0 0 0; font-size: 1.1rem; color: #334155;">Laporan Resmi Kepatuhan Visual Merchandising (VM)</h3>
        </div>
        <div style="text-align: right; font-size: 0.8rem; color: #64748b;">
            <div>Dicetak Pada: <strong>{{ date('d M Y, H:i') }} WIB</strong></div>
            <div>Dokumen Resmi Sistem MerchControl</div>
        </div>
    </div>

    <!-- THEME METADATA BOX -->
    <div style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 1.25rem; margin-bottom: 1.5rem; display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
        <div>
            <div style="font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Tema Display Toko</div>
            <h3 style="margin: 2px 0 0 0; font-size: 1.25rem; color: #0f4c81; font-family: 'Outfit', sans-serif; text-transform: uppercase;">{{ $theme->name }}</h3>
        </div>
        <div>
            <div style="font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Periode Pelaksanaan</div>
            <div style="font-size: 0.95rem; font-weight: 700; color: #1e293b; margin-top: 2px;">
                {{ \Carbon\Carbon::parse($theme->start_date)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($theme->end_date)->format('d M Y') }}
            </div>
        </div>
        <div>
            <div style="font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Target Cabang Toko</div>
            <div style="font-size: 0.9rem; color: #1e293b; margin-top: 2px;">
                {{ empty($theme->target_branches) || in_array('all', $theme->target_branches) ? 'Semua Cabang Toko Yogya & Griya' : implode(', ', $theme->target_branches) }}
            </div>
        </div>
        <div>
            <div style="font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Status Evaluasi</div>
            <div style="font-size: 0.9rem; font-weight: 800; color: #059669; margin-top: 2px;">
                Status: {{ ucfirst($theme->status) }}
            </div>
        </div>
    </div>

    <!-- REKAP LEADERBOARD TABEL -->
    <h3 style="font-size: 1.1rem; color: #0f4c81; font-family: 'Outfit', sans-serif; margin-bottom: 0.75rem;">
        Peringkat & Kepatuhan Cabang Toko
    </h3>
    <table class="custom-table" style="margin-bottom: 2rem; width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #0f4c81; color: white;">
                <th style="padding: 10px; text-align: center; border: 1px solid #cbd5e1; width: 60px;">Rank</th>
                <th style="padding: 10px; border: 1px solid #cbd5e1;">Cabang Toko</th>
                <th style="padding: 10px; text-align: center; border: 1px solid #cbd5e1;">Checklist %</th>
                <th style="padding: 10px; text-align: center; border: 1px solid #cbd5e1;">Status Foto</th>
                <th style="padding: 10px; text-align: center; border: 1px solid #cbd5e1;">Total Poin</th>
                <th style="padding: 10px; border: 1px solid #cbd5e1;">Catatan Evaluasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaderboard as $item)
                <tr>
                    <td style="text-align: center; font-weight: 800; border: 1px solid #cbd5e1; padding: 8px;">
                        #{{ $item['rank'] }}
                    </td>
                    <td style="border: 1px solid #cbd5e1; padding: 8px; font-weight: 700;">
                        {{ $item['store_name'] }}
                    </td>
                    <td style="text-align: center; border: 1px solid #cbd5e1; padding: 8px; font-weight: 700;">
                        {{ $item['checklist_percent'] }}%
                    </td>
                    <td style="text-align: center; border: 1px solid #cbd5e1; padding: 8px;">
                        {{ $item['submission_status'] }}
                    </td>
                    <td style="text-align: center; font-weight: 800; border: 1px solid #cbd5e1; padding: 8px; color: #0f4c81;">
                        {{ $item['score'] }} pts
                    </td>
                    <td style="border: 1px solid #cbd5e1; padding: 8px; font-size: 0.85rem;">
                        {{ $item['submission']->admin_notes ?? '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="display: flex; justify-content: space-between; margin-top: 3rem; page-break-inside: avoid;">
        <div style="text-align: center; width: 200px;">
            <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 3.5rem;">Dibuat Oleh,</div>
            <div style="font-weight: 700; border-top: 1px solid #94a3b8; padding-top: 4px;">Tim VM Pusat</div>
        </div>
        <div style="text-align: center; width: 200px;">
            <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 3.5rem;">Disetujui Oleh,</div>
            <div style="font-weight: 700; border-top: 1px solid #94a3b8; padding-top: 4px;">Store Manager / GM</div>
        </div>
    </div>

    <script>
        // Trigger print dialog after DOM loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 300);
        });
    </script>
</body>
</html>
