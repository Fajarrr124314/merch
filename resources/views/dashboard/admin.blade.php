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

<div class="dashboard-grid">
    <!-- LEFT COLUMN: ACTIVE THEME INFO -->
    <div style="display: flex; flex-direction: column;">
        <div class="card">
            <div class="card-header">
                <h3>Tema Visual Merchandising Aktif</h3>
                <a href="{{ route('themes.index') }}" class="btn btn-secondary btn-sm">Kelola Tema</a>
            </div>
            <div class="card-body">
                @if($activeThemes->isEmpty())
                    <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                        Tidak ada tema yang aktif saat ini.
                    </p>
                @else
                    @foreach($activeThemes as $theme)
                        @php
                            $imgPath = $theme->guideline_image ? (str_starts_with($theme->guideline_image, 'guidelines/') ? asset('storage/' . $theme->guideline_image) : asset($theme->guideline_image)) : null;
                        @endphp
                        
                        <div class="guideline-showcase" style="height: 220px; border-radius: var(--radius-md); overflow: hidden; position: relative; margin-bottom: 1rem;">
                            @if($imgPath)
                                <img src="{{ $imgPath }}" alt="Guideline Image" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; background-color: var(--primary); display: flex; align-items: center; justify-content: center; color: white;">Belum Ada Gambar Panduan</div>
                            @endif
                            
                            <!-- Direct Choose File Form Overlay -->
                            <div style="position: absolute; top: 15px; right: 15px; z-index: 20;">
                                <form action="{{ route('themes.quick-update-banner', $theme->id) }}" method="POST" enctype="multipart/form-data" style="margin: 0;">
                                    @csrf
                                    <label class="btn btn-primary btn-sm" style="cursor: pointer; background-color: var(--primary); border: 1px solid rgba(255,255,255,0.25); box-shadow: var(--shadow-md); font-size: 0.8rem; padding: 0.4rem 0.85rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 4px; vertical-align: middle;">
                                            <path d="M10.5 8.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                            <path d="M2 4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-1.172a2 2 0 0 1-1.414-.586l-.828-.828A2 2 0 0 0 9.172 2H6.828a2 2 0 0 0-1.414.586l-.828.828A2 2 0 0 1 3.172 4H2zm.5 2a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm9 2.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0z"/>
                                        </svg>
                                        Ganti Banner
                                        <input type="file" name="guideline_image" accept="image/*" onchange="this.form.submit()" style="display: none;">
                                    </label>
                                </form>
                            </div>
                            
                            <div class="guideline-overlay">
                                <span class="badge badge-active" style="background-color: var(--success); color: #ffffff; margin-bottom: 0.5rem;">TEMA AKTIF DI CABANG</span>
                                <h2 style="color: #ffffff; font-size: 1.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">{{ $theme->name }}</h2>
                                <p style="text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Musim: {{ $theme->season }} | Periode: {{ $theme->start_date->format('d M Y') }} - {{ $theme->end_date->format('d M Y') }}</p>
                            </div>
                        </div>

                        <!-- Active Theme Meta & Color Palette -->
                        <div style="background-color: #f8fafc; border-radius: var(--radius-md); padding: 1.25rem; border: 1px solid var(--border-color); margin-bottom: 1rem;">
                            <div class="detail-info-grid">
                                <div>
                                    <span class="info-label">Palet Warna Toko:</span>
                                    <div class="palette-swatches" style="margin-top: 0.5rem; gap: 8px;">
                                        @if($theme->color_palette)
                                            @foreach($theme->color_palette as $color)
                                                <span class="swatch" style="background-color: {{ $color }}; width: 24px; height: 24px; border-radius: 4px;" title="{{ $color }}"></span>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <span class="info-label">Deskripsi Arahan VM:</span>
                                    <p style="font-size: 0.85rem; color: var(--text-main); margin-top: 0.25rem; line-height: 1.4;">{{ $theme->description }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- CHART CARD -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3>Grafik Kepatuhan Checklist VM Cabang</h3>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                @if($chartData)
                    <div class="chart-container" style="display: flex; align-items: flex-end; justify-content: space-between; height: 180px; padding: 10px 0; border-bottom: 2px solid var(--border-color); gap: 10px; overflow-x: auto;">
                        @foreach($chartData as $data)
                            <div style="display: flex; flex-direction: column; align-items: center; flex: 1; min-width: 45px; height: 100%; justify-content: flex-end;">
                                <div style="font-size: 0.7rem; font-weight: 700; color: var(--primary); margin-bottom: 4px;">{{ $data['percent'] }}%</div>
                                
                                <!-- Bar -->
                                <div style="width: 100%; max-width: 25px; height: {{ max($data['percent'], 5) }}%; background: linear-gradient(to top, var(--primary) 0%, #3b82f6 100%); border-radius: 3px 3px 0 0; transition: height 0.3s ease;" 
                                     title="{{ $data['store_name'] }}: {{ $data['percent'] }}%"></div>
                                
                                <div style="font-size: 0.65rem; font-weight: 700; color: var(--text-muted); margin-top: 8px; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 100%;">
                                    {{ str_replace('Yogya ', '', str_replace('Toko ', '', str_replace('Griya ', '', $data['store_name']))) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="text-align: center; color: var(--text-muted); padding: 1rem 0;">Belum ada data kepatuhan.</p>
                @endif
            </div>
        </div>

        <!-- MANAGE BRANCHES CARD -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <h3>Daftar Cabang Toko</h3>
                <button class="btn btn-primary btn-sm" onclick="openAddBranchModal()">Tambah Cabang</button>
            </div>
            <div class="card-body" style="padding: 1.5rem; max-height: 400px; overflow-y: auto;">
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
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
                                <button class="btn btn-secondary btn-sm" onclick="openEditBranchModal({{ json_encode($store) }})" style="flex: 1; padding: 0.3rem 0.5rem; font-size: 0.75rem; border-radius: var(--radius-sm);">Edit</button>
                                <form action="{{ route('branches.destroy', $store->id) }}" method="POST" onsubmit="return confirm('Hapus cabang ini?')" style="margin: 0; flex: 1; display: flex;">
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
    </div>

    <!-- RIGHT COLUMN: RECENT COMPLIANCE SUBMISSIONS -->
    <div>
        <div class="card">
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
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $sub)
                                    <tr>
                                        <td>
                                            <div style="font-weight: 600; color: var(--primary-dark);">{{ $sub->store_name }}</div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);">Diajukan: {{ $sub->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td>{{ $sub->theme->name }}</td>
                                        <td>
                                            <span class="badge badge-{{ $sub->status }}">{{ $sub->status }}</span>
                                        </td>
                                        <td>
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
                    <label for="feedback">Catatan Evaluasi / Feedback:</label>
                    <textarea name="feedback" id="modalFeedback" class="form-control" placeholder="Tuliskan masukan untuk display visual di toko cabang ini... (Misal: 'Tatanan baju mannequin harus disetrika terlebih dahulu' atau 'Pencahayaan kurang fokus')"></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                    <button type="button" onclick="closeReviewModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" name="status" value="revision" class="btn btn-danger">Minta Revisi</button>
                    <button type="submit" name="status" value="approved" class="btn btn-success">Setujui Display</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
            const img = document.createElement('img');
            img.src = assetBaseUrl + 'storage/' + photoPath;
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

    function closeReviewModal() {
        document.getElementById('reviewModal').style.display = 'none';
    }

    // Branch store modal handlers
    function openAddBranchModal() {
        document.getElementById('addBranchModal').style.display = 'flex';
    }
    function closeAddBranchModal() {
        document.getElementById('addBranchModal').style.display = 'none';
    }
    function openEditBranchModal(store) {
        document.getElementById('edit_store_name').value = store.store_name;
        document.getElementById('edit_email').value = store.email;
        document.getElementById('edit_password').value = '';
        document.getElementById('editBranchForm').action = '{{ asset('') }}' + 'branches/' + store.id;
        document.getElementById('editBranchModal').style.display = 'flex';
    }
    function closeEditBranchModal() {
        document.getElementById('editBranchModal').style.display = 'none';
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

<!-- MODALS -->
<div id="addBranchModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.5); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 450px; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <h3>Tambah Cabang Toko Baru</h3>
            <button onclick="closeAddBranchModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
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

<div id="editBranchModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.5); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 450px; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <h3>Edit Cabang Toko</h3>
            <button onclick="closeEditBranchModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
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

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection
