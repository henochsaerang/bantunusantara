# BantuNusantara

**Platform Crowdfunding & Live Crisis Humanitarian Tracker** — Laravel 12 · Livewire 3 · Tailwind CSS 4 · Laravel Reverb.

> **Project UAS Framework Programming** — Henoch Abraham Saerang (23210035)  
> **Repository:** [github.com/henochsaerang/bantunusantara](https://github.com/henochsaerang/bantunusantara)  
> **Skrip video presentasi 15 menit:** [docs/SKRIP_VIDEO_UAS_15_MENIT.md](docs/SKRIP_VIDEO_UAS_15_MENIT.md)

BantuNusantara menggabungkan penggalangan dana kemanusiaan yang transparan dengan pemantauan situasi lapangan (*live story*) serta pelaporan dampak korban/pengungsi agregat secara *real-time*. Seluruh alur dirancang dengan pendekatan **Legal Compliance-by-Design**: verifikasi legalitas PUB, perlindungan data pribadi UU PDP, dan pengendalian konten UU ITE.

![Beranda — Crisis Command Center](docs/screenshots/home.png)

---

## 1. Ringkasan Fitur

| Area | Fitur |
| --- | --- |
| Publik | Crisis Command Center real-time, 3 statistik nasional, filter kategori/urgensi, pencarian kampanye, kartu dampak terverifikasi |
| Detail kampanye | Live Impact Scorecard, 4 tab (Live Story, Peta Leaflet, Transparansi Dana, Donatur), widget donasi *sticky*, countdown masa aktif |
| Donasi | Modal donasi, nominal cepat, QRIS/VA BCA/VA Mandiri, batas anonim Rp 1.000.000, *Sandbox Instant Pay* transaksional + row lock |
| Relawan | Dashboard 6 tab: ringkasan, CRUD kampanye, posting live story multi-foto, laporan dampak + dokumen, pengajuan pencairan + nota, profil organisasi |
| Moderator | Verifikasi legalitas organisasi, persetujuan/penolakan kampanye, verifikasi laporan dampak berbasis dokumen, persetujuan & pencairan dana, audit log |
| Real-time | 3 event Reverb: `NewCampaignUpdatePosted`, `ImpactReportVerified`, `DonationReceived`; channel `campaign.{id}` dan `crisis-global` |
| Kepatuhan | Enkripsi kolom telepon, data korban hanya agregat, filter kata provokatif, blur foto sensitif, activity log seluruh aksi moderator |

### Tangkapan layar

| Halaman | Berkas |
| --- | --- |
| Beranda lengkap | [`docs/screenshots/home-full.png`](docs/screenshots/home-full.png) |
| Detail kampanye + live tracker | [`docs/screenshots/campaign-2.png`](docs/screenshots/campaign-2.png) |
| Dashboard relawan | [`docs/screenshots/dashboard-volunteer.png`](docs/screenshots/dashboard-volunteer.png) |
| Panel moderator | [`docs/screenshots/dashboard-admin.png`](docs/screenshots/dashboard-admin.png) |
| Modal donasi | [`docs/screenshots/donation-modal.png`](docs/screenshots/donation-modal.png) |
| Donasi berhasil (sandbox + toast) | [`docs/screenshots/donation-success.png`](docs/screenshots/donation-success.png) |
| Peta posko Leaflet | [`docs/screenshots/campaign-map.png`](docs/screenshots/campaign-map.png) |
| Verifikasi laporan (admin) | [`docs/screenshots/dashboard-admin-reports.png`](docs/screenshots/dashboard-admin-reports.png) |
| Pencairan dana (admin) | [`docs/screenshots/dashboard-admin-disbursements.png`](docs/screenshots/dashboard-admin-disbursements.png) |
| Audit log | [`docs/screenshots/dashboard-admin-audit.png`](docs/screenshots/dashboard-admin-audit.png) |
| Tampilan mobile | [`docs/screenshots/campaign-mobile.png`](docs/screenshots/campaign-mobile.png) · [`docs/screenshots/dashboard-volunteer-mobile.png`](docs/screenshots/dashboard-volunteer-mobile.png) |

---

## 2. Tech Stack

- **Backend:** Laravel 12 (PHP 8.2+), MySQL 8 (SQLite didukung untuk pengujian)
- **Frontend reaktif:** Livewire 3.8, Alpine.js (bundled Livewire), Tailwind CSS 4, Vite
- **Real-time:** Laravel Reverb 1.x + Laravel Echo + pusher-js
- **Media:** `spatie/laravel-medialibrary` 11
- **Role & permission:** `spatie/laravel-permission` 6
- **Audit trail:** `spatie/laravel-activitylog` 4
- **Peta:** Leaflet.js 1.9 via CDN (halaman detail kampanye)
- **Ikon:** SVG inline (Heroicons-style) melalui komponen `<x-icon>`
- **Font:** Plus Jakarta Sans (heading/angka) & Inter (body) via Google Fonts

---

## 3. Tahap 1 — Instalasi & Konfigurasi

### 3.1 Prasyarat

- PHP **8.2+** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`, `curl`
- Composer 2, Node.js 20+, npm
- MySQL 8 (Laragon/XAMPP) atau SQLite
- Port yang dipakai: **8000** (web), **8085** (Reverb), **5173** (Vite dev)

### 3.2 Membuat proyek & memasang package

```bash
composer create-project laravel/laravel bantunusantara
cd bantunusantara

composer require livewire/livewire:^3.8 laravel/reverb:^1.5 \
  spatie/laravel-medialibrary:^11.0 spatie/laravel-permission:^6.0 \
  spatie/laravel-activitylog:^4.0

npm install
npm install laravel-echo pusher-js
```

> Di PowerShell, bungkus constraint dengan tanda kutip, mis. `composer require "livewire/livewire:3.*"`, karena `^` diperlakukan khusus oleh `cmd.exe` di balik `composer.bat`.

### 3.3 Publikasi konfigurasi & migrasi package

```bash
php artisan install:broadcasting --reverb --without-node --no-interaction
php artisan vendor:publish --provider="Laravel\Reverb\ReverbServiceProvider" --tag="reverb-config"
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --tag="permission-migrations"
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"
```

### 3.4 Database

```bash
mysql -u root -e "CREATE DATABASE bantunusantara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Salin `.env.example` menjadi `.env`, lalu sesuaikan:

```dotenv
APP_NAME=BantuNusantara
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Makassar
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bantunusantara
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_CONNECTION=reverb
QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
FILESYSTEM_DISK=public

REVERB_APP_ID=911001
REVERB_APP_KEY=bn-reverb-key
REVERB_APP_SECRET=bn-reverb-secret
REVERB_HOST="127.0.0.1"
REVERB_PORT=8085
REVERB_SCHEME=http
REVERB_SERVER_HOST=0.0.0.0
REVERB_SERVER_PORT=8085

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

> Reverb memakai port **8085** agar tidak bertabrakan dengan Apache/Laragon pada port 8080.

### 3.5 Migrasi, seed, storage link, dan build aset

```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
```

DatabaseSeeder akan membuat role/permission, 5 akun demo, 4 kampanye (2 tayang + 1 pending + 1 arsip), 57 donasi, 9 live story, 9 laporan dampak, 6 pencairan, serta aset foto/dokumen demo yang dihasilkan otomatis dengan GD (tanpa perlu internet).

### Akun demo

| Peran | Email | Password | Keterangan |
| --- | --- | --- | --- |
| Admin / Moderator | `admin@bantunusantara.id` | `password` | Verifikasi & audit |
| Relawan terverifikasi | `yohana@bantunusantara.id` | `password` | Kampanye Wamena (urgent) |
| Relawan terverifikasi | `rina@bantunusantara.id` | `password` | Kampanye Cianjur (approved) |
| Relawan belum terverifikasi | `agus@bantunusantara.id` | `password` | Organisasi menunggu verifikasi |
| Donatur | `budi@bantunusantara.id` | `password` | Riwayat donasi |

---

## 4. Tahap 5 — Menjalankan Seluruh Service

Jalankan **empat terminal** dari root proyek:

```bash
# Terminal 1 — Web server
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2 — WebSocket Reverb
php artisan reverb:start --host=127.0.0.1 --port=8085

# Terminal 3 — Queue worker (event broadcasting berjalan di queue)
php artisan queue:work --tries=1 --timeout=60

# Terminal 4 — Vite (opsional jika sudah `npm run build`)
npm run dev
```

Buka **http://127.0.0.1:8000**.

Alternatif satu perintah (setelah `npm install`):

```bash
composer dev
```

Script `composer dev` menjalankan server, queue, Reverb, `pail`, dan Vite secara bersamaan.

### Cek cepat status real-time

- Badge di navbar harus berubah menjadi **Live Connected** (hijau).
- Reverb terminal menampilkan `Connection Established` dan `Broadcasting To campaign.{id}`.
- Queue worker menampilkan job `App\Events\...` selesai.

Smoke test WebSocket tanpa browser:

```bash
node scripts/realtime-smoke-test.mjs campaign.1 crisis-global
# di terminal lain:
php artisan tinker --execute="broadcast(new \App\Events\DonationReceived(1, 'Smoke Test', ['display_name'=>'Tester','amount'=>50000,'message'=>null,'payment_method'=>'QRIS','created_at'=>now()->toIso8601String()], ['collected_amount'=>1,'progress'=>1,'donors_count'=>1]));"
```

---

## 5. Skenario Pengujian Real-Time

1. **Donasi real-time**
   - Buka halaman kampanye Wamena di dua jendela browser (satu jendela mode incognito).
   - Pada jendela A klik **Donasi Sekarang**, isi nominal (mis. Rp 150.000), nama, centang persetujuan UU PDP, lalu **Bayar Instan (Sandbox)**.
   - Jendela B otomatis memperbarui nominal terkumpul, progress bar, jumlah donatur, daftar donatur (jika tab Donatur aktif), dan menampilkan toast “Donasi baru …”.
2. **Verifikasi laporan dampak**
   - Login admin di jendela lain → tab **Laporan Dampak** → buka laporan Posko Sinakma (sudah ada dokumen) → **Verifikasi laporan**.
   - Halaman detail kampanye dan kartu statistik nasional di beranda ter-update tanpa refresh; toast “Laporan dampak … terverifikasi”.
3. **Live story**
   - Login sebagai `yohana@bantunusantara.id` → tab **Live Story** → isi kronologi, sumber, centang sensitif, unggah foto → **Publikasikan & siarkan live**.
   - Timeline di halaman detail (jendela lain) mendapat entri baru di paling atas + toast.
4. **Kepatuhan**
   - Coba donasi anonim Rp 1.500.000 → checkbox anonim terkunci dan server menolak.
   - Coba kampanye kedaluwarsa/arsip Semeru → tombol donasi terkunci “Donasi Ditutup”.
   - Coba ajukan pencairan melebihi saldo → validasi server menolak.
   - Coba verifikasi laporan tanpa dokumen (buat laporan baru dari dashboard relawan tanpa upload) → admin tidak dapat menyetujui.
   - Coba isi kronologi dengan kata provokatif (mis. “bunuh”) → filter menolak dengan pesan etika.
   - Foto story sensitif tampil blur `backdrop-blur-xl` dan harus dikonfirmasi sebelum dilihat.

---

## 6. Arsitektur Data

```
users 1───n campaigns 1───n donations
                 │
                 ├──n campaign_updates   (media: story_photos)
                 ├──n impact_reports     (media: source_documents)
                 └──n disbursements      (media: disbursement_proofs)

users ──(spatie role/permission)   admin | relawan | donatur
activity_log ── causer / subject / properties  (audit trail)
media ── polymorphic (cover, story_photos, source_documents, disbursement_proofs)
```

### Aturan turunan penting

- `campaigns.collected_amount` = SUM donasi berstatus `paid` (di-increment atomik dalam transaksi).
- Total korban publik = SUM `impact_reports` berstatus `verified` pada kampanye.
- Saldo tersedia = `collected_amount` − SUM pencairan `approved` + `disbursed`.
- Statistik nasional: dana tersalurkan (status `disbursed`), pengungsi terdata, posko unik, laporan terverifikasi.
- Semua nominal uang disimpan `decimal(15,2)` dan ditampilkan `tabular-nums`.

### Berkas utama

```
app/
├─ Events/                       # 3 event ShouldBroadcast
├─ Livewire/
│  ├─ Home.php                   # Crisis Command Center
│  ├─ CampaignDetail.php         # 4 tab + listener real-time
│  ├─ DonationModal.php          # donasi sandbox + validasi
│  ├─ Volunteer/Dashboard.php    # 6 tab relawan
│  └─ Admin/Dashboard.php        # 5 tab moderator + audit
├─ Models/                       # User, Campaign, Donation, CampaignUpdate, ImpactReport, Disbursement
├─ Rules/CleanContent.php        # filter UU ITE
├─ Services/                     # DonationService, DisbursementService, ImpactReportService, CampaignModerationService
└─ Support/                      # NationalStats, ContentModeration, helpers Rupiah/tanggal
database/
├─ factories/                    # 6 factory
├─ migrations/                   # skema + package tables
└─ seeders/                      # RolePermissionSeeder, DemoDataSeeder, Support/DemoImages
resources/views/
├─ layouts/app.blade.php         # navbar, legal banner, footer, toast
├─ components/                   # icon, campaign-card, sensitive-image, input-error
├─ livewire/                     # home, campaign-detail, donation-modal, volunteer/, admin/
└─ auth/                         # login & register
routes/
├─ web.php                       # rute + middleware role
└─ channels.php                  # dokumentasi channel publik & private user
```

---

## 7. Matriks Kepatuhan (Legal Compliance-by-Design)

| # | Regulasi / Prinsip | Implementasi Kode | Bukti UI |
| --- | --- | --- | --- |
| 1 | **Permensos No. 8/2021 (PUB)** — legalitas penggalang | `users.organization_name`, `legal_permit_number`, `is_verified_organization`; `CampaignModerationService::approveCampaign()` menolak kampanye bila organisasi belum terverifikasi; `expired_at` + `Campaign::getIsDonationOpenAttribute()` mengunci donasi kedaluwarsa | Badge “Legal terverifikasi”, nomor izin, panel verifikasi organisasi |
| 2 | **Anti-pencucian uang & transparansi** | `DonationService` menolak anonim > Rp 1.000.000; `DisbursementService::request()` membatasi saldo dengan `lockForUpdate()`; bukti nota wajib sebelum `disbursed` | Peringatan batas anonim, saldo tersedia, transparansi dana |
| 3 | **UU PDP No. 27/2022** — data minimization & enkripsi | Tidak ada kolom nama/NIK/alamat korban; `'phone' => 'encrypted'` (User) & `'donor_phone' => 'encrypted'` (Donation); `donor_phone` hidden dari serialisasi; broadcast payload hanya data publik | Banner “Hanya angka agregat”, catatan enkripsi |
| 4 | **UU ITE** — anti-hoaks & ujaran kebencian | `reference_source` wajib; `source_documents` wajib ada sebelum admin bisa approve (`ImpactReportService::verify()`); `CleanContent` + `ContentModeration` memblokir kata provokatif; `LogsActivity` + activity eksplisit | Badge sumber, panel dokumen, banner etika, audit log |
| 5 | **Etika visual & martabat korban** | `campaign_updates.is_sensitive` default `true`; komponen `<x-sensitive-image>` membungkus foto dengan `blur-2xl` + overlay `backdrop-blur-xl` + tombol konfirmasi | “Konten sensitif — Saya mengerti, tampilkan” |

Seluruh aksi verifikasi, penolakan, persetujuan pencairan, dan perubahan profil organisasi tercatat pada `activity_log` dan ditampilkan di tab **Audit Log**.

---

## 8. Real-Time (Reverb)

| Event | Channel | Dipicu oleh | Efek UI |
| --- | --- | --- | --- |
| `NewCampaignUpdatePosted` | `campaign.{id}` | Relawan posting live story | Timeline teratas + toast |
| `ImpactReportVerified` | `campaign.{id}`, `crisis-global` | Admin verifikasi laporan dampak | Scorecard kampanye + statistik nasional + toast |
| `DonationReceived` | `campaign.{id}`, `crisis-global` | Donasi paid (setelah commit) | Progress, donatur, toast |

`DonationService` menjalankan `DB::transaction()` + `lockForUpdate()` pada baris kampanye, membuat donasi `paid`, menaikkan `collected_amount`, lalu baru memancarkan event setelah commit.

Livewire mendengarkan dengan nama broadcast kustom sehingga channel publik memakai format:

```php
'echo:campaign.'.$campaignId.'.,.DonationReceived' => 'handleDonationReceived'
```

> Awalan titik pada nama event (`,.DonationReceived`) wajib karena Laravel Echo menambahkan namespace `App\Events` bila event tidak diawali titik. Tanpa titik, Echo mendengarkan `App\Events\DonationReceived` sementara Reverb menyiarkan `DonationReceived`.

Payload broadcast tidak pernah memuat telepon/identitas korban. Channel bersifat publik dan hanya berisi data publik.

---

## 9. Pengujian Otomatis

```bash
php artisan test
```

Status saat ini: **38 test lulus, 137 assertion** (SQLite in-memory, `RefreshDatabase`).

Cakupan:

- Halaman publik, filter kampanye, statistik hanya dari laporan terverifikasi
- Kampanye pending tidak dapat dipreview publik
- Donasi sandbox: transaksi, event, nominal minimum, consent PDP
- Batas anonim Rp 1.000.000 & validasi server
- Donasi kedaluwarsa ditolak
- Enkripsi telepon donatur & pengguna di level database
- Filter kata provokatif pada live story & pesan donasi
- Laporan dampak wajib dokumen; verifikasi memicu event + activity log
- Pencairan melebihi saldo ditolak
- Persetujuan kampanye menolak organisasi belum terverifikasi
- Perubahan data organisasi membatalkan status verifikasi
- Skema `impact_reports` tidak memiliki kolom identitas korban
- Akses role: donatur tidak dapat membuka dashboard relawan; non-admin tidak dapat membuka panel moderator

Perapian kode:

```bash
./vendor/bin/pint
```

---

## 10. Catatan Produksi

- Wajib HTTPS (Reverb `REVERB_SCHEME=https`, port 443 melalui reverse proxy Nginx/Caddy).
- Ganti `APP_KEY`, `REVERB_APP_KEY/SECRET`, kredensial DB; jangan pakai kredensial demo.
- Jalankan `php artisan queue:work` di bawah Supervisor/systemd dengan restart otomatis.
- Aktifkan backup harian database + `storage/app/public` (bukti dokumen/nota).
- Payment gateway produksi harus berizin BI/OJK, verifikasi signature webhook, dan status `pending → paid` tidak boleh dibuat langsung oleh klien.
- Terapkan retensi & pemusnahan data sesuai kebijakan UU PDP; audit log sebaiknya append-only.
- Batasi akses panel admin dengan 2FA dan IP allowlist bila memungkinkan.
- Filter kata saat ini sederhana; lengkapi dengan moderasi teks profesional + proses banding manusia.
- Optimalkan aset: konversi gambar medialibrary, CDN, dan cache konfigurasi (`php artisan optimize`).

---

## 11. Lisensi & Atribusi

Kode aplikasi ini dibuat untuk kebutuhan demonstrasi platform kemanusiaan. Aset foto/dokumen pada seeder dihasilkan secara sintetis dengan PHP GD dan bukan dokumentasi kejadian nyata. Data kasus (Wamena, Cianjur, Demak, Semeru) digunakan sebagai skenario ilustratif.
