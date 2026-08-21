@extends('layouts.dashboard')

@section('title', 'Dashboard Toko')
@section('header_title', 'Panduan & Kepatuhan Display')

@section('content')
<!-- REMINDERS (H-1 Alerts) -->
@if($upcomingThemes->isNotEmpty() || $endingThemes->isNotEmpty())
<div style="margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
    @foreach($upcomingThemes as $theme)
        <div class="alert" style="background-color: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; margin-bottom: 0; padding: 0.75rem 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>
                <strong>[Pengingat H-1]</strong> Tema display baru <strong>"{{ $theme->name }}"</strong> akan dimulai besok ({{ $theme->start_date->format('d M Y') }}). Persiapkan area pajangan Anda!
            </div>
        </div>
    @endforeach

    @foreach($endingThemes as $theme)
        <div class="alert" style="background-color: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; margin-bottom: 0; padding: 0.75rem 1.25rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div>
                <strong>[Penting H-1]</strong> Tema display aktif <strong>"{{ $theme->name }}"</strong> berakhir besok/hari ini ({{ $theme->end_date->format('d M Y') }}). Segera unggah laporan display toko Anda sebelum batas akhir!
            </div>
        </div>
    @endforeach
</div>
@endif

@if(!$activeTheme)
    <div class="card" style="text-align: center; padding: 4rem 2rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted); opacity: 0.5; margin-bottom: 1.5rem;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
        <h2 style="color: var(--primary-dark); font-size: 1.5rem; margin-bottom: 0.5rem;">Belum Ada Tema Aktif</h2>
        <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto;">Saat ini belum ada tema visual merchandising aktif yang dipublikasikan oleh VM Pusat. Silakan hubungi admin pusat atau tunggu pemberitahuan berikutnya.</p>
    </div>
@else
    <!-- ACTIVE THEME HERO SHOWCASE -->
    <div class="card" style="position: relative; overflow: hidden; margin-bottom: 2rem;">
        @php
            $imgPath = picture_url($activeTheme->guideline_image);
        @endphp

        @if($imgPath)
            <div class="guideline-showcase" style="height: 300px; margin-bottom: 0;">
                <img src="{{ $imgPath }}" alt="Active Guideline Image">
                <div class="guideline-overlay">
                    <span class="badge badge-active" style="background-color: var(--success); color: #ffffff; margin-bottom: 0.5rem;">TEMA AKTIF SAAT INI</span>
                    <h2>{{ $activeTheme->name }}</h2>
                    <p>Musim: {{ $activeTheme->season }} | Periode: {{ $activeTheme->start_date->format('d M Y') }} s/d {{ $activeTheme->end_date->format('d M Y') }}</p>
                </div>
            </div>
        @else
            <div class="card-header" style="background-color: var(--primary); color: #ffffff; padding: 2rem;">
                <span class="badge badge-active" style="background-color: var(--success); color: #ffffff; margin-bottom: 0.5rem;">TEMA AKTIF SAAT INI</span>
                <h2 style="color: #ffffff; font-size: 2rem; margin: 0;">{{ $activeTheme->name }}</h2>
                <p style="color: rgba(255,255,255,0.8); margin-top: 0.5rem;">Musim: {{ $activeTheme->season }} | Periode: {{ $activeTheme->start_date->format('d M Y') }} s/d {{ $activeTheme->end_date->format('d M Y') }}</p>
            </div>
        @endif

        <div class="card-body">
            <div class="detail-info-grid">
                <div>
                    <span class="info-label">Palet Warna Resmi:</span>
                    <div class="palette-swatches" style="margin-top: 0.5rem; gap: 10px;">
                        @if($activeTheme->color_palette)
                            @foreach($activeTheme->color_palette as $color)
                                <span class="swatch" style="background-color: {{ $color }}; width: 32px; height: 32px; border-radius: 6px;" title="{{ $color }}"></span>
                            @endforeach
                        @endif
                    </div>
                    
                    @if($imgPath)
                    <div style="margin-top: 1.5rem;">
                        <a href="{{ $imgPath }}" target="_blank" class="btn btn-secondary btn-sm" style="width: 100%;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            Buka Foto Panduan HD
                        </a>
                    </div>
                    @endif
                </div>

                <div>
                    <span class="info-label">Arahan Visual Merchandising:</span>
                    <p class="staff-theme-desc" style="font-size: 1rem; line-height: 1.6; white-space: pre-line;">{{ $activeTheme->description }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- HERO RANKING CARDS (PERINGKAT REGIONAL & PERINGKAT GLOBAL) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
        
        <!-- CARD 1: PERINGKAT REGIONAL -->
        @if(isset($myRegionalRankData) || Auth::user()->isRegional())
            <div class="card" style="margin-bottom: 0; border-left: 5px solid #7c3aed; background: linear-gradient(135deg, #ffffff 0%, #f3e8ff 100%);">
                <div class="card-body" style="padding: 1.25rem; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 0.85rem;">
                        <div style="background-color: #7c3aed; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem; font-weight: 800;">
                            🏆
                        </div>
                        <div>
                            @if(Auth::user()->isRegional())
                                <span class="badge" style="background-color: #6d28d9; color: white; font-weight: 800; font-size: 0.7rem;">PERINGKAT REGION</span>
                                <h3 style="margin: 0.25rem 0 0 0; font-size: 1.15rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                    {{ Auth::user()->region->name ?? 'Regional' }} Peringkat <strong style="color: #7c3aed;">#{{ $myRegionLeaderboardData['rank'] ?? 1 }}</strong> dari {{ count($regionalLeaderboard) }} Region
                                </h3>
                                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Skor Rata-Rata Region: {{ $myRegionLeaderboardData['avg_score'] ?? 0 }} pts</p>
                            @else
                                <span class="badge" style="background-color: #7c3aed; color: white; font-weight: 800; font-size: 0.7rem;">PERINGKAT WILAYAH REGION</span>
                                <h3 style="margin: 0.25rem 0 0 0; font-size: 1.15rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                    Posisi <strong style="color: #7c3aed;">#{{ $myRegionalRankData['regional_rank'] ?? 1 }}</strong> dari {{ count($regionalStoresLeaderboard) }} Toko
                                </h3>
                                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Wilayah: {{ $myRegionalRankData['region_name'] ?? 'Regional' }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- CARD 2: PERINGKAT NASIONAL (GLOBAL) -->
        @if(isset($myGlobalRankData))
            <div class="card" style="margin-bottom: 0; border-left: 5px solid #0284c7; background: linear-gradient(135deg, #ffffff 0%, #e0f2fe 100%);">
                <div class="card-body" style="padding: 1.25rem; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 0.85rem;">
                        <div style="background-color: #0284c7; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem; font-weight: 800;">
                            🌐
                        </div>
                        <div>
                            <span class="badge" style="background-color: #0284c7; color: white; font-weight: 800; font-size: 0.7rem;">PERINGKAT NASIONAL (GLOBAL)</span>
                            <h3 style="margin: 0.25rem 0 0 0; font-size: 1.15rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                Posisi <strong style="color: #0284c7;">#{{ $myGlobalRankData['rank'] ?? 1 }}</strong> dari {{ count($leaderboard) }} Toko
                            </h3>
                            <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Skor Total Toko: {{ $myGlobalRankData['score'] ?? 0 }} Pts</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- REGIONAL STORE LEADERBOARD CARD -->
    @if(isset($regionalStoresLeaderboard) && count($regionalStoresLeaderboard) > 0)
    <div class="card" style="margin-bottom: 2rem; border-top: 4px solid #7c3aed;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                    <polyline points="2 17 12 22 22 17"></polyline>
                    <polyline points="2 12 12 17 22 12"></polyline>
                </svg>
                <div>
                    <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
                        Peringkat Cabang di Wilayah {{ $regionalStoresLeaderboard[0]['region_name'] ?? 'Regional' }}
                    </h3>
                    <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Daftar peringkat kepatuhan toko di dalam wilayah regional Anda.</p>
                </div>
            </div>
            <span class="badge" style="background-color: #f3e8ff; color: #6b21a8; font-weight: 700;">{{ count($regionalStoresLeaderboard) }} Cabang Toko</span>
        </div>
        <div class="card-body" style="padding: 1.25rem;">
            <div class="table-responsive" style="overflow-x: auto;">
                <table class="table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: var(--body-bg, #f8fafc); border-bottom: 2px solid var(--border-color);">
                            <th style="width: 60px; text-align: center; padding: 0.75rem;">Posisi</th>
                            <th style="padding: 0.75rem;">Cabang Toko</th>
                            <th style="text-align: center; padding: 0.75rem;">Checklist %</th>
                            <th style="text-align: center; padding: 0.75rem;">Status Foto</th>
                            <th style="width: 180px; padding: 0.75rem;">Skor Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($regionalStoresLeaderboard as $rStore)
                            @php $isMyStore = $rStore['store_name'] === Auth::user()->store_name; @endphp
                            <tr style="border-bottom: 1px solid var(--border-color); {{ $isMyStore ? 'background-color: rgba(124, 58, 237, 0.12); font-weight: 700;' : '' }}">
                                <td style="text-align: center; padding: 0.75rem;">
                                    <span style="display: inline-flex; width: 28px; height: 28px; border-radius: 50%; background-color: #7c3aed; color: #ffffff; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 800;">
                                        {{ $rStore['regional_rank'] }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem; color: var(--primary-dark);">
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <span style="font-weight: {{ $isMyStore ? '800' : '600' }};">{{ $rStore['store_name'] }}</span>
                                        @if($isMyStore)
                                            <span class="badge" style="background-color: #7c3aed; color: white; font-size: 0.7rem; font-weight: 800;">⭐ Toko Anda</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: center; padding: 0.75rem; font-weight: 700; color: #7c3aed;">
                                    {{ $rStore['checklist_percent'] }}%
                                </td>
                                <td style="text-align: center; padding: 0.75rem;">
                                    <span class="badge" style="font-size: 0.7rem; background-color: {{ $rStore['submission_status'] === 'Disetujui' ? '#dcfce7' : ($rStore['submission_status'] === 'Review' ? '#fef3c7' : '#f1f5f9') }}; color: {{ $rStore['submission_status'] === 'Disetujui' ? '#166534' : ($rStore['submission_status'] === 'Review' ? '#92400e' : '#475569') }};">
                                        {{ $rStore['submission_status'] }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="flex: 1; height: 8px; background-color: #e2e8f0; border-radius: 10px; overflow: hidden;">
                                            <div style="width: {{ $rStore['score'] }}%; height: 100%; background: linear-gradient(to right, #7c3aed 0%, #a855f7 100%);"></div>
                                        </div>
                                        <span style="font-size: 0.8rem; font-weight: 800; color: #6d28d9; min-width: 32px;">{{ $rStore['score'] }}</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- FULL LEADERBOARD RANKING CARD (KESELURUHAN TOKO) -->
    @if(isset($leaderboard) && count($leaderboard) > 0)
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                    <path d="M4 22h16"/>
                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                </svg>
                <div>
                    <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">Peringkat Keseluruhan Cabang Toko</h3>
                    <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Peringkat real-time skor kepatuhan display & checklist seluruh cabang toko.</p>
                </div>
            </div>
            <span class="badge" style="background-color: #fef3c7; color: #92400e; font-weight: 700;">Live Ranking {{ count($leaderboard) }} Toko</span>
        </div>
        <div class="card-body" style="padding: 1.25rem;">
            
            <!-- PODIUM TOP 3 CARDS -->
            @if(count($leaderboard) >= 3)
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                    <!-- RANK 2 (Silver) -->
                    @php $top2 = $leaderboard[1] ?? null; @endphp
                    @if($top2)
                        <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 1px solid #cbd5e1; border-radius: var(--radius-md); padding: 1rem; text-align: center; position: relative; {{ $top2['store_name'] === Auth::user()->store_name ? 'border: 2px solid var(--primary);' : '' }}">
                            <span class="badge badge-podium-2" style="background-color: #64748b; color: #ffffff; font-size: 0.65rem; font-weight: 800; margin-bottom: 4px;">JUARA 2</span>
                            <h4 style="margin: 0; font-size: 0.95rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                {{ $top2['store_name'] }}
                                @if($top2['store_name'] === Auth::user()->store_name)
                                    <span style="color: var(--primary); font-size: 0.75rem;">(Toko Anda)</span>
                                @endif
                            </h4>
                            <div style="font-size: 1.25rem; font-weight: 800; color: #475569; margin-top: 4px;">{{ $top2['score'] }} <span style="font-size: 0.7rem; font-weight: 600;">pts</span></div>
                        </div>
                    @endif

                    <!-- RANK 1 (Gold - Center Prominent) -->
                    @php $top1 = $leaderboard[0] ?? null; @endphp
                    @if($top1)
                        <div style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 2px solid #f59e0b; border-radius: var(--radius-md); padding: 1.15rem 1rem; text-align: center; position: relative;">
                            <span class="badge badge-podium-1" style="background-color: #d97706; color: #ffffff; font-size: 0.7rem; font-weight: 800; margin-bottom: 4px;">JUARA 1 VM</span>
                            <h4 style="margin: 0; font-size: 1.05rem; color: #78350f; font-family: 'Outfit', sans-serif; font-weight: 800;">
                                {{ $top1['store_name'] }}
                                @if($top1['store_name'] === Auth::user()->store_name)
                                    <span style="color: #d97706; font-size: 0.75rem;">(Toko Anda)</span>
                                @endif
                            </h4>
                            <div style="font-size: 1.5rem; font-weight: 800; color: #b45309; margin-top: 4px;">{{ $top1['score'] }} <span style="font-size: 0.75rem; font-weight: 600;">pts</span></div>
                        </div>
                    @endif

                    <!-- RANK 3 (Bronze) -->
                    @php $top3 = $leaderboard[2] ?? null; @endphp
                    @if($top3)
                        <div style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); border: 1px solid #fed7aa; border-radius: var(--radius-md); padding: 1rem; text-align: center; position: relative; {{ $top3['store_name'] === Auth::user()->store_name ? 'border: 2px solid var(--primary);' : '' }}">
                            <span class="badge badge-podium-3" style="background-color: #c2410c; color: #ffffff; font-size: 0.65rem; font-weight: 800; margin-bottom: 4px;">JUARA 3</span>
                            <h4 style="margin: 0; font-size: 0.95rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                {{ $top3['store_name'] }}
                                @if($top3['store_name'] === Auth::user()->store_name)
                                    <span style="color: var(--primary); font-size: 0.75rem;">(Toko Anda)</span>
                                @endif
                            </h4>
                            <div style="font-size: 1.25rem; font-weight: 800; color: #9a3412; margin-top: 4px;">{{ $top3['score'] }} <span style="font-size: 0.7rem; font-weight: 600;">pts</span></div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- FULL RANKING TABLE -->
            <div class="table-responsive" style="overflow-x: auto;">
                <table class="table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: var(--body-bg, #f8fafc); border-bottom: 2px solid var(--border-color);">
                            <th style="width: 60px; text-align: center; padding: 0.75rem;">Posisi</th>
                            <th style="padding: 0.75rem;">Cabang Toko</th>
                            <th style="text-align: center; padding: 0.75rem;">Kepatuhan Checklist</th>
                            <th style="text-align: center; padding: 0.75rem;">Status Laporan Display</th>
                            <th style="width: 180px; padding: 0.75rem;">Skor Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaderboard as $item)
                            @php $isMyStore = $item['store_name'] === Auth::user()->store_name; @endphp
                            <tr style="border-bottom: 1px solid var(--border-color); {{ $isMyStore ? 'background-color: rgba(56, 189, 248, 0.12); font-weight: 700;' : '' }}">
                                <td style="text-align: center; padding: 0.75rem;">
                                    <span style="display: inline-flex; width: 28px; height: 28px; border-radius: 50%; background-color: {{ $item['badge_bg'] }}; color: {{ $item['badge_color'] }}; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 800;">
                                        {{ $item['rank'] }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem; color: var(--primary-dark);">
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <span style="font-weight: {{ $isMyStore ? '800' : '600' }};">{{ $item['store_name'] }}</span>
                                        @if($isMyStore)
                                            <span class="badge" style="background-color: #38bdf8; color: white; font-size: 0.7rem; font-weight: 800;">⭐ Toko Anda</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="text-align: center; padding: 0.75rem; font-weight: 700; color: var(--primary);">
                                    {{ $item['checklist_percent'] }}%
                                </td>
                                <td style="text-align: center; padding: 0.75rem;">
                                    <span class="badge" style="font-size: 0.7rem; background-color: {{ $item['submission_status'] === 'Disetujui' ? '#dcfce7' : ($item['submission_status'] === 'Review' ? '#fef3c7' : '#f1f5f9') }}; color: {{ $item['submission_status'] === 'Disetujui' ? '#166534' : ($item['submission_status'] === 'Review' ? '#92400e' : '#475569') }};">
                                        {{ $item['submission_status'] }}
                                    </span>
                                </td>
                                <td style="padding: 0.75rem;">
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
    @endif

    <!-- QUICK ACTION CARD TO DISPLAY TEMA TOKO -->
    <div class="card" style="margin-bottom: 2rem; border-left: 4px solid var(--primary); background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);">
        <div class="card-body" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 48px; height: 48px; border-radius: 50%; background-color: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                    📸
                </div>
                <div>
                    <h4 style="margin: 0; font-size: 1.1rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">Laporan & Bukti Foto Display Tema Toko</h4>
                    <p style="margin: 2px 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                        Unggah & pantau status verifikasi 4 foto bukti display visual merchandising cabang Anda.
                    </p>
                </div>
            </div>
            <a href="{{ route('display-tema.index') }}" class="btn btn-primary" style="font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                📸 Buka Display Tema Toko &rarr;
            </a>
        </div>
    </div>
@endif

<!-- PAST HISTORY -->
@if($pastSubmissions->isNotEmpty())
<div class="card" style="margin-top: 2rem;">
    <div class="card-header">
        <h3>Riwayat Kepatuhan Tema Sebelumnya</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="custom-table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Tema</th>
                        <th>Musim</th>
                        <th>Tanggal Pengiriman</th>
                        <th>Status Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pastSubmissions as $past)
                        <tr>
                            <td><span style="font-weight: 600; color: var(--primary-dark);">{{ $past->theme->name }}</span></td>
                            <td>{{ $past->theme->season }}</td>
                            <td>{{ $past->created_at->format('d M Y, H:i') }} WIB</td>
                            <td>
                                <span class="badge badge-{{ $past->status }}">{{ $past->status }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    function previewSlot(input, imgId, slotId) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB in Bytes

            if (file.size > maxSize) {
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                alert('⚠️ Peringatan Ukuran Foto:\n\nFoto yang Anda pilih berukuran ' + fileSizeMB + ' MB, melebihi batas maksimal 5 MB.\n\nHarap kompres foto atau pilih file lain dengan ukuran maksimal 5 MB.');
                input.value = '';
                return false;
            }

            const reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById(imgId).src = e.target.result;
                document.getElementById(imgId + 'Container').style.display = 'block';
                document.getElementById(slotId).style.display = 'none';
            }
            
            reader.readAsDataURL(file);
        }
    }

    function removeSlotPreview(inputName, containerId, slotId) {
        // Find input and reset
        const inputs = document.getElementsByName(inputName);
        if(inputs.length > 0) {
            inputs[0].value = "";
        }
        document.getElementById(containerId).style.display = 'none';
        document.getElementById(slotId).style.display = 'block';
    }
</script>
@endsection
