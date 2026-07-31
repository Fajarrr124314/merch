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

    <!-- STORE LEADERBOARD POSITION CARD -->
    @if(isset($myRankData))
    <div class="card staff-rank-card" style="margin-bottom: 2rem; border-left: 5px solid {{ $myRankData['badge_color'] }};">
        <div class="card-body" style="padding: 1.25rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="line-height: 1; background-color: {{ $myRankData['badge_bg'] }}; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 2px solid {{ $myRankData['badge_border'] }};">
                    @if($myRankData['rank'] === 1)
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                            <path d="M4 22h16"/>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                        </svg>
                    @elseif($myRankData['rank'] === 2)
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="6"/>
                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                        </svg>
                    @elseif($myRankData['rank'] === 3)
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#9a3412" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="6"/>
                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    @endif
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge badge-podium-{{ $myRankData['rank'] <= 3 ? $myRankData['rank'] : 'general' }}" style="background-color: {{ $myRankData['badge_bg'] }}; color: {{ $myRankData['badge_color'] }}; font-weight: 800;">{{ $myRankData['badge_name'] }}</span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">Skor: {{ $myRankData['score'] }} Poin</span>
                    </div>
                    <h3 style="margin: 0.35rem 0 0 0; font-size: 1.2rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                        Cabang Anda Berada di Posisi <strong style="color: var(--primary);">#{{ $myRankData['rank'] }}</strong> dari {{ count($leaderboard) }} Toko
                    </h3>
                    <p style="margin: 0.25rem 0 0 0; font-size: 0.8rem; color: var(--text-muted);">
                        @if($myRankData['rank'] === 1)
                            🌟 Luar biasa! Pertahankan kerapihan display & checklist Anda untuk tetap di posisi puncak!
                        @else
                            💪 Lengkapi checklist & unggah foto display untuk naik ke peringkat lebih tinggi!
                        @endif
                    </p>
                </div>
            </div>
            <div style="min-width: 140px; text-align: right;">
                <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">Kepatuhan Checklist</div>
                <div style="font-size: 1.35rem; font-weight: 800; color: var(--primary);">{{ $myRankData['checklist_percent'] }}%</div>
            </div>
        </div>
    </div>
    @endif

    <!-- SUBMISSION / REPORT SECTION -->
    <div class="card">
        <div class="card-header">
            <h3>Laporan Kepatuhan Display Toko</h3>
            @if($currentSubmission)
                <span class="badge badge-{{ $currentSubmission->status }}">{{ $currentSubmission->status }}</span>
            @else
                <span class="badge" style="background-color: #e2e8f0; color: #475569;">Belum Dikirim</span>
            @endif
        </div>
        <div class="card-body">
            @if($currentSubmission)
                <!-- SUBMISSION STATUS BOX -->
                @if($currentSubmission->status === 'approved')
                    <div class="alert alert-success" style="margin-bottom: 2rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <div>
                            <strong>Display Disetujui!</strong> Visual display toko Anda telah memenuhi standar kepatuhan VM Pusat.
                            @if($currentSubmission->feedback)
                                <div style="margin-top: 0.5rem; font-style: italic; font-size: 0.85rem;">Catatan Admin: "{{ $currentSubmission->feedback }}"</div>
                            @endif
                        </div>
                    </div>
                @elseif($currentSubmission->status === 'revision')
                    <div class="alert alert-error" style="margin-bottom: 2rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--warning);"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <div>
                            <strong>Perlu Revisi!</strong> Admin meminta penyesuaian pada display visual toko Anda.
                            @if($currentSubmission->feedback)
                                <div style="margin-top: 0.5rem; font-weight: 600; font-size: 0.9rem;">Catatan Revisi: "{{ $currentSubmission->feedback }}"</div>
                            @endif
                            <div style="margin-top: 0.5rem; font-size: 0.8rem;">Silakan perbaiki display, lalu unggah foto terbaru menggunakan formulir di bawah.</div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info" style="margin-bottom: 2rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <div>
                            <strong>Laporan Menunggu Review.</strong> Foto display Anda telah dikirim dan sedang dievaluasi oleh tim VM Pusat.
                            @if($currentSubmission->feedback)
                                <div style="margin-top: 0.5rem; font-style: italic; font-size: 0.85rem;">Feedback sebelumnya: "{{ $currentSubmission->feedback }}"</div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- SHOW CURRENT PHOTOS & TIMESTAMP -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
                    <h4 style="font-size: 1rem; color: var(--primary-dark); margin: 0;">Foto Display Terkirim</h4>
                    <span class="badge" style="background-color: #f1f5f9; color: #475569; font-size: 0.75rem; border: 1px solid #cbd5e1;">
                        ⏱️ Diperbarui: {{ \Carbon\Carbon::parse($currentSubmission->updated_at)->translatedFormat('d M Y, H:i') }} WIB
                    </span>
                </div>
                <div class="submission-review-grid" style="margin-bottom: 2.5rem;">
                    <div class="review-photo-card">
                        <div class="review-photo-title">Window Display</div>
                        @if($currentSubmission->photo_window)
                            <img src="{{ picture_url($currentSubmission->photo_window) }}" alt="Window Display">
                        @else
                            <div class="empty-photo-placeholder">Tidak ada foto</div>
                        @endif
                    </div>
                    <div class="review-photo-card">
                        <div class="review-photo-title">Mannequin Display</div>
                        @if($currentSubmission->photo_mannequin)
                            <img src="{{ picture_url($currentSubmission->photo_mannequin) }}" alt="Mannequin Display">
                        @else
                            <div class="empty-photo-placeholder">Tidak ada foto</div>
                        @endif
                    </div>
                    <div class="review-photo-card">
                        <div class="review-photo-title">Shelf/Table Display</div>
                        @if($currentSubmission->photo_shelf)
                            <img src="{{ picture_url($currentSubmission->photo_shelf) }}" alt="Shelf Display">
                        @else
                            <div class="empty-photo-placeholder">Tidak ada foto</div>
                        @endif
                    </div>
                    <div class="review-photo-card">
                        <div class="review-photo-title">Focal Point Display</div>
                        @if($currentSubmission->photo_focal_point)
                            <img src="{{ picture_url($currentSubmission->photo_focal_point) }}" alt="Focal Point Display">
                        @else
                            <div class="empty-photo-placeholder">Tidak ada foto</div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- UPLOAD / RE-UPLOAD FORM (Hidden if approved) -->
            @if(!$currentSubmission || $currentSubmission->status !== 'approved')
                <h4 style="font-size: 1.1rem; color: var(--primary-dark); margin-bottom: 1.25rem;">
                    {{ $currentSubmission ? 'Kirim Ulang / Perbaiki Laporan Display' : 'Unggah Foto Bukti Kepatuhan Display' }}
                </h4>
                
                <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="theme_id" value="{{ $activeTheme->id }}">

                    <div class="upload-grid">
                        <!-- SLOT 1: Window Display -->
                        <div class="review-photo-card" style="background-color: #ffffff;">
                            <div class="review-photo-title">1. Window Display (Display Kaca Depan) *</div>
                            <div class="upload-slot" id="slotWindow" style="border: none; border-radius: 0; background-color: #fafbfc;">
                                <span class="upload-icon">&#8679;</span>
                                <h4>Pilih Foto Window</h4>
                                <p>Klik untuk memilih file</p>
                                <input type="file" name="photo_window" accept="image/*" onchange="previewSlot(this, 'previewWindow', 'slotWindow')">
                            </div>
                            <div id="previewWindowContainer" style="display: none; position: relative;">
                                <img id="previewWindow" src="#" alt="Window Preview" style="width: 100%; height: 200px; object-fit: cover;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_window', 'previewWindowContainer', 'slotWindow')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Ganti</button>
                            </div>
                        </div>

                        <!-- SLOT 2: Mannequin -->
                        <div class="review-photo-card" style="background-color: #ffffff;">
                            <div class="review-photo-title">2. Mannequin Display (Gaya Busana Patung)</div>
                            <div class="upload-slot" id="slotMannequin" style="border: none; border-radius: 0; background-color: #fafbfc;">
                                <span class="upload-icon">&#8679;</span>
                                <h4>Pilih Foto Mannequin</h4>
                                <p>Klik untuk memilih file</p>
                                <input type="file" name="photo_mannequin" accept="image/*" onchange="previewSlot(this, 'previewMannequin', 'slotMannequin')">
                            </div>
                            <div id="previewMannequinContainer" style="display: none; position: relative;">
                                <img id="previewMannequin" src="#" alt="Mannequin Preview" style="width: 100%; height: 200px; object-fit: cover;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_mannequin', 'previewMannequinContainer', 'slotMannequin')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Ganti</button>
                            </div>
                        </div>

                        <!-- SLOT 3: Shelf -->
                        <div class="review-photo-card" style="background-color: #ffffff;">
                            <div class="review-photo-title">3. Shelf/Table Display (Tatanan Rak/Meja)</div>
                            <div class="upload-slot" id="slotShelf" style="border: none; border-radius: 0; background-color: #fafbfc;">
                                <span class="upload-icon">&#8679;</span>
                                <h4>Pilih Foto Shelf/Table</h4>
                                <p>Klik untuk memilih file</p>
                                <input type="file" name="photo_shelf" accept="image/*" onchange="previewSlot(this, 'previewShelf', 'slotShelf')">
                            </div>
                            <div id="previewShelfContainer" style="display: none; position: relative;">
                                <img id="previewShelf" src="#" alt="Shelf Preview" style="width: 100%; height: 200px; object-fit: cover;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_shelf', 'previewShelfContainer', 'slotShelf')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Ganti</button>
                            </div>
                        </div>

                        <!-- SLOT 4: Focal Point -->
                        <div class="review-photo-card" style="background-color: #ffffff;">
                            <div class="review-photo-title">4. Focal Point Display (Titik Fokus Utama)</div>
                            <div class="upload-slot" id="slotFocalPoint" style="border: none; border-radius: 0; background-color: #fafbfc;">
                                <span class="upload-icon">&#8679;</span>
                                <h4>Pilih Foto Focal Point</h4>
                                <p>Klik untuk memilih file</p>
                                <input type="file" name="photo_focal_point" accept="image/*" onchange="previewSlot(this, 'previewFocalPoint', 'slotFocalPoint')">
                            </div>
                            <div id="previewFocalPointContainer" style="display: none; position: relative;">
                                <img id="previewFocalPoint" src="#" alt="Focal Point Preview" style="width: 100%; height: 200px; object-fit: cover;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_focal_point', 'previewFocalPointContainer', 'slotFocalPoint')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Ganti</button>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; margin-top: 1.5rem;">
                        <button type="submit" class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            Kirim Laporan Display
                        </button>
                    </div>
                </form>
            @endif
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
