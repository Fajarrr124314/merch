@extends('layouts.dashboard')

@section('title', 'Detail Arsip - ' . $theme->name . ' - MerchControl')
@section('header_title', 'Detail Arsip Tema')

@section('content')
<div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
    <a href="{{ route('archives.index') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; border-radius: 20px; padding: 0.4rem 1rem; font-weight: 600;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Kembali ke Daftar Arsip Tema
    </a>

    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="{{ route('archives.export-csv', $theme->id) }}" class="btn btn-success btn-sm" style="display: inline-flex; align-items: center; gap: 6px; color: white; border-radius: var(--radius-sm);">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="12" y1="18" x2="12" y2="12"/>
                <polyline points="9 15 12 18 15 15"/>
            </svg>
            Unduh Excel / CSV
        </a>

        <a href="{{ route('archives.print', $theme->id) }}" target="_blank" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; border-radius: var(--radius-sm);">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Cetak Laporan PDF
        </a>
    </div>
</div>

<!-- ARCHIVE THEME HEADER BANNER -->
<div class="card" style="margin-bottom: 1.5rem; overflow: hidden; border-top: 4px solid var(--primary);">
    <div class="card-body archive-theme-header" style="padding: 1.5rem;">
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 0.5rem; flex-wrap: wrap;">
                    <h2 style="margin: 0; font-size: 1.6rem; font-weight: 800; color: var(--primary-dark); font-family: 'Outfit', sans-serif; text-transform: uppercase;">{{ $theme->name }}</h2>
                    <span class="badge badge-{{ $theme->status }}">{{ ucfirst($theme->status) }}</span>
                </div>
                
                <div style="display: flex; gap: 1.5rem; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem; flex-wrap: wrap; align-items: center;">
                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        Periode: <strong>{{ \Carbon\Carbon::parse($theme->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($theme->end_date)->format('d M Y') }}</strong>
                    </div>
                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        Target Toko: <strong>{{ empty($theme->target_branches) || in_array('all', $theme->target_branches) ? 'Semua Cabang Toko' : implode(', ', $theme->target_branches) }}</strong>
                    </div>
                </div>

                <div>
                    <span class="info-label" style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Arahan Visual Merchandising:</span>
                    <p class="archive-theme-desc" style="margin: 0.25rem 0 0 0; font-size: 0.95rem; line-height: 1.5; white-space: pre-line;">{{ $theme->description }}</p>
                </div>
            </div>
        </div>
    </div>

<!-- LEADERBOARD & PERINGKAT CABANG ON THIS THEME -->
<div class="card" style="margin-bottom: 1.5rem; border-top: 4px solid #f59e0b;">
    <div class="card-header leaderboard-card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="leaderboard-header-title" style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                <path d="M4 22h16"/>
                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
            </svg>
            <h3 style="margin: 0;">Peringkat & Leaderboard Cabang Pada Tema Ini</h3>
        </div>
        <div class="leaderboard-header-actions">
            <span class="badge" style="background-color: #fef3c7; color: #92400e; font-weight: 700;">Rekap Histori</span>
        </div>
    </div>
    <div class="card-body" style="padding: 1.25rem;">
        
        <!-- PODIUM TOP 3 CARDS -->
        @if(count($leaderboard) >= 3)
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem;" class="leaderboard-podium">
                <!-- RANK 2 (Silver) -->
                @php $top2 = $leaderboard[1] ?? null; @endphp
                @if($top2)
                    <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 1px solid #cbd5e1; border-radius: var(--radius-md); padding: 1rem; text-align: center; position: relative;">
                        <div style="display: flex; justify-content: center; margin-bottom: 4px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="6"/>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                            </svg>
                        </div>
                        <span class="badge badge-podium-2" style="background-color: #64748b; color: #ffffff; font-size: 0.65rem; font-weight: 800; margin-bottom: 4px;">JUARA 2</span>
                        <h4 style="margin: 0; font-size: 0.95rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">{{ $top2['store_name'] }}</h4>
                        <div style="font-size: 1.25rem; font-weight: 800; color: #475569; margin-top: 4px;">{{ $top2['score'] }} <span style="font-size: 0.7rem; font-weight: 600;">pts</span></div>
                    </div>
                @endif

                <!-- RANK 1 (Gold - Center Prominent) -->
                @php $top1 = $leaderboard[0] ?? null; @endphp
                @if($top1)
                    <div style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 2px solid #f59e0b; border-radius: var(--radius-md); padding: 1.15rem 1rem; text-align: center; position: relative; transform: translateY(-4px); box-shadow: var(--shadow-md);">
                        <div style="display: flex; justify-content: center; margin-bottom: 4px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                                <path d="M4 22h16"/>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                            </svg>
                        </div>
                        <span class="badge badge-podium-1" style="background-color: #d97706; color: #ffffff; font-size: 0.7rem; font-weight: 800; margin-bottom: 4px;">JUARA 1 VM</span>
                        <h4 style="margin: 0; font-size: 1.05rem; color: #78350f; font-family: 'Outfit', sans-serif; font-weight: 800;">{{ $top1['store_name'] }}</h4>
                        <div style="font-size: 1.5rem; font-weight: 800; color: #b45309; margin-top: 4px;">{{ $top1['score'] }} <span style="font-size: 0.75rem; font-weight: 600;">pts</span></div>
                    </div>
                @endif

                <!-- RANK 3 (Bronze) -->
                @php $top3 = $leaderboard[2] ?? null; @endphp
                @if($top3)
                    <div style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); border: 1px solid #fed7aa; border-radius: var(--radius-md); padding: 1rem; text-align: center; position: relative;">
                        <div style="display: flex; justify-content: center; margin-bottom: 4px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#9a3412" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="6"/>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                            </svg>
                        </div>
                        <span class="badge badge-podium-3" style="background-color: #c2410c; color: #ffffff; font-size: 0.65rem; font-weight: 800; margin-bottom: 4px;">JUARA 3</span>
                        <h4 style="margin: 0; font-size: 0.95rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">{{ $top3['store_name'] }}</h4>
                        <div style="font-size: 1.25rem; font-weight: 800; color: #9a3412; margin-top: 4px;">{{ $top3['score'] }} <span style="font-size: 0.7rem; font-weight: 600;">pts</span></div>
                    </div>
                @endif
            </div>
        @endif

        <!-- FULL RANKING TABLE -->
        <div class="custom-table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">Posisi</th>
                        <th>Cabang Toko</th>
                        <th style="text-align: center;">Checklist %</th>
                        <th style="text-align: center;">Status Laporan</th>
                        <th style="width: 180px;">Skor Kepatuhan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaderboard as $item)
                        <tr class="{{ $item['rank'] <= 3 ? 'top-rank-row' : '' }}">
                            <td style="text-align: center; font-weight: 800; font-size: 0.9rem;">
                                <span class="pos-circle" style="display: inline-flex; width: 28px; height: 28px; border-radius: 50%; background-color: {{ $item['badge_bg'] }}; color: {{ $item['badge_color'] }}; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 800;">
                                    {{ $item['rank'] }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--primary-dark); font-family: 'Outfit', sans-serif; display: flex; align-items: center; gap: 6px;">
                                    @if($item['rank'] === 1)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                                    @elseif($item['rank'] === 2)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                    @elseif($item['rank'] === 3)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9a3412" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    @endif
                                    <span>{{ $item['store_name'] }}</span>
                                </div>
                            </td>
                            <td style="text-align: center; font-weight: 700; color: var(--primary);">
                                {{ $item['checklist_percent'] }}%
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="font-size: 0.7rem; background-color: {{ $item['submission_status'] === 'Disetujui' ? '#dcfce7' : ($item['submission_status'] === 'Review' ? '#fef3c7' : '#f1f5f9') }}; color: {{ $item['submission_status'] === 'Disetujui' ? '#166534' : ($item['submission_status'] === 'Review' ? '#92400e' : '#475569') }};">
                                    {{ $item['submission_status'] }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="flex: 1; height: 8px; background-color: #e2e8f0; border-radius: 10px; overflow: hidden;">
                                        <div style="width: {{ $item['score'] }}%; height: 100%; background: linear-gradient(to right, var(--primary) 0%, #3b82f6 100%);"></div>
                                    </div>
                                    <span style="font-size: 0.8rem; font-weight: 800; color: var(--primary-dark); min-width: 32px;">{{ $item['score'] }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TABEL REKAP DATA HISTORI LAPORAN CABANG -->
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <polyline points="10 9 9 9 8 9"/>
            </svg>
            <h3 style="margin: 0;">Rekap Data Histori Laporan Cabang</h3>
        </div>
        <span class="badge" style="background-color: #e0f2fe; color: #0369a1; font-weight: 700;">{{ count($submissions) }} Data Terdaftar</span>
    </div>
    <div class="card-body" style="padding: 1.25rem;">
        @if($submissions->isEmpty())
            <div style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                Belum ada data histori pengiriman laporan untuk tema ini.
            </div>
        @else
            <div class="custom-table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Cabang Toko</th>
                            <th style="text-align: center;">Waktu Pengiriman</th>
                            <th style="text-align: center;">Status Persetujuan</th>
                            <th>Foto Lampiran</th>
                            <th>Catatan Evaluasi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $sub)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                        {{ $sub->user->store_name ?? 'Cabang Toko' }}
                                    </div>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $sub->user->email ?? '-' }}</span>
                                </td>
                                <td style="text-align: center; font-size: 0.85rem; color: var(--text-muted);">
                                    {{ \Carbon\Carbon::parse($sub->updated_at)->translatedFormat('d M Y, H:i') }} WIB
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge badge-{{ $sub->status }}">
                                        {{ ucfirst($sub->status) }}
                                    </span>
                                </td>
                                <td>
                                    <!-- FAST LIGHTWEIGHT PHOTO LINKS -->
                                    <div style="display: flex; gap: 4px; flex-wrap: wrap;">
                                        @if($sub->photo_window)
                                            <a href="{{ picture_url($sub->photo_window) }}" target="_blank" class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 0.7rem; display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                                                Window
                                            </a>
                                        @endif
                                        @if($sub->photo_mannequin)
                                            <a href="{{ picture_url($sub->photo_mannequin) }}" target="_blank" class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 0.7rem; display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                                                Mannequin
                                            </a>
                                        @endif
                                        @if($sub->photo_shelf)
                                            <a href="{{ picture_url($sub->photo_shelf) }}" target="_blank" class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 0.7rem; display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                                                Shelf
                                            </a>
                                        @endif
                                        @if($sub->photo_focal_point)
                                            <a href="{{ picture_url($sub->photo_focal_point) }}" target="_blank" class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 0.7rem; display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                                                Focal
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td style="font-size: 0.85rem; color: var(--text-main);">
                                    {{ $sub->admin_notes ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- GALERI FOTO BUKTI DISPLAY CABANG -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21 15 16 10 5 21"/>
            </svg>
            <h3 style="margin: 0;">Galeri Foto Bukti Display Cabang</h3>
        </div>
        <span class="badge" style="background-color: #e0f2fe; color: #0369a1; font-weight: 700;">{{ count($submissions) }} Toko Laporan</span>
    </div>
    <div class="card-body" style="padding: 1.25rem;">
        @if($submissions->isEmpty())
            <div style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                Belum ada foto bukti display yang dikirimkan.
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                @foreach($submissions as $sub)
                    <div class="archive-gallery-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-md); overflow: hidden;">
                        <div class="archive-gallery-card-header" style="padding: 0.85rem 1.25rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-weight: 700; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                {{ $sub->user->store_name ?? 'Cabang Toko' }}
                            </div>
                            <span class="badge badge-{{ $sub->status }}">{{ ucfirst($sub->status) }}</span>
                        </div>

                        <div style="padding: 1rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.85rem;">
                            <!-- Photo 1: Window -->
                            <div class="archive-photo-slot-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-sm); overflow: hidden;">
                                <div class="archive-photo-slot-title" style="font-size: 0.7rem; font-weight: 700; padding: 4px 8px; border-bottom: 1px solid var(--border-color);">1. Window</div>
                                @if($sub->photo_window)
                                    <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($sub->photo_window) }}', '1. Window Display - {{ addslashes($sub->store_name) }}')">
                                        <img src="{{ picture_url($sub->photo_window) }}" alt="Window" style="width: 100%; height: 140px; object-fit: cover; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                                    </a>
                                @else
                                    <div style="height: 140px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.75rem;">Belum Upload</div>
                                @endif
                            </div>

                            <!-- Photo 2: Mannequin -->
                            <div class="archive-photo-slot-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-sm); overflow: hidden;">
                                <div class="archive-photo-slot-title" style="font-size: 0.7rem; font-weight: 700; padding: 4px 8px; border-bottom: 1px solid var(--border-color);">2. Mannequin</div>
                                @if($sub->photo_mannequin)
                                    <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($sub->photo_mannequin) }}', '2. Mannequin Display - {{ addslashes($sub->store_name) }}')">
                                        <img src="{{ picture_url($sub->photo_mannequin) }}" alt="Mannequin" style="width: 100%; height: 140px; object-fit: cover; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                                    </a>
                                @else
                                    <div style="height: 140px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.75rem;">Belum Upload</div>
                                @endif
                            </div>

                            <!-- Photo 3: Shelf -->
                            <div class="archive-photo-slot-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-sm); overflow: hidden;">
                                <div class="archive-photo-slot-title" style="font-size: 0.7rem; font-weight: 700; padding: 4px 8px; border-bottom: 1px solid var(--border-color);">3. Shelf/Table</div>
                                @if($sub->photo_shelf)
                                    <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($sub->photo_shelf) }}', '3. Shelf/Table Display - {{ addslashes($sub->store_name) }}')">
                                        <img src="{{ picture_url($sub->photo_shelf) }}" alt="Shelf" style="width: 100%; height: 140px; object-fit: cover; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                                    </a>
                                @else
                                    <div style="height: 140px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.75rem;">Belum Upload</div>
                                @endif
                            </div>

                            <!-- Photo 4: Focal Point -->
                            <div class="archive-photo-slot-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-sm); overflow: hidden;">
                                <div class="archive-photo-slot-title" style="font-size: 0.7rem; font-weight: 700; padding: 4px 8px; border-bottom: 1px solid var(--border-color);">4. Focal Point</div>
                                @if($sub->photo_focal_point)
                                    <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($sub->photo_focal_point) }}', '4. Focal Point Display - {{ addslashes($sub->store_name) }}')">
                                        <img src="{{ picture_url($sub->photo_focal_point) }}" alt="Focal Point" style="width: 100%; height: 140px; object-fit: cover; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                                    </a>
                                @else
                                    <div style="height: 140px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.75rem;">Belum Upload</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
