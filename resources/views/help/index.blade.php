@extends('layouts.dashboard')

@section('title', 'Pusat Bantuan & Layanan Support VM - MerchControl')
@section('header_title', 'Pusat Bantuan & Support')

@section('content')
<div style="margin-bottom: 2rem;">
    <!-- HEADER BANNER -->
    <div class="card help-header-banner" style="margin-bottom: 1.5rem;">
        <div class="card-body" style="padding: 1.75rem;">
            <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                <div class="help-header-icon-box" style="padding: 12px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div>
                    <h1 style="margin: 0; font-size: 1.6rem; font-weight: 800; font-family: 'Outfit', sans-serif;">
                        Pusat Bantuan & Layanan Support VM
                    </h1>
                    <p class="help-header-subtitle" style="margin: 0.35rem 0 0 0; font-size: 0.95rem; max-width: 720px;">
                        Pusat informasi panduan penggunaan sistem MerchControl, jawaban FAQ kendala operasional display, serta kontak langsung tim Visual Merchandising YKR.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN HELP LAYOUT GRID -->
    <div class="help-main-grid">
        
        <!-- LEFT COLUMN: FAQ & GUIDES -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <!-- FAQ ACCORDION CARD -->
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
                        </svg>
                        <h3 style="margin: 0; font-size: 1.2rem;">Pertanyaan Sering Diajukan (FAQ)</h3>
                    </div>
                    <!-- SEARCH FILTER INPUT -->
                    <div style="position: relative; width: 220px;">
                        <input type="text" id="faqSearchInput" onkeyup="filterFaqs()" placeholder="Cari pertanyaan..." class="form-control" style="padding-left: 2rem; font-size: 0.85rem; height: 36px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 10px; top: 11px;">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                </div>

                <div class="card-body" style="padding: 1.25rem;">
                    <div id="faqAccordionList" style="display: flex; flex-direction: column; gap: 0.85rem;">
                        @foreach($faqs as $index => $faq)
                            <div class="faq-item-card" style="border: 1px solid var(--border-color); border-radius: var(--radius-md); overflow: hidden; transition: all 0.2s ease;">
                                <button type="button" class="faq-toggle-btn" onclick="toggleFaq({{ $index }})" style="width: 100%; display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.15rem; background: var(--bg-card); border: none; text-align: left; cursor: pointer; font-weight: 700; font-family: 'Outfit', sans-serif; font-size: 0.95rem; color: var(--primary-dark);">
                                    <span class="faq-question-text" style="display: flex; align-items: center; gap: 8px;">
                                        <span style="background: var(--primary-light); color: var(--primary); width: 24px; height: 24px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 800; flex-shrink: 0;">Q</span>
                                        {{ $faq['question'] }}
                                    </span>
                                    <svg id="faqIcon-{{ $index }}" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.25s ease; color: var(--text-muted); flex-shrink: 0;">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>
                                <div id="faqAnswer-{{ $index }}" class="faq-answer-box" style="display: none; padding: 0 1.15rem 1.15rem 1.15rem; font-size: 0.9rem; line-height: 1.6; color: var(--text-main); border-top: 1px solid var(--border-color); background: var(--bg-main);">
                                    <div style="padding-top: 0.85rem;">
                                        {!! Str::markdown($faq['answer']) !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- QUICK 4-STEP WORKFLOW GUIDE -->
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0; font-size: 1.2rem; display: flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                        Alur Kerja & Operasional VM Cabang Toko
                    </h3>
                </div>
                <div class="card-body" style="padding: 1.25rem;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1rem; border-radius: var(--radius-md);">
                            <div style="font-weight: 800; color: var(--primary); font-size: 0.8rem; text-transform: uppercase; margin-bottom: 4px;">Langkah 1</div>
                            <strong style="font-size: 0.95rem; color: var(--primary-dark); display: block; margin-bottom: 4px;">Cek Tema & Jadwal</strong>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">Pantau tanggal pelaksanaan dan panduan display pada menu <strong>Jadwal Display</strong>.</p>
                        </div>
                        <div style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1rem; border-radius: var(--radius-md);">
                            <div style="font-weight: 800; color: var(--primary); font-size: 0.8rem; text-transform: uppercase; margin-bottom: 4px;">Langkah 2</div>
                            <strong style="font-size: 0.95rem; color: var(--primary-dark); display: block; margin-bottom: 4px;">Penataan Display Toko</strong>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">Pasang fixtures, signage, dan materi POSM fisik toko sesuai petunjuk tema VM.</p>
                        </div>
                        <div style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1rem; border-radius: var(--radius-md);">
                            <div style="font-weight: 800; color: var(--primary); font-size: 0.8rem; text-transform: uppercase; margin-bottom: 4px;">Langkah 3</div>
                            <strong style="font-size: 0.95rem; color: var(--primary-dark); display: block; margin-bottom: 4px;">Checklist Tema & Standart VM</strong>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">Buka menu <strong>Checklist Tema VM</strong> dan <strong>Checklist Standart VM</strong> (Supermarket, Public Area, Fashion, Food Court, Identitas Tampak Toko) untuk unggah bukti foto & audit standar visual.</p>
                        </div>
                        <div style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 1rem; border-radius: var(--radius-md);">
                            <div style="font-weight: 800; color: var(--primary); font-size: 0.8rem; text-transform: uppercase; margin-bottom: 4px;">Langkah 4</div>
                            <strong style="font-size: 0.95rem; color: var(--primary-dark); display: block; margin-bottom: 4px;">Update Inventaris Props</strong>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">Catat stok fisik alat pendukung display pada menu <strong>Inventaris Props Toko</strong>.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: DIRECT CONTACT & QR CODE -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            
            <!-- WHATSAPP DIRECT LIVE SUPPORT CARD -->
            <div class="card" style="border-top: 4px solid #25D366;">
                <div class="card-body" style="padding: 1.5rem; text-align: center;">
                    <div style="background: #dcfce7; color: #166534; width: 44px; height: 44px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                        </svg>
                    </div>

                    <h3 style="margin: 0; font-size: 1.25rem; font-family: 'Outfit', sans-serif;">Layanan WhatsApp Support</h3>
                    <p style="margin: 0.35rem 0 1.25rem 0; font-size: 0.85rem; color: var(--text-muted);">
                        Scan QR Code atau klik tombol di bawah untuk terhubung langsung via WhatsApp dengan Tim Visual Merchandising.
                    </p>

                    <!-- LIVE QR CODE EMBED (LOCAL STATIC ASSET - WORKS OFFLINE & ONLINE) -->
                    <div style="background: #ffffff; padding: 1rem; border-radius: var(--radius-md); display: inline-block; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color); margin-bottom: 1rem;">
                        <a href="{{ $contactInfo['whatsapp_url'] }}" target="_blank" title="Klik untuk Buka Chat WhatsApp Direct">
                            <img src="{{ $contactInfo['qr_code_url'] }}" alt="QR Code WhatsApp Support VM" width="160" height="160" style="display: block; border-radius: 8px; margin: 0 auto;">
                        </a>
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <span style="font-size: 0.75rem; color: var(--text-muted); display: block; font-weight: 700; text-transform: uppercase;">Nomor Official WA Support</span>
                        <strong style="font-size: 1.2rem; color: var(--primary-dark); font-family: monospace;">{{ $contactInfo['whatsapp_display'] }}</strong>
                    </div>

                    <a href="{{ $contactInfo['whatsapp_url'] }}" target="_blank" class="btn" style="background-color: #25D366; color: #ffffff; width: 100%; padding: 0.75rem; font-weight: 700; border-radius: var(--radius-md); display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-size: 0.95rem; border: none; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        Chat via WhatsApp Direct
                    </a>
                </div>
            </div>

            <!-- EMAIL SUPPORT CARD -->
            <div class="card">
                <div class="card-body" style="padding: 1.25rem;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 0.85rem;">
                        <div style="background: #e0f2fe; color: #0284c7; width: 38px; height: 38px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4 style="margin: 0; font-size: 1rem;">Email Support Official</h4>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Layanan bantuan via email resmi</span>
                        </div>
                    </div>

                    <div style="background: var(--bg-main); border: 1px solid var(--border-color); padding: 0.75rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-weight: 700; font-size: 0.85rem; color: var(--primary-dark); word-break: break-all; text-align: center;">
                        {{ $contactInfo['email'] }}
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                        <a href="mailto:{{ $contactInfo['email'] }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; justify-content: center; gap: 4px; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            Kirim Email
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="copyEmailText('{{ $contactInfo['email'] }}')" style="display: inline-flex; align-items: center; justify-content: center; gap: 4px; font-weight: 600;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                            Salin Email
                        </button>
                    </div>
                </div>
            </div>

            <!-- OPERATIONAL HOURS CARD -->
            <div class="card" style="background: var(--bg-card);">
                <div class="card-body" style="padding: 1.25rem;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 0.5rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <strong style="font-size: 0.85rem; color: var(--primary-dark);">Jam Operasional Layanan Support</strong>
                    </div>
                    <p style="margin: 0; font-size: 0.8rem; color: var(--text-muted); line-height: 1.5;">
                        Senin - Sabtu: <strong>08:00 - 17:00 WIB</strong><br>
                        Minggu & Hari Libur: <em>Responsif via WhatsApp Support</em>
                    </p>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    function toggleFaq(index) {
        const answerBox = document.getElementById('faqAnswer-' + index);
        const icon = document.getElementById('faqIcon-' + index);

        if (answerBox.style.display === 'none' || answerBox.style.display === '') {
            answerBox.style.display = 'block';
            icon.style.transform = 'rotate(180deg)';
        } else {
            answerBox.style.display = 'none';
            icon.style.transform = 'rotate(0deg)';
        }
    }

    function filterFaqs() {
        const query = document.getElementById('faqSearchInput').value.toLowerCase();
        const items = document.querySelectorAll('.faq-item-card');

        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function copyEmailText(email) {
        navigator.clipboard.writeText(email).then(() => {
            alert('Alamat email (' + email + ') berhasil disalin ke clipboard!');
        }).catch(err => {
            alert('Email: ' + email);
        });
    }
</script>
@endsection
