@extends('layouts.dashboard')

@section('title', 'Jadwal Display VM')
@section('header_title', 'Jadwal Display Visual Merchandising')

@section('content')
<div class="card">
    <!-- CALENDAR HEADER & NAVIGATION -->
    <div class="calendar-card-header">
        <div class="calendar-nav-group">
            <a href="{{ route('schedules.index', ['year' => $prevYear, 'month' => $prevMonth]) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 4px; padding: 0.4rem 0.85rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Prev
            </a>
            <h2 class="calendar-month-title">
                {{ $monthName }} {{ $year }}
            </h2>
            <a href="{{ route('schedules.index', ['year' => $nextYear, 'month' => $nextMonth]) }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 4px; padding: 0.4rem 0.85rem;">
                Next
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>

        @if(Auth::user()->isAdmin())
            <div>
                <button onclick="openQuickScheduleModal()" class="btn btn-primary btn-sm" style="width: 100%;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    Atur Jadwal Tema
                </button>
            </div>
        @endif
    </div>

    <!-- CALENDAR GRID CONTAINER -->
    <div class="card-body" style="padding: 1rem;">
        <div class="calendar-scroll-container">
            <div class="calendar-grid">
                <!-- Day headers -->
                <div class="calendar-day-header">Min</div>
                <div class="calendar-day-header">Sen</div>
                <div class="calendar-day-header">Sel</div>
                <div class="calendar-day-header">Rab</div>
                <div class="calendar-day-header">Kam</div>
                <div class="calendar-day-header">Jum</div>
                <div class="calendar-day-header">Sab</div>

                <!-- Empty cells for preceding month padding -->
                @for ($i = 0; $i < $firstDayIndex; $i++)
                    <div class="calendar-day-cell empty"></div>
                @endfor

                <!-- Active Days Grid -->
                @for ($day = 1; $day <= $totalDays; $day++)
                    @php
                        $currentDateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        $currentDate = strtotime($currentDateStr);
                        
                        // Filter themes active on this date
                        $dayThemes = $themes->filter(function($t) use ($currentDate) {
                            $start = strtotime($t->start_date->format('Y-m-d'));
                            $end = strtotime($t->end_date->format('Y-m-d'));
                            return $currentDate >= $start && $currentDate <= $end;
                        });
                        
                        $isToday = $currentDateStr === date('Y-m-d');
                    @endphp

                    <div class="calendar-day-cell {{ $isToday ? 'today' : '' }}" 
                         @if(Auth::user()->isAdmin()) 
                            onclick="openQuickScheduleForDate('{{ $currentDateStr }}')" 
                            style="cursor: pointer;" 
                         @endif>
                        <span class="calendar-day-number">{{ $day }}</span>
                        
                        <div style="margin-top: 4px; display: flex; flex-direction: column; gap: 3px;">
                            @foreach($dayThemes as $theme)
                                @php
                                    $color = !empty($theme->color_palette) ? $theme->color_palette[0] : '#0f4c81';
                                @endphp
                                <div class="calendar-theme-bar" 
                                     style="background-color: {{ $color }}; border-left: 3px solid rgba(0,0,0,0.3); text-shadow: 0 1px 2px rgba(0,0,0,0.4);" 
                                     title="{{ $theme->name }}"
                                     onclick="event.stopPropagation(); openDetailsModal({{ json_encode($theme) }}, '{{ asset('') }}')">
                                    {{ $theme->name }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>

<!-- SCHEDULE DETAIL / EDIT MODAL -->
<div id="scheduleModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.5); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 650px; max-height: 90vh; display: flex; flex-direction: column; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <div>
                <h3 id="modalThemeName">Detail Tema</h3>
                <span class="badge badge-active" id="modalThemeStatus" style="margin-top: 4px;"></span>
            </div>
            <button onclick="closeScheduleModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="overflow-y: auto; flex: 1; padding: 1.5rem;">
            <!-- Guideline Photo Banner -->
            <div id="modalBannerContainer" style="height: 180px; border-radius: var(--radius-md); overflow: hidden; margin-bottom: 1.25rem;">
                <img id="modalBannerImg" src="" alt="Theme Banner" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <!-- Description -->
            <div style="margin-bottom: 1.25rem;">
                <span class="info-label">Deskripsi Arahan:</span>
                <p id="modalThemeDesc" style="font-size: 0.9rem; color: var(--text-main); margin-top: 0.25rem; line-height: 1.5; white-space: pre-line;"></p>
            </div>

            <!-- Color Palette -->
            <div style="margin-bottom: 1.5rem;">
                <span class="info-label">Palet Warna Resmi:</span>
                <div id="modalPaletteContainer" class="palette-swatches" style="margin-top: 0.5rem; gap: 8px;"></div>
            </div>

            <!-- Date Range Scheduling Form (Only editable for Admin, read-only for Staff) -->
            <form id="scheduleForm" method="POST" action="">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; background-color: var(--bg-main); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="modalStartDate">Tanggal Mulai:</label>
                        <input type="date" name="start_date" id="modalStartDate" class="form-control" autocomplete="off" 
                               {{ Auth::user()->isAdmin() ? '' : 'readonly disabled' }} required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="modalEndDate">Tanggal Selesai:</label>
                        <input type="date" name="end_date" id="modalEndDate" class="form-control" autocomplete="off" 
                               {{ Auth::user()->isAdmin() ? '' : 'readonly disabled' }} required>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                    <button type="button" onclick="closeScheduleModal()" class="btn btn-secondary">Tutup</button>
                    @if(Auth::user()->isAdmin())
                        <button type="submit" class="btn btn-primary">Simpan Perubahan Jadwal</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ADMIN QUICK SCHEDULE ATUR TEMA MODAL -->
@if(Auth::user()->isAdmin())
<div id="quickScheduleModal" style="display: none; position: fixed; inset: 0; background-color: rgba(15, 51, 87, 0.5); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; padding: 2rem;">
    <div class="card" style="width: 100%; max-width: 500px; display: flex; flex-direction: column; margin-bottom: 0; animation: fadeIn 0.3s ease;">
        <div class="card-header">
            <h3>Atur Jadwal Tema Toko</h3>
            <button onclick="closeQuickScheduleModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <form id="quickScheduleForm" method="POST" action="">
                @csrf
                <div class="form-group">
                    <label for="theme_select">Pilih Tema VM:</label>
                    <select id="theme_select" class="form-control" onchange="updateQuickFormAction(this.value)" required>
                        <option value="">-- Pilih Tema Toko --</option>
                        @foreach($allThemes as $t)
                            <option value="{{ $t->id }}" data-start="{{ $t->start_date->format('Y-m-d') }}" data-end="{{ $t->end_date->format('Y-m-d') }}">
                                {{ $t->name }} ({{ $t->season }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                    <div class="form-group">
                        <label for="quick_start_date">Tanggal Mulai:</label>
                        <input type="date" name="start_date" id="quick_start_date" class="form-control" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label for="quick_end_date">Tanggal Selesai:</label>
                        <input type="date" name="end_date" id="quick_end_date" class="form-control" autocomplete="off" required>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1.25rem;">
                    <button type="button" onclick="closeQuickScheduleModal()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Terapkan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
    // 1. Theme details modal
    function openDetailsModal(theme, assetBaseUrl) {
        document.getElementById('modalThemeName').textContent = theme.name;
        document.getElementById('modalThemeStatus').textContent = theme.status.toUpperCase();
        document.getElementById('modalThemeStatus').className = 'badge badge-' + theme.status;
        document.getElementById('modalThemeDesc').textContent = theme.description || 'Tidak ada deskripsi arahan visual.';
        
        // Setup Date inputs
        document.getElementById('modalStartDate').value = theme.start_date.substring(0, 10);
        document.getElementById('modalEndDate').value = theme.end_date.substring(0, 10);

        // Setup Form Action Route
        const form = document.getElementById('scheduleForm');
        form.action = assetBaseUrl + 'schedules/' + theme.id + '/update-dates';

        // Setup Banner image
        const bannerContainer = document.getElementById('modalBannerContainer');
        const bannerImg = document.getElementById('modalBannerImg');
        
        if (theme.guideline_image) {
            let cleanPath = theme.guideline_image.replace(/^(storage\/|public\/)+/i, '');
            let imgUrl = (cleanPath.startsWith('demo/') || cleanPath.startsWith('http://') || cleanPath.startsWith('https://'))
                ? (cleanPath.startsWith('http') ? cleanPath : assetBaseUrl + cleanPath)
                : assetBaseUrl + 'storage/' + cleanPath;
            bannerImg.src = imgUrl;
            bannerContainer.style.display = 'block';
        } else {
            bannerContainer.style.display = 'none';
        }

        // Setup Color swatches
        const paletteContainer = document.getElementById('modalPaletteContainer');
        paletteContainer.innerHTML = '';
        if (theme.color_palette && theme.color_palette.length > 0) {
            theme.color_palette.forEach(color => {
                const span = document.createElement('span');
                span.className = 'swatch';
                span.style.backgroundColor = color;
                span.style.width = '28px';
                span.style.height = '28px';
                span.style.borderRadius = '4px';
                span.title = color;
                paletteContainer.appendChild(span);
            });
        } else {
            paletteContainer.innerHTML = '<span style="font-size: 0.8rem; color: var(--text-muted);">Belum ditentukan</span>';
        }

        document.getElementById('scheduleModal').style.display = 'flex';
    }

    function closeScheduleModal() {
        document.getElementById('scheduleModal').style.display = 'none';
    }

    // 2. Admin Quick Schedule Modal
    function openQuickScheduleForDate(dateStr) {
        document.getElementById('quick_start_date').value = dateStr;
        document.getElementById('quick_end_date').value = dateStr;
        document.getElementById('theme_select').value = '';
        document.getElementById('quickScheduleForm').action = '';
        openQuickScheduleModal();
    }

    function openQuickScheduleModal() {
        document.getElementById('quickScheduleModal').style.display = 'flex';
    }

    function closeQuickScheduleModal() {
        document.getElementById('quickScheduleModal').style.display = 'none';
    }

    function updateQuickFormAction(themeId) {
        const form = document.getElementById('quickScheduleForm');
        const select = document.getElementById('theme_select');
        const selectedOption = select.options[select.selectedIndex];
        
        if (themeId) {
            form.action = '{{ asset('') }}' + 'schedules/' + themeId + '/update-dates';
            
            // Prefill dates
            const start = selectedOption.getAttribute('data-start');
            const end = selectedOption.getAttribute('data-end');
            document.getElementById('quick_start_date').value = start;
            document.getElementById('quick_end_date').value = end;
        } else {
            form.action = '';
            document.getElementById('quick_start_date').value = '';
            document.getElementById('quick_end_date').value = '';
        }
    }

    // Close modals when clicking outside
    window.onclick = function(event) {
        const scheduleModal = document.getElementById('scheduleModal');
        const quickModal = document.getElementById('quickScheduleModal');
        if (event.target === scheduleModal) {
            closeScheduleModal();
        }
        if (event.target === quickModal) {
            closeQuickScheduleModal();
        }
    }
</script>

<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
    }

    .calendar-day-header {
        text-align: center;
        font-weight: 700;
        color: var(--primary-dark);
        background-color: var(--primary-light);
        padding: 0.6rem;
        border-radius: var(--radius-sm);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .calendar-day-cell {
        min-height: 120px;
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 0.75rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .calendar-day-cell:not(.empty):hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-md);
    }

    .calendar-day-cell.empty {
        background-color: var(--bg-main);
        border-style: dashed;
        opacity: 0.5;
    }

    .calendar-day-cell.today {
        border: 2px solid var(--primary);
        background-color: rgba(59, 130, 246, 0.12);
    }

    .calendar-day-number {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 1.1rem;
        color: var(--text-main);
    }

    .calendar-day-cell.today .calendar-day-number {
        color: var(--primary);
    }

    .calendar-theme-bar {
        font-size: 0.725rem;
        font-weight: 700;
        color: #ffffff;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        cursor: pointer;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: transform 0.15s ease;
    }

    .calendar-theme-bar:hover {
        transform: scale(1.03);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 0.5rem !important;
        }
        .calendar-scroll-container {
            width: 100% !important;
            overflow-x: hidden !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .calendar-grid {
            display: grid !important;
            grid-template-columns: repeat(7, 1fr) !important;
            gap: 2px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        .calendar-day-header {
            display: block !important;
            font-size: 0.65rem !important;
            padding: 0.35rem 1px !important;
            font-weight: 800 !important;
            text-align: center !important;
            box-sizing: border-box !important;
        }
        .calendar-day-cell {
            min-height: 44px !important;
            height: auto !important;
            aspect-ratio: 1 / 1 !important;
            padding: 2px !important;
            border-radius: 6px !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            align-items: center !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
        }
        .calendar-day-cell.empty {
            display: flex !important;
        }
        .calendar-day-number {
            font-size: 0.68rem !important;
            font-weight: 800 !important;
            width: 16px !important;
            height: 16px !important;
            line-height: 16px !important;
            text-align: center !important;
            margin: 0 auto !important;
        }
        .calendar-theme-bar {
            font-size: 0.48rem !important;
            padding: 1px 2px !important;
            border-radius: 3px !important;
            margin-top: 1px !important;
            line-height: 1.1 !important;
            font-weight: 700 !important;
            width: 100% !important;
            text-align: center !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }
</style>
@endsection
