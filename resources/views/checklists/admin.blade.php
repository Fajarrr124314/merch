@extends('layouts.dashboard')

@section('title', 'Kelola Checklist VM')
@section('header_title', 'Kelola & Tinjau Checklist VM Cabang')

@section('content')
<div class="dashboard-grid">
    <!-- LEFT COLUMN: TEMPLATE TASK MANAGER -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="card">
            <div class="card-header">
                <h3>Tambah Tugas Checklist Baru</h3>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                <form action="{{ route('checklists.templates.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="task_name">Nama Tugas Checklist:</label>
                        <input type="text" name="task_name" id="task_name" class="form-control" placeholder="Contoh: Banner Promosi Depan, Hanging Mobile" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi Instruksi (Opsional):</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Jelaskan detail peletakan atau cara pemasangan..."></textarea>
                    </div>

                    <!-- Target Branch Selection -->
                    <div class="branch-target-box" style="padding: 0.75rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); margin-bottom: 1.25rem;">
                        <span class="info-label" style="display: block; margin-bottom: 0.4rem; font-weight: 700; color: var(--primary-dark);">Sasaran Cabang Toko</span>
                        <div>
                            <label style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 700; cursor: pointer; font-size: 0.85rem;">
                                <input type="checkbox" id="checkbox_all_branches" name="target_branches[]" value="all" checked onchange="toggleBranchCheckboxes(this)">
                                Terapkan ke Semua Cabang
                            </label>
                        </div>
                        <div id="branch_checkboxes_container" style="display: grid; grid-template-columns: 1fr; gap: 0.4rem; border-top: 1px solid var(--border-color); padding-top: 0.5rem; display: none; max-height: 150px; overflow-y: auto;">
                            @foreach($branches as $branch)
                                <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.8rem;">
                                    <input type="checkbox" class="branch-checkbox" name="target_branches[]" value="{{ $branch->store_name }}">
                                    {{ $branch->store_name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Tugas</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <h3>Daftar Tugas Master Checklist</h3>
            </div>
            <div class="card-body" style="padding: 1.5rem; max-height: 400px; overflow-y: auto;">
                @if($templates->isEmpty())
                    <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Belum ada tugas master yang dibuat.</p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach($templates as $template)
                            <div class="task-box-item" style="border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1rem; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; box-shadow: var(--shadow-sm); transition: transform 0.2s;">
                                <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                                    <span style="display: inline-flex; width: 24px; height: 24px; background-color: var(--primary-light); color: var(--primary); border-radius: 50%; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem; margin-top: 2px; flex-shrink: 0;">
                                        &check;
                                    </span>
                                    <div>
                                        <h4 style="font-size: 0.95rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark); margin: 0 0 0.25rem 0; line-height: 1.2;">{{ $template->task_name }}</h4>
                                        <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0; line-height: 1.4;">{{ $template->description ?: 'Tidak ada instruksi tambahan.' }}</p>
                                        
                                        <!-- Target branches info label -->
                                        @php
                                            $isAll = empty($template->target_branches) || in_array('all', $template->target_branches);
                                        @endphp
                                        <div style="margin-top: 0.5rem; font-size: 0.75rem; color: var(--primary); font-weight: 700;">
                                            Terapkan di: 
                                            @if($isAll)
                                                <span style="color: var(--success); font-weight: 700;">Semua Cabang</span>
                                            @else
                                                <span style="color: var(--text-main); font-weight: 600;">{{ implode(', ', $template->target_branches) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <form action="{{ route('checklists.templates.destroy', $template->id) }}" method="POST" onsubmit="return showConfirmModal(this, 'Hapus Tugas Checklist', 'Apakah Anda yakin ingin menghapus tugas {{ addslashes($template->task_name) }}? Master checklist ini akan dihapus dari seluruh toko.')" style="margin: 0; flex-shrink: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.25rem 0.5rem; font-size: 0.7rem; border-radius: var(--radius-sm);">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN: STORES COMPLIANCE PROGRESS & REVIEW -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="card">
            <div class="card-header">
                <h3>Kepatuhan Checklist Cabang</h3>
                @if($activeTheme)
                    <span class="badge badge-active" style="background-color: var(--primary);">Tema: {{ $activeTheme->name }}</span>
                @endif
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                @if(!$activeTheme)
                    <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Tidak ada tema aktif. Jadwalkan tema terlebih dahulu untuk memantau checklist.</p>
                @elseif(empty($storeSubmissions))
                    <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Belum ada toko cabang yang terdaftar.</p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                        @foreach($storeSubmissions as $sub)
                            <div class="checklist-branch-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1rem; display: flex; flex-direction: column; gap: 0.75rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                    <h4 style="color: var(--primary-dark); font-family: 'Outfit', sans-serif; font-size: 1.1rem; margin: 0;">{{ $sub['store']->store_name }}</h4>
                                    <span style="font-size: 0.9rem; font-weight: 700; color: var(--primary);">{{ $sub['completed_count'] }}/{{ $sub['total_count'] }} Terpenuhi ({{ $sub['percent'] }}%)</span>
                                </div>

                                <!-- Progress bar -->
                                <div style="width: 100%; height: 8px; background-color: #e2e8f0; border-radius: 4px; overflow: hidden;">
                                    <div style="width: {{ $sub['percent'] }}%; height: 100%; background-color: var(--success); border-radius: 4px;"></div>
                                </div>

                                <div style="display: flex; justify-content: flex-end; margin-top: 0.25rem;">
                                    <button class="btn btn-secondary btn-sm" onclick="viewStoreChecklistDetail({{ json_encode($sub) }}, '{{ asset('') }}')">
                                        Lihat Foto & Detail
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- STORE CHECKLIST DETAIL MODAL -->
<div id="checklistDetailModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.5); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 800px; max-height: 90vh; display: flex; flex-direction: column; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <div>
                <h3 id="modalStoreName">Detail Checklist Toko</h3>
                <p id="modalProgressText" style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px; margin-bottom: 0;"></p>
            </div>
            <button onclick="closeChecklistDetailModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="overflow-y: auto; flex: 1; padding: 1.5rem;">
            <div id="modalTasksGrid" style="display: flex; flex-direction: column; gap: 1rem;">
                <!-- Dynamically filled tasks -->
            </div>
        </div>
        <div class="card-footer" style="display: flex; justify-content: flex-end; padding: 1.25rem;">
            <button class="btn btn-secondary" onclick="closeChecklistDetailModal()">Tutup</button>
        </div>
    </div>
</div>

<!-- LIGHTBOX ZOOM MODAL -->
<div id="lightboxModal" style="display: none; position: fixed; inset: 0; background-color: rgba(0,0,0,0.9); z-index: 2000; justify-content: center; align-items: center; padding: 2rem;" onclick="closeLightbox()">
    <img id="lightboxImg" src="" alt="Zoomed VM Checklist Photo" style="max-width: 100%; max-height: 90vh; object-fit: contain; border-radius: var(--radius-md); box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
    <span style="position: absolute; top: 20px; right: 30px; color: white; font-size: 2.5rem; cursor: pointer;">&times;</span>
</div>

@endsection

@section('scripts')
<script>
    function viewStoreChecklistDetail(sub, assetBaseUrl) {
        document.getElementById('modalStoreName').textContent = 'Checklist VM: ' + sub.store.store_name;
        document.getElementById('modalProgressText').textContent = 'Kepatuhan: ' + sub.completed_count + ' dari ' + sub.total_count + ' tugas master diselesaikan (' + sub.percent + '%)';

        const grid = document.getElementById('modalTasksGrid');
        grid.innerHTML = '';

        if (sub.checklists.length === 0) {
            grid.innerHTML = '<div style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Belum ada tugas checklist yang dikerjakan oleh cabang.</div>';
        } else {
            sub.checklists.forEach(item => {
                const card = document.createElement('div');
                card.className = 'modal-task-detail-card';
                card.style.display = 'grid';
                card.style.gridTemplateColumns = '3fr 2fr';
                card.style.gap = '1.5rem';
                card.style.padding = '1.25rem';
                card.style.alignItems = 'center';

                // Left Info Box
                const leftDiv = document.createElement('div');
                leftDiv.style.display = 'flex';
                leftDiv.style.gap = '0.75rem';
                leftDiv.style.alignItems = 'flex-start';

                // Checkbox status indicator icon
                const iconDiv = document.createElement('div');
                if (item.is_completed) {
                    iconDiv.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#10b981" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/></svg>';
                } else {
                    iconDiv.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="#94a3b8" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/></svg>';
                }

                const textDiv = document.createElement('div');
                textDiv.innerHTML = `<h5 style="margin: 0 0 0.25rem 0; font-family: 'Outfit', sans-serif; font-size: 1rem; color: var(--primary-dark);">${item.template.task_name}</h5>
                                     <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">${item.template.description || 'Tidak ada deskripsi instruksi.'}</p>
                                     <span style="display: inline-block; margin-top: 0.5rem; font-size: 0.75rem; font-weight: 700; color: ${item.is_completed ? '#10b981' : '#94a3b8'};">
                                        ${item.is_completed ? 'STATUS: SELESAI' : 'STATUS: BELUM SELESAI'}
                                     </span>`;

                leftDiv.appendChild(iconDiv);
                leftDiv.appendChild(textDiv);

                // Right Photo Upload Box
                const rightDiv = document.createElement('div');
                rightDiv.className = 'modal-task-photo-box';
                rightDiv.style.display = 'flex';
                rightDiv.style.justifyContent = 'center';
                rightDiv.style.alignItems = 'center';
                rightDiv.style.height = '110px';
                rightDiv.style.borderRadius = 'var(--radius-sm)';
                rightDiv.style.overflow = 'hidden';

                if (item.photo_path) {
                    let cleanPath = item.photo_path.replace(/^(storage\/|public\/)+/i, '');
                    let imgUrl = (cleanPath.startsWith('demo/') || cleanPath.startsWith('http://') || cleanPath.startsWith('https://'))
                        ? (cleanPath.startsWith('http') ? cleanPath : assetBaseUrl + cleanPath)
                        : assetBaseUrl + 'storage/' + cleanPath;
                    rightDiv.innerHTML = `<img src="${imgUrl}" alt="Checklist Photo" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" onclick="zoomImage('${imgUrl}')">`;
                } else {
                    rightDiv.innerHTML = '<span style="font-size: 0.8rem; color: var(--text-muted); padding: 0.5rem; text-align: center;">Belum Ada Foto Unggahan</span>';
                }

                card.appendChild(leftDiv);
                card.appendChild(rightDiv);
                grid.appendChild(card);
            });
        }

        document.getElementById('checklistDetailModal').style.display = 'flex';
    }

    function closeChecklistDetailModal() {
        document.getElementById('checklistDetailModal').style.display = 'none';
    }

    function zoomImage(url) {
        document.getElementById('lightboxImg').src = url;
        document.getElementById('lightboxModal').style.display = 'flex';
    }

    function closeLightbox() {
        document.getElementById('lightboxModal').style.display = 'none';
    }

    function toggleBranchCheckboxes(allCheckbox) {
        const container = document.getElementById('branch_checkboxes_container');
        const checkboxes = document.querySelectorAll('.branch-checkbox');
        
        if (allCheckbox.checked) {
            container.style.display = 'none';
            checkboxes.forEach(cb => cb.checked = false);
        } else {
            container.style.display = 'block';
        }
    }

    // Close modal on click outside
    window.onclick = function(event) {
        const detailModal = document.getElementById('checklistDetailModal');
        const lightbox = document.getElementById('lightboxModal');
        if (event.target === detailModal) {
            closeChecklistDetailModal();
        }
        if (event.target === lightbox) {
            closeLightbox();
        }
    }
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 768px) {
        /* Reduce modal outer padding on mobile */
        #checklistDetailModal {
            padding: 1rem !important;
        }

        /* Target ONLY direct card containers inside modal tasks list */
        #modalTasksGrid > div {
            grid-template-columns: 1fr !important;
            gap: 1rem !important;
        }
        
        /* Stack task manager card templates vertically */
        .task-box-item {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.75rem !important;
        }
        
        .task-box-item form {
            align-self: flex-end;
            margin: 0 !important;
        }
        
        /* Stack header titles and badges on mobile */
        .card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .card-header .badge {
            align-self: flex-start;
            margin: 0 !important;
        }
    }
</style>
@endsection
