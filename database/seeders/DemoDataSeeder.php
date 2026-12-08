<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignUpdate;
use App\Models\Disbursement;
use App\Models\ImpactReport;
use App\Models\User;
use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ------------------------------------------------------------------
        // Akun demo
        // ------------------------------------------------------------------
        $admin = User::create([
            'name' => 'Sari Wulandari',
            'email' => 'admin@bantunusantara.id',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'email_verified_at' => now(),
            'is_verified_organization' => false,
        ]);
        $admin->assignRole('admin');

        $yohana = User::create([
            'name' => 'dr. Yohana Kogoya',
            'email' => 'yohana@bantunusantara.id',
            'password' => Hash::make('password'),
            'phone' => '081345678901',
            'email_verified_at' => now(),
            'organization_name' => 'Yayasan Peduli Pegunungan Tengah',
            'legal_permit_number' => 'AHU-0012345.AH.01.04.TAHUN 2021',
            'is_verified_organization' => true,
            'organization_verified_at' => now()->subDays(12),
        ]);
        $yohana->assignRole('relawan');

        $rina = User::create([
            'name' => 'Rina Kartika',
            'email' => 'rina@bantunusantara.id',
            'password' => Hash::make('password'),
            'phone' => '081456789012',
            'email_verified_at' => now(),
            'organization_name' => 'Yayasan Sigap Bencana Nusantara',
            'legal_permit_number' => 'AHU-0098765.AH.01.04.TAHUN 2020',
            'is_verified_organization' => true,
            'organization_verified_at' => now()->subDays(30),
        ]);
        $rina->assignRole('relawan');

        $agus = User::create([
            'name' => 'Agus Setiawan',
            'email' => 'agus@bantunusantara.id',
            'password' => Hash::make('password'),
            'phone' => '081567890123',
            'email_verified_at' => now(),
            'organization_name' => 'Komunitas Relawan Demak',
            'legal_permit_number' => 'SK-KOM/2025/014',
            'is_verified_organization' => false,
            'verification_note' => 'Menunggu validasi dokumen akta yayasan oleh admin.',
        ]);
        $agus->assignRole('relawan');

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@bantunusantara.id',
            'password' => Hash::make('password'),
            'phone' => '081678901234',
            'email_verified_at' => now(),
        ]);
        $budi->assignRole('donatur');

        // ------------------------------------------------------------------
        // Kampanye 1 — Wamena (urgent, terverifikasi)
        // ------------------------------------------------------------------
        $wamena = Campaign::create([
            'user_id' => $yohana->id,
            'title' => 'Darurat Konflik Wamena: Evakuasi Warga & Logistik Posko',
            'slug' => 'darurat-konflik-wamena',
            'category' => 'konflik_sosial',
            'location_name' => 'Wamena, Kabupaten Jayawijaya, Papua Pegunungan',
            'latitude' => -4.0975000,
            'longitude' => 138.9480000,
            'description' => <<<'TEXT'
Situasi keamanan di Wamena dan sekitarnya kembali memanas. Sejak tiga hari terakhir, warga dari sejumlah distrik terpaksa mengungsi ke posko darurat karena akses jalan dan pasar belum pulih. Tim relawan Yayasan Peduli Pegunungan Tengah bersama BPBD Kabupaten Jayawijaya melakukan evakuasi bertahap, pendataan pengungsi, serta distribusi kebutuhan dasar.

Prioritas pendanaan:
1. Tenda keluarga dan perlengkapan tidur untuk 1.200 pengungsi.
2. Air bersih, makanan siap saji, dan kebutuhan bayi.
3. Layanan kesehatan dasar serta obat-obatan di posko induk.
4. Dukungan logistik evakuasi dan transportasi relawan.

Setiap pencairan dana wajib disertai nota dan foto penyaluran. Laporan dampak korban dimasukkan sebagai data agregat per posko tanpa menyimpan identitas pribadi korban. Kami berkomitmen menyalurkan bantuan secara adil, transparan, dan tanpa membedakan latar belakang warga.
TEXT,
            'target_amount' => 750_000_000,
            'status' => 'urgent',
            'expired_at' => now()->addDays(18),
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(2),
        ]);

        // ------------------------------------------------------------------
        // Kampanye 2 — Cianjur (approved, terverifikasi)
        // ------------------------------------------------------------------
        $cianjur = Campaign::create([
            'user_id' => $rina->id,
            'title' => 'Gempa Cianjur: Hunian Sementara & Layanan Trauma Healing',
            'slug' => 'gempa-cianjur-huntara-trauma-healing',
            'category' => 'bencana_alam',
            'location_name' => 'Cugenang, Kabupaten Cianjur, Jawa Barat',
            'latitude' => -6.8169000,
            'longitude' => 107.1425000,
            'description' => <<<'TEXT'
Memasuki fase pemulihan pascagempa, ribuan keluarga masih tinggal di hunian sementara dan tenda darurat. Yayasan Sigap Bencana Nusantara mendukung pembangunan huntara sederhana yang layak, distribusi air bersih, serta pendampingan psikososial bagi anak dan lansia penyintas.

Kebutuhan mendesak:
- Material huntara (rangka baja ringan, terpal, papan) untuk 120 unit.
- Air bersih dan sanitasi darurat untuk posko pengungsian.
- Sesi trauma healing mingguan bersama psikolog relawan.
- Perlengkapan sekolah anak penyintas.

Dana disalurkan bertahap melalui pencairan yang disetujui moderator, dengan bukti nota dan dokumentasi penyaluran yang dapat diperiksa publik di tab Transparansi Dana.
TEXT,
            'target_amount' => 500_000_000,
            'status' => 'approved',
            'expired_at' => now()->addDays(27),
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(3),
        ]);

        // ------------------------------------------------------------------
        // Kampanye 3 — Demak (pending, organisasi belum terverifikasi)
        // ------------------------------------------------------------------
        $demak = Campaign::create([
            'user_id' => $agus->id,
            'title' => 'Banjir Demak: Posko Kesehatan Darurat & Air Bersih',
            'slug' => 'banjir-demak-posko-kesehatan',
            'category' => 'medis_darurat',
            'location_name' => 'Karanganyar, Kabupaten Demak, Jawa Tengah',
            'latitude' => -6.8940000,
            'longitude' => 110.6380000,
            'description' => <<<'TEXT'
Banjir yang merendam sejumlah desa di Kabupaten Demak membuat warga bertahan di posko pengungsian. Komunitas Relawan Demak mengajukan kampanye untuk mendirikan posko kesehatan darurat, menyediakan air bersih, dan obat-obatan dasar.

Kampanye ini masih menunggu verifikasi legalitas organisasi oleh admin sebelum dapat tayang dan menerima donasi publik. Hal ini merupakan bagian dari kepatuhan terhadap regulasi penggalangan uang dan barang.
TEXT,
            'target_amount' => 300_000_000,
            'status' => 'pending',
            'expired_at' => now()->addDays(40),
        ]);

        // ------------------------------------------------------------------
        // Kampanye 4 — Semeru (closed, arsip transparansi)
        // ------------------------------------------------------------------
        $semeru = Campaign::create([
            'user_id' => $rina->id,
            'title' => 'Erupsi Semeru: Dapur Umum & Logistik Pengungsi',
            'slug' => 'erupsi-semeru-dapur-umum',
            'category' => 'bencana_alam',
            'location_name' => 'Pronojiwo, Kabupaten Lumajang, Jawa Timur',
            'latitude' => -8.3428000,
            'longitude' => 112.9308000,
            'description' => <<<'TEXT'
Kampanye dapur umum dan logistik pengungsi erupsi Semeru telah selesai dilaksanakan. Seluruh dana yang terkumpul disalurkan untuk kebutuhan dapur umum, selimut, masker, dan layanan kesehatan dasar.

Halaman ini dipertahankan sebagai arsip transparansi. Tombol donasi otomatis terkunci karena masa aktif telah berakhir, namun laporan penyaluran dana tetap dapat diaudit publik.
TEXT,
            'target_amount' => 400_000_000,
            'status' => 'closed',
            'expired_at' => now()->subDays(2),
            'verified_by' => $admin->id,
            'verified_at' => now()->subDays(40),
        ]);

        // ------------------------------------------------------------------
        // Media cover (dokumentasi lapangan)
        // ------------------------------------------------------------------
        $wamena->addMedia(DemoImages::cover('wamena', 'wamena'))
            ->usingName('Evakuasi warga Wamena')
            ->usingFileName('wamena-cover.jpg')
            ->toMediaCollection('cover');

        $cianjur->addMedia(DemoImages::cover('cianjur', 'cianjur'))
            ->usingName('Posko pengungsian Cianjur')
            ->usingFileName('cianjur-cover.jpg')
            ->toMediaCollection('cover');

        $demak->addMedia(DemoImages::cover('demak', 'demak'))
            ->usingName('Posko kesehatan Demak')
            ->usingFileName('demak-cover.jpg')
            ->toMediaCollection('cover');

        $semeru->addMedia(DemoImages::cover('semeru', 'cianjur'))
            ->usingName('Dapur umum Semeru')
            ->usingFileName('semeru-cover.jpg')
            ->toMediaCollection('cover');

        // ------------------------------------------------------------------
        // Donasi (konsisten dengan collected_amount)
        // ------------------------------------------------------------------
        $this->seedDonations($wamena, [
            ['name' => 'PT Nusantara Hijau Lestari', 'amount' => 50_000_000, 'method' => 'VA BCA', 'message' => 'Dukungan operasional posko dan logistik evakuasi.', 'days' => 8],
            ['name' => 'Yayasan Cahaya Papua', 'amount' => 25_000_000, 'method' => 'VA BCA', 'message' => 'Untuk saudara-saudara di Wamena. Kami bersama kalian.', 'days' => 7],
            ['name' => 'PT Samudra Logistik', 'amount' => 30_000_000, 'method' => 'VA Mandiri', 'message' => 'Semoga bantuan ini mempercepat pemulihan.', 'days' => 6],
            ['name' => 'Gereja Bethel Indonesia', 'amount' => 20_000_000, 'method' => 'VA BCA', 'message' => 'Doa dan dukungan dari jemaat untuk pengungsi.', 'days' => 5],
            ['name' => 'Tirta Investama', 'amount' => 40_000_000, 'method' => 'VA Mandiri', 'message' => 'Air bersih adalah kebutuhan dasar. Tetap kuat.', 'days' => 4],
            ['name' => 'Komunitas Sepeda Sehat', 'amount' => 15_000_000, 'method' => 'VA Mandiri', 'message' => 'Hasil kegiatan amal komunitas kami.', 'days' => 4],
            ['name' => 'Himpunan Mahasiswa Teknik Sipil', 'amount' => 12_000_000, 'method' => 'QRIS', 'message' => 'Solidaritas mahasiswa untuk Papua.', 'days' => 3],
            ['name' => 'Yayasan Bunga Bangsa', 'amount' => 35_000_000, 'method' => 'VA BCA', 'message' => 'Semoga lekas pulih dan aman.', 'days' => 3],
            ['name' => 'PT Angkasa Pura Logistik', 'amount' => 25_000_000, 'method' => 'VA BCA', 'message' => 'Dukungan distribusi logistik udara.', 'days' => 2],
            ['name' => 'Masyarakat Diaspora Papua', 'amount' => 34_000_000, 'method' => 'VA Mandiri', 'message' => 'Dari kami yang jauh, untuk tanah Papua.', 'days' => 2],
            ['name' => 'Rudi Hartono', 'amount' => 10_000_000, 'method' => 'VA Mandiri', 'message' => 'Semoga bermanfaat bagi keluarga yang terdampak.', 'days' => 1],
            ['name' => 'Maria Yosepha', 'amount' => 5_000_000, 'method' => 'VA BCA', 'message' => 'Titip doa untuk para pengungsi.', 'days' => 1],
            ['name' => 'Dewi Lestari', 'amount' => 1_000_000, 'method' => 'QRIS', 'message' => 'Tetap semangat, jangan menyerah.', 'days' => 1],
            ['name' => 'Hamba Allah', 'amount' => 1_000_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => 'Semoga menjadi keberkahan.', 'days' => 0],
            ['name' => 'Hamba Allah', 'amount' => 750_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => null, 'days' => 0],
            ['name' => 'Budi Santoso', 'amount' => 2_500_000, 'method' => 'QRIS', 'message' => 'Transparansi dan kecepatan bantuan sangat penting. Terima kasih.', 'days' => 0, 'user' => $budi],
            ['name' => 'Andi Pratama', 'amount' => 750_000, 'method' => 'QRIS', 'message' => 'Semoga cepat selesai.', 'days' => 0],
            ['name' => 'Yohanes Wenda', 'amount' => 2_000_000, 'method' => 'VA BCA', 'message' => 'Dari warga pegunungan untuk warga pegunungan.', 'days' => 0],
            ['name' => 'Sekolah Pelita Bangsa', 'amount' => 7_500_000, 'method' => 'QRIS', 'message' => 'Donasi dari orang tua murid.', 'days' => 0],
            ['name' => 'Keluarga Besar Simanjuntak', 'amount' => 5_000_000, 'method' => 'VA Mandiri', 'message' => 'Kiranya Tuhan memberkati.', 'days' => 0],
            ['name' => 'Nadia Safira', 'amount' => 3_000_000, 'method' => 'VA BCA', 'message' => 'Untuk kebutuhan anak-anak di posko.', 'days' => 0],
            ['name' => 'Rina Kartika', 'amount' => 1_500_000, 'method' => 'QRIS', 'message' => 'Dukungan pribadi sebagai relawan.', 'days' => 0, 'user' => $rina],
            ['name' => 'Hamba Allah', 'amount' => 500_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => 'Semoga lekas pulih.', 'days' => 0],
            ['name' => 'Hamba Allah', 'amount' => 1_000_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => null, 'days' => 0],
            ['name' => 'Agus Setiawan', 'amount' => 250_000, 'method' => 'QRIS', 'message' => 'Dari relawan Demak untuk saudara di Wamena.', 'days' => 0, 'user' => $agus],
        ]);

        $this->seedDonations($cianjur, [
            ['name' => 'PT Telkom Indonesia', 'amount' => 50_000_000, 'method' => 'VA BCA', 'message' => 'Bantuan korporasi untuk pemulihan Cianjur.', 'days' => 10],
            ['name' => 'Bank BJB Peduli', 'amount' => 40_000_000, 'method' => 'VA BCA', 'message' => 'Dukungan program tanggung jawab sosial.', 'days' => 9],
            ['name' => 'Yayasan Dompet Dhuafa', 'amount' => 30_000_000, 'method' => 'VA Mandiri', 'message' => 'Sinergi kemanusiaan untuk penyintas gempa.', 'days' => 8],
            ['name' => 'PT Sinar Sosro', 'amount' => 25_000_000, 'method' => 'VA BCA', 'message' => 'Logistik minuman untuk posko.', 'days' => 7],
            ['name' => 'PT Indofood', 'amount' => 20_000_000, 'method' => 'VA BCA', 'message' => 'Bantuan pangan siap saji.', 'days' => 6],
            ['name' => 'Alumni SMAN 1 Cianjur', 'amount' => 18_000_000, 'method' => 'QRIS', 'message' => 'Doa dari Bandung untuk Cianjur.', 'days' => 5],
            ['name' => 'Aisyiyah Cianjur', 'amount' => 15_000_000, 'method' => 'VA Mandiri', 'message' => 'Untuk kebutuhan perempuan dan anak.', 'days' => 4],
            ['name' => 'BEM Universitas Padjadjaran', 'amount' => 10_000_000, 'method' => 'QRIS', 'message' => 'Solidaritas mahasiswa.', 'days' => 3],
            ['name' => 'Komunitas Trail Cianjur', 'amount' => 7_500_000, 'method' => 'QRIS', 'message' => 'Hasil penggalangan komunitas.', 'days' => 3],
            ['name' => 'Dedi Mulyadi', 'amount' => 5_000_000, 'method' => 'VA BCA', 'message' => 'Semoga Cianjur segera pulih.', 'days' => 2],
            ['name' => 'Masyarakat Cianjur Bersatu', 'amount' => 4_000_000, 'method' => 'QRIS', 'message' => null, 'days' => 2],
            ['name' => 'Dr. Hendra Gunawan', 'amount' => 3_000_000, 'method' => 'QRIS', 'message' => 'Dukungan layanan kesehatan.', 'days' => 2],
            ['name' => 'Rina Kartika', 'amount' => 2_500_000, 'method' => 'QRIS', 'message' => 'Semoga bermanfaat untuk huntara.', 'days' => 1, 'user' => $rina],
            ['name' => 'Toko Bangunan Sumber Rejeki', 'amount' => 2_000_000, 'method' => 'VA Mandiri', 'message' => 'Material ringan untuk huntara.', 'days' => 1],
            ['name' => 'Nabila Putri', 'amount' => 1_250_000, 'method' => 'QRIS', 'message' => 'Untuk trauma healing anak-anak.', 'days' => 1],
            ['name' => 'Hamba Allah', 'amount' => 1_000_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => 'Semoga menjadi amal baik.', 'days' => 1],
            ['name' => 'Hamba Allah', 'amount' => 750_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => null, 'days' => 0],
            ['name' => 'Siti Aminah', 'amount' => 500_000, 'method' => 'QRIS', 'message' => 'Titip doa dari Garut.', 'days' => 0],
            ['name' => 'Hamba Allah', 'amount' => 400_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => 'Semoga lekas pulih.', 'days' => 0],
            ['name' => 'Budi Santoso', 'amount' => 1_000_000, 'method' => 'QRIS', 'message' => 'Dukung transparansi BantuNusantara.', 'days' => 0, 'user' => $budi],
        ]);

        $this->seedDonations($semeru, [
            ['name' => 'Masyarakat Malang', 'amount' => 120_000_000, 'method' => 'VA BCA', 'message' => 'Solidaritas warga Malang.', 'days' => 45],
            ['name' => 'Gerakan Peduli Semeru', 'amount' => 100_000_000, 'method' => 'VA Mandiri', 'message' => 'Penggalangan bersama komunitas.', 'days' => 44],
            ['name' => 'PT Mayora', 'amount' => 50_000_000, 'method' => 'VA BCA', 'message' => 'Bantuan logistik pangan.', 'days' => 43],
            ['name' => 'Bakti Sosial UI', 'amount' => 40_000_000, 'method' => 'QRIS', 'message' => 'Dari alumni dan mahasiswa.', 'days' => 42],
            ['name' => 'PT Wings', 'amount' => 30_000_000, 'method' => 'VA BCA', 'message' => 'Kebutuhan kebersihan pengungsi.', 'days' => 41],
            ['name' => 'Yayasan Nurul Fikri', 'amount' => 25_000_000, 'method' => 'VA Mandiri', 'message' => 'Dapur umum dan selimut.', 'days' => 40],
            ['name' => 'Donasi Kampus', 'amount' => 19_000_000, 'method' => 'QRIS', 'message' => 'Hasil donasi kampus.', 'days' => 39],
            ['name' => 'Hamba Allah', 'amount' => 1_000_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => 'Semoga bermanfaat.', 'days' => 38],
            ['name' => 'Hamba Allah', 'amount' => 1_000_000, 'method' => 'QRIS', 'anonymous' => true, 'message' => null, 'days' => 37],
        ]);

        // ------------------------------------------------------------------
        // Live Story / kronologi lapangan
        // ------------------------------------------------------------------
        $wamenaStories = [
            [
                'hours' => 2,
                'title' => 'Evakuasi 132 warga dari Distrik Wamena Kota',
                'location' => 'Posko Induk Wamena Kota',
                'source' => 'Posko BPBD Kabupaten Jayawijaya',
                'sensitive' => true,
                'theme' => 'wamena',
                'content' => 'Tim gabungan mengevakuasi 132 warga, termasuk 38 anak dan 14 lansia, dari titik rawan menuju Posko Induk Wamena Kota. Proses evakuasi berlangsung bertahap dengan pengawalan aparat keamanan. Warga ditempatkan di tenda darurat dan langsung menjalani pemeriksaan kesehatan awal.',
                'photos' => ['wamena-evakuasi-1', 'wamena-evakuasi-2'],
            ],
            [
                'hours' => 8,
                'title' => 'Distribusi air bersih tahap kedua untuk 420 keluarga',
                'location' => 'Posko Sinakma',
                'source' => 'Palang Merah Indonesia (PMI) Papua',
                'sensitive' => false,
                'theme' => 'wamena',
                'content' => 'Sebanyak 12.000 liter air bersih didistribusikan ke Posko Sinakma dan sekitarnya. Distribusi menggunakan tangki relawan dan jeriken keluarga. Tim memastikan setiap keluarga menerima pembagian yang adil, termasuk keluarga yang baru tiba dari distrik terpencil.',
                'photos' => ['wamena-air-1'],
            ],
            [
                'hours' => 26,
                'title' => 'Tenda darurat tambahan didirikan di halaman gereja',
                'location' => 'Halaman Gereja Sinakma',
                'source' => 'Yayasan Peduli Pegunungan Tengah',
                'sensitive' => true,
                'theme' => 'wamena',
                'content' => 'Empat tenda keluarga tambahan didirikan untuk menampung pengungsi yang sebelumnya tidur di ruang terbuka. Kapasitas bertambah untuk 96 orang. Tim juga memasang penerangan darurat dan fasilitas sanitasi sederhana.',
                'photos' => ['wamena-tenda-1'],
            ],
            [
                'hours' => 50,
                'title' => 'Layanan konsultasi medis dibuka di posko induk',
                'location' => 'Posko Induk Wamena Kota',
                'source' => 'Puskesmas Wamena',
                'sensitive' => false,
                'theme' => 'wamena',
                'content' => 'Dokter dan perawat relawan membuka layanan konsultasi medis setiap hari pukul 08.00–16.00 WITA. Layanan mencakup pemeriksaan umum, perawatan luka, obat-obatan dasar, serta rujukan ke RSUD Jayawijaya untuk kasus yang membutuhkan penanganan lanjutan.',
                'photos' => [],
            ],
            [
                'hours' => 74,
                'title' => 'Akses Jalan Trans Papua sempat ditutup, logistik dialihkan',
                'location' => 'Jalur Wamena–Jayapura',
                'source' => 'BPBD Kabupaten Jayawijaya',
                'sensitive' => true,
                'theme' => 'wamena',
                'content' => 'Akses logistik darat sempat terhambat akibat penutupan jalur. Tim mengalihkan pengiriman kebutuhan mendesak melalui jalur udara dan koordinasi dengan pemerintah daerah. Stok beras dan air bersih untuk tiga hari ke depan dipastikan aman.',
                'photos' => ['wamena-jalur-1'],
            ],
        ];

        $this->seedStories($wamena, $yohana, $wamenaStories);

        $cianjurStories = [
            [
                'hours' => 5,
                'title' => 'Sesi trauma healing untuk 64 anak penyintas',
                'location' => 'Posko Trauma Healing Cugenang',
                'source' => 'Puskesmas Cugenang',
                'sensitive' => true,
                'theme' => 'cianjur',
                'content' => 'Psikolog relawan menggelar sesi trauma healing untuk 64 anak penyintas gempa. Kegiatan dilakukan dengan pendekatan bermain, menggambar, dan bercerita. Orang tua mendapat pendampingan singkat tentang cara mendampingi anak pascabencana.',
                'photos' => ['cianjur-trauma-1'],
            ],
            [
                'hours' => 30,
                'title' => 'Distribusi material huntara tahap pertama',
                'location' => 'Posko Cugenang',
                'source' => 'BPBD Kabupaten Cianjur',
                'sensitive' => false,
                'theme' => 'cianjur',
                'content' => 'Material huntara tahap pertama disalurkan kepada 34 keluarga di Desa Cijedil dan sekitarnya. Setiap keluarga menerima rangka ringan, terpal, papan, serta paket alat pertukangan bersama. Pendampingan teknis akan dilakukan tim relawan minggu depan.',
                'photos' => ['cianjur-huntara-1', 'cianjur-huntara-2'],
            ],
            [
                'hours' => 52,
                'title' => 'Kebutuhan air bersih meningkat di posko pengungsian',
                'location' => 'Posko Warungkondang',
                'source' => 'Palang Merah Indonesia (PMI) Cianjur',
                'sensitive' => false,
                'theme' => 'cianjur',
                'content' => 'Kebutuhan air bersih di posko pengungsian Warungkondang meningkat menyusul bertambahnya keluarga yang mengungsi. Tim telah mengajukan penambahan tangki air dan akan berkoordinasi dengan PDAM serta relawan setempat.',
                'photos' => [],
            ],
        ];

        $this->seedStories($cianjur, $rina, $cianjurStories);

        $this->seedStories($semeru, $rina, [
            [
                'hours' => 400,
                'title' => 'Dapur umum ditutup, penyaluran logistik selesai',
                'location' => 'Posko Dapur Umum Pronojiwo',
                'source' => 'BPBD Kabupaten Lumajang',
                'sensitive' => false,
                'theme' => 'cianjur',
                'content' => 'Operasi dapur umum resmi ditutup setelah seluruh pengungsi kembali ke hunian sementara. Laporan penyaluran dana dan bukti nota telah diunggah pada tab transparansi untuk diaudit publik.',
                'photos' => ['semeru-dapur-1'],
            ],
        ]);

        // ------------------------------------------------------------------
        // Laporan dampak korban (agregat, dengan dokumen rujukan)
        // ------------------------------------------------------------------
        $this->seedImpactReport($wamena, $yohana, $admin, [
            'post' => 'Posko Induk Wamena Kota',
            'source' => 'Data Posko BPBD Kabupaten Jayawijaya',
            'fatalities' => 12,
            'injured' => 47,
            'displaced' => 1_850,
            'needs' => 'Tenda keluarga, air bersih, makanan siap saji, kebutuhan bayi',
            'status' => 'verified',
            'hours' => 4,
            'document' => 'wamena-posko-induk',
        ]);

        $this->seedImpactReport($wamena, $yohana, $admin, [
            'post' => 'RSUD Jayawijaya',
            'source' => 'Rekap Data Puskesmas Wamena',
            'fatalities' => 5,
            'injured' => 89,
            'displaced' => 0,
            'needs' => 'Obat luka, kantong darah, tenaga medis tambahan',
            'status' => 'verified',
            'hours' => 6,
            'document' => 'wamena-rsud',
        ]);

        $this->seedImpactReport($wamena, $yohana, $admin, [
            'post' => 'Posko Distrik Asotipo',
            'source' => 'Laporan Camat Asotipo',
            'fatalities' => 3,
            'injured' => 21,
            'displaced' => 1_240,
            'needs' => 'Selimut, pakaian layak, penerangan darurat',
            'status' => 'verified',
            'hours' => 20,
            'document' => 'wamena-asotipo',
        ]);

        $this->seedImpactReport($wamena, $yohana, $admin, [
            'post' => 'Posko Sinakma',
            'source' => 'Laporan Koordinator Posko Sinakma',
            'fatalities' => 2,
            'injured' => 12,
            'displaced' => 430,
            'needs' => 'Air bersih, terpal, sanitasi darurat',
            'status' => 'unverified',
            'hours' => 1,
            'document' => 'wamena-sinakma-baru',
        ]);

        $this->seedImpactReport($wamena, $yohana, $admin, [
            'post' => 'Posko Kesehatan Jibama',
            'source' => 'Pesan berantai warga (belum dikonfirmasi)',
            'fatalities' => 9,
            'injured' => 33,
            'displaced' => 700,
            'needs' => 'Obat-obatan',
            'status' => 'rejected',
            'hours' => 12,
            'document' => null,
            'rejection' => 'Sumber tidak otoritatif dan angka tidak sesuai rekap BPBD. Mohon lampirkan dokumen resmi posko.',
        ]);

        $this->seedImpactReport($cianjur, $rina, $admin, [
            'post' => 'Posko Pengungsian Cugenang',
            'source' => 'Rekap BPBD Kabupaten Cianjur',
            'fatalities' => 9,
            'injured' => 38,
            'displaced' => 2_120,
            'needs' => 'Material huntara, air bersih, perlengkapan bayi',
            'status' => 'verified',
            'hours' => 7,
            'document' => 'cianjur-cugenang',
        ]);

        $this->seedImpactReport($cianjur, $rina, $admin, [
            'post' => 'Posko Trauma Healing Cugenang',
            'source' => 'Data Puskesmas Cugenang',
            'fatalities' => 0,
            'injured' => 12,
            'displaced' => 0,
            'needs' => 'Psikolog relawan, alat permainan edukatif, ruang aman anak',
            'status' => 'verified',
            'hours' => 28,
            'document' => 'cianjur-trauma',
        ]);

        $this->seedImpactReport($cianjur, $rina, $admin, [
            'post' => 'Posko Warungkondang',
            'source' => 'Laporan Relawan Posko Warungkondang',
            'fatalities' => 1,
            'injured' => 5,
            'displaced' => 280,
            'needs' => 'Air bersih, toilet portabel, lampu penerangan',
            'status' => 'unverified',
            'hours' => 2,
            'document' => 'cianjur-warungkondang-baru',
        ]);

        $this->seedImpactReport($semeru, $rina, $admin, [
            'post' => 'Posko Pengungsian Pronojiwo',
            'source' => 'Rekap BPBD Kabupaten Lumajang',
            'fatalities' => 7,
            'injured' => 19,
            'displaced' => 1_200,
            'needs' => 'Masker, selimut, layanan kesehatan dasar',
            'status' => 'verified',
            'hours' => 500,
            'document' => 'semeru-pronojiwo',
        ]);

        // ------------------------------------------------------------------
        // Pencairan dana + bukti
        // ------------------------------------------------------------------
        $this->seedDisbursement($wamena, $yohana, $admin, [
            'amount' => 120_000_000,
            'purpose' => 'Logistik pangan & air bersih',
            'description' => 'Pembelian beras 4 ton, mie instan, minyak goreng, dan distribusi 60.000 liter air bersih ke tiga posko. Nota supplier dan foto penyaluran terlampir.',
            'status' => 'disbursed',
            'requested_days' => 5,
            'approved_days' => 4,
            'disbursed_days' => 3,
            'proofs' => ['wamena-logistik-1', 'wamena-logistik-2'],
        ]);

        $this->seedDisbursement($wamena, $yohana, $admin, [
            'amount' => 75_000_000,
            'purpose' => 'Tenda darurat & perlengkapan keluarga',
            'description' => 'Pengadaan 40 tenda keluarga, 200 selimut, dan perlengkapan tidur untuk posko induk serta Posko Sinakma. Bukti pembelian terlampir.',
            'status' => 'approved',
            'requested_days' => 2,
            'approved_days' => 1,
            'disbursed_days' => null,
            'proofs' => ['wamena-tenda-nota'],
        ]);

        $this->seedDisbursement($wamena, $yohana, $admin, [
            'amount' => 30_000_000,
            'purpose' => 'Layanan kesehatan darurat',
            'description' => 'Pengadaan obat-obatan dasar, perban, dan operasional tim medis relawan selama tujuh hari. Menunggu persetujuan moderator.',
            'status' => 'requested',
            'requested_days' => 0,
            'approved_days' => null,
            'disbursed_days' => null,
            'proofs' => ['wamena-medis-nota'],
        ]);

        $this->seedDisbursement($cianjur, $rina, $admin, [
            'amount' => 50_000_000,
            'purpose' => 'Hunian sementara (huntara)',
            'description' => 'Pembelian material huntara untuk 34 keluarga tahap pertama, termasuk rangka ringan, terpal, papan, dan alat pertukangan. Nota dan dokumentasi penyerahan terlampir.',
            'status' => 'disbursed',
            'requested_days' => 9,
            'approved_days' => 8,
            'disbursed_days' => 6,
            'proofs' => ['cianjur-huntara-nota-1', 'cianjur-huntara-nota-2'],
        ]);

        $this->seedDisbursement($cianjur, $rina, $admin, [
            'amount' => 35_000_000,
            'purpose' => 'Trauma healing & dapur umum',
            'description' => 'Operasional sesi trauma healing mingguan, alat permainan edukatif, dan dapur umum untuk penyintas. Menunggu persetujuan moderator.',
            'status' => 'requested',
            'requested_days' => 1,
            'approved_days' => null,
            'disbursed_days' => null,
            'proofs' => ['cianjur-trauma-nota'],
        ]);

        $this->seedDisbursement($semeru, $rina, $admin, [
            'amount' => 300_000_000,
            'purpose' => 'Dapur umum & logistik pengungsi',
            'description' => 'Belanja bahan makanan, alat dapur umum, selimut, masker, dan biaya distribusi selama masa tanggap darurat. Seluruh nota dan foto penyaluran terlampir.',
            'status' => 'disbursed',
            'requested_days' => 38,
            'approved_days' => 37,
            'disbursed_days' => 35,
            'proofs' => ['semeru-logistik-1'],
        ]);

        // ------------------------------------------------------------------
        // Audit trail demo (kepatuhan hukum)
        // ------------------------------------------------------------------
        activity('organization')
            ->causedBy($admin)
            ->performedOn($yohana)
            ->withProperties([
                'organization_name' => $yohana->organization_name,
                'legal_permit_number' => $yohana->legal_permit_number,
            ])
            ->event('organization_verified')
            ->log('Legalitas organisasi penggalang diverifikasi');

        activity('organization')
            ->causedBy($admin)
            ->performedOn($rina)
            ->withProperties([
                'organization_name' => $rina->organization_name,
                'legal_permit_number' => $rina->legal_permit_number,
            ])
            ->event('organization_verified')
            ->log('Legalitas organisasi penggalang diverifikasi');

        activity('campaign')
            ->causedBy($admin)
            ->performedOn($wamena)
            ->withProperties(['status' => 'urgent', 'organizer' => $yohana->organization_name])
            ->event('campaign_verified')
            ->log('Kampanye diverifikasi dan ditandai darurat');

        activity('campaign')
            ->causedBy($admin)
            ->performedOn($cianjur)
            ->withProperties(['status' => 'approved', 'organizer' => $rina->organization_name])
            ->event('campaign_verified')
            ->log('Kampanye diverifikasi dan dipublikasikan');

        activity('disbursement')
            ->causedBy($admin)
            ->performedOn(Disbursement::where('campaign_id', $wamena->id)->where('status', 'disbursed')->first())
            ->withProperties(['amount' => 120_000_000, 'campaign' => $wamena->title])
            ->event('disbursement_completed')
            ->log('Dana kampanye ditandai telah disalurkan');

        activity('disbursement')
            ->causedBy($admin)
            ->performedOn(Disbursement::where('campaign_id', $cianjur->id)->where('status', 'disbursed')->first())
            ->withProperties(['amount' => 50_000_000, 'campaign' => $cianjur->title])
            ->event('disbursement_completed')
            ->log('Dana kampanye ditandai telah disalurkan');
    }

    /**
     * @param  list<array{name:string, amount:int, method:string, message:?string, days:int, anonymous?:bool, user?:User}>  $rows
     */
    private function seedDonations(Campaign $campaign, array $rows): void
    {
        $total = 0.0;

        foreach ($rows as $row) {
            $anonymous = (bool) ($row['anonymous'] ?? false);
            $amount = (float) $row['amount'];

            $donation = $campaign->donations()->create([
                'user_id' => isset($row['user']) ? $row['user']->id : null,
                'donor_name' => $anonymous ? 'Hamba Allah' : $row['name'],
                'donor_phone' => $anonymous ? null : '08'.fake()->numerify('##########'),
                'is_anonymous' => $anonymous,
                'amount' => $amount,
                'payment_method' => $row['method'],
                'payment_status' => 'paid',
                'message' => $row['message'],
            ]);

            $when = now()->subDays($row['days'])->subMinutes(mt_rand(5, 600));
            $donation->timestamps = false;
            $donation->forceFill(['created_at' => $when, 'updated_at' => $when])->saveQuietly();

            $total += $amount;
        }

        // Satu donasi pending untuk demonstrasi status pembayaran.
        $campaign->donations()->create([
            'donor_name' => 'Donatur Menunggu Pembayaran',
            'donor_phone' => '081200000000',
            'is_anonymous' => false,
            'amount' => 250_000,
            'payment_method' => 'QRIS',
            'payment_status' => 'pending',
            'message' => 'Simulasi transaksi yang belum dibayar.',
        ]);

        $campaign->collected_amount = $total;
        $campaign->saveQuietly();
    }

    /**
     * @param  list<array{hours:int, title:string, location:string, source:string, sensitive:bool, theme:string, content:string, photos:list<string>}>  $stories
     */
    private function seedStories(Campaign $campaign, User $author, array $stories): void
    {
        foreach ($stories as $index => $story) {
            /** @var CampaignUpdate $update */
            $update = $campaign->updates()->create([
                'user_id' => $author->id,
                'post_location' => $story['location'],
                'title' => $story['title'],
                'content' => $story['content'],
                'source_verification' => $story['source'],
                'is_sensitive' => $story['sensitive'],
                'incident_time' => now()->subHours($story['hours']),
            ]);

            foreach ($story['photos'] as $photoIndex => $photo) {
                $update->addMedia(DemoImages::story($photo, $story['theme']))
                    ->usingName($story['title'])
                    ->usingFileName($photo.'-'.($photoIndex + 1).'.jpg')
                    ->toMediaCollection('story_photos');
            }
        }
    }

    /**
     * @param  array{post:string, source:string, fatalities:int, injured:int, displaced:int, needs:string, status:string, hours:int, document:?string, rejection?:string}  $data
     */
    private function seedImpactReport(Campaign $campaign, User $reporter, User $admin, array $data): void
    {
        $verified = $data['status'] === 'verified';

        /** @var ImpactReport $report */
        $report = $campaign->impactReports()->create([
            'reported_by' => $reporter->id,
            'post_name' => $data['post'],
            'reference_source' => $data['source'],
            'fatalities_count' => $data['fatalities'],
            'injured_count' => $data['injured'],
            'displaced_count' => $data['displaced'],
            'urgent_needs' => $data['needs'],
            'verification_status' => $data['status'],
            'verified_by' => $verified || $data['status'] === 'rejected' ? $admin->id : null,
            'verified_at' => $verified || $data['status'] === 'rejected' ? now()->subHours($data['hours']) : null,
            'rejection_reason' => $data['rejection'] ?? null,
        ]);

        if ($data['document']) {
            $report->addMedia(DemoImages::document($data['document'], [
                'organization' => $reporter->organization_label,
                'title' => 'LAPORAN DATA KORBAN & PENGUNGSI',
                'post' => $data['post'],
                'source' => $data['source'],
                'date' => now()->subHours($data['hours'])->locale('id')->translatedFormat('d F Y'),
                'fatalities' => $data['fatalities'],
                'injured' => $data['injured'],
                'displaced' => $data['displaced'],
                'number' => 'RPT/'.now()->format('Ym').'/'.strtoupper(substr(md5($data['post']), 0, 5)),
            ]))
                ->usingName('Dokumen rujukan '.$data['post'])
                ->usingFileName('dokumen-'.str()->slug($data['post']).'.jpg')
                ->toMediaCollection('source_documents');
        }
    }

    /**
     * @param  array{amount:int, purpose:string, description:string, status:string, requested_days:int, approved_days:?int, disbursed_days:?int, proofs:list<string>}  $data
     */
    private function seedDisbursement(Campaign $campaign, User $requester, User $admin, array $data): void
    {
        $reviewed = in_array($data['status'], ['approved', 'disbursed'], true);

        /** @var Disbursement $disbursement */
        $disbursement = $campaign->disbursements()->create([
            'requested_by' => $requester->id,
            'amount' => $data['amount'],
            'purpose' => $data['purpose'],
            'description' => $data['description'],
            'status' => $data['status'],
            'approved_by' => $reviewed ? $admin->id : null,
            'approved_at' => $reviewed && $data['approved_days'] !== null ? now()->subDays($data['approved_days']) : null,
            'disbursed_at' => $data['status'] === 'disbursed' && $data['disbursed_days'] !== null ? now()->subDays($data['disbursed_days']) : null,
        ]);

        foreach ($data['proofs'] as $index => $proof) {
            $disbursement->addMedia(DemoImages::document($proof, [
                'organization' => $requester->organization_label,
                'title' => 'NOTA & BUKTI PENYALURAN DANA',
                'post' => $data['purpose'],
                'source' => 'Bukti internal relawan',
                'date' => now()->subDays($data['requested_days'])->locale('id')->translatedFormat('d F Y'),
                'fatalities' => 0,
                'injured' => 0,
                'displaced' => 0,
                'number' => 'BUKTI/'.now()->format('Ym').'/'.strtoupper(substr(md5($proof), 0, 6)),
            ]))
                ->usingName('Bukti penyaluran — '.$data['purpose'])
                ->usingFileName('bukti-'.$proof.'-'.($index + 1).'.jpg')
                ->toMediaCollection('disbursement_proofs');
        }
    }
}
