@extends('layouts.dashboard')

@section('title', 'Checklist Standart VM - ' . $activeCategory->name)
@section('header_title', 'Checklist Standart VM - ' . $activeCategory->name)

@section('content')
<!-- SUBFEATURE PROGRESS BANNER -->
<div class="card" style="margin-bottom: 1.5rem; background: linear-gradient(135deg, #0f5182 0%, #1e3a8a 100%); color: #ffffff !important; border: none; box-shadow: 0 4px 14px rgba(15, 81, 130, 0.25); overflow: hidden; position: relative;">
    <div class="card-body" style="padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge" style="background-color: rgba(255,255,255,0.2); color: #ffffff !important; margin-bottom: 0.5rem; border: 1px solid rgba(255,255,255,0.3); font-weight: 600;">
                    SUBFITUR AREA: {{ strtoupper($activeCategory->name) }}
                </span>
                <h2 style="margin: 0.5rem 0 0 0; font-size: 1.5rem; font-family: 'Outfit', sans-serif; color: #ffffff !important; display: flex; align-items: center; gap: 0.6rem;">
                    @if($activeCategory->slug === 'supermarket')
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    @elseif($activeCategory->slug === 'public-area')
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="9" y1="6" x2="9" y2="6.01"></line><line x1="15" y1="6" x2="15" y2="6.01"></line><line x1="9" y1="10" x2="9" y2="10.01"></line><line x1="15" y1="10" x2="15" y2="10.01"></line><line x1="9" y1="14" x2="9" y2="14.01"></line><line x1="15" y1="14" x2="15" y2="14.01"></line><line x1="9" y1="18" x2="9" y2="18.01"></line><line x1="15" y1="18" x2="15" y2="18.01"></line></svg>
                    @elseif($activeCategory->slug === 'fashion')
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path></svg>
                    @elseif($activeCategory->slug === 'food-court')
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"></path><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path><line x1="6" y1="1" x2="6" y2="4"></line><line x1="10" y1="1" x2="10" y2="4"></line><line x1="14" y1="1" x2="14" y2="4"></line></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    @endif
                    Kemajuan Area {{ $activeCategory->name }} - {{ Auth::user()->store_name }}
                </h2>
                <p style="margin: 0.35rem 0 0 0; color: #ffffff !important; opacity: 0.9; font-size: 0.9rem;">
                    Lengkapi audit standar titik pemeriksaan dan unggah foto bukti khusus area <strong>{{ $activeCategory->name }}</strong>.
                </p>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 2.5rem; font-weight: 800; font-family: 'Outfit', sans-serif; color: #ffffff !important; line-height: 1;">
                    {{ $catPercent }}%
                </div>
                <div style="font-size: 0.85rem; color: #ffffff !important; opacity: 0.95; margin-top: 4px;">
                    {{ $catCompleted }} dari {{ $catTotal }} Titik Selesai
                </div>
            </div>
        </div>

        <!-- PROGRESS BAR -->
        <div style="margin-top: 1.25rem; width: 100%; background-color: rgba(255,255,255,0.2); height: 12px; border-radius: 6px; overflow: hidden; position: relative;">
            <div style="width: {{ $catPercent }}%; height: 100%; background: linear-gradient(90deg, #10b981 0%, #34d399 100%); border-radius: 6px; transition: width 0.5s ease;"></div>
        </div>
    </div>
</div>

@if($pendingFixesCount > 0)
    <div class="alert alert-error" style="margin-bottom: 1.5rem; border-left: 5px solid #dc2626;">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <div>
            <strong>Perhatian: Ada {{ $pendingFixesCount }} titik pemeriksaan yang membutuhkan PERBAIKAN dari VM Regional!</strong>
            <p style="margin: 2px 0 0 0; font-size: 0.85rem;">Silakan periksa kartu bertanda merah di bawah ini, lakukan perbaikan fisik, dan unggah foto bukti sesudah perbaikan.</p>
        </div>
    </div>
@endif

<!-- ACTIVE CATEGORY TITIK PEMERIKSAAN LIST -->
<div class="card" style="margin-bottom: 1.5rem; border-top: 4px solid var(--primary);">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; padding: 1.25rem 1.5rem;">
        <h3 style="margin: 0; font-size: 1.25rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark); display: flex; align-items: center; gap: 0.5rem;">
            Daftar Titik Pemeriksaan: <span style="color: var(--primary); font-weight: 700;">{{ $activeCategory->name }}</span>
        </h3>
        <span class="badge" style="background-color: var(--primary-light); color: var(--primary); font-size: 0.85rem; padding: 0.35rem 0.75rem;">
            {{ $catCompleted }} / {{ $catTotal }} Titik Selesai
        </span>
    </div>

    <div class="card-body" style="padding: 1.5rem;">
        @if($activeChecklists->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem;">
                <p style="color: var(--text-muted); margin: 0;">Belum ada titik pemeriksaan terdaftar untuk area {{ $activeCategory->name }}.</p>
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                @foreach($activeChecklists as $storeChecklist)
                    @php
                        $item = $storeChecklist->item;
                        $isPerluPerbaikan = $storeChecklist->status === 'perlu_perbaikan';
                        $isProsesVerifikasi = $storeChecklist->status === 'proses_verifikasi';
                        $isSelesai = in_array($storeChecklist->status, ['sesuai', 'selesai']);
                    @endphp
                    <div class="card" style="margin-bottom: 0; background-color: {{ $isPerluPerbaikan ? '#fef2f2' : ($isProsesVerifikasi ? '#fffbe6' : 'var(--body-bg, #f8fafc)') }}; border: 1.5px solid {{ $isPerluPerbaikan ? '#fca5a5' : ($isProsesVerifikasi ? '#fde047' : 'var(--border-color)') }}; border-left: 6px solid {{ $isPerluPerbaikan ? '#dc2626' : ($isProsesVerifikasi ? '#d97706' : ($isSelesai ? 'var(--success)' : '#cbd5e1')) }};">
                        <div class="card-body" style="padding: 1.25rem;">
                            <div style="display: grid; grid-template-columns: minmax(220px, 2fr) minmax(280px, 3fr); gap: 1.5rem; align-items: flex-start;">
                                
                                <!-- LEFT COLUMN: CHECKBOX & ITEM DETAILS -->
                                <div>
                                    <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                                        @if(!Auth::user()->isManager())
                                            <!-- Checkbox -->
                                            <form action="{{ route('standard-checklists.submit') }}" method="POST" style="margin: 0; display: inline-flex; align-items: center; margin-top: 2px;">
                                                @csrf
                                                <input type="hidden" name="store_standard_checklist_id" value="{{ $storeChecklist->id }}">
                                                <input type="hidden" name="is_completed" value="0">
                                                <input type="checkbox" name="is_completed" value="1"
                                                    style="width: 22px; height: 22px; cursor: pointer; accent-color: var(--success);"
                                                    {{ $isSelesai ? 'checked' : '' }}
                                                    onchange="this.form.submit()">
                                            </form>
                                        @else
                                            <div style="font-size: 1.25rem; margin-top: 2px;">
                                                {{ $isSelesai ? '✅' : '⏳' }}
                                            </div>
                                        @endif

                                        <div style="width: 100%;">
                                            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                                <h4 style="margin: 0; font-size: 1.1rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
                                                    {{ $item->name }}
                                                </h4>
                                                
                                                @if($isPerluPerbaikan)
                                                    <span class="badge" style="background-color: #dc2626; color: white; font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                                                        🔴 Instuksi Perbaikan Regional
                                                    </span>
                                                @elseif($isProsesVerifikasi)
                                                    <span class="badge" style="background-color: #d97706; color: white; font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                                                        🟡 Menunggu Verifikasi Regional
                                                    </span>
                                                @elseif($isSelesai)
                                                    <span class="badge" style="background-color: #10b981; color: white; font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                                                        🟢 Sesuai Standar / Terverifikasi
                                                    </span>
                                                @endif
                                            </div>

                                            <p style="margin: 0.35rem 0 0 0; font-size: 0.85rem; color: var(--text-muted); line-height: 1.4;">
                                                {{ $item->description ?: 'Titik pemeriksaan standar visual untuk area ' . $activeCategory->name . '.' }}
                                            </p>
                                            
                                            <!-- Status Display (Berdasarkan Audit Regional) -->
                                            <div style="margin-top: 0.65rem;">
                                                <span style="font-size: 0.8rem; font-weight: 600; color: var(--text-color);">
                                                    Status Audit Regional: 
                                                    @if($isSelesai)
                                                        <strong style="color: #166534;">🟢 Sesuai Standar / Terverifikasi</strong>
                                                    @elseif($isPerluPerbaikan)
                                                        <strong style="color: #dc2626;">🔴 Instuksi Perbaikan dari Regional</strong>
                                                    @elseif($isProsesVerifikasi)
                                                        <strong style="color: #d97706;">🟡 Menunggu Verifikasi Hasil Perbaikan</strong>
                                                    @elseif($storeChecklist->status === 'proses_pengajuan')
                                                        <strong style="color: #d97706;">🟡 Menunggu Persetujuan Pengajuan Toko</strong>
                                                    @elseif($storeChecklist->status === 'tidak_ada')
                                                        <strong style="color: #475569;">❌ Tidak Ada Area</strong>
                                                    @else
                                                        <strong style="color: #166534;">🟢 Sesuai Standar (Belum Ada Temuan)</strong>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ACTIVE REGIONAL FINDING INSTRUCTION (HANYA DITAMPILKAN JIKA MEMBUTHUKAN PERBAIKAN) -->
                                    @if($isPerluPerbaikan && ($storeChecklist->finding_notes || $storeChecklist->finding_photo_path))
                                        <div style="margin-top: 1rem; padding: 0.85rem; background-color: #ffffff; border-radius: 8px; border: 1.5px solid #fca5a5; box-shadow: 0 2px 6px rgba(220,38,38,0.06);">
                                            <div style="font-size: 0.8rem; font-weight: 700; color: #dc2626; margin-bottom: 0.35rem; display: flex; align-items: center; gap: 6px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="17"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                                Instruksi Perbaikan dari VM Regional:
                                            </div>
                                            <p style="margin: 0; font-size: 0.85rem; color: #7f1d1d; line-height: 1.4; font-weight: 600;">
                                                {{ $storeChecklist->finding_notes }}
                                            </p>

                                            @if($storeChecklist->finding_photo_path)
                                                <div style="margin-top: 0.65rem;">
                                                    <span style="font-size: 0.75rem; font-weight: 600; color: #991b1b; display: block; margin-bottom: 4px;">Foto Bukti Sebelum Perbaikan (dari Regional):</span>
                                                    <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($storeChecklist->finding_photo_path) }}', 'Foto Temuan Regional: {{ addslashes($item->name) }}')">
                                                        <img src="{{ picture_url($storeChecklist->finding_photo_path) }}" alt="Foto Sebelum Perbaikan" style="width: 130px; height: 90px; object-fit: cover; border-radius: 6px; border: 1px solid #fca5a5; cursor: zoom-in;" title="Klik perbesar foto">
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @elseif($isSelesai && $storeChecklist->finding_notes)
                                        <!-- HISTORICAL REGIONAL NOTE (BILA SUDAH SELESAI / TERVERIFIKASI) -->
                                        <div style="margin-top: 0.75rem; padding: 0.5rem 0.75rem; background-color: #f8fafc; border-radius: 6px; border-left: 3px solid #64748b; font-size: 0.8rem; color: #475569;">
                                            <strong>Catatan Audit Regional:</strong> "{{ $storeChecklist->finding_notes }}"
                                        </div>
                                    @endif

                                    <!-- IF ADMIN PUSAT HAS FILED AN EXECUTIVE NOTE -->
                                    @if($storeChecklist->admin_notes)
                                        <div style="margin-top: 0.75rem; padding: 0.75rem; background-color: #eff6ff; border-radius: 8px; border: 1px solid #bfdbfe; box-shadow: 0 2px 6px rgba(59,130,246,0.06);">
                                            <div style="font-size: 0.8rem; font-weight: 700; color: #1e40af; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 6px;">
                                                🏢 Catatan / Arahan Admin Pusat (HQ):
                                            </div>
                                            <p style="margin: 0; font-size: 0.85rem; color: #1e3a8a; line-height: 1.4; font-weight: 600;">
                                                "{{ $storeChecklist->admin_notes }}"
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                <!-- RIGHT COLUMN: PHOTO UPLOAD FOR FIX OR READONLY STATUS DISPLAY -->
                                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                                    @if($isPerluPerbaikan && !Auth::user()->isManager())
                                        <!-- FORM UPLOAD FOTO SESUDAH PERBAIKAN -->
                                        <div style="background: #ffffff; padding: 1rem; border-radius: 8px; border: 2px dashed #dc2626; box-shadow: 0 4px 12px rgba(220,38,38,0.08);">
                                            <h5 style="margin: 0 0 0.5rem 0; font-size: 0.85rem; color: #dc2626; font-family: 'Outfit', sans-serif; display: flex; align-items: center; gap: 6px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                                                Unggah Foto Bukti Hasil Perbaikan:
                                            </h5>
                                            <form action="{{ route('standard-checklists.submit-fix') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="store_standard_checklist_id" value="{{ $storeChecklist->id }}">
                                                
                                                <div style="margin-bottom: 0.5rem;">
                                                    <input type="file" name="fix_photo" accept="image/*" class="form-control" required style="font-size: 0.8rem;">
                                                </div>
                                                <div style="margin-bottom: 0.5rem;">
                                                    <textarea name="fix_notes" placeholder="Tuliskan tindakan perbaikan yang telah dilakukan toko..." rows="2" style="width: 100%; font-size: 0.8rem; padding: 0.4rem; border-radius: 4px; border: 1px solid var(--border-color);"></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-sm" style="background-color: #dc2626; color: white; font-weight: 700; width: 100%; border: none; padding: 0.5rem;">
                                                    Kirim Bukti Perbaikan ke Regional &rarr;
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <!-- DISPLAY FOTO BUKTI DUAL / SINGLE -->
                                        @if($storeChecklist->finding_photo_path && $storeChecklist->fix_photo_path)
                                            <!-- DUAL PHOTO COMPARISON (BEFORE VS AFTER) -->
                                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; height: 110px;">
                                                <div style="position: relative; border-radius: var(--radius-sm); overflow: hidden; border: 1.5px solid #fca5a5;">
                                                    <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($storeChecklist->finding_photo_path) }}', 'Foto Sebelum Perbaikan: {{ addslashes($item->name) }}')">
                                                        <img src="{{ picture_url($storeChecklist->finding_photo_path) }}" alt="Foto Sebelum" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;">
                                                    </a>
                                                    <span style="position: absolute; bottom: 0; inset-x: 0; background: rgba(220, 38, 38, 0.9); color: white; font-size: 0.6rem; text-align: center; font-weight: 700; padding: 1px 0;">Foto Sebelum</span>
                                                </div>
                                                <div style="position: relative; border-radius: var(--radius-sm); overflow: hidden; border: 1.5px solid #10b981;">
                                                    <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($storeChecklist->fix_photo_path) }}', 'Foto Sesudah Perbaikan: {{ addslashes($item->name) }}')">
                                                        <img src="{{ picture_url($storeChecklist->fix_photo_path) }}" alt="Foto Sesudah" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;">
                                                    </a>
                                                    <span style="position: absolute; bottom: 0; inset-x: 0; background: rgba(16, 185, 129, 0.9); color: white; font-size: 0.6rem; text-align: center; font-weight: 700; padding: 1px 0;">Foto Sesudah</span>
                                                </div>
                                            </div>
                                            @if($storeChecklist->fix_notes)
                                                <div style="font-size: 0.75rem; color: #166534; background-color: #f0fdf4; padding: 0.4rem 0.6rem; border-radius: 4px; border: 1px solid #bbf7d0;">
                                                    <strong>Laporan Toko:</strong> "{{ $storeChecklist->fix_notes }}"
                                                </div>
                                            @endif
                                        @elseif($storeChecklist->fix_photo_path)
                                            <div style="height: 110px; border-radius: var(--radius-sm); overflow: hidden; border: 2px solid #10b981; position: relative;">
                                                <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($storeChecklist->fix_photo_path) }}', 'Bukti Perbaikan Toko: {{ addslashes($item->name) }}')">
                                                    <img src="{{ picture_url($storeChecklist->fix_photo_path) }}" alt="Foto Sesudah Perbaikan" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                                                </a>
                                                <span style="position: absolute; bottom: 0; inset-x: 0; background: rgba(16, 185, 129, 0.9); color: white; font-size: 0.65rem; text-align: center; font-weight: 700; padding: 2px 0;">Foto Sesudah Perbaikan</span>
                                            </div>
                                            @if($storeChecklist->fix_notes)
                                                <div style="font-size: 0.75rem; color: #166534; background-color: #f0fdf4; padding: 0.4rem 0.6rem; border-radius: 4px; border: 1px solid #bbf7d0;">
                                                    <strong>Laporan Toko:</strong> "{{ $storeChecklist->fix_notes }}"
                                                </div>
                                            @endif
                                        @elseif($storeChecklist->photo_path)
                                            <div style="height: 110px; border-radius: var(--radius-sm); overflow: hidden; border: 1px solid var(--border-color);">
                                                <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($storeChecklist->photo_path) }}', 'Foto Audit: {{ addslashes($item->name) }}')">
                                                    <img src="{{ picture_url($storeChecklist->photo_path) }}" alt="Foto Bukti" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" title="Klik perbesar foto mengambang">
                                                </a>
                                            </div>
                                        @else
                                            <div style="height: 65px; background-color: #ffffff; border: 1px dashed var(--border-color); border-radius: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem; text-align: center; padding: 0.5rem;">
                                                <span style="font-size: 1.1rem; margin-bottom: 2px;">🟢</span>
                                                <span style="font-weight: 600;">Sesuai Standar Regional</span>
                                            </div>
                                        @endif

                                        @if(!Auth::user()->isManager() && !$isProsesVerifikasi && !$isPerluPerbaikan)
                                            <!-- OPTION FOR CABANG TO PROACTIVELY SUBMIT FIX MANDIRI WITHOUT WAITING FOR REGIONAL FINDING -->
                                            <div style="margin-top: 0.4rem;">
                                                <button type="button" class="btn btn-sm" onclick="toggleProactiveForm({{ $storeChecklist->id }})" style="width: 100%; font-size: 0.75rem; font-weight: 700; padding: 0.35rem 0.5rem; background-color: #f0f7ff; color: #1d4ed8; border: 1.5px solid #93c5fd; border-radius: 6px; display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                                    <span>Ajukan / Laporkan Perbaikan Toko</span>
                                                </button>

                                                <div id="proactiveForm_{{ $storeChecklist->id }}" style="display: none; margin-top: 0.5rem; background: #ffffff; padding: 0.85rem; border-radius: 8px; border: 1.5px dashed #3b82f6; box-shadow: 0 4px 12px rgba(59,130,246,0.08);">
                                                    <div style="font-size: 0.8rem; font-weight: 700; color: #1d4ed8; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 6px;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                                        <span>Form Pengajuan Perbaikan Mandiri Toko:</span>
                                                    </div>
                                                    <form action="{{ route('standard-checklists.submit-proactive') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="store_standard_checklist_id" value="{{ $storeChecklist->id }}">
                                                        <div style="margin-bottom: 0.5rem;">
                                                            <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #475569; margin-bottom: 2px;">Foto Kondisi Area (Sebelum Perbaikan):</label>
                                                            <input type="file" name="finding_photo" accept="image/*" class="form-control" required style="font-size: 0.75rem; padding: 0.3rem;">
                                                        </div>
                                                        <div style="margin-bottom: 0.5rem;">
                                                            <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #475569; margin-bottom: 2px;">Penjelasan Kondisi yang Butuh Perbaikan:</label>
                                                            <textarea name="finding_notes" placeholder="Jelaskan kondisi area yang butuh perbaikan agar disetujui Regional..." rows="2" required style="width: 100%; font-size: 0.75rem; padding: 0.35rem; border-radius: 4px; border: 1px solid var(--border-color);"></textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-sm" style="background-color: #2563eb; color: white; font-weight: 700; width: 100%; border: none; padding: 0.45rem; font-size: 0.775rem;">
                                                            Kirim Pengajuan ke Regional (Minta Perbaikan) &rarr;
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- FOOTER BANNER QUOTE -->
<div class="card" style="margin-top: 2rem; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff !important; border-left: 6px solid #f59e0b; border-radius: var(--radius-md); box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
    <div class="card-body" style="padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
        <div style="background-color: #f59e0b; color: #1e293b; padding: 0.75rem; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path></svg>
        </div>
        <div>
            <p style="margin: 0; font-size: 1rem; font-weight: 700; font-family: 'Outfit', sans-serif; color: #ffffff !important; line-height: 1.4;">
                Standar Visual bukan ditentukan oleh ingatan Regional, tetapi oleh daftar titik pemeriksaan yang telah ditetapkan Visual Pusat.
            </p>
            <span style="font-size: 0.8rem; color: #cbd5e1; display: block; margin-top: 2px;">
                Standar Titik Pemeriksaan (100% Coverage Visual Merchandising - {{ $activeCategory->name }})
            </span>
        </div>
    </div>
</div>

<style>
.upload-overlay:hover {
    opacity: 1 !important;
}
</style>

<script>
function toggleProactiveForm(id) {
    const el = document.getElementById('proactiveForm_' + id);
    if (el) {
        const isHidden = (el.style.display === 'none' || el.style.display === '');
        el.style.display = isHidden ? 'block' : 'none';
    }
}
</script>
@endsection
