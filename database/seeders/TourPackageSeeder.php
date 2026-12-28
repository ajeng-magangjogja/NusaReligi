<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TourPackage;
use App\Models\Destination;
use Illuminate\Support\Str;

class TourPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Paket Ziarah Wali Songo 3 Hari',
                'slug' => Str::slug('Paket Ziarah Wali Songo 3 Hari'),
                'image' => null,
                'description' => 'Perjalanan wisata religi selama 3 hari 2 malam mengunjungi masjid bersejarah dan makam para wali di Jawa Tengah serta Jawa Timur dengan fasilitas nyaman.',
                'itinerary' => "Hari 1: Masjid Agung Demak – Makam Sunan Kalijaga – Makam Sunan Kudus – Makam Sunan Muria\nHari 2: Makam Sunan Bonang – Makam Sunan Ampel\nHari 3: Perjalanan Pulang",
                'duration' => '3 Hari 2 Malam',
                'price' => 1500000,
                'facilities' => "- Bus pariwisata AC\n- Hotel bintang 3\n- Makan 3x sehari\n- Pembimbing ziarah berpengalaman",
                'exclusions' => "- Pengeluaran pribadi\n- Oleh-oleh\n- Tips kru bus",
                'is_published' => true,
                'destination_slugs' => [
                    'masjid-agung-demak',
                    'makam-sunan-kalijaga',
                    'makam-sunan-kudus',
                    'makam-sunan-muria',
                    'makam-sunan-bonang',
                    'makam-sunan-ampel',
                ],
            ],
            [
                'name' => 'Paket Ziarah Demak & Kudus 1 Hari',
                'slug' => Str::slug('Paket Ziarah Demak & Kudus 1 Hari'),
                'image' => null,
                'description' => 'Perjalanan singkat penuh makna mengunjungi Masjid Agung Demak, Makam Sunan Kalijaga, Menara Kudus, dan Makam Sunan Muria.',
                'itinerary' => "Pagi: Masjid Agung Demak & Makam Sunan Kalijaga\nSiang: Makam Sunan Kudus\nSore: Makam Sunan Muria & Perjalanan Pulang",
                'duration' => '1 Hari',
                'price' => 350000,
                'facilities' => "- Transportasi AC\n- Makan siang 1x\n- Snack & air mineral\n- Tiket masuk kawasan",
                'exclusions' => "- Pengeluaran pribadi\n- Ojek naik Sunan Muria",
                'is_published' => true,
                'destination_slugs' => [
                    'masjid-agung-demak',
                    'makam-sunan-kalijaga',
                    'makam-sunan-kudus',
                    'makam-sunan-muria',
                ],
            ],
        ];

        foreach ($packages as $data) {
            $slugs = $data['destination_slugs'];
            unset($data['destination_slugs']);

            $package = TourPackage::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            $destinationIds = Destination::whereIn('slug', $slugs)->pluck('id')->toArray();
            $package->destinations()->sync($destinationIds);
        }
    }
}