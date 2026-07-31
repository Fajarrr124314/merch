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

                <!-- 2 KOTAK MODERN PILIH ROLE -->
                <div class="role-cards-grid">
                    <!-- KOTAK 1: ADMIN PUSAT -->
                    <div class="modern-role-card" 
                         style="--card-accent-gradient: linear-gradient(90deg, #0f4c81 0%, #3b82f6 100%); --card-hover-border: #0f4c81;"
                         onclick="openAdminModal()">
                        <div class="role-icon-box" style="background: linear-gradient(135deg, #0f4c81 0%, #1e3a8a 100%); color: #ffffff;">
                            <!-- Sleek Modern Outline Lock & Key Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                <circle cx="12" cy="16" r="1.5"/>
                            </svg>
                        </div>
                        <h4 style="margin: 0; font-size: 1.1rem; color: var(--primary-dark); font-family: 'Outfit', sans-serif;">Admin Pusat</h4>
                        <span style="font-size: 0.775rem; color: var(--text-muted); margin-top: 4px;">Kelola VM & Panduan</span>
                        <div style="margin-top: 1rem; display: inline-flex; align-items: center; gap: 4px; font-size: 0.8rem; font-weight: 700; color: var(--primary);">
                            <span>Masuk PIN</span>
                            <span>&rarr;</span>
                        </div>
                    </div>

                    <!-- KOTAK 2: CABANG TOKO -->
                    <div class="modern-role-card" 
                         style="--card-accent-gradient: linear-gradient(90deg, #059669 0%, #10b981 100%); --card-hover-border: #059669;"
                         onclick="openStaffModal()">
                        <div class="role-icon-box" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #ffffff;">
                            <!-- Sleek Modern Outline Store Bag / Branch Tag Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        </div>
                        <h4 style="margin: 0; font-size: 1.1rem; color: #065f46; font-family: 'Outfit', sans-serif;">Cabang Toko</h4>
                        <span style="font-size: 0.775rem; color: var(--text-muted); margin-top: 4px;">Yogya & Griya Store</span>
                        <div style="margin-top: 1rem; display: inline-flex; align-items: center; gap: 4px; font-size: 0.8rem; font-weight: 700; color: #059669;">
                            <span>Pilih Cabang</span>
                            <span>&rarr;</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 1: ADMIN PIN LOGIN -->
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
                        <label for="admin_pin" style="font-weight: 700; font-size: 0.85rem; color: var(--primary-dark); margin-bottom: 0.5rem; display: block; text-align: center;">6-Digit PIN Admin:</label>
                        <input type="password" name="pin" id="admin_pin" maxlength="6" autofocus placeholder="• • • • • •" required 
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

    <!-- MODAL 2: CABANG TOKO SELECTION & PIN LOGIN -->
    <div class="login-modal-overlay" id="staffModal">
        <div class="login-modal-card">
            <div style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 1.5rem; color: white; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #6ee7b7;">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    <div>
                        <h3 style="color: white; margin: 0; font-size: 1.15rem;">Masuk Cabang Toko</h3>
                        <span style="font-size: 0.75rem; opacity: 0.85;">Pilih Cabang & Masukkan PIN</span>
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
                        <label for="staff_pin" style="font-weight: 700; font-size: 0.85rem; color: var(--primary-dark); margin-bottom: 0.4rem; display: block; text-align: center;">6-Digit PIN Cabang:</label>
                        <input type="password" name="pin" id="staff_pin" maxlength="6" placeholder="• • • • • •" required 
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

        function openStaffModal() {
            closeModals();
            document.getElementById('staffModal').style.display = 'flex';
            setTimeout(() => document.getElementById('staff_pin').focus(), 100);
        }

        function closeModals() {
            document.getElementById('adminModal').style.display = 'none';
            document.getElementById('staffModal').style.display = 'none';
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
