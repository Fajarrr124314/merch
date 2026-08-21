<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\StandardVmCategory;
use App\Models\StandardVmItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class StandardVmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Regions with regional VM inspectors
        $regionsData = [
            [
                'code' => 'KORWIL-JUNCTION',
                'name' => 'KORWIL JUNCTION',
                'regional_email' => 'regional.junction@merchcontrol.id',
                'regional_name' => 'VM Regional Junction',
                'stores' => [
                    'YOGYA RIAU',
                    'YOGYA SUNDA 60',
                    'GRIYA SETRASARI',
                    'GRIYA SETIABUDI',
                    'JUNCTION 8',
                    'GRIYA BATUNUNGGAL',
                    'YOGYA GRAND CIREBON',
                    'YOGYA SUMBERSARI JUNCTION',
                    'YOGYA BOGOR JUNCTION',
                    'YOGYA CIREBON JUNCTION',
                    'YOGYA MEKARWANGI',
                    'YOGYA JUNCTION PARAHYANGAN',
                ]
            ],
            [
                'code' => 'KORWIL-BDG-REG',
                'name' => 'KORWIL BANDUNG REGULER',
                'regional_email' => 'regional.bdgreg@merchcontrol.id',
                'regional_name' => 'VM Regional Bandung Reguler',
                'stores' => [
                    'GRIYA PASTEUR',
                    'GRIYA ANTAPANI',
                    'GRIYA DINASTY',
                    'GRIYA PAHLAWAN',
                    'YOGYA PLAZA CIMAHI',
                    'YOGYA KEPATIHAN',
                    'GRIYA BUAH BATU',
                    'YOGYA KOPOMAS',
                ]
            ],
            [
                'code' => 'KORWIL-NEIGHBORHOOD',
                'name' => 'KORWIL NEIGHBORHOOD',
                'regional_email' => 'regional.neighborhood@merchcontrol.id',
                'regional_name' => 'VM Regional Neighborhood',
                'stores' => [
                    'YOGYA KOSAMBI',
                    'YOGYA CIUMBULEUIT',
                    'YOGYA PAJAJARAN',
                    'GRIYA SUMBERSARI',
                    'GRIYA MARGAHAYU METRO',
                    'GRIYA KOPO PERMAI',
                    'GRIYA MARGAHAYU RAYA',
                    'GRIYA TAMAN KOPO',
                    'YOGYA GATOT SUBROTO',
                    'GRIYA DERWATI',
                ]
            ],
            [
                'code' => 'KORWIL-SUB-URBAN',
                'name' => 'KORWIL SUB URBAN',
                'regional_email' => 'regional.suburban@merchcontrol.id',
                'regional_name' => 'VM Regional Sub Urban',
                'stores' => [
                    'GRIYA CINUNUK',
                    'GRIYA CICALENGKA',
                    'GRIYA UJUNG BERUNG',
                    'YOGYA BOJONGSOANG',
                    'GRIYA BANJARAN',
                    'GRIYA GRAND MAJALAYA',
                    'GRIYA TANJUNG SARI',
                    'GRIYA JATINANGOR',
                    'GRIYA MAJALAYA',
                    'GRIYA SUMEDANG',
                    'YOGYA SOREANG',
                ]
            ],
            [
                'code' => 'KORWIL-PANTURA-1',
                'name' => 'KORWIL PANTURA 1',
                'regional_email' => 'regional.pantura1@merchcontrol.id',
                'regional_name' => 'VM Regional Pantura 1',
                'stores' => [
                    'YOGYA GRAND MAJALENGKA',
                    'YOGYA SUMBER',
                    'YOGYA KUNINGAN CILIMUS',
                    'YOGYA JATIBARANG',
                    'GRIYA KUNINGAN',
                    'YOGYA INDRAMAYU',
                    'GRIYA JAMBLANG',
                    'GRIYA MAJALENGKA',
                ]
            ],
            [
                'code' => 'KORWIL-PANTURA-2',
                'name' => 'KORWIL PANTURA 2',
                'regional_email' => 'regional.pantura2@merchcontrol.id',
                'regional_name' => 'VM Regional Pantura 2',
                'stores' => [
                    'YOGYA LEMBANG',
                    'GRIYA LEMBANG',
                    'YOGYA GRAND SUBANG',
                    'YOGYA PAMANUKAN',
                    'YOGYA PATROL',
                    'YOGYA PURWAKARTA',
                    'YOGYA CIKAMPEK',
                    'YOGYA GRAND KARAWANG',
                ]
            ],
            [
                'code' => 'KORWIL-BOGOR-RAYA',
                'name' => 'KORWIL BOGOR RAYA',
                'regional_email' => 'regional.bogor@merchcontrol.id',
                'regional_name' => 'VM Regional Bogor Raya',
                'stores' => [
                    'GRIYA BOGOR CITEUREUP',
                    'YOGYA PONDOK BAMBU',
                    'YOGYA GRAND DRAMAGA',
                    'YOGYA DEPOK',
                    'YOGYA CIMANGGU AVENUE',
                ]
            ],
            [
                'code' => 'KORWIL-SUCIRATU',
                'name' => 'KORWIL SUCIRATU',
                'regional_email' => 'regional.suciratu@merchcontrol.id',
                'regional_name' => 'VM Regional Suciratu',
                'stores' => [
                    'YOGYA CIANJUR',
                    'YOGYA CIRANJANG',
                    'YOGYA PELABUHANRATU',
                    'YOGYA SUKABUMI',
                ]
            ],
            [
                'code' => 'KORWIL-JATENG',
                'name' => 'KORWIL JATENG',
                'regional_email' => 'regional.jateng@merchcontrol.id',
                'regional_name' => 'VM Regional Jateng',
                'stores' => [
                    'YOGYA LOSARI',
                    'YOGYA KETANGGUNGAN',
                    'YOGYA SLAWI',
                    'YOGYA PEMALANG',
                    'YOGYA TEGAL',
                    'YOGYA BREBES',
                    'YOGYA CILEDUG',
                    'YOGYA WELERI',
                    'YOGYA SUKOREJO',
                ]
            ],
            [
                'code' => 'KORWIL-PRIANGAN-TIMUR',
                'name' => 'KORWIL PRIANGAN TIMUR',
                'regional_email' => 'regional.priangan@merchcontrol.id',
                'regional_name' => 'VM Regional Priangan Timur',
                'stores' => [
                    'YOGYA HZ.MUSTOFA',
                    'YOGYA MITRA BATIK',
                    'GRIYA CIAWI',
                    'YOGYA GARUT',
                    'YOGYA CIAMIS',
                    'YOGYA BANJAR',
                    'YOGYA MAJENANG',
                    'YOGYA CIKONENG',
                ]
            ],
        ];

        foreach ($regionsData as $rData) {
            $region = Region::updateOrCreate(
                ['code' => $rData['code']],
                ['name' => $rData['name']]
            );

            // Seed Regional Inspector user
            User::updateOrCreate(
                ['email' => $rData['regional_email']],
                [
                    'name' => $rData['regional_name'],
                    'password' => Hash::make('password'),
                    'role' => 'regional',
                    'store_name' => null,
                    'region_id' => $region->id,
                    'pin' => '222222',
                ]
            );

            // Seed Staff & Manager for each store in this region
            foreach ($rData['stores'] as $storeName) {
                $slug = Str::slug(str_replace(['Yogya ', 'YOGYA ', 'Griya ', 'GRIYA ', 'Junction ', 'JUNCTION '], '', $storeName));

                // Staff Cabang
                User::updateOrCreate(
                    ['email' => 'staff.' . $slug . '@merchcontrol.id'],
                    [
                        'name' => 'Staf ' . $storeName,
                        'password' => Hash::make('password'),
                        'role' => 'staff',
                        'store_name' => $storeName,
                        'region_id' => $region->id,
                        'pin' => '111111',
                    ]
                );

                // Manager Toko
                User::updateOrCreate(
                    ['email' => 'manager.' . $slug . '@merchcontrol.id'],
                    [
                        'name' => 'Manager ' . $storeName,
                        'password' => Hash::make('password'),
                        'role' => 'manager',
                        'store_name' => $storeName,
                        'region_id' => $region->id,
                        'pin' => '333333',
                    ]
                );
            }
        }

        // Fallback default VM Regional
        User::updateOrCreate(
            ['email' => 'regional@merchcontrol.id'],
            [
                'name' => 'VM Regional Utama',
                'password' => Hash::make('password'),
                'role' => 'regional',
                'store_name' => null,
                'region_id' => Region::first()->id,
                'pin' => '222222',
            ]
        );

        // 2. Seed Standard VM Categories & Items
        $categoriesData = [
            [
                'name' => 'Supermarket',
                'slug' => 'supermarket',
                'icon' => 'shopping-cart',
                'sort_order' => 1,
                'items' => [
                    'Dept Sign',
                    'Category Sign',
                    'Promotional Sign',
                    'Price Rail',
                    'Yo Plano POP',
                    'Fresh Area',
                    'Frozen Area',
                    'Display Promo',
                ],
            ],
            [
                'name' => 'Public Area',
                'slug' => 'public-area',
                'icon' => 'building',
                'sort_order' => 2,
                'items' => [
                    'Entrance',
                    'Pilar Umum',
                    'Information',
                    'Pilar Kasir',
                    'Lift / Escalator',
                    'Sirkulasi',
                    'Toilet',
                    'Customer Service',
                ],
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'icon' => 'shirt',
                'sort_order' => 3,
                'items' => [
                    'Dept Identity',
                    'Display Unit',
                    'Fitting Room',
                    'Promo Graphic',
                    'Category Sign',
                    'Branding Wall',
                ],
            ],
            [
                'name' => 'Food Court',
                'slug' => 'food-court',
                'icon' => 'utensils',
                'sort_order' => 4,
                'items' => [
                    'Promotional Media',
                    'Menu Board',
                    'Tenant Identity',
                    'Direction Sign',
                ],
            ],
            [
                'name' => 'Identitas Tampak Toko',
                'slug' => 'identitas-tampak-toko',
                'icon' => 'store',
                'sort_order' => 5,
                'items' => [
                    'Logo Store',
                    'Totem Sign',
                    'Fascia Sign',
                    'Parking Sign',
                    'Entrance Identity',
                ],
            ],
        ];

        foreach ($categoriesData as $catData) {
            $category = StandardVmCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'icon' => $catData['icon'],
                    'sort_order' => $catData['sort_order'],
                ]
            );

            foreach ($catData['items'] as $index => $itemName) {
                StandardVmItem::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $itemName,
                    ],
                    [
                        'sort_order' => $index + 1,
                        'description' => 'Titik pemeriksaan standar VM untuk area ' . $catData['name'] . ' - ' . $itemName . '.',
                    ]
                );
            }
        }
    }
}
