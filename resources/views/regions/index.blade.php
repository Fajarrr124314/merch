@extends('layouts.dashboard')

@section('title', 'Kelola Wilayah Region & Cabang')
@section('header_title', 'Manajemen Wilayah Region & Pembagian Cabang Toko')

@section('content')
<!-- TOP HEADER BAR -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="margin: 0; font-size: 1.5rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
            Daftar Wilayah Region & Cabang Toko
        </h2>
        <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.9rem;">
            Kelola wilayah regional, inspector VM regional, pembagian cabang, dan penambahan akun toko baru.
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <button type="button" class="btn btn-secondary" onclick="openAddBranchModal()" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 700;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            + Tambah Cabang Toko Baru
        </button>
        <button type="button" class="btn btn-primary" onclick="openAddRegionModal()" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 700;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                <polyline points="2 17 12 22 22 17"></polyline>
                <polyline points="2 12 12 17 22 12"></polyline>
            </svg>
            + Tambah Wilayah Region Baru
        </button>
    </div>
</div>

<!-- UNASSIGNED STORES WARNING ALERT -->
@if($unassignedStores->isNotEmpty())
    <div class="alert alert-warning" style="margin-bottom: 1.5rem; background-color: #fffbe6; border: 1px solid #fde047; color: #92400e; display: flex; align-items: center; gap: 10px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <div>
            <strong>Perhatian: Ada {{ $unassignedStores->count() }} Cabang Toko Belum Memiliki Region!</strong>
            <div style="font-size: 0.85rem; margin-top: 2px;">
                Cabang: {{ $unassignedStores->pluck('store_name')->join(', ') }}. Silakan tentukan region cabang tersebut.
            </div>
        </div>
    </div>
@endif

<!-- SECTION 1: REGIONS CARDS GRID -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
    @foreach($regions as $region)
        @php
            $regionStores = $region->users->where('role', 'staff');
            $regionalInspectors = $region->users->where('role', 'regional');
        @endphp
        <div class="card" style="margin-bottom: 0; border-top: 4px solid #7c3aed; box-shadow: var(--shadow-sm);">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.15rem 1.25rem;">
                <div>
                    <span class="badge" style="background-color: #f3e8ff; color: #6b21a8; font-weight: 800; font-size: 0.7rem; margin-bottom: 4px;">
                        KODE: {{ $region->code }}
                    </span>
                    <h3 style="margin: 0; font-size: 1.15rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                        {{ $region->name }}
                    </h3>
                </div>
                <div style="display: flex; gap: 0.35rem;">
                    <button type="button" class="btn btn-sm btn-secondary" onclick="openEditRegionModal({{ $region->id }}, '{{ addslashes($region->name) }}', '{{ addslashes($region->code) }}')" title="Edit Wilayah Region" style="padding: 0.35rem 0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                    </button>
                    <form action="{{ route('regions.destroy', $region->id) }}" method="POST" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Region', 'Apakah Anda yakin ingin menghapus Region {{ addslashes($region->name) }}?')" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus Wilayah Region" style="padding: 0.35rem 0.5rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-body" style="padding: 1.15rem;">
                <!-- VM REGIONAL INSPECTOR INFO -->
                <div style="background-color: #f8fafc; padding: 0.75rem; border-radius: 6px; border: 1px solid var(--border-color); margin-bottom: 1rem;">
                    <div style="font-size: 0.75rem; font-weight: 700; color: #6d28d9; margin-bottom: 4px; display: flex; align-items: center; gap: 4px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Inspector VM Regional:
                    </div>
                    @if($regionalInspectors->isNotEmpty())
                        @foreach($regionalInspectors as $inspector)
                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--primary-dark);">
                                {{ $inspector->name }}
                                <span style="font-weight: normal; color: var(--text-muted); font-size: 0.75rem;">({{ $inspector->email }})</span>
                            </div>
                        @endforeach
                    @else
                        <span style="font-size: 0.8rem; color: var(--text-muted); font-style: italic;">Belum ada akun inspector regional.</span>
                    @endif
                </div>

                <!-- ASSIGNED STORES HEADER & LIST -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <strong style="font-size: 0.9rem; color: var(--primary-dark);">
                        Cabang Toko ({{ $regionStores->count() }} Toko):
                    </strong>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="openAssignStoresModal({{ $region->id }}, '{{ addslashes($region->name) }}', {{ json_encode($regionStores->pluck('id')->toArray()) }})" style="font-size: 0.75rem; padding: 0.25rem 0.55rem; display: inline-flex; align-items: center; gap: 4px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        Alokasi Cabang
                    </button>
                </div>

                @if($regionStores->isEmpty())
                    <div style="text-align: center; padding: 1.5rem; background-color: #f8fafc; border: 1px dashed var(--border-color); border-radius: 6px; color: var(--text-muted); font-size: 0.85rem;">
                        Belum ada cabang toko dialokasikan ke region ini.
                    </div>
                @else
                    <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; max-height: 180px; overflow-y: auto; padding: 4px;">
                        @foreach($regionStores as $st)
                            <span class="badge" style="background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 0.78rem; font-weight: 600; padding: 0.3rem 0.6rem; display: inline-flex; align-items: center; gap: 4px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                                {{ $st->store_name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>

<!-- SECTION 2: DAFTAR KESELURUHAN CABANG TOKO TABLE -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            <div>
                <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">Daftar & Manajemen Akun Cabang Toko</h3>
                <p style="margin: 2px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">Kelola nama cabang, penetapan region, serta kredensial akun staf & manager toko.</p>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-primary" onclick="openAddBranchModal()" style="font-weight: 700;">
            + Tambah Cabang Toko
        </button>
    </div>
    <div class="card-body" style="padding: 1.25rem;">
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: var(--body-bg, #f8fafc); border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 0.75rem;">Nama Cabang Toko</th>
                        <th style="padding: 0.75rem;">Wilayah Region</th>
                        <th style="padding: 0.75rem;">Akun Staf</th>
                        <th style="padding: 0.75rem;">Akun Manager</th>
                        <th style="width: 120px; text-align: center; padding: 0.75rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allStores as $store)
                        @php
                            $managerUser = \App\Models\User::where('role', 'manager')->where('store_name', $store->store_name)->first();
                        @endphp
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 0.75rem; font-weight: 700; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">
                                {{ $store->store_name }}
                            </td>
                            <td style="padding: 0.75rem;">
                                @if($store->region)
                                    <span class="badge" style="background-color: #f3e8ff; color: #6b21a8; font-weight: 700;">
                                        📍 {{ $store->region->name }}
                                    </span>
                                @else
                                    <span class="badge" style="background-color: #fef3c7; color: #92400e; font-weight: 700;">
                                        ⚠️ Belum Ada Region
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 0.75rem; font-size: 0.85rem;">
                                <div style="font-weight: 600;">{{ $store->email }}</div>
                            </td>
                            <td style="padding: 0.75rem; font-size: 0.85rem;">
                                <div style="font-weight: 600;">{{ $managerUser->email ?? 'manager.slug@merchcontrol.id' }}</div>
                            </td>
                            <td style="text-align: center; padding: 0.75rem;">
                                <div style="display: flex; justify-content: center; gap: 0.35rem;">
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="openEditBranchModal({{ $store->id }}, '{{ addslashes($store->store_name) }}', '{{ addslashes($store->email) }}', '{{ $store->region_id }}', '{{ $store->pin ?? '111111' }}')" title="Edit Cabang">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    <form action="{{ route('branches.destroy', $store->id) }}" method="POST" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Cabang Toko', 'Apakah Anda yakin ingin menghapus Cabang Toko {{ addslashes($store->store_name) }}?')" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus Cabang">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH WILAYAH REGION -->
<div class="region-modal-overlay" id="addRegionModal" style="display: none;">
    <div class="region-modal-card" style="max-width: 500px;">
        <div style="background: linear-gradient(135deg, #0f5182 0%, #1e3a8a 100%); padding: 1.25rem; color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: white; font-size: 1.15rem;">Tambah Wilayah Region Baru</h3>
            <button type="button" onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('regions.store') }}" method="POST" style="padding: 1.5rem;">
            @csrf
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Nama Region (misal: Region 5 - Pantura 3):</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Region 5 - Pantura 3" required>
            </div>
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Kode Region (misal: REG-PANTURA3):</label>
                <input type="text" name="code" class="form-control" placeholder="Contoh: REG-PANTURA3" required>
            </div>

            <hr style="margin: 1.25rem 0; border: none; border-top: 1px solid var(--border-color);">
            <div style="font-size: 0.85rem; font-weight: 700; color: #6d28d9; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Buat Akun Inspector VM Regional (Opsional):
            </div>
            
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label style="font-size: 0.8rem; margin-bottom: 0.25rem; display: block;">Nama Inspector Regional:</label>
                <input type="text" name="regional_name" class="form-control" placeholder="Contoh: VM Regional Pantura 3">
            </div>
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label style="font-size: 0.8rem; margin-bottom: 0.25rem; display: block;">Email Login Regional:</label>
                <input type="email" name="regional_email" class="form-control" placeholder="regional.pantura3@merchcontrol.id">
            </div>
            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label style="font-size: 0.8rem; margin-bottom: 0.25rem; display: block;">6-Digit PIN Regional (Default: 222222):</label>
                <input type="text" name="regional_pin" maxlength="6" value="222222" class="form-control" style="letter-spacing: 0.2em; font-weight: 700;">
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex: 2; font-weight: 700;">Simpan Region &rarr;</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT REGION -->
<div class="region-modal-overlay" id="editRegionModal" style="display: none;">
    <div class="region-modal-card" style="max-width: 450px;">
        <div style="background: linear-gradient(135deg, #0f5182 0%, #1e3a8a 100%); padding: 1.25rem; color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: white; font-size: 1.15rem;">Edit Wilayah Region</h3>
            <button type="button" onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <form id="editRegionForm" method="POST" style="padding: 1.5rem;">
            @csrf
            @method('PUT')
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Nama Region:</label>
                <input type="text" name="name" id="edit_region_name" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Kode Region:</label>
                <input type="text" name="code" id="edit_region_code" class="form-control" required>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                <button type="submit" class="btn btn-primary" style="flex: 2; font-weight: 700;">Update Region &rarr;</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ALOKASI CABANG KE REGION -->
<div class="region-modal-overlay" id="assignStoresModal" style="display: none;">
    <div class="region-modal-card" style="max-width: 600px;">
        <div style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%); padding: 1.25rem; color: white; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0; color: white; font-size: 1.15rem;">Alokasi Cabang Toko</h3>
                <span id="assignRegionTitle" style="font-size: 0.8rem; opacity: 0.9;"></span>
            </div>
            <button type="button" onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <form id="assignStoresForm" method="POST" style="padding: 1.5rem;">
            @csrf
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">
                Centang cabang toko yang ingin dimasukkan ke dalam region ini.
            </p>

            <div style="max-height: 280px; overflow-y: auto; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 6px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem; margin-bottom: 1.25rem;">
                @foreach($allStores as $store)
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; padding: 0.4rem; background-color: #f8fafc; border-radius: 4px; cursor: pointer;">
                        <input type="checkbox" name="store_ids[]" value="{{ $store->id }}" class="store-checkbox" id="store_chk_{{ $store->id }}">
                        <span>{{ $store->store_name }}</span>
                    </label>
                @endforeach
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                <button type="submit" class="btn" style="flex: 2; background-color: #7c3aed; color: white; font-weight: 700; border: none;">Simpan Pembagian Cabang &rarr;</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH CABANG TOKO BARU -->
<div class="region-modal-overlay" id="addBranchModal" style="display: none;">
    <div class="region-modal-card" style="max-width: 500px;">
        <div style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 1.25rem; color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: white; font-size: 1.15rem;">Tambah Cabang Toko Baru</h3>
            <button type="button" onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('branches.store') }}" method="POST" style="padding: 1.5rem;">
            @csrf
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Nama Cabang Toko (misal: Yogya Cilacap):</label>
                <input type="text" name="store_name" class="form-control" placeholder="Contoh: Yogya Cilacap" required>
            </div>
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Pilih Wilayah Region:</label>
                <select name="region_id" class="form-control">
                    <option value="">-- Tanpa Region --</option>
                    @foreach($regions as $reg)
                        <option value="{{ $reg->id }}">{{ $reg->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Email Login Staf Cabang:</label>
                <input type="email" name="email" class="form-control" placeholder="staff.cilacap@merchcontrol.id" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.25rem;">
                <div class="form-group">
                    <label style="font-size: 0.8rem; margin-bottom: 0.25rem; display: block;">Password Login:</label>
                    <input type="password" name="password" value="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label style="font-size: 0.8rem; margin-bottom: 0.25rem; display: block;">6-Digit PIN Staf:</label>
                    <input type="text" name="pin" maxlength="6" value="111111" class="form-control" style="letter-spacing: 0.2em; font-weight: 700;">
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                <button type="submit" class="btn btn-success" style="flex: 2; font-weight: 700;">Simpan Cabang Baru &rarr;</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT CABANG TOKO -->
<div class="region-modal-overlay" id="editBranchModal" style="display: none;">
    <div class="region-modal-card" style="max-width: 500px;">
        <div style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 1.25rem; color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: white; font-size: 1.15rem;">Edit Cabang Toko</h3>
            <button type="button" onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <form id="editBranchForm" method="POST" style="padding: 1.5rem;">
            @csrf
            @method('PUT')
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Nama Cabang Toko:</label>
                <input type="text" name="store_name" id="edit_branch_store_name" class="form-control" required>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Wilayah Region:</label>
                <select name="region_id" id="edit_branch_region_id" class="form-control">
                    <option value="">-- Tanpa Region --</option>
                    @foreach($regions as $reg)
                        <option value="{{ $reg->id }}">{{ $reg->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="font-weight: 700; font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Email Login Staf Cabang:</label>
                <input type="email" name="email" id="edit_branch_email" class="form-control" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.25rem;">
                <div class="form-group">
                    <label style="font-size: 0.8rem; margin-bottom: 0.25rem; display: block;">Password (Kosongkan jika tetap):</label>
                    <input type="password" name="password" placeholder="••••••••" class="form-control">
                </div>
                <div class="form-group">
                    <label style="font-size: 0.8rem; margin-bottom: 0.25rem; display: block;">PIN Staf:</label>
                    <input type="text" name="pin" id="edit_branch_pin" maxlength="6" class="form-control" style="letter-spacing: 0.2em; font-weight: 700;">
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem;">
                <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                <button type="submit" class="btn btn-success" style="flex: 2; font-weight: 700;">Update Cabang &rarr;</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddRegionModal() {
        closeModals();
        const modal = document.getElementById('addRegionModal');
        if (modal) modal.style.display = 'flex';
    }

    function openEditRegionModal(id, name, code) {
        closeModals();
        const form = document.getElementById('editRegionForm');
        if (form) form.action = '/regions/' + id;
        
        const nameInput = document.getElementById('edit_region_name');
        if (nameInput) nameInput.value = name;
        
        const codeInput = document.getElementById('edit_region_code');
        if (codeInput) codeInput.value = code;
        
        const modal = document.getElementById('editRegionModal');
        if (modal) modal.style.display = 'flex';
    }

    function openAssignStoresModal(id, name, assignedStoreIds) {
        closeModals();
        const form = document.getElementById('assignStoresForm');
        if (form) form.action = '/regions/' + id + '/assign-stores';
        
        const title = document.getElementById('assignRegionTitle');
        if (title) title.innerText = 'Wilayah: ' + name;
        
        // Reset all checkboxes
        document.querySelectorAll('.store-checkbox').forEach(chk => chk.checked = false);

        // Check assigned ones
        if (Array.isArray(assignedStoreIds)) {
            assignedStoreIds.forEach(storeId => {
                const chk = document.getElementById('store_chk_' + storeId);
                if (chk) chk.checked = true;
            });
        }

        const modal = document.getElementById('assignStoresModal');
        if (modal) modal.style.display = 'flex';
    }

    function openAddBranchModal() {
        closeModals();
        const modal = document.getElementById('addBranchModal');
        if (modal) modal.style.display = 'flex';
    }

    function openEditBranchModal(id, storeName, email, regionId, pin) {
        closeModals();
        const form = document.getElementById('editBranchForm');
        if (form) form.action = '/branches/' + id;
        
        const nameInput = document.getElementById('edit_branch_store_name');
        if (nameInput) nameInput.value = storeName;
        
        const emailInput = document.getElementById('edit_branch_email');
        if (emailInput) emailInput.value = email;
        
        const regionInput = document.getElementById('edit_branch_region_id');
        if (regionInput) regionInput.value = regionId || '';
        
        const pinInput = document.getElementById('edit_branch_pin');
        if (pinInput) pinInput.value = pin || '111111';

        const modal = document.getElementById('editBranchModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeModals() {
        ['addRegionModal', 'editRegionModal', 'assignStoresModal', 'addBranchModal', 'editBranchModal'].forEach(id => {
            const m = document.getElementById(id);
            if (m) m.style.display = 'none';
        });
    }

    // Close modal when clicking overlay or pressing ESC
    window.addEventListener('click', function(event) {
        if (event.target && event.target.classList.contains('region-modal-overlay')) {
            closeModals();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModals();
        }
    });
</script>
@endsection
