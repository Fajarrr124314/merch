@extends('layouts.dashboard')

@section('title', 'Review Display Region')
@section('header_title', 'Review & Audit Display Toko Region')

@section('content')
<div class="card" style="margin-bottom: 2rem; border-top: 4px solid #7c3aed;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.15rem 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <div>
                <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
                    Review Laporan Display Toko ({{ $region->name ?? 'Wilayah Region Anda' }})
                </h3>
                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">
                    Evaluasi & verifikasi foto bukti display visual dari cabang toko di bawah pengawasan region Anda.
                </p>
            </div>
        </div>
        @if(isset($pendingCount) && $pendingCount > 0)
            <span class="badge" style="background-color: #fef3c7; color: #92400e; font-weight: 800; padding: 6px 12px; font-size: 0.75rem;">
                ⚠️ {{ $pendingCount }} Membutuhkan Review
            </span>
        @endif
    </div>
    <div class="card-body" style="padding: 0;">
        @if($submissions->isEmpty())
            <div style="text-align: center; color: var(--text-muted); padding: 4rem 1rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📋</div>
                <h4 style="margin: 0 0 4px 0; color: var(--primary-dark);">Belum Ada Laporan Display</h4>
                <p style="margin: 0; font-size: 0.85rem;">Cabang toko di region ini belum mengunggah foto bukti display visual.</p>
            </div>
        @else
            <div class="custom-table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Toko / Cabang</th>
                            <th>Tema VM</th>
                            <th>Status Verifikasi</th>
                            <th>Terakhir Diperbarui</th>
                            <th style="text-align: right; padding-right: 1.5rem;">Aksi Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $sub)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--primary-dark);">{{ $sub->store_name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">Akun: {{ $sub->user->email ?? '-' }}</div>
                                </td>
                                <td>
                                    <span style="font-weight: 600;">{{ $sub->theme->name ?? '-' }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $sub->status }}">
                                        @if($sub->status === 'approved')
                                            ✅ Disetujui Regional
                                        @elseif($sub->status === 'revision')
                                            ⚠️ Perlu Revisi Cabang
                                        @else
                                            ⏳ Menunggu Review
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <div style="font-size: 0.8rem; font-weight: 600;">{{ $sub->updated_at->translatedFormat('d M Y, H:i') }} WIB</div>
                                </td>
                                <td style="text-align: right; padding-right: 1.5rem;">
                                    <button onclick="openReviewModal({{ json_encode($sub) }})" class="btn btn-primary btn-sm" style="font-weight: 700;">
                                        🔍 Audit & Review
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

<!-- REVIEW SUBMISSION FLOATING MODAL UNTUK REGIONAL -->
<div id="reviewModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.75); backdrop-filter: blur(4px); z-index: 99999; justify-content: center; align-items: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 900px; max-height: 90vh; overflow-y: auto; margin-bottom: 0; box-shadow: var(--shadow-xl);">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, #6d28d9 0%, #7c3aed 100%); color: white; padding: 1.25rem 1.5rem;">
            <div>
                <h3 id="modalStoreName" style="color: white; margin: 0; font-size: 1.2rem;">Audit Display Toko</h3>
                <span id="modalThemeName" style="font-size: 0.85rem; opacity: 0.9;"></span>
            </div>
            <button type="button" onclick="closeReviewModal()" style="background: none; border: none; font-size: 1.75rem; color: white; cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <!-- Dynamic Photos Grid -->
            <div id="modalPhotosGrid" class="submission-review-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
            </div>

            <!-- Review Actions Form -->
            <form id="reviewForm" method="POST" action="">
                @csrf
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">
                        Setiap temuan wajib disertai rekomendasi tindakan teknis:
                    </label>
                    <div class="tech-recom-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 0.6rem;">
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('1. Repair', this, 'modalFeedback')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            <span>1. Repair</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('2. Replace', this, 'modalFeedback')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                            <span>2. Replace</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('3. Repaint', this, 'modalFeedback')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 11-8-8-8.6 8.6a2 2 0 0 0 0 2.8l5.2 5.2c.8.8 2 .8 2.8 0L19 11Z"/><path d="m5 2 5 5"/><path d="M2 13h15"/><path d="M22 20a2 2 0 1 1-4 0c0-1.6 1.7-2.4 2-4 .3 1.6 2 2.4 2 4Z"/></svg>
                            <span>3. Repaint</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('4. Relokasi', this, 'modalFeedback')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>4. Relokasi</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('5. Order Baru', this, 'modalFeedback')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                            <span>5. Order Baru</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('6. Remove', this, 'modalFeedback')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            <span>6. Remove</span>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="modalFeedback" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-weight: 700; font-size: 0.85rem; color: var(--primary-dark);">Catatan Audit / Feedback VM Regional:</span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">Klik masukan cepat di bawah:</span>
                    </label>

                    <!-- Quick Preset Feedback Badges -->
                    <div style="margin-bottom: 10px; display: flex; gap: 6px; flex-wrap: wrap;">
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Mannequin kurang rapi, tolong disetrika/dirapikan.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            Mannequin Kurang Rapi
                        </button>
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Pencahayaan display kurang terang/fokus.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            Pencahayaan Kurang
                        </button>
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Posisi penataan window display miring/kurang simetris.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            Window Miring
                        </button>
                        <button type="button" class="badge quick-preset-btn" onclick="appendPresetFeedback('Foto buram/gelap, tolong upload foto terbaru dari galeri.')" style="cursor: pointer; background: #fffbeb; color: #b45309; border: 1px solid #fde68a; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            Foto Buram/Gelap
                        </button>
                        <button type="button" class="badge quick-preset-btn-success" onclick="appendPresetFeedback('Penataan display sangat rapi dan sesuai dengan arahan VM!')" style="cursor: pointer; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; font-size: 0.75rem; padding: 5px 10px; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            Sesuai Standar
                        </button>
                    </div>

                    <textarea name="feedback" id="modalFeedback" class="form-control" rows="3" placeholder="Tuliskan masukan untuk display visual di toko cabang ini... atau klik salah satu masukan cepat di atas."></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                    <button type="button" onclick="closeReviewModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" name="status" value="revision" class="btn" style="background-color: #d97706; color: white; border: none; font-weight: 600;">
                        ⚠️ Minta Revisi Foto
                    </button>
                    <button type="submit" name="status" value="approved" class="btn btn-success" style="font-weight: 600;">
                        ✅ Setujui Display (Kirim ke Pusat)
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
        document.getElementById('modalStoreName').textContent = 'Audit Display - ' + sub.store_name;
        document.getElementById('modalThemeName').textContent = 'Tema: ' + (sub.theme ? sub.theme.name : '-');
        document.getElementById('modalFeedback').value = sub.feedback || '';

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
