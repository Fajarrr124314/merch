@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('header_title', 'Dashboard Kontrol VM')

@section('content')
<!-- REMINDERS (H-1 Alerts) -->
@if($upcomingThemes->isNotEmpty() || $endingThemes->isNotEmpty())
<div style="margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
    @foreach($upcomingThemes as $theme)
        <div class="alert" style="background-color: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; margin-bottom: 0; padding: 0.75rem 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>
                <strong>[Pengingat H-1]</strong> Tema baru <strong>"{{ $theme->name }}"</strong> akan dimulai besok ({{ $theme->start_date->format('d M Y') }}).
            </div>
        </div>
    @endforeach

    @foreach($endingThemes as $theme)
        <div class="alert" style="background-color: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; margin-bottom: 0; padding: 0.75rem 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>
                <strong>[Perhatian H-1]</strong> Tema aktif <strong>"{{ $theme->name }}"</strong> akan berakhir besok/hari ini ({{ $theme->end_date->format('d M Y') }}). Pastikan semua laporan cabang sudah selesai ditinjau.
            </div>
        </div>
    @endforeach
</div>
@endif

<!-- STATS CARDS -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Tema Toko</div>
            <div class="stat-value">{{ $totalThemes }}</div>
        </div>
        <div class="stat-icon stat-icon-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
        </div>
    </div>
    
    <div class="stat-card">
        <div>
            <div class="stat-label">Tema Aktif</div>
            <div class="stat-value">{{ $activeThemesCount }}</div>
        </div>
        <div class="stat-icon stat-icon-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Tingkat Kepatuhan (Compliance)</div>
            <div class="stat-value">{{ $complianceRate }}%</div>
            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                {{ $approvedSubmissionsCount }} dari {{ $totalStoresCount }} Toko Disetujui
            </div>
        </div>
        <div class="stat-icon stat-icon-primary" style="background-color: #e0f2fe; color: #0284c7;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Menunggu Review</div>
            <div class="stat-value">{{ $pendingSubmissionsCount }}</div>
        </div>
        <div class="stat-icon stat-icon-warning">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
        </div>
    </div>
</div>

<!-- ACTIVE THEME HERO SHOWCASE -->
<div class="card" style="position: relative; overflow: hidden; margin-bottom: 1.5rem;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Tema Visual Merchandising Aktif</h3>
        <a href="{{ route('themes.index') }}" class="btn btn-secondary btn-sm">Kelola Tema</a>
    </div>
    <div class="card-body" style="padding: 1.25rem;">
        @if($activeThemes->isEmpty())
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                Tidak ada tema yang aktif saat ini.
            </p>
        @else
            @foreach($activeThemes as $theme)
                @php
                    $imgPath = picture_url($theme->guideline_image);
                @endphp
                
                <div class="guideline-showcase" style="height: 250px; border-radius: var(--radius-md); overflow: hidden; position: relative; margin-bottom: 1.25rem;">
                    @if($imgPath)
                        <img src="{{ $imgPath }}" alt="Guideline Image" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 100%; background-color: var(--primary); display: flex; align-items: center; justify-content: center; color: white;">Belum Ada Gambar Panduan</div>
                    @endif
                    
                    <!-- Direct Choose File Form Overlay -->
                    <div style="position: absolute; top: 12px; right: 12px; z-index: 20;">
                        <form action="{{ route('themes.quick-update-banner', $theme->id) }}" method="POST" enctype="multipart/form-data" style="margin: 0;">
                            @csrf
                            <label class="btn btn-primary btn-sm btn-banner-change" style="cursor: pointer; background-color: rgba(15, 76, 129, 0.9); backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.3); box-shadow: var(--shadow-md); font-size: 0.8rem; padding: 0.4rem 0.85rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 4px; vertical-align: middle;">
                                    <path d="M10.5 8.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                    <path d="M2 4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-1.172a2 2 0 0 1-1.414-.586l-.828-.828A2 2 0 0 0 9.172 2H6.828a2 2 0 0 0-1.414.586l-.828.828A2 2 0 0 1 3.172 4H2zm.5 2a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm9 2.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0z"/>
                                </svg>
                                Ganti Banner
                                <input type="file" name="guideline_image" accept="image/*" onchange="safeSubmitUpload(this)" style="display: none;">
                            </label>
                        </form>
                    </div>
                    
                    <div class="guideline-overlay">
                        <span class="badge badge-active" style="background-color: var(--success); color: #ffffff; margin-bottom: 0.5rem;">TEMA AKTIF DI CABANG</span>
                        <h2 style="color: #ffffff; font-size: 1.6rem; text-shadow: 0 2px 4px rgba(0,0,0,0.6); margin: 0 0 4px 0;">{{ $theme->name }}</h2>
                        <p style="text-shadow: 0 1px 3px rgba(0,0,0,0.6); margin: 0;">Musim: {{ $theme->season }} | Periode: {{ $theme->start_date->format('d M Y') }} s/d {{ $theme->end_date->format('d M Y') }}</p>
                    </div>
                </div>

                <!-- Active Theme Meta & Color Palette -->
                <div class="theme-meta-box" style="border-radius: var(--radius-md); padding: 1.25rem; border: 1px solid var(--border-color);">
                    <div class="detail-info-grid">
                        <div>
                            <span class="info-label">Palet Warna Toko:</span>
                            <div class="palette-swatches" style="margin-top: 0.5rem; gap: 8px;">
                                @if($theme->color_palette)
                                    @foreach($theme->color_palette as $color)
                                        <span class="swatch" style="background-color: {{ $color }}; width: 28px; height: 28px; border-radius: 6px;" title="{{ $color }}"></span>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="info-label">Deskripsi Arahan VM:</span>
                            <p style="font-size: 0.9rem; color: var(--text-main); margin-top: 0.25rem; line-height: 1.5; white-space: pre-line;">{{ $theme->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

<!-- STORE COMPLIANCE LEADERBOARD & RANKING CARD -->
<div class="card" style="margin-bottom: 1.5rem; border-top: 4px solid #f59e0b;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                <path d="M4 22h16"/>
                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
            </svg>
            <h3 style="margin: 0;">Peringkat & Leaderboard Kepatuhan Cabang</h3>
        </div>
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            @if($activeThemes->first())
                <a href="{{ route('archives.export-csv', $activeThemes->first()->id) }}" class="btn btn-success btn-sm" style="display: inline-flex; align-items: center; gap: 6px; color: white; padding: 0.35rem 0.75rem; font-size: 0.775rem; font-weight: 600;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="12" y1="18" x2="12" y2="12"></line>
                        <polyline points="9 15 12 18 15 15"></polyline>
                    </svg>
                    Unduh Excel / CSV
                </a>
                <a href="{{ route('archives.print', $activeThemes->first()->id) }}" target="_blank" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px; padding: 0.35rem 0.75rem; font-size: 0.775rem; font-weight: 600;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    Cetak Laporan PDF
                </a>
            @endif
            <span class="badge" style="background-color: #fef3c7; color: #92400e; font-weight: 700;">Live Ranking</span>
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
                        <th style="text-align: center;">Status Foto</th>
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
                                <div style="font-weight: 700; font-family: 'Outfit', sans-serif; display: flex; align-items: center; gap: 6px;">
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

<!-- CHART CARD -->
<div class="card" style="margin-bottom: 1.5rem; border: 1px solid var(--border-color); box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
    @php
        $totalStoresCount = $chartData ? count($chartData) : 0;
        $avgPercent = $totalStoresCount > 0 ? round(collect($chartData)->avg('percent')) : 0;
        $topStore = $chartData ? collect($chartData)->sortByDesc('percent')->first() : null;
    @endphp

    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; background-color: #ffffff; padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9;">
        <div>
            <h3 style="margin: 0; font-size: 1.15rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
                📈 Grafik Kepatuhan Checklist VM Cabang
            </h3>
            <p style="margin: 4px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">
                Persentase penyelesaian tugas checklist visual merchandising per toko cabang.
            </p>
        </div>

        @if($chartData)
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <span class="badge" style="background-color: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; font-size: 0.75rem; padding: 6px 12px; font-weight: 700;">
                🏆 Tertinggi: {{ str_replace('Yogya ', '', str_replace('Toko ', '', str_replace('Griya ', '', $topStore['store_name'] ?? '-'))) }} ({{ $topStore['percent'] ?? 0 }}%)
            </span>
            <span class="badge" style="background-color: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 0.75rem; padding: 6px 12px; font-weight: 700;">
                📊 Rata-Rata: {{ $avgPercent }}%
            </span>
        </div>
        @endif
    </div>

    <div class="card-body" style="padding: 1.5rem 1.25rem;">
        @if($chartData)
            <!-- Canvas for Interactive Chart.js -->
            <div style="height: 240px; width: 100%; position: relative;">
                <canvas id="vmComplianceChart"></canvas>
            </div>
        @else
            <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Belum ada data kepatuhan cabang.</p>
        @endif
    </div>
</div>

<!-- RECENT COMPLIANCE SUBMISSIONS CARD -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">
        <h3>Laporan Display Toko Cabang</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($submissions->isEmpty())
            <p style="text-align: center; color: var(--text-muted); padding: 3rem 0;">
                Belum ada laporan display yang dikirimkan oleh toko cabang.
            </p>
        @else
            <div class="custom-table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Toko / Cabang</th>
                            <th>Tema</th>
                            <th>Status</th>
                            <th style="text-align: right; padding-right: 1.5rem;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $sub)
                            <tr>
                                <td>
                                    <div style="font-weight: 600; color: var(--primary-dark);">{{ $sub->store_name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                                        Diperbarui: {{ $sub->updated_at->translatedFormat('d M Y, H:i') }} WIB
                                    </div>
                                </td>
                                <td>{{ $sub->theme->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $sub->status }}">{{ $sub->status }}</span>
                                </td>
                                <td style="text-align: right; padding-right: 1.5rem;">
                                    <button onclick="openReviewModal({{ json_encode($sub) }}, '{{ asset('') }}')" class="btn btn-primary btn-sm">
                                        Review
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- MANAGE BRANCHES CARD -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Daftar Cabang Toko</h3>
        <button type="button" class="btn btn-primary btn-sm" onclick="openAddBranchModal()">Tambah Cabang</button>
    </div>
    <div class="card-body" style="padding: 1.25rem;">
        <div class="store-grid-container">
            @foreach($totalStores as $store)
                <div style="background-color: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1rem; display: flex; flex-direction: column; justify-content: space-between; gap: 0.75rem; box-shadow: var(--shadow-sm); transition: transform 0.2s, box-shadow 0.2s;" class="store-box-item">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span style="display: inline-flex; width: 28px; height: 28px; background-color: var(--primary-light); color: var(--primary); border-radius: 50%; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; flex-shrink: 0;">
                                {{ substr(str_replace('Toko ', '', str_replace('Yogya ', '', str_replace('Griya ', '', $store->store_name))), 0, 1) }}
                            </span>
                            <h4 style="font-size: 0.95rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark); margin: 0; line-height: 1.2;">{{ $store->store_name }}</h4>
                        </div>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0.25rem 0 0 0; word-break: break-all;">{{ $store->email }}</p>
                    </div>
                    
                    <div style="display: flex; gap: 0.5rem; border-top: 1px solid #e2e8f0; padding-top: 0.5rem; margin-top: 0.25rem;">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="openEditBranchModal({{ $store->id }}, '{{ addslashes($store->store_name) }}', '{{ addslashes($store->email) }}')" style="flex: 1; padding: 0.3rem 0.5rem; font-size: 0.75rem; border-radius: var(--radius-sm);">Edit</button>
                        <form action="{{ route('branches.destroy', $store->id) }}" method="POST" onsubmit="return showConfirmModal(this, 'Hapus Cabang Toko', 'Apakah Anda yakin ingin menghapus cabang {{ addslashes($store->store_name) }}? Data laporan toko ini akan terhapus.')" style="margin: 0; flex: 1; display: flex;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; padding: 0.3rem 0.5rem; font-size: 0.75rem; border-radius: var(--radius-sm);">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- REVIEW DETAIL MODAL (Overlay/Glassmorphic Dialog) -->
<div id="reviewModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.5); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 900px; max-height: 90vh; display: flex; flex-direction: column; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <div>
                <h3 id="modalStoreName">Review Display Cabang</h3>
                <p id="modalThemeName" style="font-size: 0.85rem; color: var(--text-muted); margin-top: 2px;"></p>
            </div>
            <button onclick="closeReviewModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="overflow-y: auto; flex: 1; padding: 1.5rem;">
            <!-- Photos Grid -->
            <div class="submission-review-grid">
                <div class="review-photo-card">
                    <div class="review-photo-title">Window Display</div>
                    <div id="photoWindowContainer"></div>
                </div>
                <div class="review-photo-card">
                    <div class="review-photo-title">Mannequin Display</div>
                    <div id="photoMannequinContainer"></div>
                </div>
                <div class="review-photo-card">
                    <div class="review-photo-title">Shelf/Table Display</div>
                    <div id="photoShelfContainer"></div>
                </div>
                <div class="review-photo-card">
                    <div class="review-photo-title">Focal Point Display</div>
                    <div id="photoFocalPointContainer"></div>
                </div>
            </div>

            <!-- Review Actions Form -->
            <form id="reviewForm" method="POST" action="">
                @csrf
                <div class="form-group">
                    <label for="feedback" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span>Catatan Evaluasi / Feedback Admin:</span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">Klik masukan cepat di bawah:</span>
                    </label>

                    <!-- Quick Preset Feedback Badges with SVG Outline Icons -->
                    <div style="margin-bottom: 10px; display: flex; gap: 6px; flex-wrap: wrap;">
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Mannequin kurang rapi, tolong disetrika/dirapikan.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46 16 2a4 4 0 0 0-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>
                            Mannequin Kurang Rapi
                        </button>
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Pencahayaan display kurang terang/fokus.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1.3.5 2.6 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                            Pencahayaan Kurang
                        </button>
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Posisi penataan window display miring/kurang simetris.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                            Window Miring
                        </button>
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Foto buram/gelap, tolong upload foto terbaru dari galeri.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                            Foto Buram/Gelap
                        </button>
                        <button type="button" class="badge quick-preset-btn-success" onclick="appendPresetFeedback('Penataan display sangat rapi dan sesuai dengan arahan VM!')" style="cursor: pointer; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            Sesuai Standar
                        </button>
                    </div>

                    <textarea name="feedback" id="modalFeedback" class="form-control" rows="3" placeholder="Tuliskan masukan untuk display visual di toko cabang ini... atau klik salah satu masukan cepat di atas."></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                    <button type="button" onclick="closeReviewModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" name="status" value="revision" class="btn" style="background-color: #d97706; color: white; border: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        Minta Revisi Foto
                    </button>
                    <button type="submit" name="status" value="approved" class="btn btn-success" style="font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        Setujui Display
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH CABANG TOKO -->
<div id="addBranchModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.7); backdrop-filter: blur(4px); z-index: 99999; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 450px; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <h3>Tambah Cabang Toko Baru</h3>
            <button type="button" onclick="closeAddBranchModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <form action="{{ route('branches.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="new_store_name">Nama Cabang Toko:</label>
                    <input type="text" name="store_name" id="new_store_name" class="form-control" placeholder="Contoh: Yogya Karawang, Griya Lembang" required>
                </div>
                <div class="form-group">
                    <label for="new_email">Email Akun:</label>
                    <input type="email" name="email" id="new_email" class="form-control" placeholder="Contoh: karawang@merchcontrol.id" required>
                </div>
                <div class="form-group">
                    <label for="new_password">Password Masuk:</label>
                    <input type="password" name="password" id="new_password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Simpan Akun Cabang</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT CABANG TOKO -->
<div id="editBranchModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.7); backdrop-filter: blur(4px); z-index: 99999; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 450px; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <h3>Edit Cabang Toko</h3>
            <button type="button" onclick="closeEditBranchModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <form id="editBranchForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="edit_store_name">Nama Cabang Toko:</label>
                    <input type="text" name="store_name" id="edit_store_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_email">Email Akun:</label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_password">Password Baru (Kosongkan jika tidak diubah):</label>
                    <input type="password" name="password" id="edit_password" class="form-control" placeholder="Minimal 6 karakter">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    function appendPresetFeedback(text) {
        const textarea = document.getElementById('modalFeedback');
        if (textarea) {
            if (textarea.value.trim() !== '') {
                textarea.value = textarea.value.trim() + ' ' + text;
            } else {
                textarea.value = text;
            }
        }
    }

    function closeReviewModal() {
        document.getElementById('reviewModal').style.display = 'none';
    }

    function openReviewModal(sub, assetBaseUrl) {
        document.getElementById('modalStoreName').textContent = 'Review Display - ' + sub.store_name;
        document.getElementById('modalThemeName').textContent = 'Tema: ' + sub.theme.name;
        document.getElementById('modalFeedback').value = sub.feedback || '';

        // Configure Form Action Action Route
        const form = document.getElementById('reviewForm');
        form.action = assetBaseUrl + 'submissions/' + sub.id + '/review';

        // Helper to load photos or placeholder
        setupPhotoElement('photoWindowContainer', sub.photo_window, assetBaseUrl);
        setupPhotoElement('photoMannequinContainer', sub.photo_mannequin, assetBaseUrl);
        setupPhotoElement('photoShelfContainer', sub.photo_shelf, assetBaseUrl);
        setupPhotoElement('photoFocalPointContainer', sub.photo_focal_point, assetBaseUrl);

        document.getElementById('reviewModal').style.display = 'flex';
    }

    function setupPhotoElement(containerId, photoPath, assetBaseUrl) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';

        if (photoPath) {
            let cleanPath = photoPath.replace(/^(storage\/|public\/)+/i, '');
            let imgUrl = (cleanPath.startsWith('demo/') || cleanPath.startsWith('http://') || cleanPath.startsWith('https://'))
                ? (cleanPath.startsWith('http') ? cleanPath : assetBaseUrl + cleanPath)
                : assetBaseUrl + 'storage/' + cleanPath;

            const img = document.createElement('img');
            img.src = imgUrl;
            img.alt = 'Display Photo';
            img.style.width = '100%';
            img.style.height = '200px';
            img.style.objectFit = 'cover';
            container.appendChild(img);
        } else {
            const placeholder = document.createElement('div');
            placeholder.className = 'empty-photo-placeholder';
            placeholder.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                <span>Foto Belum Diunggah</span>
            `;
            container.appendChild(placeholder);
        }
    }

    // Branch store modal handlers
    function openAddBranchModal() {
        const modal = document.getElementById('addBranchModal');
        if (modal) {
            modal.style.display = 'flex';
        }
    }
    function closeAddBranchModal() {
        const modal = document.getElementById('addBranchModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }
    function openEditBranchModal(id, storeName, email) {
        let branchId = id;
        let name = storeName;
        let mail = email;

        if (typeof id === 'object' && id !== null) {
            branchId = id.id;
            name = id.store_name;
            mail = id.email;
        }

        const inputName = document.getElementById('edit_store_name');
        const inputEmail = document.getElementById('edit_email');
        const inputPass = document.getElementById('edit_password');
        const form = document.getElementById('editBranchForm');
        const modal = document.getElementById('editBranchModal');

        if (inputName) inputName.value = name || '';
        if (inputEmail) inputEmail.value = mail || '';
        if (inputPass) inputPass.value = '';
        if (form) form.action = "{{ url('/branches') }}/" + branchId;
        if (modal) modal.style.display = 'flex';
    }
    function closeEditBranchModal() {
        const modal = document.getElementById('editBranchModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    // Close modal when clicking outside content
    window.onclick = function(event) {
        const modal = document.getElementById('reviewModal');
        const addModal = document.getElementById('addBranchModal');
        const editModal = document.getElementById('editBranchModal');
        if (event.target === modal) {
            closeReviewModal();
        }
        if (event.target === addModal) {
            closeAddBranchModal();
        }
        if (event.target === editModal) {
            closeEditBranchModal();
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('vmComplianceChart');
        if (!canvas) return;

        @if($chartData)
        const rawData = @json($chartData);
        
        const labels = rawData.map(item => {
            return item.store_name.replace('Yogya ', '').replace('Toko ', '').replace('Griya ', '');
        });

        const percents = rawData.map(item => item.percent);

        // Color coding: Green >=80%, Blue >=40%, Slate <40%
        const bgColors = percents.map(p => {
            if (p >= 80) return 'rgba(16, 185, 129, 0.85)';
            if (p >= 40) return 'rgba(37, 99, 235, 0.85)';
            return 'rgba(203, 213, 225, 0.85)';
        });

        const borderColors = percents.map(p => {
            if (p >= 80) return '#059669';
            if (p >= 40) return '#1d4ed8';
            return '#94a3b8';
        });

        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Persentase Kepatuhan',
                    data: percents,
                    backgroundColor: bgColors,
                    borderColor: borderColors,
                    borderWidth: 1.5,
                    borderRadius: 6,
                    borderSkipped: false,
                    barPercentage: 0.5,
                    categoryPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f3554',
                        titleFont: { family: 'Outfit', size: 13, weight: 'bold' },
                        bodyFont: { family: 'Outfit', size: 12 },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            title: function(items) {
                                const idx = items[0].dataIndex;
                                return rawData[idx].store_name;
                            },
                            label: function(item) {
                                return ' Kepatuhan: ' + item.raw + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: {
                            stepSize: 20,
                            callback: function(val) { return val + '%'; },
                            font: { family: 'Outfit', size: 11, weight: '600' },
                            color: '#64748b'
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Outfit', size: 11, weight: '600' },
                            color: '#475569'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        @endif
    });
</script>
@endsection
