<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Pemilik Indah Bima', 'owner@indahbima.test', User::OWNER],
            ['Kasir Indah Bima', 'kasir@indahbima.test', User::CASHIER],
        ] as [$name, $email, $role]) {
            User::firstOrCreate(['email' => $email], [
                'name' => $name,
                'role' => $role,
                'password' => 'password',
                'is_active' => true,
            ]);
        }

        // Katalog toko INDAH BIMA: prabotan rumah tangga, kebutuhan pertanian,
        // obat-obatan, dan bibit pohon.
        $katalog = [
            'Prabotan Rumah Tangga' => [
                ['Panci Set 3 Ukuran', 185000, true, 'Panci aluminium set 3 ukuran untuk dapur.'],
                ['Set Gelas Kaca 6 Pcs', 45000, false, 'Gelas kaca bening set isi 6 buah.'],
                ['Wajan Besi 30 cm', 78000, true, 'Wajan besi cetak diameter 30 cm.'],
                ['Ember Plastik 20 Liter', 32000, false, 'Ember plastik tebal kapasitas 20 liter.'],
                ['Rak Piring Stainless', 165000, false, 'Rak peniring piring stainless steel dua tingkat.'],
                ['Sprei Katun Ukuran 160', 95000, false, 'Sprei katun polos untuk kasur ukuran 160.'],
            ],
            'Obat & Pupuk Pertanian' => [
                ['Pupuk Urea 1 Kg', 12000, true, 'Pupuk urea berkualitas untuk tanaman sayur dan padi.'],
                ['Pupuk NPK 1 Kg', 15000, false, 'Pupuk NPK seimbang untuk tanaman hortikultura.'],
                ['Pestisida Cair 100 ml', 25000, true, 'Pestisida cair konsentrat untuk hama daun.'],
                ['Fungisida Bubuk 250 g', 28000, false, 'Fungisida untuk penyakit jamur pada tanaman.'],
                ['Zat Tumbuh Subur 100 ml', 22000, false, 'Hormon tanaman untuk merangsang pertumbuhan akar.'],
            ],
            'Obat-obatan' => [
                ['Paracetamol Tablet 500 mg', 5000, true, 'Pereda nyeri dan demam, isi 10 tablet.'],
                ['Antasida Tablet', 6000, false, 'Peredam asam lambung, isi 10 tablet.'],
                ['Sirup Batuk Anak 100 ml', 18000, false, 'Sirup batuk untuk anak usia di atas 2 tahun.'],
                ['Minyak Telon 60 ml', 22000, true, 'Minyak telon untuk menghangatkan tubuh bayi.'],
                ['Plester Luka Isi 10', 8000, false, 'Plester luka steril dengan bantalan kapas.'],
                ['Obat Cacing Sirup 15 ml', 12000, false, 'Obat cacing bentuk sirup untuk anak dan dewasa.'],
            ],
            'Bibit Pohon' => [
                ['Bibit Mangga Gedong', 35000, true, 'Bibit mangga gedong gincu tinggi 50-70 cm.'],
                ['Bibit Jeruk Purut', 25000, false, 'Bibit jeruk purut siap tanam dalam pot.'],
                ['Bibit Alpukat Mentega', 40000, false, 'Bibit alpukat mentega hasil okulasi.'],
                ['Bibit Kelapa Genjah', 50000, false, 'Bibit kelapa genjah wulung umur 6 bulan.'],
                ['Bibit Trembesi', 30000, false, 'Bibit trembesi untuk peneduh halaman.'],
            ],
        ];

        $order = 0;
        foreach ($katalog as $categoryName => $items) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'sort_order' => ++$order],
            );

            foreach ($items as [$name, $price, $featured, $description]) {
                Product::withTrashed()->firstOrCreate(['name' => $name], [
                    'category_id' => $category->id,
                    'price' => $price,
                    'stock' => 40,
                    'is_featured' => $featured,
                    'description' => $description,
                ]);
            }
        }

        foreach (StoreSetting::DEFAULTS as $key => $value) {
            StoreSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
