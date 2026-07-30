<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - MerchControl</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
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

        <!-- SISI KANAN (Login & Simulator Panel) -->
        <div class="login-right">
            <div class="login-card">
                <div class="login-header">
                    <span>Selamat Datang</span>
                    <h3>Masuk ke akun Anda</h3>
                    <p>Gunakan akun demo atau Google simulasi Anda untuk melanjutkan.</p>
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

                <!-- Google Login Button Simulation -->
                <div style="margin-bottom: 2rem;">
                    <button type="button" class="btn-simulation" style="width: 100%; border-color: #dadce0;" onclick="toggleSimulator()">
                        <svg width="18" height="18" viewBox="0 0 24 24" style="margin-right: 8px;">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v3.92h6.69c-.29 1.5-1.14 2.77-2.4 3.61v3h3.86c2.26-2.09 3.59-5.17 3.59-8.46z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.97-1.08 7.96-2.91l-3.86-3c-1.08.72-2.45 1.16-4.1 1.16-3.15 0-5.81-2.13-6.76-5.01H1.33v3.1A11.98 11.98 0 0 0 12 24z"/>
                            <path fill="#FBBC05" d="M5.24 14.24a7.16 7.16 0 0 1 0-4.48v-3.1H1.33a11.98 11.98 0 0 0 0 10.68l3.91-3.1z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.32 0 3.32 2.68 1.33 6.66l3.91 3.1c.95-2.88 3.61-5.01 6.76-5.01z"/>
                        </svg>
                        Lanjutkan dengan Google
                    </button>
                    <p class="simulation-note" style="margin-top: 0.5rem; text-align: left;">Pengguna pertama otomatis menjadi Admin Pusat. Pengguna berikutnya menjadi Staf Toko.</p>
                </div>

                <!-- Simulation Quick Access Box -->
                <div class="simulation-box" id="simulatorBox">
                    <h4>Pilih Akun Simulasi Masuk</h4>
                    <div class="simulation-buttons">
                        <form action="{{ route('login.bypass') }}" method="POST">
                            @csrf
                            <input type="hidden" name="email" value="admin@merchcontrol.id">
                            <button type="submit" class="btn-simulation" style="width: 100%;">
                                <span class="avatar-initial" style="width: 24px; height: 24px; font-size: 0.75rem; border: none; background-color: var(--primary);">A</span>
                                Masuk sebagai Admin Pusat (VM)
                            </button>
                        </form>
                        
                        <form action="{{ route('login.bypass') }}" method="POST" style="display: flex; flex-direction: column; gap: 0.4rem; width: 100%;">
                            @csrf
                            <label for="store_email" style="font-size: 0.8rem; font-weight: 700; text-align: left; color: var(--text-main); margin-top: 0.5rem;">Masuk sebagai Staf Toko:</label>
                            <div style="display: flex; gap: 0.5rem; width: 100%;">
                                <select name="email" id="store_email" class="form-control" style="flex: 1; padding: 0.5rem; font-size: 0.85rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); outline: none;">
                                    @foreach(\App\Models\User::where('role', 'staff')->get() as $storeUser)
                                        <option value="{{ $storeUser->email }}">{{ $storeUser->store_name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-secondary btn-sm" style="padding: 0.5rem 1rem; border-radius: var(--radius-sm); font-size: 0.85rem; white-space: nowrap;">
                                    Masuk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSimulator() {
            // Simulator box is visible by default for easy demo, but can be toggled
            const box = document.getElementById('simulatorBox');
            if(box.style.display === 'none') {
                box.style.display = 'block';
            } else {
                // Keep it visible for ease of testing or animate
            }
        }
    </script>
</body>
</html>
