@extends('layouts.dashboard')

@section('title', 'Kelola Checklist Standart VM - ' . $activeCategory->name)
@section('header_title', 'Dashboard Kelola Checklist Standart VM - ' . $activeCategory->name)

@section('content')
<!-- TOP HEADER SUMMARY BANNER -->
<div class="card" style="margin-bottom: 1.5rem; background: linear-gradient(135deg, #0f5182 0%, #1e3a8a 100%); color: #ffffff !important; border: none; box-shadow: 0 4px 14px rgba(15, 81, 130, 0.25);">
    <div class="card-body" style="padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge" style="background-color: rgba(255,255,255,0.2); color: #ffffff !important; margin-bottom: 0.5rem; border: 1px solid rgba(255,255,255,0.3); font-weight: 600;">
                    @if(Auth::user()->isRegional())
                        REGIONAL MONITORING: {{ strtoupper(Auth::user()->region->name ?? 'REGIONAL') }} &bull; {{ strtoupper($activeCategory->name) }}
                    @else
                        VISUAL PUSAT MONITORING: {{ strtoupper($activeCategory->name) }}
                    @endif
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
                    Audit Area {{ $activeCategory->name }}
                </h2>
                <p style="margin: 0.35rem 0 0 0; color: #ffffff !important; opacity: 0.9; font-size: 0.9rem;">
                    Monitor kepatuhan standar visual merchandising cabang toko khusus subfitur <strong>{{ $activeCategory->name }}</strong> ({{ $catTotalItems }} titik pemeriksaan).
                </p>
            </div>
            @if(Auth::user()->isAdmin())
                <div>
                    <button type="button" class="btn btn-light" onclick="openAddModal()" style="font-weight: 700; color: var(--primary-dark); display: inline-flex; align-items: center; gap: 0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Titik {{ $activeCategory->name }}
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- FILTER REGION (UNTUK ADMIN PUSAT) -->
@if(Auth::user()->isAdmin())
    <div class="card" style="margin-bottom: 1.5rem; padding: 1rem 1.25rem;">
        <form action="{{ route('standard-checklists.index') }}" method="GET" style="margin: 0; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
            <label style="font-weight: 700; color: var(--primary-dark); font-size: 0.9rem; display: flex; align-items: center; gap: 6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                Filter Wilayah Region:
            </label>
            <select name="region_id" onchange="this.form.submit()" class="form-control" style="max-width: 280px; font-weight: 600; border-radius: var(--radius-sm);">
                <option value="">-- Semua Region ({{ $stores->count() }} Cabang Toko) --</option>
                @foreach($regions as $reg)
                    <option value="{{ $reg->id }}" {{ $selectedRegionId == $reg->id ? 'selected' : '' }}>
                        📍 {{ $reg->name }} ({{ $reg->code }})
                    </option>
                @endforeach
            </select>
            @if($selectedRegionId)
                <a href="{{ route('standard-checklists.index', ['category' => $activeCategory->slug]) }}" class="btn btn-sm btn-secondary">Reset Filter</a>
            @endif
        </form>
    </div>
@endif

<!-- STORE COMPLIANCE MATRIX TABLE FOR ACTIVE CATEGORY -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
                Matriks Kepatuhan Area: <span style="color: var(--primary);">{{ $activeCategory->name }}</span>
            </h3>
            <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                Persentase penyelesaian {{ $catTotalItems }} titik pemeriksaan area {{ $activeCategory->name }} per cabang.
            </p>
        </div>
    </div>

    <div class="table-responsive" style="overflow-x: auto;">
        <table class="table" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: var(--body-bg, #f8fafc); border-bottom: 2px solid var(--border-color);">
                    <th style="padding: 1rem; text-align: left;">Nama Cabang Toko</th>
                    <th style="padding: 1rem; text-align: center;">Wilayah Region</th>
                    <th style="padding: 1rem; text-align: center;">Kepatuhan Area</th>
                    <th style="padding: 1rem; text-align: center;">Status Perbaikan</th>
                    <th style="padding: 1rem; text-align: center;">Aksi Inspector Audit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($storeSummaries as $summary)
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1rem; font-weight: 700; color: var(--primary-dark);">
                            {{ $summary['store']->store_name }}
                        </td>
                        <td style="padding: 1rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
                            <span class="badge" style="background-color: #f1f5f9; color: #475569;">
                                📍 {{ $summary['store']->region->name ?? 'Unassigned' }}
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <div style="font-size: 1.1rem; font-weight: 800; color: {{ $summary['percent'] == 100 ? 'var(--success)' : 'var(--primary)' }};">
                                {{ $summary['percent'] }}%
                            </div>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">
                                {{ $summary['completed_count'] }}/{{ $summary['total_count'] }} Titik
                            </span>
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            @if($summary['pending_fixes'] > 0)
                                <span class="badge" style="background-color: #fee2e2; color: #dc2626; font-size: 0.75rem;">
                                    🔴 {{ $summary['pending_fixes'] }} Perlu Perbaikan
                                </span>
                            @elseif($summary['verify_fixes'] > 0)
                                <span class="badge" style="background-color: #fef3c7; color: #d97706; font-size: 0.75rem;">
                                    🟡 {{ $summary['verify_fixes'] }} Butuh Verifikasi
                                </span>
                            @elseif($summary['percent'] == 100)
                                <span class="badge" style="background-color: #dcfce7; color: #166534; font-size: 0.75rem;">
                                    🟢 Aman & Sesuai (100%)
                                </span>
                            @elseif($summary['percent'] == 0)
                                <span class="badge" style="background-color: #f1f5f9; color: #64748b; font-size: 0.75rem;">
                                    ⏳ Belum Diperiksa (0%)
                                </span>
                            @else
                                <span class="badge" style="background-color: #eff6ff; color: #1d4ed8; font-size: 0.75rem;">
                                    🔵 Dalam Proses Audit ({{ $summary['percent'] }}%)
                                </span>
                            @endif
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            <a href="{{ route('standard-checklists.index', ['category' => $activeCategory->slug, 'store_id' => $summary['store']->id, 'region_id' => $selectedRegionId]) }}" class="btn btn-sm btn-outline-primary" style="font-weight: 600;">
                                Inspector Audit Foto &rarr;
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- DETAILED STORE INSPECTOR AREA (FLOATING MODAL OVERLAY) -->
@if($activeStore)
    <div id="inspectorSection" style="position: fixed; inset: 0; background-color: rgba(10, 25, 45, 0.85); backdrop-filter: blur(6px); z-index: 99990; display: flex; justify-content: center; align-items: center; padding: 1.5rem;" onclick="if(event.target===this) closeInspectorModal();">
        <div class="card" style="width: 100%; max-width: 1050px; max-height: 90vh; display: flex; flex-direction: column; margin-bottom: 0; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.6); border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.15);">
            <div class="card-header" style="padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%); color: white;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 1.5rem;">📸</span>
                    <div>
                        <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: white;">
                            Inspector Audit Foto Area {{ $activeCategory->name }}: <span style="color: #60a5fa; font-weight: 800;">{{ $activeStore->store_name }}</span>
                        </h3>
                        <span style="font-size: 0.75rem; opacity: 0.85;">Penilaian foto temuan dan verifikasi perbaikan toko</span>
                    </div>
                </div>
                <div>
                    <button type="button" onclick="closeInspectorModal()" class="btn btn-sm" style="background: rgba(255,255,255,0.2); color: white; border: none; font-weight: 700; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer;">&times; Tutup Inspector</button>
                </div>
            </div>

            <div class="card-body" style="padding: 1.5rem; overflow-y: auto; flex: 1; background-color: var(--bg-light);">
                @if($activeChecklists->isEmpty())
                    <p style="color: var(--text-muted); text-align: center; margin: 2rem 0;">Belum ada data pemeriksaan area {{ $activeCategory->name }} untuk toko ini.</p>
                @else
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem;">
                        @foreach($activeChecklists as $sc)
                            @php
                                $isPerluPerbaikan = $sc->status === 'perlu_perbaikan';
                                $isProsesVerifikasi = $sc->status === 'proses_verifikasi';
                                $isSelesai = in_array($sc->status, ['sesuai', 'selesai']);
                            @endphp
                            <div class="card" style="margin-bottom: 0; border: 1.5px solid {{ $isPerluPerbaikan ? '#fca5a5' : ($isProsesVerifikasi ? '#fde047' : 'var(--border-color)') }}; background-color: #ffffff;">
                                
                                <!-- DUAL PHOTO COMPARISON (SEBELUM VS SESUDAH) -->
                                <div style="display: grid; grid-template-columns: {{ ($sc->finding_photo_path && $sc->fix_photo_path) ? '1fr 1fr' : '1fr' }}; height: 180px; overflow: hidden; position: relative; border-bottom: 1px solid var(--border-color); background-color: #f1f5f9;">
                                    <!-- FOTO BUKTI STANDAR / SEBELUM PERBAIKAN -->
                                    @if($sc->finding_photo_path)
                                        <div style="position: relative; height: 100%; border-right: 1px solid #ffffff;">
                                            <img src="{{ picture_url($sc->finding_photo_path) }}" alt="Foto Sebelum Perbaikan" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" onclick="openImageLightbox('{{ picture_url($sc->finding_photo_path) }}', 'Foto Sebelum Perbaikan: {{ addslashes($sc->item->name) }}')" title="Klik untuk perbesar foto mengambang">
                                            <span style="position: absolute; top: 6px; left: 6px; background: rgba(220, 38, 38, 0.9); color: white; font-size: 0.65rem; font-weight: 700; padding: 2px 6px; border-radius: 4px;">FOTO SEBELUM</span>
                                        </div>
                                    @elseif($sc->photo_path)
                                        <div style="position: relative; height: 100%;">
                                            <img src="{{ picture_url($sc->photo_path) }}" alt="{{ $sc->item->name }}" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" onclick="openImageLightbox('{{ picture_url($sc->photo_path) }}', '{{ addslashes($sc->item->name) }}')" title="Klik untuk perbesar foto mengambang">
                                        </div>
                                    @else
                                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--text-muted); font-size: 0.85rem;">
                                            📷 Belum Ada Foto Bukti
                                        </div>
                                    @endif

                                    <!-- FOTO SESUDAH PERBAIKAN (OLEH CABANG) -->
                                    @if($sc->fix_photo_path)
                                        <div style="position: relative; height: 100%;">
                                            <img src="{{ picture_url($sc->fix_photo_path) }}" alt="Foto Sesudah Perbaikan" style="width: 100%; height: 100%; object-fit: cover; cursor: zoom-in;" onclick="openImageLightbox('{{ picture_url($sc->fix_photo_path) }}', 'Foto Sesudah Perbaikan: {{ addslashes($sc->item->name) }}')" title="Klik untuk perbesar foto mengambang">
                                            <span style="position: absolute; top: 6px; right: 6px; background: rgba(16, 185, 129, 0.9); color: white; font-size: 0.65rem; font-weight: 700; padding: 2px 6px; border-radius: 4px;">FOTO SESUDAH</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="card-body" style="padding: 1.15rem;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                                        <strong style="font-size: 1rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">{{ $sc->item->name }}</strong>
                                    </div>

                                    <div style="margin-bottom: 0.75rem;">
                                        @if($isSelesai)
                                            <span class="badge" style="background-color: #dcfce7; color: #166534;">🟢 Sesuai Standar / Selesai</span>
                                        @elseif($isPerluPerbaikan)
                                            <span class="badge" style="background-color: #fee2e2; color: #991b1b;">🔴 Perlu Perbaikan (Instruksi Regional)</span>
                                        @elseif($sc->status === 'proses_pengajuan')
                                            <span class="badge" style="background-color: #fef3c7; color: #92400e;">🟡 Pengajuan Perbaikan dari Cabang</span>
                                        @elseif($isProsesVerifikasi)
                                            <span class="badge" style="background-color: #fef3c7; color: #92400e;">🟡 Cabang Telah Perbaiki (Menunggu Verifikasi)</span>
                                        @elseif($sc->status === 'tidak_ada')
                                            <span class="badge" style="background-color: #f1f5f9; color: #475569;">❌ Tidak Ada Area</span>
                                        @else
                                            <span class="badge" style="background-color: #f1f5f9; color: #64748b;">⏳ Belum Diperiksa Toko</span>
                                        @endif
                                    </div>

                                    @if($sc->finding_notes)
                                        <div style="font-size: 0.8rem; color: #991b1b; background: #fef2f2; padding: 0.5rem; border-radius: 4px; margin-bottom: 0.5rem; border-left: 3px solid #dc2626;">
                                            <strong>Instruksi / Catatan Temuan:</strong> "{{ $sc->finding_notes }}"
                                        </div>
                                    @endif

                                    @if($sc->fix_notes)
                                        <div style="font-size: 0.8rem; color: #166534; background: #f0fdf4; padding: 0.5rem; border-radius: 4px; margin-bottom: 0.5rem; border-left: 3px solid #16a34a;">
                                            <strong>Laporan Toko:</strong> "{{ $sc->fix_notes }}"
                                        </div>
                                    @endif

                                    @if($sc->admin_notes)
                                        <div style="font-size: 0.8rem; color: #1e40af; background: #eff6ff; padding: 0.5rem; border-radius: 4px; margin-bottom: 0.5rem; border-left: 3px solid #3b82f6;">
                                            <strong>🏢 Catatan Admin Pusat:</strong> "{{ $sc->admin_notes }}"
                                        </div>
                                    @endif

                                     <!-- ACTION BUTTONS FOR REGIONAL / ADMIN -->
                                    <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem; flex-wrap: wrap;">
                                        @if(Auth::user()->isRegional())
                                            @if($sc->status === 'proses_pengajuan')
                                                <!-- VERIFY PROACTIVE SUBMISSION FROM CABANG -->
                                                <form action="{{ route('standard-checklists.verify-fix') }}" method="POST" style="margin: 0; width: 100%; display: flex; flex-direction: column; gap: 0.4rem;">
                                                    @csrf
                                                    <input type="hidden" name="store_standard_checklist_id" value="{{ $sc->id }}">
                                                    <textarea name="notes" placeholder="Catatan/Instruksi Regional untuk Cabang (opsional)..." rows="2" style="width: 100%; font-size: 0.75rem; padding: 0.35rem; border-radius: 4px; border: 1px solid var(--border-color);"></textarea>
                                                    <div style="display: flex; gap: 0.4rem;">
                                                        <button type="submit" name="action" value="approve" class="btn btn-sm btn-success" style="flex: 1; font-weight: 700; color: white;">
                                                            ✅ Setujui & Minta Foto Sesudah
                                                        </button>
                                                        <button type="submit" name="action" value="reject" class="btn btn-sm btn-secondary" style="flex: 1; font-weight: 700;">
                                                            ❌ Tolak Pengajuan
                                                        </button>
                                                    </div>
                                                </form>
                                            @elseif($isProsesVerifikasi)
                                                <!-- VERIFY FIX FORM (APPROVE / REJECT) -->
                                                <form action="{{ route('standard-checklists.verify-fix') }}" method="POST" style="margin: 0; width: 100%; display: flex; flex-direction: column; gap: 0.4rem;">
                                                    @csrf
                                                    <input type="hidden" name="store_standard_checklist_id" value="{{ $sc->id }}">
                                                    <textarea name="notes" placeholder="Catatan Regional (Opsional jika Selesai, Wajib jika Minta Foto Baru/Revisi)..." rows="2" style="width: 100%; font-size: 0.75rem; padding: 0.35rem; border-radius: 4px; border: 1px solid var(--border-color);"></textarea>
                                                    <div style="display: flex; gap: 0.4rem;">
                                                        <button type="submit" name="action" value="approve" class="btn btn-sm btn-success" style="flex: 1; font-weight: 700; color: white;">
                                                            ✅ Setujui & Selesai
                                                        </button>
                                                        <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger" style="flex: 1; font-weight: 700; color: white;">
                                                            ❌ Tolak & Minta Foto Baru
                                                        </button>
                                                    </div>
                                                </form>
                                            @else
                                                <!-- CATAT TEMUAN PERBAIKAN MODAL TRIGGER FOR REGIONAL -->
                                                <button type="button" class="btn btn-sm btn-danger" onclick="openFindingModal({{ $sc->id }}, '{{ addslashes($sc->item->name) }}')" style="width: 100%; font-weight: 600;">
                                                    🚨 Catat Temuan / Instruksi Perbaikan Regional
                                                </button>
                                            @endif
                                        @elseif(Auth::user()->isAdmin())
                                            <!-- CATATAN ADMIN PUSAT TRIGGER -->
                                            <button type="button" class="btn btn-sm" onclick="openAdminNotesModal({{ $sc->id }}, '{{ addslashes($sc->item->name) }}', '{{ addslashes($sc->admin_notes ?? '') }}')" style="width: 100%; background-color: #3b82f6; color: white; font-weight: 600;">
                                                💬 Catat / Edit Catatan Admin Pusat
                                            </button>
                                        @else
                                            <div style="margin-top: 0.75rem; text-align: center; background-color: #fffbe6; padding: 0.4rem; border-radius: 4px; border: 1px solid #fde047; width: 100%;">
                                                <span style="font-size: 0.75rem; color: #d97706; font-weight: 700;">👁️ Monitoring Manager Toko (Read-Only)</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function closeInspectorModal() {
            window.location.href = "{{ route('standard-checklists.index', ['category' => $activeCategory->slug, 'region_id' => $selectedRegionId]) }}";
        }
    </script>
@endif

<!-- MASTER TITIK PEMERIKSAAN FOR THIS CATEGORY -->
@if(Auth::user()->isAdmin())
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header" style="padding: 1.25rem 1.5rem;">
            <h3 style="margin: 0; font-size: 1.2rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">
                Daftar Titik Pemeriksaan Master: <span style="color: var(--primary);">{{ $activeCategory->name }}</span> ({{ $activeCategory->items->count() }} Titik)
            </h3>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                @foreach($activeCategory->items as $item)
                    <div class="badge" style="background-color: #ffffff; color: var(--primary-dark); border: 1px solid var(--border-color); padding: 0.6rem 0.85rem; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.6rem; border-radius: var(--radius-sm);">
                        <span>{{ $item->name }}</span>
                        <form action="{{ route('standard-checklists.items.destroy', $item->id) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return showConfirmModal(this, 'Konfirmasi Hapus Titik Pemeriksaan', 'Apakah Anda yakin ingin menghapus titik pemeriksaan {{ addslashes($item->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 0; font-size: 1rem; font-weight: 700; line-height: 1;">&times;</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- MODAL CATAT TEMUAN PERBAIKAN (REGIONAL / ADMIN) -->
<div id="findingModal" class="modal" style="display: none; position: fixed; inset: 0; background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 520px; width: 90%; margin: 0; border-top: 5px solid #dc2626; animation: modalFadeIn 0.25s ease;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; background-color: #fef2f2; padding: 1.1rem 1.5rem;">
            <h3 style="margin: 0; font-size: 1.1rem; font-family: 'Outfit', sans-serif; color: #991b1b; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Catat Temuan Perbaikan Regional
            </h3>
            <button type="button" onclick="closeFindingModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #991b1b;">&times;</button>
        </div>
        <form action="{{ route('standard-checklists.finding') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="store_standard_checklist_id" id="findingChecklistId">
            <div class="card-body" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 0.35rem; color: var(--primary-dark);">Titik Pemeriksaan:</label>
                    <input type="text" id="findingItemName" readonly style="width: 100%; padding: 0.6rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background-color: #f8fafc; font-weight: 700; color: var(--primary-dark);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 0.35rem; color: #991b1b; display: flex; align-items: center; gap: 6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                        Foto Bukti Sebelum Perbaikan (Wajib):
                    </label>
                    <input type="file" name="finding_photo" accept="image/*" required class="form-control" style="font-size: 0.85rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">
                        Setiap temuan wajib disertai rekomendasi tindakan teknis:
                    </label>
                    <div class="tech-recom-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.6rem; margin-bottom: 0.75rem;">
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('1. Repair', this, 'modal_finding_notes')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                            <span>1. Repair</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('2. Replace', this, 'modal_finding_notes')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                            <span>2. Replace</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('3. Repaint', this, 'modal_finding_notes')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 11-8-8-8.6 8.6a2 2 0 0 0 0 2.8l5.2 5.2c.8.8 2 .8 2.8 0L19 11Z"/><path d="m5 2 5 5"/><path d="M2 13h15"/><path d="M22 20a2 2 0 1 1-4 0c0-1.6 1.7-2.4 2-4 .3 1.6 2 2.4 2 4Z"/></svg>
                            <span>3. Repaint</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('4. Relokasi', this, 'modal_finding_notes')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>4. Relokasi</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('5. Order Baru', this, 'modal_finding_notes')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                            <span>5. Order Baru</span>
                        </button>
                        <button type="button" class="tech-recom-btn" onclick="selectActionRecommendation('6. Remove', this, 'modal_finding_notes')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            <span>6. Remove</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; margin-bottom: 0.35rem; color: #991b1b; display: flex; align-items: center; gap: 6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        Catatan / Instruksi Perbaikan ke Toko:
                    </label>
                    <textarea name="finding_notes" id="modal_finding_notes" rows="3" required placeholder="Jelaskan secara spesifik perbaikan yang harus dilakukan oleh toko..." style="width: 100%; padding: 0.6rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); font-size: 0.85rem;"></textarea>
                </div>
            </div>
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-secondary" onclick="closeFindingModal()">Batal</button>
                <button type="submit" class="btn btn-danger" style="font-weight: 700; color: white;">Kirim Instruksi Perbaikan &rarr;</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH TITIK PEMERIKSAAN MASTER -->
<div id="addModal" class="modal" style="display: none; position: fixed; inset: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; width: 90%; margin: 0; animation: modalFadeIn 0.25s ease;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.1rem; font-family: 'Outfit', sans-serif; color: var(--primary-dark);">Tambah Titik {{ $activeCategory->name }} Baru</h3>
            <button type="button" onclick="closeAddModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('standard-checklists.items.store') }}" method="POST">
            @csrf
            <input type="hidden" name="category_id" value="{{ $activeCategory->id }}">
            <div class="card-body" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">Subfitur / Kategori Area:</label>
                    <input type="text" value="{{ $activeCategory->name }}" readonly style="width: 100%; padding: 0.6rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background-color: var(--body-bg, #f8fafc); font-weight: 600;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">Nama Titik Pemeriksaan:</label>
                    <input type="text" name="name" required placeholder="Contoh: Price Tag Akrilik" style="width: 100%; padding: 0.6rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">Deskripsi / Petunjuk (Opsional):</label>
                    <textarea name="description" rows="2" placeholder="Petunjuk khusus pemasangan atau pemeriksaan..." style="width: 100%; padding: 0.6rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color);"></textarea>
                </div>
            </div>
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 0.5rem;">
                <button type="button" class="btn btn-secondary" onclick="closeAddModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Titik</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL CATATAN ADMIN PUSAT -->
<div id="adminNotesModal" class="modal" style="display: none; position: fixed; inset: 0; background-color: rgba(0,0,0,0.6); backdrop-filter: blur(3px); z-index: 99999; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 520px; width: 92%; margin: 0; animation: modalFadeIn 0.2s ease; border-top: 4px solid #3b82f6; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
            <h3 style="margin: 0; font-size: 1.1rem; font-family: 'Outfit', sans-serif; color: #1e3a8a; display: flex; align-items: center; gap: 6px;">
                💬 Catatan Admin Pusat (HQ)
            </h3>
            <button type="button" onclick="closeAdminNotesModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #64748b;">&times;</button>
        </div>
        <form action="{{ route('standard-checklists.admin-notes') }}" method="POST">
            @csrf
            <input type="hidden" name="store_standard_checklist_id" id="adminNotesChecklistId">
            <div class="card-body" style="padding: 1.25rem; display: flex; flex-direction: column; gap: 0.85rem;">
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 0.25rem;">Titik Pemeriksaan:</label>
                    <input type="text" id="adminNotesItemName" readonly style="width: 100%; padding: 0.5rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background-color: #f1f5f9; font-weight: 700; font-size: 0.85rem; color: #1e293b;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #1e3a8a; margin-bottom: 0.35rem;">
                        Catatan / Arahan dari Admin Pusat (Dapat Dilihat oleh Regional & Toko Cabang):
                    </label>
                    <textarea name="admin_notes" id="modal_admin_notes" rows="4" placeholder="Tuliskan arahan umum, apresiasi, atau pengingat visual dari Admin Pusat..." style="width: 100%; padding: 0.6rem; border-radius: var(--radius-sm); border: 1.5px solid #93c5fd; font-size: 0.85rem;"></textarea>
                </div>
            </div>
            <div style="padding: 1rem 1.25rem; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 0.5rem; background: #f8fafc;">
                <button type="button" class="btn btn-secondary" onclick="closeAdminNotesModal()">Batal</button>
                <button type="submit" class="btn" style="background-color: #3b82f6; color: white; font-weight: 700;">Simpan Catatan Pusat &rarr;</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
}
function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function openFindingModal(id, name) {
    document.getElementById('findingChecklistId').value = id;
    document.getElementById('findingItemName').value = name;
    document.getElementById('findingModal').style.display = 'flex';
}
function closeFindingModal() {
    document.getElementById('findingModal').style.display = 'none';
}

function openAdminNotesModal(id, name, existingNotes) {
    document.getElementById('adminNotesChecklistId').value = id;
    document.getElementById('adminNotesItemName').value = name;
    document.getElementById('modal_admin_notes').value = existingNotes || '';
    document.getElementById('adminNotesModal').style.display = 'flex';
}
function closeAdminNotesModal() {
    document.getElementById('adminNotesModal').style.display = 'none';
}

function closeInspectorModal() {
    const el = document.getElementById('inspectorSection');
    if (el) el.style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeInspectorModal();
        closeFindingModal();
        closeAdminNotesModal();
        closeAddModal();
    }
});
</script>
@endsection
