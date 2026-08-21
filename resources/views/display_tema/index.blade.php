@extends('layouts.dashboard')

@section('title', 'Display Tema Toko')
@section('header_title', 'Panduan & Kepatuhan Display Tema Toko')

@section('content')
<!-- HERO SHOWCASE: TEMA AKTIF -->
@if(isset($activeTheme) && $activeTheme)
<div class="card" style="margin-bottom: 2rem; border-top: 4px solid var(--primary);">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem;">
        <div>
            <span class="badge badge-active" style="font-size: 0.75rem; font-weight: 700;">TEMA TANGGUNG JAWAB CABANG</span>
            <h3 style="margin: 4px 0 0 0; font-size: 1.4rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
                {{ $activeTheme->name }}
            </h3>
        </div>
        <div style="text-align: right;">
            <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Periode Aktif:</span>
            <div style="font-size: 0.9rem; font-weight: 700; color: var(--primary);">
                {{ $activeTheme->start_date->format('d M Y') }} - {{ $activeTheme->end_date->format('d M Y') }}
            </div>
        </div>
    </div>
    <div class="card-body" style="padding: 1.5rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; align-items: start;">
            <!-- Guideline Image -->
            <div>
                @php $imgPath = picture_url($activeTheme->guideline_image); @endphp
                @if(!empty($imgPath))
                    <a href="{{ $imgPath }}" target="_blank" title="Klik untuk perbesar panduan">
                        <img src="{{ $imgPath }}" alt="{{ $activeTheme->name }}" style="width: 100%; max-height: 280px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                    </a>
                @else
                    <div style="height: 220px; background-color: var(--bg-main); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--text-muted); border: 1px dashed var(--border-color);">
                        Panduan foto visual tidak diunggah
                    </div>
                @endif
            </div>

            <!-- Details & Color Palette -->
            <div>
                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">MUSIM / SEASON</div>
                    <div style="font-size: 1.1rem; font-weight: 700; color: var(--primary-dark);">{{ $activeTheme->season }}</div>
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <div style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">PALET WARNA UTAMA</div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @if($activeTheme->color_palette)
                            @foreach($activeTheme->color_palette as $color)
                                <div style="display: flex; align-items: center; gap: 6px; background-color: #f8fafc; border: 1px solid var(--border-color); padding: 4px 10px; border-radius: 20px;">
                                    <span style="width: 14px; height: 14px; border-radius: 50%; background-color: {{ $color }}; display: inline-block; border: 1px solid rgba(0,0,0,0.1);"></span>
                                    <span style="font-size: 0.8rem; font-weight: 700; color: var(--primary-dark);">{{ $color }}</span>
                                </div>
                            @endforeach
                        @else
                            <span style="font-size: 0.85rem; color: var(--text-muted);">Belum ditentukan</span>
                        @endif
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">DESKRIPSI & ARAHAN VM PUSAT</div>
                    <p style="margin: 0; font-size: 0.9rem; color: var(--text-main); line-height: 1.5; white-space: pre-line;">{{ $activeTheme->description }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- FORM UNGGAH FOTO BUKTI KEPATUHAN DISPLAY -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
            📸 Laporan Display Toko Cabang
        </h3>
        @if($submission && !Auth::user()->isManager())
            <form action="{{ route('submissions.destroy', $submission->id) }}" method="POST" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Laporan', 'Apakah Anda yakin ingin menghapus seluruh laporan foto display toko ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" style="font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    Hapus Seluruh Laporan
                </button>
            </form>
        @endif
    </div>
    <div class="card-body">
        @php
            $slotLabels = $activeTheme ? ($activeTheme->photo_slot_labels ?? []) : [];
            $extraSlots = [];
            if (is_array($slotLabels)) {
                foreach ($slotLabels as $k => $v) {
                    if (str_starts_with($k, 'slot_')) {
                        $idx = (int) str_replace('slot_', '', $k);
                        if ($idx > 4 && !empty($v)) {
                            $extraSlots[$idx] = $v;
                        }
                    }
                }
            }
            ksort($extraSlots);
            $extraPhotos = $submission ? ($submission->extra_photos ?? []) : [];

            $lbl1 = $activeTheme ? $activeTheme->getSlotLabel(1, 'Window Display') : 'Window Display';
            $lbl2 = $activeTheme ? $activeTheme->getSlotLabel(2, 'Mannequin Display') : 'Mannequin Display';
            $lbl3 = $activeTheme ? $activeTheme->getSlotLabel(3, 'Shelf/Table Display') : 'Shelf/Table Display';
            $lbl4 = $activeTheme ? $activeTheme->getSlotLabel(4, 'Focal Point Display') : 'Focal Point Display';
        @endphp

        @if($submission)
            <!-- SUBMISSION STATUS BOX -->
            @if($submission->status === 'approved')
                <div class="alert alert-success" style="margin-bottom: 2rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    <div>
                        <strong>Display Disetujui!</strong> Visual display toko Anda telah memenuhi standar kepatuhan VM Pusat.
                        @if($submission->feedback)
                            <div style="margin-top: 0.5rem; font-style: italic; font-size: 0.85rem;">Catatan Admin: "{{ $submission->feedback }}"</div>
                        @endif
                    </div>
                </div>
            @elseif($submission->status === 'revision')
                <div class="alert alert-error" style="margin-bottom: 2rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--warning);"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <div>
                        <strong>Perlu Revisi!</strong> Admin meminta penyesuaian pada display visual toko Anda.
                        @if($submission->feedback)
                            <div style="margin-top: 0.5rem; font-weight: 600; font-size: 0.9rem;">Catatan Revisi: "{{ $submission->feedback }}"</div>
                        @endif
                        <div style="margin-top: 0.5rem; font-size: 0.8rem;">Silakan perbaiki foto yang diminta, lalu unggah foto terbaru di bawah.</div>
                    </div>
                </div>
            @else
                <div class="alert alert-info" style="margin-bottom: 2rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <div>
                        <strong>Laporan Menunggu Review.</strong> Foto display Anda telah dikirim dan sedang dievaluasi oleh tim VM Pusat.
                        @if($submission->feedback)
                            <div style="margin-top: 0.5rem; font-style: italic; font-size: 0.85rem;">Feedback sebelumnya: "{{ $submission->feedback }}"</div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- SHOW CURRENT PHOTOS & TIMESTAMP -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
                <h4 style="font-size: 1rem; color: var(--primary-dark); margin: 0;">Foto Display Terkirim</h4>
                <span class="badge" style="background-color: #f1f5f9; color: #475569; font-size: 0.75rem; border: 1px solid #cbd5e1;">
                    ⏱️ Diperbarui: {{ \Carbon\Carbon::parse($submission->updated_at)->translatedFormat('d M Y, H:i') }} WIB
                </span>
            </div>
            <div class="submission-review-grid" style="margin-bottom: 2.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem;">
                
                <!-- SLOT 1 -->
                <div class="review-photo-card" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: 10px; padding: 0.85rem; text-align: center; position: relative;">
                    <div class="review-photo-title" style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">1. {{ $lbl1 }}</div>
                    @if($submission->photo_window)
                        <div style="position: relative;">
                            <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($submission->photo_window) }}', '1. {{ addslashes($lbl1) }}')">
                                <img src="{{ picture_url($submission->photo_window) }}" alt="{{ $lbl1 }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                            </a>
                            @if(!Auth::user()->isManager())
                                <form action="{{ route('submissions.photo.destroy', [$submission->id, 'photo_window']) }}" method="POST" style="position: absolute; top: 6px; right: 6px;" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Foto', 'Apakah Anda yakin ingin menghapus foto {{ addslashes($lbl1) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px; font-size: 0.7rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" title="Hapus foto ini">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div style="height: 160px; background-color: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem; font-style: italic; border: 1px dashed #cbd5e1;">Belum diunggah</div>
                    @endif
                </div>

                <!-- SLOT 2 -->
                <div class="review-photo-card" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: 10px; padding: 0.85rem; text-align: center; position: relative;">
                    <div class="review-photo-title" style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">2. {{ $lbl2 }}</div>
                    @if($submission->photo_mannequin)
                        <div style="position: relative;">
                            <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($submission->photo_mannequin) }}', '2. {{ addslashes($lbl2) }}')">
                                <img src="{{ picture_url($submission->photo_mannequin) }}" alt="{{ $lbl2 }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                            </a>
                            @if(!Auth::user()->isManager())
                                <form action="{{ route('submissions.photo.destroy', [$submission->id, 'photo_mannequin']) }}" method="POST" style="position: absolute; top: 6px; right: 6px;" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Foto', 'Apakah Anda yakin ingin menghapus foto {{ addslashes($lbl2) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px; font-size: 0.7rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" title="Hapus foto ini">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div style="height: 160px; background-color: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem; font-style: italic; border: 1px dashed #cbd5e1;">Belum diunggah</div>
                    @endif
                </div>

                <!-- SLOT 3 -->
                <div class="review-photo-card" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: 10px; padding: 0.85rem; text-align: center; position: relative;">
                    <div class="review-photo-title" style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">3. {{ $lbl3 }}</div>
                    @if($submission->photo_shelf)
                        <div style="position: relative;">
                            <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($submission->photo_shelf) }}', '3. {{ addslashes($lbl3) }}')">
                                <img src="{{ picture_url($submission->photo_shelf) }}" alt="{{ $lbl3 }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                            </a>
                            @if(!Auth::user()->isManager())
                                <form action="{{ route('submissions.photo.destroy', [$submission->id, 'photo_shelf']) }}" method="POST" style="position: absolute; top: 6px; right: 6px;" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Foto', 'Apakah Anda yakin ingin menghapus foto {{ addslashes($lbl3) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px; font-size: 0.7rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" title="Hapus foto ini">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div style="height: 160px; background-color: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem; font-style: italic; border: 1px dashed #cbd5e1;">Belum diunggah</div>
                    @endif
                </div>

                <!-- SLOT 4 -->
                <div class="review-photo-card" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: 10px; padding: 0.85rem; text-align: center; position: relative;">
                    <div class="review-photo-title" style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">4. {{ $lbl4 }}</div>
                    @if($submission->photo_focal_point)
                        <div style="position: relative;">
                            <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($submission->photo_focal_point) }}', '4. {{ addslashes($lbl4) }}')">
                                <img src="{{ picture_url($submission->photo_focal_point) }}" alt="{{ $lbl4 }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                            </a>
                            @if(!Auth::user()->isManager())
                                <form action="{{ route('submissions.photo.destroy', [$submission->id, 'photo_focal_point']) }}" method="POST" style="position: absolute; top: 6px; right: 6px;" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Foto', 'Apakah Anda yakin ingin menghapus foto {{ addslashes($lbl4) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px; font-size: 0.7rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" title="Hapus foto ini">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div style="height: 160px; background-color: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem; font-style: italic; border: 1px dashed #cbd5e1;">Belum diunggah</div>
                    @endif
                </div>

                <!-- EXTRA DYNAMIC SLOTS -->
                @foreach($extraSlots as $exIdx => $exLabel)
                    @php
                        $exPhotoPath = $extraPhotos['slot_' . $exIdx] ?? null;
                    @endphp
                    <div class="review-photo-card" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: 10px; padding: 0.85rem; text-align: center; position: relative;">
                        <div class="review-photo-title" style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">{{ $exIdx }}. {{ $exLabel }}</div>
                        @if($exPhotoPath)
                            <div style="position: relative;">
                                <a href="javascript:void(0)" onclick="openImageLightbox('{{ picture_url($exPhotoPath) }}', '{{ $exIdx }}. {{ addslashes($exLabel) }}')">
                                    <img src="{{ picture_url($exPhotoPath) }}" alt="{{ $exLabel }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px; cursor: zoom-in;" title="Klik untuk perbesar foto mengambang">
                                </a>
                                @if(!Auth::user()->isManager())
                                    <form action="{{ route('submissions.photo.destroy', [$submission->id, 'slot_' . $exIdx]) }}" method="POST" style="position: absolute; top: 6px; right: 6px;" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Foto', 'Apakah Anda yakin ingin menghapus foto {{ addslashes($exLabel) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px; font-size: 0.7rem; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" title="Hapus foto ini">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <div style="height: 160px; background-color: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem; font-style: italic; border: 1px dashed #cbd5e1;">Belum diunggah</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- UPLOAD / RE-UPLOAD FORM (Read-only if Manager) -->
        @if(Auth::user()->isManager())
            <div style="background-color: #fffbe6; padding: 1.25rem; border-radius: 8px; border: 1px solid #fde047; margin-top: 1rem; text-align: center;">
                <span style="font-size: 0.9rem; font-weight: 700; color: #d97706;">
                    👁️ Mode Monitoring Manager Toko (Read-Only): Laporan display dikelola & diunggah oleh Staf VM Toko.
                </span>
            </div>
        @else
            @php
                $fullLbl1 = $activeTheme ? $activeTheme->getSlotLabel(1, 'Window Display (Display Kaca Depan)') : 'Window Display (Display Kaca Depan)';
                $fullLbl2 = $activeTheme ? $activeTheme->getSlotLabel(2, 'Mannequin Display (Gaya Busana Patung)') : 'Mannequin Display (Gaya Busana Patung)';
                $fullLbl3 = $activeTheme ? $activeTheme->getSlotLabel(3, 'Shelf/Table Display (Tatanan Rak/Meja)') : 'Shelf/Table Display (Tatanan Rak/Meja)';
                $fullLbl4 = $activeTheme ? $activeTheme->getSlotLabel(4, 'Focal Point Display (Titik Fokus Utama)') : 'Focal Point Display (Titik Fokus Utama)';
            @endphp
            <div style="border-top: 2px dashed var(--border-color); padding-top: 1.5rem; margin-top: 1rem;">
                <h4 style="font-size: 1.1rem; color: var(--primary-dark); margin-bottom: 1.25rem;">
                    {{ $submission ? '✏️ Kirim Ulang / Edit Foto Display Toko' : '📤 Unggah Foto Bukti Kepatuhan Display' }}
                </h4>
                
                <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="theme_id" value="{{ $activeTheme->id ?? 1 }}">

                    <div class="upload-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; margin-bottom: 1.5rem;">
                        <!-- SLOT 1 -->
                        <div class="review-photo-card" style="background-color: #ffffff; border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem;">
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">1. {{ $fullLbl1 }}</div>
                            <div class="upload-slot" id="slotWindow" style="border: 2px dashed #cbd5e1; border-radius: 8px; background-color: #fafbfc; padding: 1.5rem 1rem; text-align: center; cursor: pointer; position: relative;">
                                <span style="font-size: 2rem; color: var(--text-muted);">&#8679;</span>
                                <h4 style="margin: 6px 0 2px 0; font-size: 0.9rem;">Pilih Foto Slot 1</h4>
                                <p style="margin: 0; font-size: 0.75rem; color: var(--text-muted);">Klik untuk memilih / ganti file</p>
                                <input type="file" name="photo_window" accept="image/*" onchange="previewSlot(this, 'previewWindow', 'slotWindow')" style="position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;">
                            </div>
                            <div id="previewWindowContainer" style="display: none; position: relative;">
                                <img id="previewWindow" src="#" alt="Slot 1 Preview" style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_window', 'previewWindowContainer', 'slotWindow')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Batal</button>
                            </div>
                        </div>

                        <!-- SLOT 2 -->
                        <div class="review-photo-card" style="background-color: #ffffff; border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem;">
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">2. {{ $fullLbl2 }}</div>
                            <div class="upload-slot" id="slotMannequin" style="border: 2px dashed #cbd5e1; border-radius: 8px; background-color: #fafbfc; padding: 1.5rem 1rem; text-align: center; cursor: pointer; position: relative;">
                                <span style="font-size: 2rem; color: var(--text-muted);">&#8679;</span>
                                <h4 style="margin: 6px 0 2px 0; font-size: 0.9rem;">Pilih Foto Slot 2</h4>
                                <p style="margin: 0; font-size: 0.75rem; color: var(--text-muted);">Klik untuk memilih / ganti file</p>
                                <input type="file" name="photo_mannequin" accept="image/*" onchange="previewSlot(this, 'previewMannequin', 'slotMannequin')" style="position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;">
                            </div>
                            <div id="previewMannequinContainer" style="display: none; position: relative;">
                                <img id="previewMannequin" src="#" alt="Slot 2 Preview" style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_mannequin', 'previewMannequinContainer', 'slotMannequin')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Batal</button>
                            </div>
                        </div>

                        <!-- SLOT 3 -->
                        <div class="review-photo-card" style="background-color: #ffffff; border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem;">
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">3. {{ $fullLbl3 }}</div>
                            <div class="upload-slot" id="slotShelf" style="border: 2px dashed #cbd5e1; border-radius: 8px; background-color: #fafbfc; padding: 1.5rem 1rem; text-align: center; cursor: pointer; position: relative;">
                                <span style="font-size: 2rem; color: var(--text-muted);">&#8679;</span>
                                <h4 style="margin: 6px 0 2px 0; font-size: 0.9rem;">Pilih Foto Slot 3</h4>
                                <p style="margin: 0; font-size: 0.75rem; color: var(--text-muted);">Klik untuk memilih / ganti file</p>
                                <input type="file" name="photo_shelf" accept="image/*" onchange="previewSlot(this, 'previewShelf', 'slotShelf')" style="position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;">
                            </div>
                            <div id="previewShelfContainer" style="display: none; position: relative;">
                                <img id="previewShelf" src="#" alt="Slot 3 Preview" style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_shelf', 'previewShelfContainer', 'slotShelf')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Batal</button>
                            </div>
                        </div>

                        <!-- SLOT 4 -->
                        <div class="review-photo-card" style="background-color: #ffffff; border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem;">
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">4. {{ $fullLbl4 }}</div>
                            <div class="upload-slot" id="slotFocalPoint" style="border: 2px dashed #cbd5e1; border-radius: 8px; background-color: #fafbfc; padding: 1.5rem 1rem; text-align: center; cursor: pointer; position: relative;">
                                <span style="font-size: 2rem; color: var(--text-muted);">&#8679;</span>
                                <h4 style="margin: 6px 0 2px 0; font-size: 0.9rem;">Pilih Foto Slot 4</h4>
                                <p style="margin: 0; font-size: 0.75rem; color: var(--text-muted);">Klik untuk memilih / ganti file</p>
                                <input type="file" name="photo_focal_point" accept="image/*" onchange="previewSlot(this, 'previewFocalPoint', 'slotFocalPoint')" style="position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;">
                            </div>
                            <div id="previewFocalPointContainer" style="display: none; position: relative;">
                                <img id="previewFocalPoint" src="#" alt="Slot 4 Preview" style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('photo_focal_point', 'previewFocalPointContainer', 'slotFocalPoint')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Batal</button>
                            </div>
                        </div>

                        <!-- EXTRA DYNAMIC SLOTS -->
                        @foreach($extraSlots as $exIdx => $exLabel)
                            <div class="review-photo-card" style="background-color: #ffffff; border: 1px solid var(--border-color); border-radius: 8px; padding: 1rem;">
                                <div style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 8px;">{{ $exIdx }}. {{ $exLabel }}</div>
                                <div class="upload-slot" id="slotExtra_{{ $exIdx }}" style="border: 2px dashed #cbd5e1; border-radius: 8px; background-color: #fafbfc; padding: 1.5rem 1rem; text-align: center; cursor: pointer; position: relative;">
                                    <span style="font-size: 2rem; color: var(--text-muted);">&#8679;</span>
                                    <h4 style="margin: 6px 0 2px 0; font-size: 0.9rem;">Pilih Foto Slot {{ $exIdx }}</h4>
                                    <p style="margin: 0; font-size: 0.75rem; color: var(--text-muted);">Klik untuk memilih / ganti file</p>
                                    <input type="file" name="extra_photos[slot_{{ $exIdx }}]" accept="image/*" onchange="previewSlot(this, 'previewExtra_{{ $exIdx }}', 'slotExtra_{{ $exIdx }}')" style="position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;">
                                </div>
                                <div id="previewExtra_{{ $exIdx }}Container" style="display: none; position: relative;">
                                    <img id="previewExtra_{{ $exIdx }}" src="#" alt="Slot {{ $exIdx }} Preview" style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px;">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeSlotPreview('extra_photos[slot_{{ $exIdx }}]', 'previewExtra_{{ $exIdx }}Container', 'slotExtra_{{ $exIdx }}')" style="position: absolute; top: 8px; right: 8px; padding: 2px 6px; font-size: 0.75rem;">Batal</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn btn-primary" style="font-weight: 700; padding: 0.65rem 1.75rem;">
                            📤 {{ $submission ? 'Simpan & Kirim Ulang Perubahan' : 'Kirim Laporan Display Toko' }}
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>

<script>
    function previewSlot(input, imgId, slotId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(imgId).src = e.target.result;
                document.getElementById(slotId).style.display = 'none';
                document.getElementById(imgId + 'Container').style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeSlotPreview(inputName, containerId, slotId) {
        const input = document.querySelector('input[name="' + inputName + '"]');
        if (input) input.value = '';
        document.getElementById(containerId).style.display = 'none';
        document.getElementById(slotId).style.display = 'block';
    }
</script>
@endsection
