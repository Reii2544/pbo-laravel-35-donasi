# DonasiKita

Website pengelolaan donasi untuk program zakat dan sosial. Proyek individual Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO), dibangun dengan Laravel dan Blade.

<p align="center">
  <a href="https://donasikita-perduli.up.railway.app/">Website</a> ·
  <a href="https://github.com/Reii2544/pbo-laravel-35-donasi">Repository GitHub</a> ·
  <a href="#video-demonstrasi">Video demonstrasi</a>
</p>

## Identitas Proyek

| Keterangan | Informasi |
|---|---|
| Nama aplikasi | DonasiKita |
| Deskripsi | Website Pengelolaan Donasi |
| Mahasiswa | Rainal Hanafi |
| NPM | 2025606601044 |
| Kelas | 3A |
| Nomor project | 35 |
| Mata kuliah | Praktikum Pemrograman Berorientasi Objek (PBO) |
| Jenis project | Individual Project |
| Repository | [`pbo-laravel-35-donasi`](https://github.com/Reii2544/pbo-laravel-35-donasi) |
| Website | [donasikita-perduli.up.railway.app](https://donasikita-perduli.up.railway.app/) |

## Teknologi

Versi berikut diperiksa dari konfigurasi dan lockfile lokal; versi runtime hosting dapat berbeda.

| Teknologi | Versi / implementasi |
|---|---|
| PHP | 8.5.12 (lokal); `composer.json` mensyaratkan `^8.3` |
| Laravel | 13.45.0 (`composer.lock`) |
| Database lokal | SQLite (default `.env.example`) |
| MySQL | Didukung konfigurasi Laravel; versi server tidak dikunci project |
| HTML | Blade templates dan HTML |
| CSS | Tailwind CSS 4.3.5 melalui Vite |
| JavaScript | Native JavaScript; Vite 8.4.1; Lucide dari CDN |
| Font | Instrument Sans melalui plugin Vite; Plus Jakarta Sans dan JetBrains Mono dari Google Fonts |
| Source control | Git dan GitHub |
| Hosting | Railway |

## Fitur

- Registrasi donatur, login, logout, dan pembatasan akses berdasarkan role `admin`/`donatur`.
- Dashboard berbeda untuk admin dan donatur, dengan ringkasan donasi, program, dan penyaluran.
- CRUD program: kategori, jenis zakat/sosial, target, tenggat, status, dan foto.
- Pencarian program berdasarkan judul; filter jenis, kategori, dan status.
- Pencatatan donasi dengan kode kuitansi, metode pembayaran, status, biaya operasional/amil, dan dana bersih.
- Riwayat donasi donatur; admin dapat mencari, memfilter tanggal, mengubah status, serta menghapus transaksi.
- CRUD pengguna dan penyaluran dana khusus admin; pencarian/filter tanggal untuk penyaluran.
- Validasi kategori penerima dan saldo penyaluran sesuai jenis campaign.
- Laporan admin per program dengan filter jenis/tanggal, mencakup dana terkumpul, biaya, penyaluran, saldo, dan progres.
- Kalkulator transparansi alokasi pada detail program dan lini masa penyaluran.

**Pembayaran:** aplikasi mencatat metode dan transaksi donasi; integrasi payment gateway tidak ditemukan pada source code.

## Akun Demonstrasi

Akun ini digunakan untuk demonstrasi dan pengujian. `ConfiguredAccountsSeeder` membuat akun berdasarkan konfigurasi environment.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@donasikita.test` | `admin1234567` |
| Donatur/User | `donatur@donasikita.test` | `donatur1234567` |

- **Lokal:** isi `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `DONOR_EMAIL`, `DONOR_PASSWORD` di `.env`, lalu `php artisan db:seed`. Password minimal 12 karakter; akun yang sudah ada tidak ditimpa.
- **Hosting:** akun tersedia hanya jika variabel disetel di environment Railway dan seeder dijalankan pada database hosting. Source code tidak membuktikan akun tersebut aktif di hosting; login bergantung konfigurasi/seeding deployment.
- Kredensial di atas khusus demonstrasi. Jangan gunakan untuk akun pribadi atau produksi; rahasia produksi jangan dimasukkan ke repository.

## Implementasi 14 Materi PBO

Pemetaan berikut berdasarkan class/file nyata. Arsitektur, testing, dan publikasi merupakan materi penerapan project, bukan seluruhnya fitur bahasa PHP.

| No. | Konsep | Class / komponen | Lokasi file | Implementasi |
|---:|---|---|---|---|
| 1 | Class dan Object | `DonationCampaign`, `SocialCampaign`, `ZakatCampaign`, `DonationTransaction`, `DisbursementOrder` | `app/Domain/` | Class domain dibuat menjadi object oleh service dan test untuk proses donasi/penyaluran. |
| 2 | Property dan Method | `DonationCampaign` | `app/Domain/Campaigns/DonationCampaign.php` | Property menyimpan target/saldo/status; method mengatur donasi, penyaluran, progres, dan biaya. |
| 3 | Constructor dan Destructor | `DonationCampaign`, `DonationTransaction` | `app/Domain/Campaigns/DonationCampaign.php`, `app/Domain/Donations/DonationTransaction.php` | Constructor memvalidasi state; destructor transaksi melepas referensi campaign tanpa efek samping eksternal. |
| 4 | Encapsulation | `DonationCampaign`, `DonationTransaction`, `DisbursementOrder` | `app/Domain/` | State privat/protected diakses melalui getter dan mutasi terkontrol. |
| 5 | Inheritance | `SocialCampaign`, `ZakatCampaign` | `app/Domain/Campaigns/` | Mewarisi aturan umum dari abstract `DonationCampaign`. |
| 6 | Polymorphism | `calculateOperationalFee()`, `getAllowedRecipientCategories()`, `getCampaignType()` | `app/Domain/Campaigns/SocialCampaign.php`, `ZakatCampaign.php` | Implementasi biaya dan kategori penerima berbeda sesuai jenis campaign. |
| 7 | Abstraction | `DonationCampaign` | `app/Domain/Campaigns/DonationCampaign.php` | Abstract class menetapkan kontrak perilaku campaign. |
| 8 | Interface | `DisbursementInterface`, `DisbursementService` | `app/Interfaces/DisbursementInterface.php`, `app/Services/DisbursementService.php` | Service mengimplementasikan kontrak validasi dan eksekusi penyaluran. |
| 9 | Static, Final, Trait | `ReceiptCodeGenerator`, `DonationCampaign`, `FormatsCurrency` | `app/Support/ReceiptCodeGenerator.php`, `app/Domain/Campaigns/DonationCampaign.php`, `app/Traits/FormatsCurrency.php` | Generator memiliki method static; progres menggunakan method final; trait memformat Rupiah/persentase. |
| 10 | Exception Handling | `CampaignClosedException`, `InsufficientCampaignFundsException`, `InvalidRecipientCategoryException` | `app/Exceptions/` | Exception khusus untuk campaign tutup, saldo kurang, dan kategori penerima tidak valid. |
| 11 | Relasi Object dan Database | `User`, `CampaignCategory`, `Campaign`, `Donation`, `Disbursement` | `app/Models/`, `database/migrations/` | Relasi Eloquent menghubungkan pengguna, kategori, program, donasi, dan penyaluran. |
| 12 | MVC dan Service Layer | Controllers, `DonationService`, `DisbursementService`, Blade | `app/Http/Controllers/`, `app/Services/`, `resources/views/` | Controller menghubungkan request; service/domain menjalankan aturan; model mengakses data; Blade menyajikan UI. |
| 13 | Testing | PHPUnit feature dan unit tests | `tests/Feature/`, `tests/Unit/` | Mencakup autentikasi, CRUD, relasi, laporan, domain, interface, trait, dan exception. Jalankan `php artisan test`. |
| 14 | Publikasi dan Dokumentasi | GitHub, Railway, README | `README.md`, konfigurasi deployment di root | Source dipublikasikan di GitHub, aplikasi di Railway, dokumentasi di README. |

## Database

| Tabel | Primary key | Foreign key / fungsi |
|---|---|---|
| `users` | `id` | Akun admin/donatur, profil, role, email, password. |
| `campaign_categories` | `id` | Kategori program; slug unik. |
| `campaigns` | `id` | Program; `campaign_category_id` → `campaign_categories.id`; target dan ringkasan dana. |
| `donations` | `id` | Transaksi; `user_id` → `users.id`, `campaign_id` → `campaigns.id`; nominal, biaya, dana bersih, kuitansi, status. |
| `disbursements` | `id` | Penyaluran; `campaign_id` → `campaigns.id`; penerima, nominal, tanggal, kode. |
| `password_reset_tokens` | `email` | Token reset password Laravel. |
| `sessions` | `id` | Session Laravel; `user_id` nullable dan berindeks, bukan FK terdeklarasi. |
| `cache` | `key` | Penyimpanan cache. |
| `cache_locks` | `key` | Lock cache. |
| `jobs` | `id` | Antrean job. |
| `job_batches` | `id` | Metadata batch job. |
| `failed_jobs` | `id` | Job gagal; `uuid` unik. |

Relasi foreign key utama memakai `restrictOnDelete()`:

1. `CampaignCategory` **has many** `Campaign`; `Campaign` **belongs to** `CampaignCategory`.
2. `User` **has many** `Donation`; `Donation` **belongs to** `User`.
3. `Campaign` **has many** `Donation`; `Donation` **belongs to** `Campaign`.
4. `Campaign` **has many** `Disbursement`; `Disbursement` **belongs to** `Campaign`.

Relasi Eloquent ada di `app/Models/User.php`, `CampaignCategory.php`, `Campaign.php`, `Donation.php`, dan `Disbursement.php`.

## Struktur Folder

```text
app/
├── Domain/
│   ├── Campaigns/       # DonationCampaign, SocialCampaign, ZakatCampaign
│   ├── Disbursements/   # DisbursementOrder
│   └── Donations/       # DonationTransaction
├── Exceptions/         # Exception domain
├── Http/
│   ├── Controllers/    # Auth, dashboard, campaign, donation, report, dll.
│   ├── Middleware/     # Pembatasan role
│   └── Requests/       # Validasi request
├── Interfaces/         # DisbursementInterface
├── Models/             # Model Eloquent
├── Services/           # DonationService, DisbursementService
├── Support/            # Factory domain dan generator kode
└── Traits/             # FormatsCurrency
database/
├── factories/
├── migrations/
└── seeders/
resources/
├── css/                # Tailwind entrypoint
├── js/                 # JavaScript aplikasi
└── views/              # Blade templates
routes/
└── web.php
tests/
├── Feature/
└── Unit/
screenshots/
```

## Instalasi Lokal

Kebutuhan: PHP sesuai `composer.json` (lokal diuji pada PHP 8.5.12), Composer, Node.js/npm, serta SQLite atau MySQL.

```bash
git clone https://github.com/Reii2544/pbo-laravel-35-donasi.git
cd pbo-laravel-35-donasi
composer install
cp .env.example .env
php artisan key:generate
```

Default `.env.example` menggunakan SQLite. Buat file DB jika belum ada:

```bash
touch database/database.sqlite
```

Untuk MySQL, buat database lalu atur `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donasikita
DB_USERNAME=root
DB_PASSWORD=
```

Migrasikan database:

```bash
php artisan migrate
```

Seeder domain membuat data contoh. Untuk akun demo lokal, isi variabel berikut dalam `.env` sebelum menjalankan seeder:

```dotenv
ADMIN_EMAIL=admin@donasikita.test
ADMIN_PASSWORD=admin1234567
DONOR_EMAIL=donatur@donasikita.test
DONOR_PASSWORD=donatur1234567
```

Lanjutkan setup dan jalankan aplikasi:

```bash
php artisan db:seed
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk pengembangan frontend, jalankan `npm run dev` di terminal lain. Tes: `php artisan test`.

## Screenshot

Screenshot berikut diambil langsung dari halaman aplikasi live menggunakan akun demonstrasi admin/donatur.

### Login

![Halaman login DonasiKita](screenshots/home.png)

### Registrasi

![Halaman registrasi donatur](screenshots/register.png)

### Dashboard Admin

![Dashboard admin DonasiKita](screenshots/dashboard-admin.png)

### Dashboard Donatur

![Dashboard donatur DonasiKita](screenshots/dashboard-donatur.png)

### Program Donasi

![Halaman daftar program donasi](screenshots/program-donasi.png)

### Transaksi Admin

![Halaman transaksi donasi admin](screenshots/transaksi.png)

### Riwayat Donasi

![Riwayat donasi donatur](screenshots/riwayat-donasi.png)

### Laporan

![Laporan penyaluran donasi](screenshots/laporan.png)

## GitHub dan Publikasi

- **Repository:** [github.com/Reii2544/pbo-laravel-35-donasi](https://github.com/Reii2544/pbo-laravel-35-donasi)
- **Website:** [donasikita-perduli.up.railway.app](https://donasikita-perduli.up.railway.app/)
- **Hosting:** Railway.
- **Riwayat commit:** [lihat commit GitHub](https://github.com/Reii2544/pbo-laravel-35-donasi/commits). Repository lokal mencatat 23 commit; commit terbaru yang tersedia lokal: `cc82393` (`2026-12-16`, “memperbaiki eror database”).
- **Dokumentasi:** file ini (`README.md`).

### Video Demonstrasi

Belum tersedia. Placeholder: **[Link YouTube — menyusul](#video-demonstrasi)**.

## Lisensi

Lisensi aplikasi belum dinyatakan secara khusus. Lisensi Laravel tidak otomatis menjadi lisensi source code project ini.
