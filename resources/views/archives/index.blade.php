@extends('layouts.dashboard')

@section('title', 'Arsip Tema & Histori Laporan - MerchControl')
@section('header_title', 'Arsip Tema Toko')

@section('content')
<div class="card" style="margin-bottom: 1.5rem; border-left: 5px solid var(--primary);">
    <div class="card-body" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 0.25rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="21 8 21 21 3 21 3 8"/>
                    <rect x="1" y="3" width="22" height="5"/>
                    <line x1="10" y1="12" x2="14" y2="12"/>
                </svg>
                <h2 style="margin: 0; font-size: 1.35rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">Arsip Tema & Histori Laporan VM</h2>
            </div>
            <p style="margin: 0; font-size: 0.9rem; color: var(--text-muted);">
                Kumpulan rekapitulasi tema terdahulu, histori kepatuhan display cabang, dan peringkat juara per musim.
            </p>
        </div>

        <form action="{{ route('archives.index') }}" method="GET" style="display: flex; gap: 0.5rem; width: 100%; max-width: 340px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tema atau bulan..." class="form-control" style="flex: 1; padding: 0.6rem 0.85rem; font-size: 0.85rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); outline: none;">
            <button type="submit" class="btn btn-primary btn-sm" style="padding: 0.6rem 1rem; border-radius: var(--radius-sm);">
                Cari
            </button>
        </form>
    </div>
</div>

@if($themes->isEmpty())
    <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem; opacity: 0.5;">
            <polyline points="21 8 21 21 3 21 3 8"/>
            <rect x="1" y="3" width="22" height="5"/>
            <line x1="10" y1="12" x2="14" y2="12"/>
        </svg>
        <h3 style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 0.5rem;">Belum Ada Arsip Tema</h3>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Tema yang telah berakhir atau diarsipkan akan secara otomatis masuk ke halaman ini.</p>
    </div>
@else
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem;">
        @foreach($themes as $theme)
            @php
                $startDate = \Carbon\Carbon::parse($theme->start_date);
                $endDate = \Carbon\Carbon::parse($theme->end_date);
                $monthYear = $startDate->translatedFormat('F Y');
            @endphp
            <div class="card" style="margin-bottom: 0; transition: transform 0.25s ease, box-shadow 0.25s ease; border: 1px solid var(--border-color); border-top: 4px solid var(--primary); position: relative; overflow: hidden;">
                <div class="card-body" style="padding: 1.5rem;">
                    <!-- HEADER BADGES -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="month-pill-badge" style="padding: 4px 12px; border-radius: 20px; font-size: 0.775rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            {{ $monthYear }}
                        </span>
                        <span class="badge badge-{{ $theme->status }}">{{ ucfirst($theme->status) }}</span>
                    </div>

                    <!-- THEME NAME (PROMINENT HIGHLIGHT) -->
                    <h3 style="margin: 0 0 0.75rem 0; font-size: 1.35rem; font-weight: 800; color: var(--primary-dark); font-family: 'Outfit', sans-serif; text-transform: uppercase; letter-spacing: 0.02em;">
                        {{ $theme->name }}
                    </h3>

                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1rem; display: flex; flex-direction: column; gap: 6px;">
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            Periode: <strong>{{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</strong>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            Target Toko: <strong>{{ empty($theme->target_branches) || in_array('all', $theme->target_branches) ? 'Semua Cabang Toko' : implode(', ', $theme->target_branches) }}</strong>
                        </div>
                    </div>

                    <!-- REKAP KEPATUHAN MINI METRICS -->
                    <div class="archive-metrics-box" style="border-radius: var(--radius-sm); padding: 0.85rem; margin-bottom: 1.25rem; display: flex; justify-content: space-between; border: 1px solid #edf2f7;">
                        <div style="text-align: center;">
                            <span style="font-size: 0.7rem; color: var(--text-muted); display: block;">Laporan Masuk</span>
                            <strong style="font-size: 1rem; color: var(--primary-dark);">{{ $theme->submissions_count }} Toko</strong>
                        </div>
                        <div style="width: 1px; background-color: #e2e8f0;"></div>
                        <div style="text-align: center;">
                            <span style="font-size: 0.7rem; color: var(--text-muted); display: block;">Disetujui</span>
                            <strong style="font-size: 1rem; color: #166534;">{{ $theme->approved_count }} Toko</strong>
                        </div>
                        <div style="width: 1px; background-color: #e2e8f0;"></div>
                        <div style="text-align: center;">
                            <span style="font-size: 0.7rem; color: var(--text-muted); display: block;">Kepatuhan</span>
                            <strong style="font-size: 1rem; color: var(--primary);">{{ $theme->compliance_rate }}%</strong>
                        </div>
                    </div>

                    <a href="{{ route('archives.show', $theme->id) }}" class="btn btn-primary" style="width: 100%; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 6px; border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 600;">
                        Lihat Detail Arsip & Peringkat
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
