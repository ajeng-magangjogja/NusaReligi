<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(['email' => 'admin@nusareligi.id'], [
            'name' => 'Admin Nusa Religi',
            'email' => 'admin@nusareligi.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '089681198159',
        ]);

        // Akun Customer
        User::updateOrCreate(['email' => 'customer@nusareligi.id'], [
            'name' => 'Customer Demo',
            'email' => 'customer@nusareligi.id',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'phone' => '081234567890',
        ]);

        // Pengaturan Website
        Setting::set('whatsapp_number', '6289681198159');
        Setting::set('site_name', 'Nusa Religi');
        Setting::set('tagline', 'Wisata Religi Nusantara');

        // Data Destinasi
        $dests = [
            ['Makam Sunan Gresik','Sunan Gresik (Maulana Malik Ibrahim)','Gresik','Jawa Timur','Jawa','Makam Wali'],
            ['Makam Sunan Ampel','Sunan Ampel','Surabaya','Jawa Timur','Jawa','Makam Wali'],
            ['Makam Sunan Giri','Sunan Giri','Gresik','Jawa Timur','Jawa','Makam Wali'],
            ['Makam Sunan Bonang','Sunan Bonang','Tuban','Jawa Timur','Jawa','Makam Wali'],
            ['Makam Sunan Drajat','Sunan Drajat','Lamongan','Jawa Timur','Jawa','Makam Wali'],
            ['Makam Sunan Kudus','Sunan Kudus','Kudus','Jawa Tengah','Jawa','Makam Wali'],
            ['Makam Sunan Muria','Sunan Muria','Kudus','Jawa Tengah','Jawa','Makam Wali'],
            ['Makam Sunan Kalijaga','Sunan Kalijaga','Demak','Jawa Tengah','Jawa','Makam Wali'],
            ['Makam Sunan Gunung Jati','Sunan Gunung Jati','Cirebon','Jawa Barat','Jawa','Makam Wali'],
            ['Masjid Agung Demak','Wali Songo','Demak','Jawa Tengah','Jawa','Masjid Bersejarah'],
            ['Masjid Menara Kudus','Sunan Kudus','Kudus','Jawa Tengah','Jawa','Masjid Bersejarah'],
            ['Masjid Agung Cirebon','Sunan Gunung Jati','Cirebon','Jawa Barat','Jawa','Masjid Bersejarah'],
            ['Masjid Sunan Ampel','Sunan Ampel','Surabaya','Jawa Timur','Jawa','Masjid Bersejarah'],
        ];

        foreach ($dests as $d) {
            Destination::updateOrCreate(
                ['slug' => Str::slug($d[0])],
                [
                    'name' => $d[0],
                    'slug' => Str::slug($d[0]),
                    'figure_name' => $d[1],
                    'city' => $d[2],
                    'province' => $d[3],
                    'island' => $d[4],
                    'category' => $d[5],
                    'description' => 'Destinasi wisata religi ' . $d[0] . ' di ' . $d[2] . '.',
                    'history' => 'Sejarah ' . $d[0] . '.',
                    'image' => 'images/destinations/' . Str::slug($d[0]) . '.svg',
                    'is_published' => true,
                ]
            );
        }

        // Data Paket Ziarah beserta Rute
        $pkgs = [
            [
                'Paket Ziarah Wali Songo 3 Hari',
                'Ziarah makam Wali Songo di Jawa Timur dan Jawa Tengah.',
                '3 Hari 2 Malam',
                1500000,
                'Surabaya → Gresik → Lamongan → Tuban → Demak → Kudus',
            ],
            [
                'Paket Ziarah Cirebon & Demak',
                'Ziarah ke Cirebon dan Demak.',
                '2 Hari 1 Malam',
                900000,
                'Cirebon → Demak',
            ],
            [
                'Paket Ziarah Surabaya - Gresik - Tuban',
                'Ziarah makam Sunan Ampel, Giri, Bonang, Drajat.',
                '2 Hari 1 Malam',
                850000,
                'Surabaya → Gresik → Lamongan → Tuban',
            ],
        ];

        foreach ($pkgs as $p) {
            TourPackage::updateOrCreate(
                ['slug' => Str::slug($p[0])],
                [
                    'name' => $p[0],
                    'slug' => Str::slug($p[0]),
                    'description' => $p[1],
                    'duration' => $p[2],
                    'price' => $p[3],
                    'route' => $p[4],
                    'is_published' => true,
                    'facilities' => "Transportasi AC\nHotel\nMakan\nPemandu wisata",
                    'exclusions' => "Pengeluaran pribadi\nOleh-oleh",
                ]
            );
        }

        // Menghubungkan paket pertama dengan lima destinasi
        $first = TourPackage::first();

        if ($first) {
            $first->destinations()->sync(
                Destination::take(5)->pluck('id')->toArray()
            );
        }
    }
}
