@extends('layouts.dashboard')

@section('title', $isAdmin ? 'Kelola Props & Fixtures VM' : 'Inventaris Props Toko')
@section('header_title', $isAdmin ? 'Kelola Props Display' : 'Inventaris Props Toko')

@section('content')
<div style="margin-bottom: 2rem;">
    <!-- HEADER TITLE & METRICS BANNER -->
    <div class="card props-header-banner" style="margin-bottom: 1.5rem;">
        <div class="card-body" style="padding: 1.75rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 0.5rem;">
                        <div class="props-header-icon-box" style="padding: 8px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                <line x1="12" y1="22.08" x2="12" y2="12"></line>
                            </svg>
                        </div>
                        <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800; font-family: 'Outfit', sans-serif;">
                            {{ $isAdmin ? 'Kelola Props & Fixtures Display' : 'Inventaris Props Display Toko' }}
                        </h1>
                    </div>
                    <p class="props-header-subtitle" style="margin: 0; font-size: 0.95rem; max-width: 680px;">
                        {{ $isAdmin ? 'Kelola master daftar props display, alokasikan unit, dan pantaurekapitulasi status stok fisik 9 toko cabang.' : 'Pencatatan dan penghitungan stok fisik inventaris alat display (Fixtures & POSM) di cabang toko Anda.' }}
                    </p>
                </div>

                @if($isAdmin)
                <button type="button" class="btn btn-primary" onclick="openModal('modalAddProp')" style="display: inline-flex; align-items: center; gap: 8px; padding: 0.65rem 1.25rem; font-weight: 700;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Tambah Master Prop
                </button>
                @endif
            </div>

            <!-- MINI METRIC CARDS -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
                @if($isAdmin)
                <div class="props-metric-card" style="padding: 1rem; border-radius: var(--radius-md);">
                    <span style="font-size: 0.75rem; display: block; font-weight: 600; text-transform: uppercase;">Status 9 Cabang Toko</span>
                    <strong style="font-size: 1.3rem; font-family: 'Outfit', sans-serif;"><span class="stat-info" style="font-weight: 800;">{{ $filledStoreCount }}</span> <span class="stat-unit">Sudah</span> / <span class="stat-damaged" style="font-weight: 800;">{{ $unfilledStoreCount }}</span> <span class="stat-unit">Belum</span></strong>
                </div>
                <div class="props-metric-card" style="padding: 1rem; border-radius: var(--radius-md);">
                    <span style="font-size: 0.75rem; display: block; font-weight: 600; text-transform: uppercase;">Master Props Terdaftar</span>
                    <strong style="font-size: 1.3rem; font-family: 'Outfit', sans-serif;">{{ $props->count() }} <span class="stat-unit">Jenis</span></strong>
                </div>
                <div class="props-metric-card" style="padding: 1rem; border-radius: var(--radius-md);">
                    <span style="font-size: 0.75rem; display: block; font-weight: 600; text-transform: uppercase;">Total Fisik Baik</span>
                    <strong style="font-size: 1.3rem; font-family: 'Outfit', sans-serif;" class="stat-good">{{ $totalGoodCount }} <span class="stat-unit">Unit</span></strong>
                </div>
                <div class="props-metric-card" style="padding: 1rem; border-radius: var(--radius-md);">
                    <span style="font-size: 0.75rem; display: block; font-weight: 600; text-transform: uppercase;">Perlu Perbaikan / Rusak</span>
                    <strong style="font-size: 1.3rem; font-family: 'Outfit', sans-serif;" class="stat-damaged">{{ $totalDamagedCount }} <span class="stat-unit">Unit</span></strong>
                </div>
                @else
                @php
                    $myGoodTotal = $myInventories->sum('good_condition');
                    $myDamagedTotal = $myInventories->sum('damaged_condition');
                @endphp
                <div class="props-metric-card" style="padding: 1rem; border-radius: var(--radius-md);">
                    <span style="font-size: 0.75rem; display: block; font-weight: 600; text-transform: uppercase;">Master Props Terdaftar</span>
                    <strong style="font-size: 1.4rem; font-family: 'Outfit', sans-serif;" class="stat-info">{{ $props->count() }} <span class="stat-unit">Jenis</span></strong>
                </div>
                <div class="props-metric-card" style="padding: 1rem; border-radius: var(--radius-md);">
                    <span style="font-size: 0.75rem; display: block; font-weight: 600; text-transform: uppercase;">Stok Baik Toko Anda</span>
                    <strong style="font-size: 1.4rem; font-family: 'Outfit', sans-serif;" class="stat-good">{{ $myGoodTotal }} <span class="stat-unit">Unit</span></strong>
                </div>
                <div class="props-metric-card" style="padding: 1rem; border-radius: var(--radius-md);">
                    <span style="font-size: 0.75rem; display: block; font-weight: 600; text-transform: uppercase;">Rusak / Perlu Perbaikan</span>
                    <strong style="font-size: 1.4rem; font-family: 'Outfit', sans-serif;" class="stat-damaged">{{ $myDamagedTotal }} <span class="stat-unit">Unit</span></strong>
                </div>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 1.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <div><strong>Berhasil!</strong> {{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error" style="margin-bottom: 1.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <div><strong>Gagal!</strong> {{ session('error') }}</div>
        </div>
    @endif

    <!-- MAIN CONTENT VIEW -->
    @if($isAdmin)
        <!-- ADMIN TABS & MANAGEMENT VIEW -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                    <button type="button" class="btn btn-sm prop-tab-btn active" id="btnTabOverview" onclick="switchPropTab('overview')">
                        🏛️ Status 9 Cabang Toko
                    </button>
                    <button type="button" class="btn btn-sm prop-tab-btn" id="btnTabRekap" onclick="switchPropTab('rekap')">
                        📊 Rekap Rincian Per Toko
                    </button>
                    <button type="button" class="btn btn-sm prop-tab-btn" id="btnTabMaster" onclick="switchPropTab('master')">
                        📦 Master Kelola Daftar Props ({{ $props->count() }})
                    </button>
                </div>
            </div>

            <div class="card-body" style="padding: 1.25rem;">
                <!-- TAB 1: OVERVIEW STATUS 9 CABANG TOKO -->
                <div id="tabContentOverviewStores">
                    <div style="margin-bottom: 1rem; font-size: 0.9rem; color: var(--text-muted);">
                        Pantau status pengisian inventaris fisik props display dari <strong>{{ $stores->count() }} cabang toko</strong> secara real-time:
                    </div>

                    <div class="custom-table-container">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Cabang Toko</th>
                                    <th style="text-align: center;">Status Inventaris</th>
                                    <th style="text-align: center;">Waktu Update Terakhir</th>
                                    <th style="text-align: center;">Kondisi Baik</th>
                                    <th style="text-align: center;">Perlu Perbaikan / Rusak</th>
                                    <th style="text-align: center;">Total Unit</th>
                                    <th style="text-align: center; width: 140px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($storeSummaries as $idx => $sum)
                                    <tr>
                                        <td style="font-weight: 700; text-align: center; color: var(--text-muted);">
                                            {{ $idx + 1 }}
                                        </td>
                                        <td>
                                            <strong style="color: var(--primary-dark); font-family: 'Outfit', sans-serif; font-size: 0.95rem;">
                                                {{ $sum['store']->store_name ?: $sum['store']->name }}
                                            </strong>
                                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">{{ $sum['store']->email }}</span>
                                        </td>
                                        <td style="text-align: center;">
                                            @if($sum['has_filled'])
                                                <span class="badge" style="background-color: #d1fae5; color: #047857; font-weight: 800; padding: 4px 10px; display: inline-flex; align-items: center; gap: 4px;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                    Sudah Mengisi
                                                </span>
                                            @else
                                                <span class="badge" style="background-color: #fee2e2; color: #b91c1c; font-weight: 800; padding: 4px 10px; display: inline-flex; align-items: center; gap: 4px;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                                    Belum Mengisi
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align: center; font-size: 0.85rem; color: var(--text-muted);">
                                            {{ $sum['last_updated'] }}
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge" style="background-color: #e0f2fe; color: #0369a1; font-weight: 700;">
                                                {{ $sum['good_count'] }} Unit
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            @if($sum['damaged_count'] > 0)
                                                <span class="badge" style="background-color: #fee2e2; color: #b91c1c; font-weight: 800;">
                                                    {{ $sum['damaged_count'] }} Unit
                                                </span>
                                            @else
                                                <span style="font-size: 0.85rem; color: var(--text-muted);">0 Unit</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center; font-weight: 800; color: var(--primary-dark);">
                                            {{ $sum['total_count'] }} Unit
                                        </td>
                                        <td style="text-align: center;">
                                            <!-- FLOATING MODAL TRIGGER (ZERO REFRESH) -->
                                            <button type="button" class="btn btn-secondary btn-sm" onclick='openStoreDetailModal({{ json_encode($sum) }})' title="Buka Floating Modal Rincian Toko Ini" style="display: inline-flex; align-items: center; gap: 4px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                                Lihat Rincian
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: REKAP RINCIAN PER TOKO -->
                <div id="tabContentRekap" style="display: none;">
                    <!-- FILTER CABANG & KATEGORI -->
                    <form method="GET" action="{{ route('props.index') }}" id="filterFormRekap" class="props-filter-bar" style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 0.85rem; font-weight: 700;">Pilih Cabang Toko:</label>
                            <select name="store_id" id="selectStoreFilter" class="form-control" style="min-width: 200px; padding: 0.4rem 0.8rem; font-weight: 600;" onchange="this.form.submit()">
                                @foreach($stores as $st)
                                    <option value="{{ $st->id }}" {{ $selectedStoreId == $st->id ? 'selected' : '' }}>
                                        {{ $st->store_name ?: $st->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 0.85rem; font-weight: 700;">Kategori:</label>
                            <select name="category" class="form-control" style="width: auto; padding: 0.4rem 0.8rem;" onchange="this.form.submit()">
                                <option value="all" {{ $selectedCategory == 'all' ? 'selected' : '' }}>Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ $selectedCategory == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                    <!-- REKAP TABLE FOR SELECTED STORE -->
                    <div class="custom-table-container">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Prop Display</th>
                                    <th style="text-align: center;">Kategori</th>
                                    <th style="text-align: center;">Kondisi Baik</th>
                                    <th style="text-align: center;">Perlu Perbaikan / Rusak</th>
                                    <th style="text-align: center;">Total Unit</th>
                                    <th>Catatan Toko</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($props as $p)
                                    @php
                                        $inv = $inventories->get($p->id);
                                        $good = $inv->good_condition ?? 0;
                                        $damaged = $inv->damaged_condition ?? 0;
                                        $total = $good + $damaged;
                                    @endphp
                                    <tr>
                                        <td style="font-weight: 700; font-family: monospace; font-size: 0.85rem; color: var(--primary);">
                                            {{ $p->code }}
                                        </td>
                                        <td>
                                            <strong class="prop-name-title" style="font-family: 'Outfit', sans-serif;">{{ $p->name }}</strong>
                                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">{{ $p->description ?: '-' }}</span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge" style="background-color: #e0f2fe; color: #0369a1; font-weight: 700;">{{ $p->category }}</span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge" style="background-color: #d1fae5; color: #047857; font-weight: 800; font-size: 0.85rem;">
                                                {{ $good }} {{ $p->unit }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            @if($damaged > 0)
                                                <span class="badge" style="background-color: #fee2e2; color: #b91c1c; font-weight: 800; font-size: 0.85rem;">
                                                    {{ $damaged }} {{ $p->unit }}
                                                </span>
                                            @else
                                                <span style="font-size: 0.85rem; color: var(--text-muted);">0 {{ $p->unit }}</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center; font-weight: 800; font-size: 0.95rem; color: var(--primary-dark);">
                                            {{ $total }} {{ $p->unit }}
                                        </td>
                                        <td style="font-size: 0.85rem; color: var(--text-muted);">
                                            {{ $inv->notes ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                                            Belum ada data master prop terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: MASTER PROPS TABLE (ADMIN) -->
                <div id="tabContentMaster" style="display: none;">
                    <div class="custom-table-container">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Kode Prop</th>
                                    <th>Nama Alat / Prop Display</th>
                                    <th>Kategori</th>
                                    <th>Satuan</th>
                                    <th>Deskripsi / Spesifikasi</th>
                                    <th style="text-align: center; width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($props as $p)
                                    <tr>
                                        <td style="font-weight: 700; font-family: monospace; font-size: 0.85rem; color: var(--primary);">
                                            {{ $p->code }}
                                        </td>
                                        <td>
                                            <strong style="color: var(--primary-dark); font-family: 'Outfit', sans-serif;">{{ $p->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge" style="background-color: #e0f2fe; color: #0369a1; font-weight: 700;">{{ $p->category }}</span>
                                        </td>
                                        <td style="font-weight: 600; color: var(--text-main);">
                                            {{ $p->unit }}
                                        </td>
                                        <td style="font-size: 0.85rem; color: var(--text-muted);">
                                            {{ $p->description ?: '-' }}
                                        </td>
                                        <td style="text-align: center;">
                                            <div style="display: flex; gap: 6px; justify-content: center;">
                                                <button type="button" class="btn btn-secondary btn-sm" onclick="editProp({{ json_encode($p) }})" title="Edit Prop">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                                </button>
                                                <form action="{{ route('props.destroy', $p->id) }}" method="POST" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Prop', 'Apakah Anda yakin ingin menghapus master prop {{ addslashes($p->item_name) }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-error btn-sm" title="Hapus Prop">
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
        </div>
    @else
        <!-- STORE STAFF INVENTORY INPUT FORM VIEW -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"></path>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                    <h3 style="margin: 0;">Form Penghitungan Stok Fisik Toko</h3>
                </div>
                <span class="badge" style="background-color: #e0f2fe; color: #0369a1; font-weight: 700;">{{ Auth::user()->store_name }}</span>
            </div>

            <div class="card-body" style="padding: 1.5rem;">
                <form action="{{ route('props.inventory.update') }}" method="POST">
                    @csrf
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                        @foreach($props as $index => $p)
                            @php
                                $myInv = $myInventories->get($p->id);
                                $goodVal = old("items.{$index}.good_condition", $myInv->good_condition ?? 0);
                                $damagedVal = old("items.{$index}.damaged_condition", $myInv->damaged_condition ?? 0);
                                $notesVal = old("items.{$index}.notes", $myInv->notes ?? '');
                            @endphp

                            <input type="hidden" name="items[{{ $index }}][prop_id]" value="{{ $p->id }}">

                            <div class="prop-inventory-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1.15rem; background-color: #ffffff;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 0.85rem;">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span style="font-weight: 800; font-family: monospace; font-size: 0.8rem; color: var(--primary); background: #e0f2fe; padding: 2px 6px; border-radius: 4px;">{{ $p->code }}</span>
                                            <h4 style="margin: 0; font-size: 1.05rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">{{ $p->name }}</h4>
                                            <span class="badge" style="background-color: #f1f5f9; color: #475569; font-size: 0.7rem;">{{ $p->category }}</span>
                                        </div>
                                        <p style="margin: 0.35rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">{{ $p->description ?: 'Alat pendukung display visual toko' }}</p>
                                    </div>
                                    <div style="text-align: right; font-size: 0.8rem; color: var(--text-muted);">
                                        Satuan: <strong style="color: var(--primary-dark);">{{ $p->unit }}</strong>
                                    </div>
                                </div>

                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; align-items: end;">
                                    <!-- INPUT KONDISI BAIK -->
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label style="font-size: 0.8rem; font-weight: 700; color: #047857; display: flex; align-items: center; gap: 4px; margin-bottom: 4px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                            Jumlah Kondisi Baik
                                        </label>
                                        <input type="number" name="items[{{ $index }}][good_condition]" value="{{ $goodVal }}" min="0" class="form-control" style="font-weight: 800; text-align: center; font-size: 1rem;" required>
                                    </div>

                                    <!-- INPUT KONDISI RUSAK / KURANG -->
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label style="font-size: 0.8rem; font-weight: 700; color: #b91c1c; display: flex; align-items: center; gap: 4px; margin-bottom: 4px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                            Rusak / Perlu Perbaikan
                                        </label>
                                        <input type="number" name="items[{{ $index }}][damaged_condition]" value="{{ $damagedVal }}" min="0" class="form-control" style="font-weight: 800; text-align: center; font-size: 1rem;" required>
                                    </div>

                                    <!-- INPUT CATATAN TOKO -->
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">
                                            Catatan / Kondisi Fisik
                                        </label>
                                        <input type="text" name="items[{{ $index }}][notes]" value="{{ $notesVal }}" placeholder="Misal: Rangka agak bengkok..." class="form-control" style="font-size: 0.85rem;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="text-align: right; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.75rem; font-weight: 700; font-size: 1rem; display: inline-flex; align-items: center; gap: 8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                            Simpan Inventaris Fisik Toko
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<!-- FLOATING STORE DETAIL MODAL (ADMIN) - ZERO PAGE REFRESH -->
@if($isAdmin)
<div id="modalStorePropDetail" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.65); backdrop-filter: blur(5px); z-index: 1000; justify-content: center; align-items: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 880px; max-height: 88vh; display: flex; flex-direction: column; margin-bottom: 0; box-shadow: var(--shadow-lg); animation: fadeIn 0.25s ease;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem;">
            <div>
                <h3 id="modalStoreDetailName" style="margin: 0; font-size: 1.3rem;">Rincian Inventaris Toko</h3>
                <span id="modalStoreDetailSub" style="font-size: 0.85rem; color: var(--text-muted); display: block; margin-top: 2px;"></span>
            </div>
            <button type="button" onclick="closeModal('modalStorePropDetail')" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>

        <div class="card-body" style="padding: 1.25rem; overflow-y: auto; flex: 1;">
            <!-- SUMMARY STATS STRIP -->
            <div style="display: flex; gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
                <div class="store-detail-stat-card" style="flex: 1; min-width: 140px; padding: 0.85rem; border-radius: var(--radius-sm); text-align: center;">
                    <span style="font-size: 0.7rem; display: block; font-weight: 700; text-transform: uppercase;">Status Inventaris</span>
                    <div id="modalStoreDetailStatusBadge" style="margin-top: 4px;"></div>
                </div>
                <div class="store-detail-stat-card" style="flex: 1; min-width: 140px; padding: 0.85rem; border-radius: var(--radius-sm); text-align: center;">
                    <span style="font-size: 0.7rem; display: block; font-weight: 700; text-transform: uppercase;">Stok Baik</span>
                    <strong id="modalStoreDetailGood" style="font-size: 1.2rem; color: #059669;">0 Unit</strong>
                </div>
                <div class="store-detail-stat-card" style="flex: 1; min-width: 140px; padding: 0.85rem; border-radius: var(--radius-sm); text-align: center;">
                    <span style="font-size: 0.7rem; display: block; font-weight: 700; text-transform: uppercase;">Rusak / Perbaikan</span>
                    <strong id="modalStoreDetailDamaged" style="font-size: 1.2rem; color: #dc2626;">0 Unit</strong>
                </div>
                <div class="store-detail-stat-card" style="flex: 1; min-width: 140px; padding: 0.85rem; border-radius: var(--radius-sm); text-align: center;">
                    <span style="font-size: 0.7rem; display: block; font-weight: 700; text-transform: uppercase;">Update Terakhir</span>
                    <span id="modalStoreDetailUpdatedText" class="store-detail-updated-text" style="font-size: 0.85rem; font-weight: 700; display: block; margin-top: 4px;">-</span>
                </div>
            </div>

            <!-- PROPS ITEM TABLE -->
            <div class="custom-table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Prop Display</th>
                            <th style="text-align: center;">Kategori</th>
                            <th style="text-align: center;">Kondisi Baik</th>
                            <th style="text-align: center;">Rusak / Perbaikan</th>
                            <th style="text-align: center;">Total Unit</th>
                            <th>Catatan Check Toko</th>
                        </tr>
                    </thead>
                    <tbody id="modalStoreDetailTableBody">
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer" style="padding: 1rem 1.25rem; text-align: right; border-top: 1px solid var(--border-color);">
            <button type="button" class="btn btn-secondary" onclick="closeModal('modalStorePropDetail')">Tutup</button>
        </div>
    </div>
</div>

<!-- MODAL ADD PROP (ADMIN) -->
<div id="modalAddProp" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 540px; margin-bottom: 0; box-shadow: var(--shadow-lg); animation: fadeIn 0.25s ease;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Tambah Master Prop Display</h3>
            <button type="button" onclick="closeModal('modalAddProp')" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('props.store') }}" method="POST">
            @csrf
            <div class="card-body" style="padding: 1.25rem;">
                <div class="form-group">
                    <label>Nama Alat / Prop Display *</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Mannequin Anak Half Body" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Kode Prop *</label>
                        <input type="text" name="code" class="form-control" placeholder="PR-MAN-03" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori * <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">(Pilih / Ketik Bebas)</span></label>
                        <input type="text" name="category" class="form-control" list="categoryList" placeholder="Contoh: Fixture / POSM / Torso..." required autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label>Satuan Unit *</label>
                    <input type="text" name="unit" class="form-control" placeholder="Unit / Pcs / Set" value="Pcs" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi / Spesifikasi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Keterangan spesifikasi alat display..."></textarea>
                </div>
            </div>
            <div class="card-footer" style="padding: 1rem 1.25rem; text-align: right; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalAddProp')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Master Prop</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PROP (ADMIN) -->
<div id="modalEditProp" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 1.5rem;">
    <div class="card" style="width: 100%; max-width: 540px; margin-bottom: 0; box-shadow: var(--shadow-lg); animation: fadeIn 0.25s ease;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">Edit Master Prop Display</h3>
            <button type="button" onclick="closeModal('modalEditProp')" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <form id="formEditProp" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body" style="padding: 1.25rem;">
                <div class="form-group">
                    <label>Nama Alat / Prop Display *</label>
                    <input type="text" name="name" id="edit_prop_name" class="form-control" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Kode Prop *</label>
                        <input type="text" name="code" id="edit_prop_code" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori * <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">(Pilih / Ketik Bebas)</span></label>
                        <input type="text" name="category" id="edit_prop_category" class="form-control" list="categoryList" placeholder="Contoh: Fixture / POSM / Torso..." required autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label>Satuan Unit *</label>
                    <input type="text" name="unit" id="edit_prop_unit" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi / Spesifikasi</label>
                    <textarea name="description" id="edit_prop_description" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="card-footer" style="padding: 1rem 1.25rem; text-align: right; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditProp')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<datalist id="categoryList">
    @foreach($categories as $cat)
        <option value="{{ $cat }}">
    @endforeach
    <option value="Fixture">
    <option value="POSM">
    <option value="Signage">
    <option value="Lighting">
    <option value="Interactive">
</datalist>
@endif

<script>
    function switchPropTab(tabName) {
        const btnOverview = document.getElementById('btnTabOverview');
        const btnRekap = document.getElementById('btnTabRekap');
        const btnMaster = document.getElementById('btnTabMaster');

        const tabOverview = document.getElementById('tabContentOverviewStores');
        const tabRekap = document.getElementById('tabContentRekap');
        const tabMaster = document.getElementById('tabContentMaster');

        btnOverview.classList.remove('active');
        btnRekap.classList.remove('active');
        btnMaster.classList.remove('active');

        tabOverview.style.display = 'none';
        tabRekap.style.display = 'none';
        tabMaster.style.display = 'none';

        if (tabName === 'overview') {
            btnOverview.classList.add('active');
            tabOverview.style.display = 'block';
        } else if (tabName === 'rekap') {
            btnRekap.classList.add('active');
            tabRekap.style.display = 'block';
        } else {
            btnMaster.classList.add('active');
            tabMaster.style.display = 'block';
        }
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.style.display = 'flex';
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.style.display = 'none';
    }

    function openStoreDetailModal(summary) {
        const store = summary.store;
        const storeName = store.store_name || store.name || 'Cabang Toko';
        
        document.getElementById('modalStoreDetailName').textContent = 'Rincian Inventaris - ' + storeName;
        document.getElementById('modalStoreDetailSub').textContent = 'Email: ' + (store.email || '-');

        const statusBadgeContainer = document.getElementById('modalStoreDetailStatusBadge');
        if (summary.has_filled) {
            statusBadgeContainer.innerHTML = `<span class="badge" style="background-color: #d1fae5; color: #047857; font-weight: 800; padding: 4px 10px;">🟢 Sudah Mengisi</span>`;
        } else {
            statusBadgeContainer.innerHTML = `<span class="badge" style="background-color: #fee2e2; color: #b91c1c; font-weight: 800; padding: 4px 10px;">🔴 Belum Mengisi</span>`;
        }

        document.getElementById('modalStoreDetailGood').textContent = summary.good_count + ' Unit';
        document.getElementById('modalStoreDetailDamaged').textContent = summary.damaged_count + ' Unit';
        document.getElementById('modalStoreDetailUpdatedText').textContent = summary.last_updated;

        const tbody = document.getElementById('modalStoreDetailTableBody');
        tbody.innerHTML = '';

        if (summary.prop_details && summary.prop_details.length > 0) {
            summary.prop_details.forEach(item => {
                const tr = document.createElement('tr');
                const damagedBadge = item.damaged_condition > 0 
                    ? `<span class="badge" style="background-color: #fee2e2; color: #b91c1c; font-weight: 800;">${item.damaged_condition} ${item.unit}</span>`
                    : `<span style="font-size: 0.85rem; color: var(--text-muted);">0 ${item.unit}</span>`;

                tr.innerHTML = `
                    <td style="font-weight: 700; font-family: monospace; font-size: 0.85rem; color: var(--primary);">${item.code}</td>
                    <td>
                        <strong class="prop-name-title" style="font-family: 'Outfit', sans-serif;">${item.name}</strong>
                        <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">${item.description}</span>
                    </td>
                    <td style="text-align: center;"><span class="badge" style="background-color: #e0f2fe; color: #0369a1; font-weight: 700;">${item.category}</span></td>
                    <td style="text-align: center;"><span class="badge" style="background-color: #d1fae5; color: #047857; font-weight: 800;">${item.good_condition} ${item.unit}</span></td>
                    <td style="text-align: center;">${damagedBadge}</td>
                    <td style="text-align: center; font-weight: 800;" class="modal-total-unit">${item.total} ${item.unit}</td>
                    <td style="font-size: 0.85rem; color: var(--text-muted);">${item.notes}</td>
                `;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Belum ada rincian inventaris untuk toko ini.</td></tr>`;
        }

        openModal('modalStorePropDetail');
    }

    function editProp(prop) {
        document.getElementById('edit_prop_name').value = prop.name;
        document.getElementById('edit_prop_code').value = prop.code;
        document.getElementById('edit_prop_category').value = prop.category;
        document.getElementById('edit_prop_unit').value = prop.unit;
        document.getElementById('edit_prop_description').value = prop.description || '';

        const form = document.getElementById('formEditProp');
        form.action = `/props/${prop.id}`;

        openModal('modalEditProp');
    }
</script>
@endsection
