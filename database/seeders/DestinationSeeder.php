<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Masjid Agung Demak',
                'slug' => Str::slug('Masjid Agung Demak'),
                'figure_name' => 'Raden Patah & Wali Songo',
                'description' => 'Salah satu masjid tertua di Indonesia yang menjadi pusat penyebaran agama Islam pada masa Kesultanan Demak dan simbol sejarah perjuangan Wali Songo di Tanah Jawa.',
                'history' => 'Didirikan pada abad ke-15 (sekitar tahun 1479 M) oleh Raden Patah bersama para Wali Songo. Masjid ini terkenal dengan arsitektur atap tumpang tiga khas Jawa yang melambangkan Iman, Islam, dan Ihsan, serta empat tiang utama (Saka Guru) karya empat wali termasuk Saka Tatal buatan Sunan Kalijaga.',
                'opening_hours' => 'Setiap hari: 24 jam (Museum: 08.00 - 16.00 WIB)',
                'maps_url' => 'https://maps.google.com/?q=Masjid+Agung+Demak',
                'location' => 'Kauman, Bintoro, Kecamatan Demak, Kabupaten Demak, Jawa Tengah 59511',
                'city' => 'Demak',
                'province' => 'Jawa Tengah',
                'island' => 'Jawa',
                'category' => 'Masjid Bersejarah',
                'image' => null,
                'gallery' => null,
                'is_published' => true,
            ],
            [
                'name' => 'Makam Sunan Kalijaga',
                'slug' => Str::slug('Makam Sunan Kalijaga'),
                'figure_name' => 'Raden Said (Sunan Kalijaga)',
                'description' => 'Makam salah satu anggota Wali Songo yang terkenal dengan pendekatan dakwah melalui seni budaya Jawa, seperti wayang kulit dan tembang.',
                'history' => 'Terletak sekitar 2 km di sebelah tenggara Masjid Agung Demak, kompleks pemakaman Kadilangu ini selalu ramai dikunjungi peziarah dari berbagai daerah di Indonesia.',
                'opening_hours' => 'Setiap hari: 24 jam',
                'maps_url' => 'https://maps.google.com/?q=Makam+Sunan+Kalijaga+Kadilangu',
                'location' => 'Jl. Raden Sahid, Kadilangu, Kecamatan Demak, Kabupaten Demak, Jawa Tengah',
                'city' => 'Demak',
                'province' => 'Jawa Tengah',
                'island' => 'Jawa',
                'category' => 'Makam Wali',
                'image' => null,
                'gallery' => null,
                'is_published' => true,
            ],
            [
                'name' => 'Makam Sunan Kudus',
                'slug' => Str::slug('Makam Sunan Kudus'),
                'figure_name' => "Sayyid Ja'far Shadiq (Sunan Kudus)",
                'description' => 'Terletak di kompleks Masjid Menara Kudus yang ikonik dengan arsitektur perpaduan budaya Islam, Hindu, dan Jawa.',
                'history' => 'Sunan Kudus dikenal sebagai ulama yang sangat menjunjung tinggi toleransi beragama dan membangun Menara Kudus dengan bentuk menyerupai candi pada abad ke-16.',
                'opening_hours' => 'Setiap hari: 24 jam',
                'maps_url' => 'https://maps.google.com/?q=Makam+Sunan+Kudus',
                'location' => 'Jl. Menara, Pejaten, Kauman, Kecamatan Kota Kudus, Kabupaten Kudus, Jawa Tengah',
                'city' => 'Kudus',
                'province' => 'Jawa Tengah',
                'island' => 'Jawa',
                'category' => 'Makam Wali & Masjid Bersejarah',
                'image' => null,
                'gallery' => null,
                'is_published' => true,
            ],
            [
                'name' => 'Makam Sunan Muria',
                'slug' => Str::slug('Makam Sunan Muria'),
                'figure_name' => 'Raden Umar Said (Sunan Muria)',
                'description' => 'Makam putra Sunan Kalijaga yang berada di lereng Gunung Muria dengan suasana sejuk dan pemandangan pegunungan.',
                'history' => 'Berbeda dengan wali lainnya yang berdakwah di wilayah pesisir dan perkotaan, Sunan Muria memilih berdakwah di daerah pedesaan dan pegunungan terpencil.',
                'opening_hours' => 'Setiap hari: 24 jam',
                'maps_url' => 'https://maps.google.com/?q=Makam+Sunan+Muria',
                'location' => 'Desa Colo, Kecamatan Dawe, Kabupaten Kudus, Jawa Tengah',
                'city' => 'Kudus',
                'province' => 'Jawa Tengah',
                'island' => 'Jawa',
                'category' => 'Makam Wali',
                'image' => null,
                'gallery' => null,
                'is_published' => true,
            ],
            [
                'name' => 'Makam Sunan Bonang',
                'slug' => Str::slug('Makam Sunan Bonang'),
                'figure_name' => 'Syekh Maulana Makhdum Ibrahim (Sunan Bonang)',
                'description' => 'Makam penyebar Islam yang berdakwah menggunakan instrumen musik tradisional gamelan (bonang) dan karya sastra suluk.',
                'history' => 'Terletak tepat di sebelah barat Alun-Alun Tuban, kompleks makam ini memiliki gerbang khas kuno yang menjadi salah satu tujuan utama ziarah Wali Songo.',
                'opening_hours' => 'Setiap hari: 24 jam',
                'maps_url' => 'https://maps.google.com/?q=Makam+Sunan+Bonang+Tuban',
                'location' => 'Jl. KH. Mustain, Kutorejo, Kecamatan Tuban, Kabupaten Tuban, Jawa Timur',
                'city' => 'Tuban',
                'province' => 'Jawa Timur',
                'island' => 'Jawa',
                'category' => 'Makam Wali',
                'image' => null,
                'gallery' => null,
                'is_published' => true,
            ],
            [
                'name' => 'Makam Sunan Ampel',
                'slug' => Str::slug('Makam Sunan Ampel'),
                'figure_name' => 'Raden Rahmat (Sunan Ampel)',
                'description' => 'Makam sesepuh Wali Songo yang menjadi guru bagi banyak wali lain, termasuk Sunan Bonang dan Sunan Giri.',
                'history' => 'Berada di kawasan wisata religi Ampel Surabaya, kompleks ini didirikan pada abad ke-15 dan dikenal dengan gerbangnya yang memiliki filosofi ajaran Moh Limo.',
                'opening_hours' => 'Setiap hari: 24 jam',
                'maps_url' => 'https://maps.google.com/?q=Makam+Sunan+Ampel+Surabaya',
                'location' => 'Jl. Ampel Masjid, Ampel, Kecamatan Semampir, Kota Surabaya, Jawa Timur',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'island' => 'Jawa',
                'category' => 'Makam Wali & Masjid Bersejarah',
                'image' => null,
                'gallery' => null,
                'is_published' => true,
            ],
        ];

        foreach ($destinations as $item) {
            Destination::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}