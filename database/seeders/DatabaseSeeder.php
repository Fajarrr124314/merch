<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Theme;
use App\Models\ChecklistTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeding Users
        User::create([
            'name' => 'Admin VM Pusat',
            'email' => 'admin@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'store_name' => null,
        ]);

        User::create([
            'name' => 'Staf Bandung',
            'email' => 'bandung@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Toko Bandung',
        ]);

        User::create([
            'name' => 'Staf Jakarta',
            'email' => 'jakarta@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Toko Jakarta',
        ]);

        User::create([
            'name' => 'Staf Surabaya',
            'email' => 'surabaya@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Toko Surabaya',
        ]);

        User::create([
            'name' => 'Staf Karawang',
            'email' => 'karawang@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Yogya Karawang',
        ]);

        User::create([
            'name' => 'Staf Purwakarta',
            'email' => 'purwakarta@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Yogya Purwakarta',
        ]);

        User::create([
            'name' => 'Staf Cikampek',
            'email' => 'cikampek@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Yogya Cikampek',
        ]);

        User::create([
            'name' => 'Staf Lembang',
            'email' => 'lembang@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Yogya Lembang',
        ]);

        User::create([
            'name' => 'Staf Pamanukan',
            'email' => 'pamanukan@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Yogya Pamanukan',
        ]);

        User::create([
            'name' => 'Staf Patrol',
            'email' => 'patrol@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Yogya Patrol',
        ]);

        User::create([
            'name' => 'Staf Grand Subang',
            'email' => 'grandsubang@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Yogya Grand Subang',
        ]);

        User::create([
            'name' => 'Staf Griya Subang',
            'email' => 'griyasubang@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Griya Subang',
        ]);

        User::create([
            'name' => 'Staf Griya Lembang',
            'email' => 'griyalembang@merchcontrol.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'store_name' => 'Griya Lembang',
        ]);

        // Seeding Themes
        Theme::create([
            'name' => 'Urban Kalcer',
            'season' => 'Autumn 2026',
            'start_date' => '2026-07-31',
            'end_date' => '2026-08-31',
            'color_palette' => ['#E05320', '#1A1A1A', '#3C8833', '#DF9D26', '#FFFFFF'],
            'guideline_image' => 'demo/summer.png',
            'status' => 'active',
            'description' => 'Tema "Urban Kalcer" bernuansa kasual jalanan modern. Menampilkan promosi Purchase with Purchase (PWP) kaos seharga Rp 49.900/Rp 69.900, voucher My Yogya Rp 50.000, serta area display interaktif tangki air Coin Drop Water.',
        ]);

        Theme::create([
            'name' => 'Back to School 2026',
            'season' => 'Autumn 2026',
            'start_date' => '2026-09-01',
            'end_date' => '2026-09-30',
            'color_palette' => ['#1D3557', '#457B9D', '#A8DADC', '#F1FAEE', '#E63946'],
            'guideline_image' => 'demo/school.png',
            'status' => 'draft',
            'description' => 'Tema edukatif menyambut tahun ajaran baru dengan tatanan dekorasi mirip loker sekolah kuno, tumpukan buku tebal klasik, dan mannequin dengan tas ransel kasual sekolah.',
        ]);

        Theme::create([
            'name' => 'Midnight Luxe',
            'season' => 'Winter 2025',
            'start_date' => '2025-12-01',
            'end_date' => '2025-12-31',
            'color_palette' => ['#0B0C10', '#1F2833', '#C5C6C7', '#66FCF1', '#45A29E'],
            'guideline_image' => 'demo/midnight.png',
            'status' => 'archived',
            'description' => 'Tema pesta akhir tahun yang elegan dengan latar belakang beludru hitam pekat bertabur kilau perak, pencahayaan spotlight hangat dramatis, dan gaun formal berpayet.',
        ]);

        // Seeding Checklist Templates
        ChecklistTemplate::create([
            'task_name' => 'Banner Promosi Utama Terpasang',
            'description' => 'Pasang banner promosi kampanye aktif di area pintu masuk depan toko.',
            'target_branches' => ['all'],
        ]);

        ChecklistTemplate::create([
            'task_name' => 'Hanging Mobile Tergantung',
            'description' => 'Gantung ornamen hanging mobile di lorong utama/koridor fashion.',
            'target_branches' => ['all'],
        ]);

        ChecklistTemplate::create([
            'task_name' => 'Poster Promosi di Area Kassa',
            'description' => 'Pasang poster promosi kasir/PWP di akrilik meja kasir.',
            'target_branches' => ['all'],
        ]);

        ChecklistTemplate::create([
            'task_name' => 'Poster Promosi di Area Lift/Eskalator',
            'description' => 'Pasang poster promosi di dinding depan lift atau pembatas eskalator.',
            'target_branches' => ['all'],
        ]);

        ChecklistTemplate::create([
            'task_name' => 'Mannequin Outfit Setup',
            'description' => 'Atur padu padan busana mannequin utama sesuai dengan tema panduan VM.',
            'target_branches' => ['all'],
        ]);
    }
}
