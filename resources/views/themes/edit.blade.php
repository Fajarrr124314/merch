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
                    $imgPath = $hasImg ? (str_starts_with($theme->guideline_image, 'guidelines/') ? asset('storage/' . $theme->guideline_image) : asset($theme->guideline_image)) : '#';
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

            <!-- Target Branch Selection -->
            @php
                $isAll = empty($theme->target_branches) || in_array('all', $theme->target_branches);
                $targeted = $theme->target_branches ?? [];
            @endphp
            <div class="form-group" style="background-color: #f8fafc; border: 1px solid var(--border-color); padding: 1.25rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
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
</script>
@endsection
