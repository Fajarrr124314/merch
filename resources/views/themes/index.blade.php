@extends('layouts.dashboard')

@section('title', 'Kelola Tema Toko')
@section('header_title', 'Pengelolaan Tema Toko')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Daftar Tema Visual Merchandising</h3>
        <a href="{{ route('themes.create') }}" class="btn btn-primary btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Tambah Tema Baru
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
                                    @if($theme->guideline_image)
                                        <img src="{{ asset($theme->guideline_image) }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                                    @elseif(str_starts_with($theme->guideline_image ?? '', 'guidelines/'))
                                        <img src="{{ asset('storage/' . $theme->guideline_image) }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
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
                                        <form action="{{ route('themes.destroy', $theme->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tema ini?')">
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
@endsection
