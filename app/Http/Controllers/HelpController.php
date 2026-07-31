<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    public function index()
    {
        $contactInfo = [
            'whatsapp_display' => '0895-8063-17711',
            'whatsapp_number' => '62895806317711',
            'whatsapp_url' => 'https://wa.me/62895806317711?text=Halo%20Tim%20Visual%20Merchandising%20YKR%2C%20saya%20ingin%20bertanya%20mengenai%20MerchControl...',
            'email' => 'visualmerchandisingykr@gmail.com',
            'qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode('https://wa.me/62895806317711?text=Halo%20Tim%20Visual%20Merchandising%20YKR'),
        ];

        $faqs = [
            [
                'question' => 'Bagaimana cara mengisi checklist VM mingguan cabang?',
                'answer' => 'Masuk ke menu **Checklist VM** di sidebar, pilih tugas display yang aktif, unggah foto bukti display fisik toko Anda, isi catatan jika ada kendala, lalu klik **Kirim Laporan Checklist**.'
            ],
            [
                'question' => 'Bagaimana jika ada alat / props display toko yang rusak?',
                'answer' => 'Buka menu **Inventaris Props Toko** di sidebar bawah. Pada form alat yang rusak, masukkan jumlah unit pada kolom **Rusak / Perlu Perbaikan**, berikan catatan kondisi kerusakan (misal: *Rangka bengkok / Akrilik retak*), lalu simpan.'
            ],
            [
                'question' => 'Dimana cabang toko bisa melihat hasil nilai dan peringkat bulanan?',
                'answer' => 'Semua laporan yang telah selesai di-arsip oleh Admin Pusat dapat dilihat di menu **Arsip Tema Toko**. Pada halaman tersebut terdapat podium 3 besar cabang terbaik serta tabel peringkat lengkap 9 toko cabang.'
            ],
            [
                'question' => 'Kapan batas waktu (deadline) pengunggahan bukti display?',
                'answer' => 'Batas waktu pengunggahan foto display mengikuti tanggal pelaksanaan yang tercantum pada menu **Jadwal Display**. Pastikan cabang toko Anda mengirimkan foto tepat waktu sebelum status tema dipindahkan ke arsip.'
            ],
            [
                'question' => 'Bagaimana jika lupa password atau terkendala login akun toko?',
                'answer' => 'Silakan hubungi Tim Visual Merchandising Pusat melalui WhatsApp `0895-8063-17711` atau email `visualmerchandisingykr@gmail.com` dengan menginfokan nama cabang toko Anda untuk riset password.'
            ],
        ];

        return view('help.index', compact('contactInfo', 'faqs'));
    }
}
