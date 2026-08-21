@extends('layouts.dashboard')

@section('title', 'Kelola Tema Toko & Review Display')
@section('header_title', 'Pengelolaan Tema Toko & Review Laporan Display')

@section('content')
<!-- SECTION 1: LAPORAN DISPLAY TOKO CABANG (REVIEW & VERIFIKASI FOTO DISPLAY) -->
<div class="card" style="margin-bottom: 2rem; border-top: 4px solid var(--primary);">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.15rem 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <div>
                <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">Laporan Display Toko Cabang</h3>
                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Laporan foto display dari toko cabang yang perlu direview & diverifikasi.</p>
            </div>
        </div>
        @if(isset($pendingSubmissionsCount) && $pendingSubmissionsCount > 0)
            <span class="badge" style="background-color: #fef3c7; color: #92400e; font-weight: 800; padding: 6px 12px; font-size: 0.75rem;">
                ⚠️ {{ $pendingSubmissionsCount }} Membutuhkan Review
            </span>
        @endif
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
                                    <button onclick="openReviewModal({{ json_encode($sub) }})" class="btn btn-primary btn-sm" style="font-weight: 700;">
                                        🔍 Lihat Laporan Foto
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

<!-- SECTION 2: DAFTAR TEMA VISUAL MERCHANDISING -->
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.15rem 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9"></path>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
            </svg>
            <div>
                <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">Daftar Tema Visual Merchandising</h3>
                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Buat & kelola arahan tema VM, periode aktif, dan palet warna cabang.</p>
            </div>
        </div>
        <a href="{{ route('themes.create') }}" class="btn btn-primary btn-sm" style="font-weight: 700;">
            + Tambah Tema Baru
        </a>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($themes->isEmpty())
            <p style="text-align: center; color: var(--text-muted); padding: 3rem 0;">
                Belum ada tema yang dibuat. Silakan tambahkan tema baru.
            </p>
        @else
            <div class="custom-table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Panduan</th>
                            <th>Nama Tema & Deskripsi</th>
                            <th>Musim (Season)</th>
                            <th>Periode Aktif</th>
                            <th>Palet Warna</th>
                            <th>Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($themes as $theme)
                            <tr>
                                <td>
                                    @php
                                        $imgPath = picture_url($theme->guideline_image);
                                    @endphp
                                    @if(!empty($imgPath))
                                        <img src="{{ $imgPath }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                                    @else
                                        <div style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; background-color: var(--bg-main); border-radius: var(--radius-sm); color: var(--text-muted); font-size: 0.75rem; font-weight: 500; border: 1px dashed var(--border-color);">
                                            No Image
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--primary-dark); font-size: 1rem;">{{ $theme->name }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $theme->description }}">
                                        {{ $theme->description }}
                                    </div>
                                </td>
                                <td><span style="font-weight: 500;">{{ $theme->season }}</span></td>
                                <td>
                                    <div style="font-size: 0.85rem; font-weight: 600;">{{ $theme->start_date->format('d M Y') }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">s/d {{ $theme->end_date->format('d M Y') }}</div>
                                </td>
                                <td>
                                    <div class="palette-swatches">
                                        @if($theme->color_palette)
                                            @foreach($theme->color_palette as $color)
                                                <span class="swatch" style="background-color: {{ $color }};" title="{{ $color }}"></span>
                                            @endforeach
                                        @else
                                            <span style="font-size: 0.75rem; color: var(--text-muted);">Belum diset</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $theme->status }}">{{ $theme->status }}</span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('themes.edit', $theme->id) }}" class="btn btn-secondary btn-sm" style="padding: 0.4rem 0.6rem;">Edit</a>
                                        <form action="{{ route('themes.destroy', $theme->id) }}" method="POST" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Tema', 'Apakah Anda yakin ingin menghapus tema {{ addslashes($theme->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.4rem 0.6rem;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- REVIEW SUBMISSION FLOATING MODAL -->
<div id="reviewModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.75); backdrop-filter: blur(4px); z-index: 99999; justify-content: center; align-items: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 900px; max-height: 90vh; overflow-y: auto; margin-bottom: 0; box-shadow: var(--shadow-xl);">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%); color: white; padding: 1.25rem 1.5rem;">
            <div>
                <h3 id="modalStoreName" style="color: white; margin: 0; font-size: 1.2rem;">Review Laporan Display Toko</h3>
                <span id="modalThemeName" style="font-size: 0.85rem; opacity: 0.9;"></span>
            </div>
            <button type="button" onclick="closeReviewModal()" style="background: none; border: none; font-size: 1.75rem; color: white; cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <!-- Dynamic Photos Grid -->
            <div id="modalPhotosGrid" class="submission-review-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
            </div>

            <!-- Review Actions Form (Admin Pusat View Only / Executive Notes) -->
            <form id="reviewForm" method="POST" action="">
                @csrf
                <div class="form-group">
                    <label for="modalAdminNotes" style="font-weight: 700; font-size: 0.85rem; color: var(--primary-dark); margin-bottom: 6px; display: block;">
                        Catatan Internal Admin Pusat (Opsional):
                    </label>
                    <textarea name="admin_notes" id="modalAdminNotes" class="form-control" rows="3" placeholder="Tuliskan catatan evaluasi internal Admin Pusat jika ada..."></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                    <button type="button" onclick="closeReviewModal()" class="btn btn-secondary">Tutup</button>
                    <button type="submit" class="btn btn-primary" style="font-weight: 600;">
                        💾 Simpan Catatan Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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

    function getPictureUrl(path) {
        if (!path) return '';
        if (path.startsWith('http://') || path.startsWith('https://')) return path;
        let clean = path.replace(/^(storage\/|public\/|\/)+/i, '');
        return '{{ asset("storage") }}/' + clean;
    }

    function openReviewModal(sub) {
        document.getElementById('modalStoreName').textContent = 'Laporan Foto Display - ' + sub.store_name;
        document.getElementById('modalThemeName').textContent = 'Tema: ' + (sub.theme ? sub.theme.name : '-');
        if (document.getElementById('modalAdminNotes')) {
            document.getElementById('modalAdminNotes').value = sub.admin_notes || '';
        }

        const container = document.getElementById('modalPhotosGrid');
        container.innerHTML = '';

        // Dynamic Slot Titles from Theme Configuration
        let labels = (sub.theme && sub.theme.photo_slot_labels) ? sub.theme.photo_slot_labels : {};
        if (typeof labels === 'string') {
            try { labels = JSON.parse(labels); } catch(e) { labels = {}; }
        }

        // Base 4 slots
        let slotList = [
            { key: 'photo_window', title: '1. ' + (labels.slot_1 || 'Window Display') },
            { key: 'photo_mannequin', title: '2. ' + (labels.slot_2 || 'Mannequin Display') },
            { key: 'photo_shelf', title: '3. ' + (labels.slot_3 || 'Shelf/Table Display') },
            { key: 'photo_focal_point', title: '4. ' + (labels.slot_4 || 'Focal Point Display') }
        ];

        // Dynamic Extra slots
        let extraPhotos = sub.extra_photos || {};
        if (typeof extraPhotos === 'string') {
            try { extraPhotos = JSON.parse(extraPhotos); } catch(e) { extraPhotos = {}; }
        }

        let extraKeys = new Set();
        Object.keys(labels).forEach(k => {
            if (k.startsWith('slot_') && parseInt(k.replace('slot_', '')) > 4) {
                extraKeys.add(k);
            }
        });
        Object.keys(extraPhotos).forEach(k => {
            if (k.startsWith('slot_') && parseInt(k.replace('slot_', '')) > 4) {
                extraKeys.add(k);
            }
        });

        let sortedExtraKeys = Array.from(extraKeys).sort((a, b) => {
            return parseInt(a.replace('slot_', '')) - parseInt(b.replace('slot_', ''));
        });

        sortedExtraKeys.forEach(slotKey => {
            let slotNum = slotKey.replace('slot_', '');
            let title = slotNum + '. ' + (labels[slotKey] || ('Foto Slot ' + slotNum));
            slotList.push({
                key: slotKey,
                title: title,
                isExtra: true
            });
        });

        // Render each slot card
        slotList.forEach(slot => {
            let photoPath = slot.isExtra ? (extraPhotos[slot.key] || null) : (sub[slot.key] || null);

            let cardHtml = '<div class="review-photo-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 0.75rem; text-align: center;">';
            cardHtml += '<div class="review-photo-title" style="font-size: 0.8rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 6px;">' + slot.title + '</div>';

            if (photoPath) {
                let fullUrl = getPictureUrl(photoPath);
                let escapedTitle = slot.title.replace(/'/g, "\\'");
                cardHtml += '<a href="javascript:void(0)" onclick="openImageLightbox(\'' + fullUrl + '\', \'' + escapedTitle + '\')"><img src="' + fullUrl + '" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color); cursor: zoom-in;" title="Klik untuk perbesar foto mengambang"></a>';
            } else {
                cardHtml += '<div style="height: 160px; background-color: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem; font-style: italic;">Belum diunggah</div>';
            }
            cardHtml += '</div>';

            container.innerHTML += cardHtml;
        });

        document.getElementById('reviewForm').action = '/submissions/' + sub.id + '/review';
        document.getElementById('reviewModal').style.display = 'flex';
    }

    window.addEventListener('click', function(e) {
        const modal = document.getElementById('reviewModal');
        if (e.target === modal) {
            closeReviewModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeReviewModal();
        }
    });
</script>
@endsection
