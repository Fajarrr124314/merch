@extends('layouts.dashboard')

@section('title', 'Edit Tema')
@section('header_title', 'Edit Tema Visual Merchandising')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h3>Edit Tema: {{ $theme->name }}</h3>
        <a href="{{ route('themes.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('themes.update', $theme->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Tema / Campaign *</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $theme->name) }}" required>
                @error('name') <span style="color: var(--danger); font-size: 0.75rem;">{{ $message }}</span> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="season">Musim (Season) *</label>
                    <input type="text" name="season" id="season" class="form-control @error('season') is-invalid @enderror" value="{{ old('season', $theme->season) }}" required>
                    @error('season') <span style="color: var(--danger); font-size: 0.75rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="status">Status *</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="draft" {{ old('status', $theme->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $theme->status) == 'active' ? 'selected' : '' }}>Aktif (Gunakan di Toko)</option>
                        <option value="archived" {{ old('status', $theme->status) == 'archived' ? 'selected' : '' }}>Arsip</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="start_date">Tanggal Mulai *</label>
                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $theme->start_date->format('Y-m-d')) }}" required>
                    @error('start_date') <span style="color: var(--danger); font-size: 0.75rem;">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="end_date">Tanggal Selesai *</label>
                    <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $theme->end_date->format('Y-m-d')) }}" required>
                    @error('end_date') <span style="color: var(--danger); font-size: 0.75rem;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi & Arahan Display</label>
                <textarea name="description" id="description" class="form-control" placeholder="Tuliskan detail arahan visual merchandising...">{{ old('description', $theme->description) }}</textarea>
            </div>

            <!-- Palette Selector -->
            @php
                $palette = $theme->color_palette ?? ['#0f4c81', '#1d3557', '#a8dadc', '#f1faee', '#e63946'];
                // Ensure we have exactly 5 values
                while(count($palette) < 5) {
                    $palette[] = '#ffffff';
                }
            @endphp
            <div class="form-group">
                <label>Palet Warna Tema (Pilih hingga 5 warna)</label>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    @foreach($palette as $index => $color)
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 0.25rem;">
                            <input type="color" name="colors[]" value="{{ $color }}" style="width: 50px; height: 40px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); cursor: pointer;">
                            <span style="font-size: 0.7rem; color: var(--text-muted);">
                                @if($index == 0) Utama @elseif($index == 4) Kontras @else Aksen {{ $index }} @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Guideline Photo Upload Slot -->
            <div class="form-group">
                <label>Foto Panduan Visual Utama</label>
                
                @php
                    $hasImg = !empty($theme->guideline_image);
                    $imgPath = $hasImg ? picture_url($theme->guideline_image) : '#';
                @endphp

                <div class="upload-slot" id="uploadSlot" style="padding: 1.5rem; display: {{ $hasImg ? 'none' : 'block' }};">
                    <span class="upload-icon">&#8679;</span>
                    <h4>Klik atau seret file gambar panduan baru di sini</h4>
                    <p>Mendukung PNG, JPG, JPEG (Max 5MB)</p>
                    <input type="file" name="guideline_image" id="guideline_image" accept="image/*" onchange="previewImage(this)">
                </div>
                
                <div id="imagePreviewContainer" style="display: {{ $hasImg ? 'block' : 'none' }}; margin-top: 1rem; text-align: center; position: relative;">
                    <img id="preview" src="{{ $imgPath }}" alt="Preview Guideline" class="uploaded-preview-img" style="max-height: 250px; width: auto; max-width: 100%;">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removePreview()" style="position: absolute; top: 10px; right: 10px; padding: 0.25rem 0.5rem;">Ganti Gambar</button>
                </div>
            </div>

            <!-- Dynamic Photo Upload Slot Labels Config -->
            @php
                $slotLabels = $theme->photo_slot_labels ?? [];
                $slot1 = old('photo_slot_labels.slot_1', $slotLabels['slot_1'] ?? '');
                $slot2 = old('photo_slot_labels.slot_2', $slotLabels['slot_2'] ?? '');
                $slot3 = old('photo_slot_labels.slot_3', $slotLabels['slot_3'] ?? '');
                $slot4 = old('photo_slot_labels.slot_4', $slotLabels['slot_4'] ?? '');

                $extraSlots = [];
                if (is_array($slotLabels)) {
                    foreach ($slotLabels as $k => $v) {
                        if (str_starts_with($k, 'slot_')) {
                            $idx = (int) str_replace('slot_', '', $k);
                            if ($idx > 4) {
                                $extraSlots[$idx] = $v;
                            }
                        }
                    }
                }
                ksort($extraSlots);
                $maxSlotIdx = max(4, count($extraSlots) ? max(array_keys($extraSlots)) : 4);
            @endphp
            <div class="form-group" style="background-color: var(--bg-main); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color); margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem;">
                    <label style="font-weight: 700; color: var(--primary-dark); margin: 0;">
                        Pengaturan & Tambah Slot Foto Laporan Toko
                    </label>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addPhotoSlot()" style="display: inline-flex; align-items: center; gap: 4px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Slot Foto
                    </button>
                </div>
                <small style="color: var(--text-muted); display: block; margin-bottom: 1rem;">
                    Atur nama slot foto standar (Slot 1-4) atau klik <strong>+ Tambah Slot Foto</strong> untuk menambahkan slot foto tambahan (Slot 5, 6, dst.) yang disetor oleh cabang.
                </small>

                <div id="photoSlotsContainer" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label for="slot_1" style="font-size: 0.8rem; font-weight: 600;">Slot 1 Label (Kaca Depan):</label>
                        <input type="text" name="photo_slot_labels[slot_1]" id="slot_1" class="form-control" value="{{ $slot1 }}" placeholder="Default: Window Display (Display Kaca Depan)">
                    </div>
                    <div>
                        <label for="slot_2" style="font-size: 0.8rem; font-weight: 600;">Slot 2 Label (Patung/Gaya):</label>
                        <input type="text" name="photo_slot_labels[slot_2]" id="slot_2" class="form-control" value="{{ $slot2 }}" placeholder="Default: Mannequin Display (Gaya Busana Patung)">
                    </div>
                    <div>
                        <label for="slot_3" style="font-size: 0.8rem; font-weight: 600;">Slot 3 Label (Rak/Meja):</label>
                        <input type="text" name="photo_slot_labels[slot_3]" id="slot_3" class="form-control" value="{{ $slot3 }}" placeholder="Default: Shelf/Table Display (Tatanan Rak/Meja)">
                    </div>
                    <div>
                        <label for="slot_4" style="font-size: 0.8rem; font-weight: 600;">Slot 4 Label (Fokus Utama):</label>
                        <input type="text" name="photo_slot_labels[slot_4]" id="slot_4" class="form-control" value="{{ $slot4 }}" placeholder="Default: Focal Point Display (Titik Fokus Utama)">
                    </div>
                    @foreach($extraSlots as $extraIdx => $extraVal)
                        <div id="slotGroup_{{ $extraIdx }}">
                            <label for="slot_{{ $extraIdx }}" style="font-size: 0.8rem; font-weight: 600; display: flex; justify-content: space-between; align-items: center;">
                                <span>Slot {{ $extraIdx }} Label (Tambahan):</span>
                                <button type="button" onclick="removePhotoSlot({{ $extraIdx }})" style="background: none; border: none; color: var(--danger); cursor: pointer; font-size: 0.75rem; font-weight: 700;">Hapus</button>
                            </label>
                            <input type="text" name="photo_slot_labels[slot_{{ $extraIdx }}]" id="slot_{{ $extraIdx }}" class="form-control" value="{{ old('photo_slot_labels.slot_' . $extraIdx, $extraVal) }}" placeholder="Contoh: Foto Display Area Kasir / POP" required>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Target Branch Selection -->
            @php
                $isAll = empty($theme->target_branches) || in_array('all', $theme->target_branches);
                $targeted = $theme->target_branches ?? [];
            @endphp
            <div class="form-group branch-target-box" style="padding: 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border: 1px solid var(--border-color);">
                <label style="font-weight: 700; color: var(--primary-dark); display: block; margin-bottom: 0.75rem;">Sasaran Cabang Toko</label>
                
                <div style="margin-bottom: 0.75rem;">
                    <label style="display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 700; cursor: pointer;">
                        <input type="checkbox" id="checkbox_all_branches" name="target_branches[]" value="all" {{ $isAll ? 'checked' : '' }} onchange="toggleBranchCheckboxes(this)">
                        Terapkan ke Semua Cabang
                    </label>
                </div>

                <div id="branch_checkboxes_container" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem; border-top: 1px solid var(--border-color); padding-top: 0.75rem; display: {{ $isAll ? 'none' : 'grid' }};">
                    @foreach($branches as $branch)
                        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.9rem;">
                            <input type="checkbox" class="branch-checkbox" name="target_branches[]" value="{{ $branch->store_name }}" {{ (!$isAll && in_array($branch->store_name, $targeted)) ? 'checked' : '' }}>
                            {{ $branch->store_name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                <a href="{{ route('themes.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleBranchCheckboxes(allCheckbox) {
        const container = document.getElementById('branch_checkboxes_container');
        const checkboxes = document.querySelectorAll('.branch-checkbox');
        
        if (allCheckbox.checked) {
            container.style.display = 'none';
            checkboxes.forEach(cb => cb.checked = false);
        } else {
            container.style.display = 'grid';
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreviewContainer').style.display = 'block';
                document.getElementById('uploadSlot').style.display = 'none';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removePreview() {
        document.getElementById('guideline_image').value = "";
        document.getElementById('imagePreviewContainer').style.display = 'none';
        document.getElementById('uploadSlot').style.display = 'block';
    }

    let currentSlotIndex = {{ $maxSlotIdx ?? 4 }};
    function addPhotoSlot(labelValue = '') {
        currentSlotIndex++;
        const container = document.getElementById('photoSlotsContainer');
        const slotKey = 'slot_' + currentSlotIndex;
        const div = document.createElement('div');
        div.id = 'slotGroup_' + currentSlotIndex;
        div.style.position = 'relative';

        div.innerHTML = `
            <label for="${slotKey}" style="font-size: 0.8rem; font-weight: 600; display: flex; justify-content: space-between; align-items: center;">
                <span>Slot ${currentSlotIndex} Label (Tambahan):</span>
                <button type="button" onclick="removePhotoSlot(${currentSlotIndex})" style="background: none; border: none; color: var(--danger); cursor: pointer; font-size: 0.75rem; font-weight: 700;">Hapus</button>
            </label>
            <input type="text" name="photo_slot_labels[${slotKey}]" id="${slotKey}" class="form-control" value="${labelValue}" placeholder="Contoh: Foto Display Area Kasir / POP" required>
        `;
        container.appendChild(div);
    }

    function removePhotoSlot(index) {
        const el = document.getElementById('slotGroup_' + index);
        if (el) el.remove();
    }
</script>
@endsection
