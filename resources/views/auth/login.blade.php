<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - MerchControl</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .role-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.25rem;
            margin-top: 1.5rem;
        }

        @media (max-width: 600px) {
            .role-cards-grid {
                grid-template-columns: 1fr !important;
            }
        }

        .modern-role-card {
            background-color: #ffffff;
            border: 2px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 1.75rem 1.25rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-sm);
        }

        .modern-role-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--card-accent-gradient);
            transition: height 0.3s ease;
        }

        .modern-role-card:hover {
            transform: translateY(-6px);
            border-color: var(--card-hover-border);
            box-shadow: 0 12px 25px -5px rgba(15, 76, 129, 0.15);
        }

        .modern-role-card:hover::before {
            height: 8px;
        }

        .role-icon-box {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            box-shadow: var(--shadow-md);
            transition: transform 0.3s ease;
        }

        .modern-role-card:hover .role-icon-box {
            transform: scale(1.08);
        }

        /* Modal Overlay Styling */
        .login-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(10, 30, 50, 0.6);
            backdrop-filter: blur(6px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            animation: fadeIn 0.25s ease forwards;
        }

        .login-modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            border-radius: var(--radius-lg);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: modalSlideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes modalSlideUp {
            from { opacity: 0; transform: translateY(20px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- SISI KIRI (Geometric Deep Blue Branding) -->
        <div class="login-left">
            <div class="login-brand">
                <div class="brand-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                MerchControl
            </div>
            
            <div class="login-left-content">
                <h2>Kendalikan Visual Merchandising Toko Anda</h2>
                <p>Kelola tema toko, jadwal display, checklist compliance, dan pantau progres seluruh toko dari satu dashboard secara real-time.</p>
            </div>
            
            <div class="login-footer-text">
                &copy; {{ date('Y') }} MerchControl. Semua Hak Dilindungi.
            </div>
        </div>

        <!-- SISI KANAN (Role Selection Panel) -->
        <div class="login-right">
            <div class="login-card">
                <div class="login-header">
                    <span>Portal Akses Resmi</span>
                    <h3>Pilih Akses Pengguna</h3>
                    <p>Silakan pilih peran akun Anda untuk memasukkan PIN keamanan.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        {{ session('error') }}
                    </div>
                @endif

                <!-- 4 KOTAK MODERN PILIH ROLE -->
                <div class="role-cards-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
                    <!-- KOTAK 1: ADMIN PUSAT -->
                    <div class="modern-role-card" 
                         style="--card-accent-gradient: linear-gradient(90deg, #0f4c81 0%, #3b82f6 100%); --card-hover-border: #0f4c81;"
                         onclick="openAdminModal()">
                        <div class="role-icon-box" style="background: linear-gradient(135deg, #0f4c81 0%, #1e3a8a 100%); color: #ffffff;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                        <h4 style="margin: 0; font-size: 1.05rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">Admin Pusat</h4>
                        <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Pusat & Strategi</span>
                        <span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 0.7rem; font-weight: 700; margin-top: 6px; border: 1px solid #bfdbfe;">🔑 PIN DEMO: 111111</span>
                        <div style="margin-top: 0.75rem; font-size: 0.75rem; font-weight: 700; color: var(--primary);">
                            Akses Masuk &rarr;
                        </div>
                    </div>

                    <!-- KOTAK 2: REGIONAL INSPECTOR -->
                    <div class="modern-role-card" 
                         style="--card-accent-gradient: linear-gradient(90deg, #7c3aed 0%, #8b5cf6 100%); --card-hover-border: #7c3aed;"
                         onclick="openRegionalModal()">
                        <div class="role-icon-box" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%); color: #ffffff;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s-8-4.5-8-11.8A8 8 0 0 1 12 2a8 8 0 0 1 8 8.2c0 7.3-8 11.8-8 11.8z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <h4 style="margin: 0; font-size: 1.05rem; color: #5b21b6; font-family: 'Outfit', sans-serif;">VM Regional</h4>
                        <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Audit Wilayah</span>
                        <span class="badge" style="background: #f5f3ff; color: #6d28d9; font-size: 0.7rem; font-weight: 700; margin-top: 6px; border: 1px solid #ddd6fe;">🔑 PIN DEMO: 222222</span>
                        <div style="margin-top: 0.75rem; font-size: 0.75rem; font-weight: 700; color: #7c3aed;">
                            Akses Masuk &rarr;
                        </div>
                    </div>

                    <!-- KOTAK 3: MANAGER TOKO -->
                    <div class="modern-role-card" 
                         style="--card-accent-gradient: linear-gradient(90deg, #d97706 0%, #f59e0b 100%); --card-hover-border: #d97706;"
                         onclick="openManagerModal()">
                        <div class="role-icon-box" style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%); color: #ffffff;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="8.5" cy="7" r="4"/>
                            </svg>
                        </div>
                        <h4 style="margin: 0; font-size: 1.05rem; color: #92400e; font-family: 'Outfit', sans-serif;">Manager Toko</h4>
                        <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Monitoring Toko</span>
                        <span class="badge" style="background: #fffbeb; color: #b45309; font-size: 0.7rem; font-weight: 700; margin-top: 6px; border: 1px solid #fde68a;">🔑 PIN DEMO: 333333</span>
                        <div style="margin-top: 0.75rem; font-size: 0.75rem; font-weight: 700; color: #d97706;">
                            Akses Masuk &rarr;
                        </div>
                    </div>

                    <!-- KOTAK 4: STAF CABANG -->
                    <div class="modern-role-card" 
                         style="--card-accent-gradient: linear-gradient(90deg, #059669 0%, #10b981 100%); --card-hover-border: #059669;"
                         onclick="openStaffModal()">
                        <div class="role-icon-box" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #ffffff;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                            </svg>
                        </div>
                        <h4 style="margin: 0; font-size: 1.05rem; color: #065f46; font-family: 'Outfit', sans-serif;">Staf Cabang</h4>
                        <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px;">Eksekusi Checklist</span>
                        <span class="badge" style="background: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700; margin-top: 6px; border: 1px solid #a7f3d0;">🔑 PIN DEMO: 444444</span>
                        <div style="margin-top: 0.75rem; font-size: 0.75rem; font-weight: 700; color: #059669;">
                            Akses Masuk &rarr;
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ADMIN PUSAT -->
    <div class="login-modal-overlay" id="adminModal">
        <div class="login-modal-card">
            <div style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%); padding: 1.5rem; color: white; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #60a5fa;">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <div>
                        <h3 style="color: white; margin: 0; font-size: 1.15rem;">Masuk Admin Pusat</h3>
                        <span style="font-size: 0.75rem; opacity: 0.85;">Masukkan 6-Digit PIN Keamanan</span>
                    </div>
                </div>
                <button onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            
            <div style="padding: 1.75rem;">
                <form action="{{ route('login.bypass') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" value="admin@merchcontrol.id">
                    
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="admin_pin" style="font-weight: 700; font-size: 0.85rem; color: var(--primary-dark); margin-bottom: 0.5rem; display: block; text-align: center;">PIN DEMO Admin Pusat (111111):</label>
                        <input type="password" name="pin" id="admin_pin" maxlength="6" autofocus placeholder="111111" required autocomplete="current-password"
                               style="width: 100%; text-align: center; letter-spacing: 0.5em; font-size: 1.5rem; font-weight: 800; padding: 0.75rem; border-radius: var(--radius-md); border: 2px solid var(--border-color); outline: none;"
                               onfocus="this.style.borderColor='var(--primary)'">
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                        <button type="submit" class="btn btn-primary" style="flex: 2;">Masuk Admin &rarr;</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL REGIONAL: REGIONAL INSPECTOR LOGIN -->
    <div class="login-modal-overlay" id="regionalModal">
        <div class="login-modal-card">
            <div style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%); padding: 1.5rem; color: white; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #c4b5fd;">
                        <path d="M12 22s-8-4.5-8-11.8A8 8 0 0 1 12 2a8 8 0 0 1 8 8.2c0 7.3-8 11.8-8 11.8z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <div>
                        <h3 style="color: white; margin: 0; font-size: 1.15rem;">Masuk VM Regional</h3>
                        <span style="font-size: 0.75rem; opacity: 0.85;">Pilih Wilayah & Masukkan PIN Keamanan</span>
                    </div>
                </div>
                <button onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            
            <div style="padding: 1.75rem;">
                <form action="{{ route('login.bypass') }}" method="POST">
                    @csrf
                    
                    <!-- STEP 1: PILIH WILAYAH REGIONAL -->
                    <div class="form-group" style="margin-bottom: 1.25rem;">
                        <label for="regional_email" style="font-weight: 700; font-size: 0.85rem; color: #5b21b6; margin-bottom: 0.4rem; display: block;">Pilih Akun VM Regional:</label>
                        <select name="email" id="regional_email" class="form-control" required style="width: 100%; padding: 0.75rem; font-size: 0.95rem; font-weight: 600; border-radius: var(--radius-md); border: 2px solid var(--border-color); background-color: #fafbfc; color: var(--primary-dark);">
                            @foreach(\App\Models\User::where('role', 'regional')->orderBy('name', 'asc')->get() as $regUser)
                                <option value="{{ $regUser->email }}">{{ $regUser->name }} ({{ $regUser->region->name ?? 'Regional' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- STEP 2: INPUT PIN -->
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="regional_pin" style="font-weight: 700; font-size: 0.85rem; color: #5b21b6; margin-bottom: 0.5rem; display: block; text-align: center;">PIN DEMO VM Regional (222222):</label>
                        <input type="password" name="pin" id="regional_pin" maxlength="6" placeholder="222222" required autocomplete="current-password"
                               style="width: 100%; text-align: center; letter-spacing: 0.5em; font-size: 1.5rem; font-weight: 800; padding: 0.75rem; border-radius: var(--radius-md); border: 2px solid var(--border-color); outline: none;"
                               onfocus="this.style.borderColor='#7c3aed'">
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                        <button type="submit" class="btn" style="flex: 2; background-color: #7c3aed; color: white; border: none; font-weight: 700;">Masuk Regional &rarr;</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL MANAGER: STORE MANAGER LOGIN -->
    <div class="login-modal-overlay" id="managerModal">
        <div class="login-modal-card">
            <div style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%); padding: 1.5rem; color: white; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #fde68a;">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                    </svg>
                    <div>
                        <h3 style="color: white; margin: 0; font-size: 1.15rem;">Masuk Manager Toko</h3>
                        <span style="font-size: 0.75rem; opacity: 0.85;">Pilih Cabang & Masukkan PIN Keamanan</span>
                    </div>
                </div>
                <button onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            
            <div style="padding: 1.75rem;">
                <form action="{{ route('login.bypass') }}" method="POST">
                    @csrf
                    
                    <!-- STEP 1: PILIH CABANG MANAGER -->
                    <div class="form-group" style="margin-bottom: 1.25rem;">
                        <label for="manager_email" style="font-weight: 700; font-size: 0.85rem; color: #92400e; margin-bottom: 0.4rem; display: block;">Pilih Cabang Manager:</label>
                        <select name="email" id="manager_email" class="form-control" required style="width: 100%; padding: 0.75rem; font-size: 0.95rem; font-weight: 600; border-radius: var(--radius-md); border: 2px solid var(--border-color); background-color: #fafbfc; color: var(--primary-dark);">
                            @foreach(\App\Models\User::where('role', 'manager')->orderBy('store_name', 'asc')->get() as $mgrUser)
                                <option value="{{ $mgrUser->email }}">Manager {{ $mgrUser->store_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- STEP 2: INPUT PIN -->
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="manager_pin" style="font-weight: 700; font-size: 0.85rem; color: #92400e; margin-bottom: 0.5rem; display: block; text-align: center;">PIN DEMO Manager Toko (333333):</label>
                        <input type="password" name="pin" id="manager_pin" maxlength="6" placeholder="333333" required autocomplete="current-password"
                               style="width: 100%; text-align: center; letter-spacing: 0.5em; font-size: 1.5rem; font-weight: 800; padding: 0.75rem; border-radius: var(--radius-md); border: 2px solid var(--border-color); outline: none;"
                               onfocus="this.style.borderColor='#d97706'">
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                        <button type="submit" class="btn" style="flex: 2; background-color: #d97706; color: white; border: none; font-weight: 700;">Masuk Manager &rarr;</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL STAFF: STAF CABANG LOGIN -->
    <div class="login-modal-overlay" id="staffModal">
        <div class="login-modal-card">
            <div style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 1.5rem; color: white; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #a7f3d0;">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                    </svg>
                    <div>
                        <h3 style="color: white; margin: 0; font-size: 1.15rem;">Masuk Staf Cabang</h3>
                        <span style="font-size: 0.75rem; opacity: 0.85;">Pilih Cabang & Masukkan PIN Keamanan</span>
                    </div>
                </div>
                <button onclick="closeModals()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            
            <div style="padding: 1.75rem;">
                <form action="{{ route('login.bypass') }}" method="POST">
                    @csrf
                    
                    <!-- STEP 1: PILIH CABANG -->
                    <div class="form-group" style="margin-bottom: 1.25rem;">
                        <label for="store_email" style="font-weight: 700; font-size: 0.85rem; color: var(--primary-dark); margin-bottom: 0.4rem; display: block;">Pilih Cabang Toko:</label>
                        <select name="email" id="store_email" class="form-control" required style="width: 100%; padding: 0.75rem; font-size: 0.95rem; font-weight: 600; border-radius: var(--radius-md); border: 2px solid var(--border-color); background-color: #fafbfc; color: var(--primary-dark);">
                            @foreach(\App\Models\User::where('role', 'staff')->orderBy('store_name', 'asc')->get() as $storeUser)
                                <option value="{{ $storeUser->email }}">{{ $storeUser->store_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- STEP 2: INPUT PIN -->
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="staff_pin" style="font-weight: 700; font-size: 0.85rem; color: var(--primary-dark); margin-bottom: 0.4rem; display: block; text-align: center;">PIN DEMO Staf Cabang (444444):</label>
                        <input type="password" name="pin" id="staff_pin" maxlength="6" placeholder="444444" required autocomplete="current-password" 
                               style="width: 100%; text-align: center; letter-spacing: 0.5em; font-size: 1.5rem; font-weight: 800; padding: 0.75rem; border-radius: var(--radius-md); border: 2px solid var(--border-color); outline: none;"
                               onfocus="this.style.borderColor='#059669'">
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <button type="button" onclick="closeModals()" class="btn btn-secondary" style="flex: 1;">Batal</button>
                        <button type="submit" class="btn btn-success" style="flex: 2; color: white;">Masuk Cabang &rarr;</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAdminModal() {
            closeModals();
            document.getElementById('adminModal').style.display = 'flex';
            setTimeout(() => document.getElementById('admin_pin').focus(), 100);
        }

        function openRegionalModal() {
            closeModals();
            document.getElementById('regionalModal').style.display = 'flex';
            setTimeout(() => document.getElementById('regional_pin').focus(), 100);
        }

        function openManagerModal() {
            closeModals();
            document.getElementById('managerModal').style.display = 'flex';
            setTimeout(() => document.getElementById('manager_pin').focus(), 100);
        }

        function openStaffModal() {
            closeModals();
            document.getElementById('staffModal').style.display = 'flex';
            setTimeout(() => document.getElementById('staff_pin').focus(), 100);
        }

        function closeModals() {
            if(document.getElementById('adminModal')) document.getElementById('adminModal').style.display = 'none';
            if(document.getElementById('regionalModal')) document.getElementById('regionalModal').style.display = 'none';
            if(document.getElementById('managerModal')) document.getElementById('managerModal').style.display = 'none';
            if(document.getElementById('staffModal')) document.getElementById('staffModal').style.display = 'none';
        }

        // Close modal when clicking outside overlay
        window.onclick = function(event) {
            if (event.target.classList.contains('login-modal-overlay')) {
                closeModals();
            }
        };
    </script>
</body>
</html>
