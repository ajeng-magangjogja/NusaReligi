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

        // Data Destinasi lengkap dengan Alamat (location), Deskripsi & Sejarah
        $dests = [
            [
                'Makam Sunan Gresik',
                'Sunan Gresik (Maulana Malik Ibrahim)',
                'Gresik',
                'Jawa Timur',
                'Jawa',
                'Makam Wali',
                'Jl. Malik Ibrahim No.52-62, Gapuro Sukolilo, Kec. Gresik, Kabupaten Gresik, Jawa Timur 61119',
                'Kompleks makam Maulana Malik Ibrahim atau Syekh Maghribi yang terletak di Desa Gapurosukolilo, Gresik. Tempat ini menjadi salah satu titik ziarah utama di Jawa Timur.',
                'Sunan Gresik dianggap sebagai perintis penyebaran Islam pertama di Tanah Jawa pada abad ke-14. Beliau berdakwah dengan pendekatan yang ramah melalui perdagangan, pertanian, dan pengobatan tanpa menentang adat istiadat masyarakat setempat yang saat itu masih memeluk Hindu-Buddha.'
            ],
            [
                'Makam Sunan Ampel',
                'Sunan Ampel',
                'Surabaya',
                'Jawa Timur',
                'Jawa',
                'Makam Wali',
                'Jl. Ampel Masjid No.53, Ampel, Kec. Semampir, Surabaya, Jawa Timur 60151',
                'Kompleks pemakaman yang berada satu kawasan dengan Masjid Sunan Ampel di Surabaya Utara. Area ini selalu ramai dikunjungi peziarah dari berbagai daerah sepanjang tahun.',
                'Sunan Ampel (Raden Rahmat) adalah tokoh sentral yang mendirikan Pesantren Ampeldenta, tempat lahirnya generasi penerus Wali Songo seperti Sunan Giri, Sunan Bonang, dan Sunan Drajat. Beliau sangat terkenal dengan ajaran falsafah "Moh Limo" (menolak lima perbuatan tercela).'
            ],
            [
                'Makam Sunan Giri',
                'Sunan Giri',
                'Gresik',
                'Jawa Timur',
                'Jawa',
                'Makam Wali',
                'Jl. Zubair No.1, Giri Gajah, Kec. Kebomas, Kabupaten Gresik, Jawa Timur 61124',
                'Terletak di perbukitan Desa Giri, Kecamatan Kebomas, Gresik. Untuk mencapai puncak makam, peziarah akan menaiki anak tangga dengan suasana perbukitan yang asri.',
                'Sunan Giri (Raden Paku) mendirikan pesantren sekaligus kerajaan kecil bernama Giri Kedaton yang sangat berpengaruh di Nusantara, bahkan hingga ke Maluku dan Lombok. Beliau juga berdakwah melalui kesenian dan permainan anak-anak yang sarat nilai Islam seperti Cublak-Cublak Suweng dan Jelungan.'
            ],
            [
                'Makam Sunan Bonang',
                'Sunan Bonang',
                'Tuban',
                'Jawa Timur',
                'Jawa',
                'Makam Wali',
                'Jl. KH. Mustain, Kutorejo, Kec. Tuban, Kabupaten Tuban, Jawa Timur 62311',
                'Berlokasi di Kelurahan Kutorejo, tepat di sebelah barat Alun-Alun Kota Tuban dan tidak jauh dari Masjid Agung Tuban.',
                'Sunan Bonang (Maulana Makdum Ibrahim) adalah putra Sunan Ampel yang berdakwah dengan pendekatan budaya dan seni sastra. Beliau terkenal menciptakan gending-gending gamelan Jawa, terutama instrumen bonang, serta karya sastra Suluk Wujil untuk menarik minat masyarakat mendalami Islam.'
            ],
            [
                'Makam Sunan Drajat',
                'Sunan Drajat',
                'Lamongan',
                'Jawa Timur',
                'Jawa',
                'Makam Wali',
                'Desa Drajat, Kec. Paciran, Kabupaten Lamongan, Jawa Timur 62264',
                'Kompleks makam yang terletak di Desa Drajat, Kecamatan Paciran, Lamongan. Di kawasan ini juga terdapat museum yang menyimpan peninggalan sejarah dakwah Sunan Drajat.',
                'Sunan Drajat (Raden Qasim) dikenal luas karena dakwah sosialnya yang menekankan kepedulian terhadap kaum dhuafa, fakir miskin, dan anak yatim. Beliau mewariskan ajaran luhur "Catur Piwulang" yang berisi pesan untuk saling membantu sesama dan menciptakan kesejahteraan masyarakat.'
            ],
            [
                'Makam Sunan Kudus',
                'Sunan Kudus',
                'Kudus',
                'Jawa Tengah',
                'Jawa',
                'Makam Wali',
                'Jl. Menara, Pejaten, Kauman, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah 59315',
                'Berada tepat di belakang kompleks Masjid Menara Kudus. Arsitektur gapura dan dinding makamnya kental dengan nuansa bata merah khas Majapahit.',
                'Sunan Kudus (Ja\'far Shadiq) sangat dihormati karena sikap toleransinya yang tinggi terhadap umat Hindu dan Buddha. Salah satu jejak sejarahnya yang paling terkenal adalah larangan menyembelih sapi saat berkurban di Kudus demi menghormati keyakinan masyarakat Hindu setempat, lalu menggantinya dengan kerbau.'
            ],
            [
                'Makam Sunan Muria',
                'Sunan Muria',
                'Kudus',
                'Jawa Tengah',
                'Jawa',
                'Makam Wali',
                'Desa Colo, Kec. Dawe, Kabupaten Kudus, Jawa Tengah 59353',
                'Terletak di lereng Gunung Muria, Desa Colo, Kecamatan Dawe, Kudus. Lokasi ini menawarkan udara pegunungan yang sejuk dan pemandangan alam yang indah.',
                'Sunan Muria (Raden Umar Said) adalah putra Sunan Kalijaga yang memilih berdakwah di daerah terpencil dan pegunungan. Beliau sangat dekat dengan rakyat jelata, petani, dan nelayan, serta menggunakan kesenian tembang macapat seperti Sinom dan Kinanti sebagai media penyebaran Islam.'
            ],
            [
                'Makam Sunan Kalijaga',
                'Sunan Kalijaga',
                'Demak',
                'Jawa Tengah',
                'Jawa',
                'Makam Wali',
                'Jl. Raden Sahid, Kadilangu, Kec. Demak, Kabupaten Demak, Jawa Tengah 59517',
                'Berlokasi di Desa Kadilangu, Kabupaten Demak. Kompleks makam ini merupakan salah satu situs cagar budaya yang paling ramai dikunjungi di Jawa Tengah.',
                'Sunan Kalijaga (Raden Said) dikenal sebagai wali yang paling luwes dalam memadukan ajaran Islam dengan tradisi budaya Jawa. Beliau menggunakan wayang kulit, gamelan, tembang, hingga tradisi sekaten sebagai sarana dakwah yang mudah diterima oleh semua kalangan masyarakat.'
            ],
            [
                'Makam Sunan Gunung Jati',
                'Sunan Gunung Jati',
                'Cirebon',
                'Jawa Barat',
                'Jawa',
                'Makam Wali',
                'Jl. Alun-Alun Ciledug No.53, Astana, Kec. Gunungjati, Kabupaten Cirebon, Jawa Barat 45151',
                'Kompleks pemakaman berundak sembilan yang terletak di perbukitan Desa Astana, Kabupaten Cirebon. Dinding-dindingnya dihiasi dengan keramik kuno peninggalan Tiongkok.',
                'Sunan Gunung Jati (Syarif Hidayatullah) adalah satu-satunya Wali Songo yang juga menjadi kepala pemerintahan, yakni Sultan Cirebon. Selain menyebarkan Islam di Jawa Barat (Cirebon, Banten, dan Sunda Kelapa), beliau juga berjasa membangun jalur perdagangan dan memperkuat hubungan diplomasi dengan Tiongkok.'
            ],
            [
                'Masjid Agung Demak',
                'Wali Songo',
                'Demak',
                'Jawa Tengah',
                'Jawa',
                'Masjid Bersejarah',
                'Jl. Sultan Fatah No.57, Kauman, Bintoro, Kec. Demak, Kabupaten Demak, Jawa Tengah 59511',
                'Salah satu masjid tertua di Indonesia yang terletak di pusat Kabupaten Demak. Masjid ini memiliki atap limas bersusun tiga dan empat tiang utama (Saka Guru) dari kayu jati.',
                'Didirikan pada abad ke-15 oleh Raden Patah bersama para Wali Songo sebagai pusat pemerintahan dan syiar Islam Kesultanan Demak. Salah satu tiang utamanya yang terkenal adalah "Saka Tatal" buatan Sunan Kalijaga yang disusun dari kepingan-kepingan kayu jati.'
            ],
            [
                'Masjid Menara Kudus',
                'Sunan Kudus',
                'Kudus',
                'Jawa Tengah',
                'Jawa',
                'Masjid Bersejarah',
                'Jl. Menara, Pejaten, Kauman, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah 59315',
                'Dikenal juga dengan nama Masjid Al-Aqsa, masjid ini sangat ikonik karena menaranya yang unik menyerupai bangunan candi bercorak Hindu-Buddha.',
                'Didirikan oleh Sunan Kudus pada tahun 1549 Masehi menggunakan batu Baitul Maqdis dari Palestina sebagai batu pertama. Arsitektur masjid dan menaranya merupakan bukti nyata akulturasi budaya Islam dengan tradisi Hindu-Buddha yang dilakukan Sunan Kudus agar dakwahnya diterima secara damai.'
            ],
            [
                'Masjid Agung Cirebon',
                'Sunan Gunung Jati',
                'Cirebon',
                'Jawa Barat',
                'Jawa',
                'Masjid Bersejarah',
                'Jl. Kasepuhan No.2, Kasepuhan, Kec. Lemahwungkuk, Kota Cirebon, Jawa Barat 45114',
                'Juga dikenal sebagai Masjid Agung Sang Cipta Rasa, terletak di sisi barat Alun-Alun Keraton Kasepuhan Cirebon. Masjid ini memiliki sembilan pintu kayu yang rendah sebagai simbol kerendahan hati.',
                'Dibangun pada tahun 1480 Masehi atas prakarsa Sunan Gunung Jati dengan bantuan Sunan Kalijaga dan arsitek dari Majapahit. Masjid ini terkenal dengan tradisi "Azan Pitu" (azan yang dikumandangkan oleh tujuh muazin secara bersamaan) yang terus dilestarikan hingga kini.'
            ],
            [
                'Masjid Sunan Ampel',
                'Sunan Ampel',
                'Surabaya',
                'Jawa Timur',
                'Jawa',
                'Masjid Bersejarah',
                'Jl. Ampel Masjid No.53, Ampel, Kec. Semampir, Surabaya, Jawa Timur 60151',
                'Masjid bersejarah di kawasan Kampung Arab, Surabaya, yang memiliki arsitektur kuno dengan 16 tiang utama kayu jati berukuran besar dan suasana religius yang kental.',
                'Didirikan oleh Sunan Ampel pada tahun 1421 Masehi dan menjadi salah satu masjid tertua di Jawa Timur. Di masa lalu, masjid ini bukan hanya tempat ibadah, melainkan juga pusat pendidikan dan musyawarah para Wali Songo dalam merumuskan strategi dakwah di Nusantara.'
            ],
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
                    'location' => $d[6],
                    'description' => $d[7],
                    'history' => $d[8],
                    'image' => 'images/destinations/' . Str::slug($d[0]) . '.svg',
                    'is_published' => true,
                ]
            );
        }

        // Data Paket Ziarah beserta Rute, Deskripsi Lengkap, dan Relasi Destinasi
        $pkgs = [
            [
                'name' => 'Paket Ziarah Wali Songo 3 Hari',
                'description' => 'Perjalanan ziarah lengkap mengunjungi makam para Wali Songo di jalur Jawa Timur dan Jawa Tengah. Dilengkapi fasilitas transportasi AC, penginapan nyaman, makan teratur, serta pendampingan pemandu wisata religi berpengalaman.',
                'duration' => '3 Hari 2 Malam',
                'price' => 1500000,
                'route' => 'Surabaya → Gresik → Lamongan → Tuban → Demak → Kudus',
                'facilities' => "Transportasi bus/elf pariwisata AC\nHotel/penginapan 2 malam\nMakan 3x sehari sesuai jadwal\nPemandu wisata religi (Tour Leader)\nTiket masuk & parkir lokasi ziarah\nAir mineral selama perjalanan",
                'exclusions' => "Pengeluaran pribadi\nOleh-oleh & sedekah pribadi\nTips sopir & pemandu (sukarela)\nAsuransi perjalanan tambahan",
                'destinations' => [
                    'makam-sunan-ampel',
                    'masjid-sunan-ampel',
                    'makam-sunan-gresik',
                    'makam-sunan-giri',
                    'makam-sunan-drajat',
                    'makam-sunan-bonang',
                    'makam-sunan-kalijaga',
                    'masjid-agung-demak',
                    'makam-sunan-kudus',
                    'masjid-menara-kudus',
                    'makam-sunan-muria',
                ],
            ],
            [
                'name' => 'Paket Ziarah Cirebon & Demak',
                'description' => 'Paket perjalanan religi yang berfokus pada napak tilas sejarah Islam di pesisir Jawa Barat dan Jawa Tengah. Mengunjungi kompleks makam dan masjid bersejarah peninggalan Sunan Gunung Jati, Sunan Kalijaga, dan para Wali Songo.',
                'duration' => '2 Hari 1 Malam',
                'price' => 900000,
                'route' => 'Cirebon (Makam Sunan Gunung Jati & Masjid Agung Cirebon) → Demak (Masjid Agung Demak & Makam Sunan Kalijaga)',
                'facilities' => "Transportasi pariwisata AC\nHotel/penginapan 1 malam\nMakan sesuai jadwal perjalanan\nPemandu wisata religi\nTiket masuk & parkir kawasan wisata\nAir mineral",
                'exclusions' => "Pengeluaran pribadi\nOleh-oleh khas daerah\nKebutuhan di luar jadwal paket",
                'destinations' => [
                    'makam-sunan-gunung-jati',
                    'masjid-agung-cirebon',
                    'masjid-agung-demak',
                    'makam-sunan-kalijaga',
                ],
            ],
            [
                'name' => 'Paket Ziarah Surabaya - Gresik - Tuban',
                'description' => 'Perjalanan ziarah singkat namun bermakna menyusuri jejak awal dakwah Islam di pesisir utara Jawa Timur. Cocok untuk rombongan keluarga, majelis taklim, atau instansi dengan waktu liburan akhir pekan.',
                'duration' => '2 Hari 1 Malam',
                'price' => 850000,
                'route' => 'Surabaya (Sunan Ampel) → Gresik (Sunan Gresik & Sunan Giri) → Lamongan (Sunan Drajat) → Tuban (Sunan Bonang)',
                'facilities' => "Transportasi pariwisata AC\nHotel/penginapan 1 malam\nMakan sesuai jadwal perjalanan\nPemandu wisata religi\nTiket masuk & parkir lokasi ziarah\nAir mineral",
                'exclusions' => "Pengeluaran pribadi\nOleh-oleh\nKebutuhan di luar jadwal paket",
                'destinations' => [
                    'makam-sunan-ampel',
                    'masjid-sunan-ampel',
                    'makam-sunan-gresik',
                    'makam-sunan-giri',
                    'makam-sunan-drajat',
                    'makam-sunan-bonang',
                ],
            ],
        ];

        foreach ($pkgs as $p) {
            $package = TourPackage::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                [
                    'name' => $p['name'],
                    'slug' => Str::slug($p['name']),
                    'description' => $p['description'],
                    'duration' => $p['duration'],
                    'price' => $p['price'],
                    'route' => $p['route'],
                    'is_published' => true,
                    'facilities' => $p['facilities'],
                    'exclusions' => $p['exclusions'],
                ]
            );

            // Menghubungkan setiap paket dengan destinasi sesuai rutenya
            $destinationIds = Destination::whereIn('slug', $p['destinations'])
                ->pluck('id')
                ->toArray();

            $package->destinations()->sync($destinationIds);
        }
    }
}