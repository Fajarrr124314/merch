@extends('layouts.dashboard')

@section('title', 'Checklist Kerja VM')
@section('header_title', 'Checklist Kerja Visual Merchandising')

@section('content')
@if(!$activeTheme)
    <div class="card" style="text-align: center; padding: 4rem 2rem;">
        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted); opacity: 0.5; margin-bottom: 1.5rem;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
        <h2 style="color: var(--primary-dark); font-size: 1.5rem; margin-bottom: 0.5rem;">Belum Ada Tema Aktif</h2>
        <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto;">Saat ini belum ada tema visual merchandising aktif yang dipublikasikan oleh pusat. Hubungi admin pusat untuk instruksi.</p>
    </div>
@else
    <!-- PROGRESS CARD -->
    @php
        $totalTasks = $checklists->count();
        $completedTasks = $checklists->where('is_completed', true)->count();
        $completionPercent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
    @endphp
    
    <div class="card" style="margin-bottom: 1.5rem; background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%); color: white;">
        <div class="card-body" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge" style="background-color: rgba(255,255,255,0.2); color: white; margin-bottom: 0.5rem;">TEMA SAAT INI: {{ $activeTheme->name }}</span>
                <h2 style="margin: 0; font-size: 1.5rem; font-family: 'Outfit', sans-serif;">Kemajuan Checklist VM Toko Anda</h2>
                <p style="margin: 0.25rem 0 0 0; opacity: 0.8; font-size: 0.9rem;">Selesaikan tugas checklist di bawah dan unggah foto sebagai bukti pengerjaan.</p>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 2.25rem; font-weight: 800; font-family: 'Outfit', sans-serif;">{{ $completionPercent }}%</div>
                <div style="font-size: 0.85rem; opacity: 0.9;">{{ $completedTasks }} dari {{ $totalTasks }} Tugas Selesai</div>
            </div>
        </div>
        <div style="width: 100%; height: 6px; background-color: rgba(255,255,255,0.15); overflow: hidden;">
            <div style="width: {{ $completionPercent }}%; height: 100%; background-color: var(--success); transition: width 0.3s ease;"></div>
        </div>
    </div>

    <!-- CHECKLIST MASTER LIST -->
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        @if($checklists->isEmpty())
            <div class="card" style="text-align: center; padding: 3rem;">
                <p style="color: var(--text-muted); margin: 0;">Admin Pusat belum menerbitkan tugas checklist master apapun.</p>
            </div>
        @else
            @foreach($checklists as $item)
                <div class="card" style="margin-bottom: 0; transition: transform 0.2s, box-shadow 0.2s; border-left: 5px solid {{ $item->is_completed ? 'var(--success)' : '#cbd5e1' }};">
                    <div class="card-body checklist-staff-grid" style="padding: 1.25rem; display: grid; grid-template-columns: 3fr 2fr; gap: 1.5rem; align-items: center;">
                        
                        <!-- LEFT COLUMN: CHECKBOX & DETAILS -->
                        <div style="display: flex; gap: 1rem; align-items: flex-start;">
                            <form action="{{ route('checklists.submit') }}" method="POST" style="margin: 0; display: flex; align-items: center;">
                                @csrf
                                <input type="hidden" name="store_checklist_id" value="{{ $item->id }}">
                                <input type="hidden" name="is_completed" value="0">
                                <input type="checkbox" name="is_completed" value="1" 
                                       style="width: 22px; height: 22px; cursor: pointer; accent-color: var(--success);" 
                                       {{ $item->is_completed ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                            </form>
                            <div>
                                <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.15rem; color: var(--primary-dark); margin: 0 0 0.25rem 0; text-decoration: {{ $item->is_completed ? 'line-through' : 'none' }}; opacity: {{ $item->is_completed ? 0.7 : 1 }};">
                                    {{ $item->template->task_name }}
                                </h3>
                                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0; line-height: 1.4;">
                                    {{ $item->template->description ?: 'Tidak ada instruksi tambahan.' }}
                                </p>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: PHOTO VERIFICATION UPLOAD -->
                        <div>
                            <form action="{{ route('checklists.submit') }}" method="POST" enctype="multipart/form-data" style="margin: 0;">
                                @csrf
                                <input type="hidden" name="store_checklist_id" value="{{ $item->id }}">
                                
                                @if($item->photo_path)
                                    <div style="position: relative; border-radius: var(--radius-sm); overflow: hidden; height: 120px; border: 1px solid var(--border-color); group">
                                        <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Bukti Foto" style="width: 100%; height: 100%; object-fit: cover;">
                                        
                                         <!-- Overlay Change Photo -->
                                        <label style="position: absolute; inset: 0; background-color: rgba(15, 81, 130, 0.75); color: white; display: flex; flex-direction: column; justify-content: center; align-items: center; opacity: 0; transition: opacity 0.2s; cursor: pointer; font-size: 0.8rem; font-weight: 700; gap: 4px;" class="upload-overlay">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M10.5 8.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                                <path d="M2 4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-1.172a2 2 0 0 1-1.414-.586l-.828-.828A2 2 0 0 0 9.172 2H6.828a2 2 0 0 0-1.414.586l-.828.828A2 2 0 0 1 3.172 4H2zm.5 2a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm9 2.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0z"/>
                                            </svg>
                                            Ubah Foto Bukti
                                            <input type="file" name="photo" accept="image/*" capture="environment" onchange="this.form.submit()" style="display: none;">
                                        </label>
                                    </div>
                                @else
                                    <label style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 120px; border: 2px dashed #cbd5e1; border-radius: var(--radius-sm); cursor: pointer; transition: border-color 0.2s, background-color 0.2s; background-color: #f8fafc;" class="upload-zone">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="margin-bottom: 0.5rem;">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                        <span style="font-size: 0.8rem; font-weight: 700; color: var(--primary);">Unggah Bukti Foto</span>
                                        <span style="font-size: 0.7rem; color: var(--text-muted); margin-top: 2px;">JPEG, PNG maks 5MB</span>
                                        <input type="file" name="photo" accept="image/*" capture="environment" onchange="this.form.submit()" style="display: none;">
                                    </label>
                                @endif
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endif

<style>
    .upload-zone:hover {
        border-color: var(--primary) !important;
        background-color: #eff6ff !important;
    }
    
    .card:hover .upload-overlay {
        opacity: 1 !important;
    }

    @media (max-width: 768px) {
        .checklist-staff-grid {
            grid-template-columns: 1fr !important;
            gap: 1.25rem !important;
        }
    }
</style>
@endsection
