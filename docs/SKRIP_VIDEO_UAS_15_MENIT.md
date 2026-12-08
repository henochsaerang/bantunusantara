# SKRIP VIDEO PRESENTASI UAS — 15 MENIT

**Mata Kuliah:** Framework Programming  
**Nama:** Henoch Abraham Saerang  
**NIM:** 23210035  
**Judul Proyek:** BantuNusantara — Platform Crowdfunding & Live Crisis Humanitarian Tracker  
**Stack:** Laravel 12 · Livewire 3 · Tailwind CSS 4 · Laravel Reverb · MySQL

---

## A. PETA WAKTU (ringkasan yang dibahas)

| Waktu | Bagian | Yang ditampilkan |
|---|---|---|
| 00:00–01:00 | Pembukaan & identitas project | Beranda / slide judul |
| 01:00–02:30 | Latar belakang & 3 masalah | Beranda, kartu statistik |
| 02:30–04:00 | Solusi & 3 peran pengguna | Beranda + dashboard |
| 04:00–05:30 | Arsitektur & tech stack | Diagram alur / file project |
| 05:30–07:00 | Database & aturan bisnis | Skema/ERD atau tab transparansi |
| 07:00–11:30 | **Live demo** | Kampanye, donasi, real-time, admin |
| 11:30–13:00 | 5 lapisan kepatuhan hukum | Banner legal + panel admin |
| 13:00–14:00 | Testing & tantangan teknis | Hasil `php artisan test` |
| 14:00–15:00 | Penutup, keterbatasan, Q&A | Halaman penutup |

> Kalau waktu mepet, potong bagian database (05:30–07:00) menjadi 45 detik dan bagian testing menjadi 45 detik. Jangan potong demo real-time dan compliance.

---

## B. PERSIAPAN SEBELUM MEREKAM (5 menit)

1. Jalankan tiga service:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   php artisan reverb:start --host=127.0.0.1 --port=8085
   php artisan queue:work --tries=1
   ```
2. Buka **tiga jendela/tab browser**:
   - **Tab 1:** `http://127.0.0.1:8000` (publik, belum login).
   - **Tab 2:** detail kampanye Wamena — `http://127.0.0.1:8000/kampanye/darurat-konflik-wamena` (publik).
   - **Tab 3:** login admin — `http://127.0.0.1:8000/masuk` → `admin@bantunusantara.id` / `password`.
   - Opsional Tab 4: login relawan `yohana@bantunusantara.id` / `password`.
3. Pastikan badge navbar **Live Connected** berwarna hijau.
4. Tutup notifikasi Windows/WhatsApp. Gunakan resolusi 1920×1080, browser zoom 100–110%, hide bookmark bar.
5. Siapkan halaman admin di tab **Laporan Dampak** (jangan diklik dulu), dan tab publik detail kampanye di **Live Story**.
6. Uji sekali donasi kecil? **Jangan**, agar angka demo tetap bersih. Uji di akhir atau gunakan campaign Cianjur.

---

## C. NASKAH LENGKAP

### 00:00–01:00 — Pembukaan

**[Layar: beranda BantuNusantara, posisi paling atas]**

> “Selamat pagi, Bapak/Ibu dosen, dan teman-teman. Perkenalkan, nama saya **Henoch Abraham Saerang**, NIM **23210035**. Pada video ini saya akan mempresentasikan project UAS mata kuliah **Framework Programming**.
>
> Project yang saya bangun bernama **BantuNusantara**, sebuah platform *crowdfunding* sekaligus *live crisis humanitarian tracker* untuk situasi darurat kemanusiaan di Indonesia.
>
> Dalam 15 menit ke depan, saya akan menjelaskan tiga hal: **masalah yang ingin diselesaikan**, **bagaimana aplikasinya bekerja**, dan **bagaimana kepatuhan hukum dirancang langsung di dalam kode**.”

---

### 01:00–02:30 — Latar belakang & tiga masalah

**[Layar: beranda, tunjuk kartu statistik nasional]**

> “Indonesia adalah salah satu negara yang paling sering menghadapi bencana alam dan situasi darurat. Namun, ketika krisis terjadi, ada tiga masalah yang sering muncul bersamaan.
>
> **Masalah pertama, informasi terfragmentasi.** Warga butuh tahu posko mana yang aktif, bantuan apa yang masih kurang, dan data korban terbaru. Informasi ini sering tersebar di banyak grup chat, tanpa sumber yang jelas.
>
> **Masalah kedua, kepercayaan terhadap donasi.** Banyak orang ingin membantu, tetapi ragu: dana masuk ke mana, siapa yang menyalurkan, dan apakah ada buktinya. Ketika transparansi rendah, niat baik masyarakat ikut menurun.
>
> **Masalah ketiga, risiko terhadap data dan martabat korban.** Foto korban, identitas anak, atau nomor telepon sering tersebar tanpa izin. Ini bukan hanya masalah etika, tetapi juga masalah hukum.
>
> Jadi, yang dibutuhkan bukan sekadar website penggalangan dana. Yang dibutuhkan adalah **sistem kepercayaan**: data yang bisa diverifikasi, uang yang bisa diaudit, dan privasi yang dilindungi.”

---

### 02:30–04:00 — Solusi & tiga peran pengguna

**[Layar: tetap di beranda, scroll pelan ke kartu kampanye]**

> “BantuNusantara menjawab masalah itu dengan tiga peran utama.
>
> **Pertama, publik.** Pengunjung dapat melihat kampanye yang sudah terverifikasi, membaca kronologi lapangan, melihat peta posko, memantau statistik korban, dan berdonasi. Semua angka besar memakai format yang konsisten dan *tabular-nums* agar tidak bergeser saat update real-time.
>
> **Kedua, relawan.** Relawan memiliki dashboard untuk mengajukan kampanye, memposting kronologi lapangan beserta foto, mengirim laporan dampak agregat, dan mengajukan pencairan dana. Namun semua itu tidak langsung tayang—ada gerbang verifikasi.
>
> **Ketiga, moderator atau admin.** Admin memverifikasi legalitas organisasi, menyetujui kampanye, memeriksa laporan dampak beserta dokumen rujukannya, serta menyetujui pencairan dana. Setiap aksi admin masuk ke audit log.
>
> Yang membedakan project ini dari aplikasi donasi biasa adalah kombinasi tiga pilar: **verifikasi otoritatif, transparansi dana, dan perlindungan data pribadi**. Ketiganya bukan tempelan di halaman syarat dan ketentuan, tetapi aturan yang dijalankan oleh server.”

---

### 04:00–05:30 — Arsitektur & tech stack

**[Layar: bisa tampilkan diagram sederhana, atau buka struktur folder project]**

> “Dari sisi teknologi, saya memakai **Laravel 12** sebagai backend, **Livewire 3** untuk komponen reaktif, **Tailwind CSS 4** untuk antarmuka, **Laravel Reverb** untuk WebSocket, dan **MySQL** untuk database.
>
> Alur satu request sederhana: browser mengirim request ke route Laravel, route memanggil komponen Livewire, komponen memanggil service untuk logika bisnis, lalu service menulis ke database. Setelah transaksi commit, event `ShouldBroadcast` dikirim ke queue, queue meneruskannya ke Reverb, dan Reverb menyiarkan ke semua browser yang berlangganan channel.
>
> Di sisi frontend, Laravel Echo mendengarkan event tersebut, lalu Livewire memperbarui komponen tanpa reload. Jadi, ketika ada donasi baru, progress bar dan daftar donatur berubah di layar semua pengunjung.
>
> Saya juga memakai beberapa package pendukung: `spatie/laravel-medialibrary` untuk foto dan dokumen, `spatie/laravel-permission` untuk role admin/relawan/donatur, dan `spatie/laravel-activitylog` untuk audit trail.
>
> Kenapa Livewire? Karena saya ingin aplikasi yang reaktif tanpa harus membangun SPA terpisah. Satu bahasa—PHP—untuk backend dan interaksi UI, sehingga lebih cepat dikembangkan dan lebih mudah diaudit. Untuk kebutuhan *real-time*, Reverb memberi WebSocket native tanpa ketergantungan layanan pihak ketiga.”

---

### 05:30–07:00 — Database & aturan bisnis

**[Layar: tab Transparansi Dana pada detail kampanye, atau tunjukkan daftar tabel]**

> “Ada enam tabel inti: `users`, `campaigns`, `donations`, `campaign_updates`, `impact_reports`, dan `disbursements`.
>
> Relasinya sederhana: satu kampanye dimiliki satu relawan, punya banyak donasi, banyak kronologi, banyak laporan dampak, dan banyak pencairan.
>
> Ada tiga aturan turunan yang saya anggap paling penting.
>
> **Pertama, total korban publik tidak dihitung dari semua laporan.** Hanya laporan berstatus `verified` yang dijumlahkan. Jadi angka di halaman publik benar-benar angka yang sudah diperiksa admin.
>
> **Kedua, saldo kampanye.** Dana terkumpul dikurangi pencairan yang sudah disetujui dan sudah disalurkan. Relawan tidak bisa mengajukan pencairan melebihi saldo itu.
>
> **Ketiga, donasi anonim.** Donasi anonim dibatasi maksimal Rp 1.000.000. Di atas nominal itu, nama asli wajib diisi. Ini adalah kontrol sederhana terhadap risiko pencucian uang dan penyalahgunaan donasi anonim.
>
> Selain itu, `impact_reports` sengaja **tidak memiliki kolom nama korban, NIK, atau alamat rumah**. Yang disimpan hanya angka agregat per posko. Ini adalah prinsip *data minimization* dari UU PDP.”

---

### 07:00–11:30 — Live demo

#### 07:00–07:40 — Beranda

**[Layar: Tab 1, beranda]**

> “Sekarang saya masuk ke demo. Ini adalah **Crisis Command Center**. Di bagian atas ada status live tracker, lalu tiga statistik nasional: total dana tersalurkan, total pengungsi terdata, dan total posko aktif.
>
> Perhatikan label **Live Connected** di navbar. Itu menandakan koneksi WebSocket ke Reverb aktif. Di bawahnya ada filter kategori—konflik sosial, bencana alam, medis darurat—serta filter status darurat dan terverifikasi.
>
> Setiap kartu kampanye menampilkan lembaga yang terverifikasi, progress dana, sisa hari, dan statistik dampak yang hanya berasal dari laporan terverifikasi.”

#### 07:40–08:40 — Detail kampanye & peta

**[Layar: Tab 2, detail Wamena]**

> “Saya buka kampanye Wamena. Di sini ada **Live Impact Scorecard**: korban jiwa, luka-luka, dan pengungsi. Angka ini dihitung otomatis dari laporan yang sudah diverifikasi.
>
> Ada empat tab. Tab pertama, **Live Story**, berisi kronologi lapangan dengan waktu kejadian, titik posko, sumber konfirmasi, dan foto. Foto sensitif otomatis diblur—nanti saya tunjukkan.
>
> Tab kedua, **Lokasi & Peta**, memakai Leaflet dan OpenStreetMap untuk menandai posko.
>
> Tab ketiga, **Transparansi Dana**, menampilkan dana terkumpul, dana yang sudah disalurkan, saldo tersedia, dan setiap pencairan beserta nota atau bukti penyalurannya.
>
> Tab keempat, **Donatur & Doa**, menampilkan donatur. Nomor telepon tidak pernah ditampilkan karena disimpan terenkripsi.”

#### 08:40–09:40 — Donasi & aturan anonim

**[Layar: klik “Donasi Sekarang”]**

> “Saya klik Donasi Sekarang. Modal ini memiliki nominal cepat, input nominal manual, nama donatur, nomor telepon opsional, metode pembayaran QRIS atau virtual account, dan pesan dukungan.
>
> Perhatikan aturan anonim. Jika saya mencentang anonim, batasnya Rp 1.000.000. Jika nominal saya naikkan di atas satu juta, opsi anonim otomatis dinonaktifkan dan nama asli wajib diisi. Ini divalidasi di dua tempat: di UI dan di service backend, jadi tidak bisa dilewati hanya dengan mengubah HTML.
>
> Saya isi nominal Rp 150.000, nama saya, metode QRIS, dan menyetujui pemrosesan data sesuai UU PDP. Lalu saya klik **Bayar Instan (Sandbox)**. Ini adalah simulasi pembayaran; pada produksi, status akan datang dari webhook payment gateway resmi.
>
> Transaksi ini dibungkus `DB::transaction()` dan `lockForUpdate()` pada baris kampanye. Tujuannya mencegah *race condition* jika ada dua donasi bersamaan. Setelah commit, barulah event `DonationReceived` dipancarkan.”

#### 09:40–10:20 — Bukti real-time

**[Layar: atur Tab 1 dan Tab 2 berdampingan, atau tunjukkan Tab 1 yang sudah terbuka di kampanye]**

> “Sekarang bagian yang paling penting: real-time. Saya sudah membuka kampanye yang sama di jendela kedua sebelum donasi tadi.
>
> Perhatikan nominal **dana terkumpul** dan **progress bar** di jendela kedua. Tanpa saya me-refresh, angkanya berubah dan muncul toast ‘Donasi baru…’. Ini terjadi karena Reverb menyiarkan event ke channel `campaign.1`, lalu Livewire memperbarui komponen.
>
> Jadi, pengunjung lain yang sedang melihat kampanye yang sama akan melihat progres dana berubah secara langsung. Ini bukan polling; ini WebSocket.”

#### 10:20–11:00 — Admin memverifikasi laporan dampak

**[Layar: Tab 3 admin → Laporan Dampak → Posko Sinakma]**

> “Sekarang saya pindah ke panel moderator. Di sini ada antrean laporan dampak yang belum diverifikasi.
>
> Saya buka laporan Posko Sinakma. Admin dapat melihat sumber otoritatif—‘Laporan Koordinator Posko Sinakma’—angka korban, kebutuhan mendesak, dan **dokumen rujukan**. Tombol verifikasi hanya aktif jika dokumen ada. Ini adalah kontrol anti-hoaks: admin tidak bisa menyetujui laporan yang tidak punya bukti.
>
> Saya klik **Verifikasi laporan**. Setelah itu, laporan masuk ke statistik publik, event `ImpactReportVerified` disiarkan ke channel kampanye dan channel `crisis-global`, dan angka di halaman detail kampanye serta beranda ikut berubah.”

#### 11:00–11:30 — Etika visual & audit

**[Layar: kembali ke Tab 2, scroll ke foto sensitif]**

> “Di tab Live Story, foto lapangan ditampilkan secara blur karena ditandai sensitif. Pengguna harus menekan tombol konfirmasi sebelum melihat. Ini adalah pilihan desain untuk menjaga martabat korban.
>
> Terakhir, di panel admin ada tab **Audit Log**. Semua aksi verifikasi organisasi, kampanye, laporan dampak, dan pencairan dana tercatat dengan pelaku, waktu, objek, dan properti perubahannya.”

---

### 11:30–13:00 — Lima lapisan kepatuhan hukum

**[Layar: beranda bagian “Perlindungan yang dirancang” atau panel admin]**

> “Saya ingin menutup demo dengan lima lapisan kepatuhan yang saya implementasikan di kode.
>
> **Lapisan pertama, legalitas penggalang.** Mengacu pada Permensos No. 8/2021 tentang Penggalangan Uang dan Barang. Organisasi wajib mengisi nama lembaga dan nomor izin. Admin memverifikasi sebelum kampanye bisa tayang. Jika data organisasi diubah, status verifikasi dicabut dan kampanye yang sedang tayang otomatis diturunkan ke antrean.
>
> **Lapisan kedua, anti-pencucian uang.** Donasi anonim dibatasi Rp 1.000.000, dan pencairan dana dibatasi saldo tersedia. Semua pencairan wajib memiliki nota atau bukti penyaluran.
>
> **Lapisan ketiga, perlindungan data pribadi.** Nomor telepon pengguna dan donatur memakai Laravel encrypted cast. Data korban hanya agregat; tidak ada nama, NIK, atau alamat. Payload broadcast juga tidak pernah memuat nomor telepon.
>
> **Lapisan keempat, anti-hoaks dan ujaran kebencian.** Laporan dampak wajib punya sumber otoritatif dan dokumen rujukan sebelum admin bisa menyetujui. Input live story melewati filter kata provokatif. Semua aksi moderator masuk activity log.
>
> **Lapisan kelima, etika visual.** Foto lapangan default-nya sensitif, ditampilkan blur, dan memerlukan konfirmasi. Ini bukan sekadar CSS; ini keputusan produk yang saya pertahankan di komponen `sensitive-image`.
>
> Bagi saya, compliance bukan bagian akhir dari pengembangan. Ia harus menjadi batasan desain sejak awal—sebelum kita membuat tabel, route, dan tombol.”

---

### 13:00–14:00 — Testing & tantangan teknis

**[Layar: terminal `php artisan test` atau file test]**

> “Project ini memiliki **38 automated test dengan 137 assertion**. Test mencakup donasi, batas anonim, kampanye kedaluwarsa, enkripsi data, filter kata, verifikasi laporan, saldo pencairan, akses role, dan audit log.
>
> Ada tiga tantangan teknis yang paling berkesan.
>
> **Pertama, race condition pada donasi.** Kalau dua donasi masuk bersamaan dan kita hanya melakukan `increment`, saldo bisa tidak konsisten. Solusinya transaksi database plus `lockForUpdate()` pada baris kampanye, lalu increment di dalam transaksi yang sama.
>
> **Kedua, event real-time tidak sampai ke browser.** Ternyata Laravel Echo menambahkan namespace `App\Events` jika nama event tidak diawali titik. Jadi `DonationReceived` harus didengarkan sebagai `.DonationReceived`. Setelah itu, event baru diterima browser.
>
> **Ketiga, tampilan mobile overflow.** Grid dua kolom dengan tab yang panjang membuat halaman melebar di layar 390 piksel. Solusinya `min-w-0` pada grid item dan `overflow-x-auto` pada strip tab. Ini hal kecil, tetapi sangat terasa saat digunakan di lapangan dengan ponsel.
>
> Saya juga membuat aset foto dan dokumen demo secara sintetis dengan GD, supaya project bisa di-seed tanpa bergantung pada file eksternal dan tanpa memakai foto korban nyata.”

---

### 14:00–15:00 — Penutup

**[Layar: beranda atau halaman penutup]**

> “Sebagai penutup, ada tiga pesan yang ingin saya tinggalkan.
>
> **Pertama, verifikasi lebih penting daripada kecepatan publikasi.** Data kemanusiaan yang salah bisa membahayakan korban. Karena itu laporan dampak harus punya sumber dan dokumen.
>
> **Kedua, transparansi harus bisa diaudit, bukan hanya diklaim.** Donasi, pencairan, dan aksi moderator memiliki jejak yang dapat diperiksa.
>
> **Ketiga, perlindungan data bukan fitur tambahan.** Data korban cukup berupa angka agregat; identitas mereka tidak perlu masuk ke sistem.
>
> Keterbatasan project ini: pembayaran masih simulasi sandbox, aset demo dibuat sintetis, dan moderasi teks masih sederhana. Untuk produksi, saya akan menambahkan payment gateway berizin, penyimpanan dokumen privat, 2FA untuk admin, moderasi teks yang lebih matang, serta monitoring queue dan Reverb.
>
> Demikian presentasi project UAS saya. Terima kasih atas perhatian Bapak/Ibu dan teman-teman.”

---

## D. BANK PERTANYAAN & JAWABAN (latihan sebelum rekam)

**1. Kenapa memakai Livewire, bukan React/Vue?**  
“Karena aplikasi ini sangat dekat dengan data dan validasi server. Livewire memungkinkan komponen reaktif tanpa memisahkan API dan frontend, sehingga lebih cepat dikembangkan dan lebih mudah menjaga aturan bisnis di satu tempat. Untuk kebutuhan real-time, Livewire terintegrasi dengan Echo dan Reverb.”

**2. Bagaimana mencegah laporan korban palsu?**  
“Ada tiga lapis: sumber otoritatif wajib, dokumen rujukan wajib, dan admin harus menyetujui. Setelah itu, activity log mencatat siapa yang menyetujui. Ini bukan jaminan sempurna, tetapi jauh lebih baik daripada menerima angka tanpa bukti.”

**3. Bagaimana kalau dua orang berdonasi bersamaan?**  
“Transaksi donasi memakai `DB::transaction()` dan `lockForUpdate()` pada baris kampanye. Row lock membuat update saldo berjalan berurutan, bukan saling menimpa.”

**4. Apakah data pribadi aman?**  
“Nomor telepon memakai encrypted cast Laravel, field-nya hidden dari serialisasi, dan payload broadcast tidak memuat nomor telepon. Data korban tidak disimpan sebagai identitas; hanya agregat per posko.”

**5. Kenapa donasi anonim dibatasi?**  
“Untuk mengurangi risiko penyalahgunaan dana anonim. Di atas Rp 1.000.000, nama asli wajib diisi. Ini kontrol sederhana yang bisa diperluas dengan KYC pada produksi.”

**6. Kenapa ada dua channel, `campaign.{id}` dan `crisis-global`?**  
“Channel kampanye hanya mengubah halaman kampanye terkait. `crisis-global` dipakai beranda untuk statistik nasional. Pemisahan ini mengurangi update yang tidak perlu.”

**7. Apa yang terjadi kalau Reverb mati?**  
“Halaman tetap bisa dipakai; data tetap tersimpan di database. UI akan menampilkan status offline, dan pengguna bisa refresh. Pada produksi, saya akan menambahkan fallback polling dan monitoring proses Reverb.”

**8. Kenapa tidak memakai payment gateway asli?**  
“Karena ini project akademik dan saya tidak ingin memproses transaksi nyata. Arsitekturnya sudah disiapkan: service mencatat donasi, dan pada produksi status `paid` harus datang dari webhook gateway yang terverifikasi, bukan dari client.”

---

## E. RENCANA CADANGAN SAAT REKAM

- **Jika WebSocket tidak connect:** pastikan `php artisan reverb:start` dan `php artisan queue:work` berjalan. Cek badge navbar. Jika tetap gagal, gunakan dua tab dan refresh manual sambil menjelaskan bahwa mekanismenya sudah diuji; tunjukkan screenshot `docs/screenshots/campaign-realtime-after-donation.png` jika tersedia.
- **Jika donasi ditolak:** pastikan kampanye belum kedaluwarsa dan nominal minimal Rp 10.000. Gunakan nominal Rp 150.000.
- **Jika laporan sudah terverifikasi:** gunakan laporan Posko Warungkondang atau buat laporan baru dari akun relawan.
- **Jika salah klik:** jangan panik; kembali ke beranda dan ulangi segmen dari checkpoint terdekat. Video bisa dipotong saat editing.

---

## F. CHECKLIST SEBELUM UPLOAD

- [ ] Video maksimal 15 menit, resolusi minimal 720p (idealnya 1080p), audio jelas.
- [ ] Wajah/tampilan aplikasi terlihat; jangan hanya slide.
- [ ] GitHub repository sudah public dan link bisa dibuka.
- [ ] File ZIP sudah diuji ekstrak.
- [ ] PDF laporan berisi link GitHub dan link video.
- [ ] Upload ke folder Google Drive yang diberikan: `1nQvDc3Aklvukf9znQDuryQFZ1qmpSKBs`.
- [ ] Nama file mengikuti format: `Henoch Abraham Saerang_23210035_UAS_Framework Programming.zip` dan `..._Laporan.pdf`.
