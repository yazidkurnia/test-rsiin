# Klinik Sehat — Sistem Informasi Manajemen Klinik

Aplikasi web berbasis Laravel untuk manajemen kunjungan rawat jalan klinik, mencakup pendaftaran pasien, pencatatan asesmen, dan pelaporan kunjungan.

---

## Daftar Isi

1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Instalasi](#instalasi)
3. [Struktur Database](#struktur-database)
4. [Alur Penggunaan Aplikasi](#alur-penggunaan-aplikasi)
   - [1. Pendaftaran Pasien Baru](#1-pendaftaran-pasien-baru)
   - [2. Manajemen Data Pasien](#2-manajemen-data-pasien)
   - [3. Asesmen Rawat Jalan](#3-asesmen-rawat-jalan)
   - [4. Laporan Kunjungan](#4-laporan-kunjungan)
5. [Status Kunjungan](#status-kunjungan)
6. [Penomoran Otomatis](#penomoran-otomatis)
7. [Tech Stack](#tech-stack)

---

## Persyaratan Sistem

### Versi yang Digunakan (Dikembangkan & Diuji)

| Komponen       | Versi yang Dipakai  | Keterangan                        |
|----------------|---------------------|-----------------------------------|
| PHP            | **8.2.31**          | Minimum PHP 8.2                   |
| Laravel        | **12.58.0**         | Minimum Laravel 12.0              |
| laravel/tinker | **2.10.1**          | REPL interaktif Artisan           |
| Composer       | **2.x**             | Dependency manager PHP            |
| MySQL          | **5.7** / MariaDB **10.3** | Driver database utama    |
| Laragon        | **6.x** (Windows)   | Dev environment lokal (opsional)  |

### Versi Minimum yang Didukung

| Komponen       | Minimum       |
|----------------|---------------|
| PHP            | 8.2.0         |
| Laravel        | 12.0          |
| MySQL          | 5.7           |
| MariaDB        | 10.3          |
| Composer       | 2.0           |

### Ekstensi PHP yang Wajib Aktif

Ekstensi berikut **harus** terpasang dan aktif di `php.ini`. Jalankan `php -m` untuk memeriksa daftar ekstensi aktif.

| Ekstensi       | Kegunaan dalam Aplikasi                          |
|----------------|--------------------------------------------------|
| `pdo`          | Abstraksi koneksi database (wajib Laravel)       |
| `pdo_mysql`    | Driver koneksi ke MySQL / MariaDB                |
| `mbstring`     | Penanganan string multi-byte (nama, alamat, dll.)|
| `openssl`      | Enkripsi session, CSRF token, APP_KEY            |
| `tokenizer`    | Parsing template Blade                           |
| `xml`          | Parsing XML, dibutuhkan beberapa paket Composer  |
| `ctype`        | Validasi tipe karakter                           |
| `json`         | Encode/decode JSON (built-in sejak PHP 8.0)      |
| `curl`         | HTTP client untuk paket pihak ketiga             |
| `fileinfo`     | Deteksi MIME type file upload                    |
| `bcmath`       | Kalkulasi presisi tinggi                         |

> **Laragon:** Semua ekstensi di atas sudah aktif secara default pada instalasi PHP di Laragon — tidak perlu konfigurasi tambahan.

> **Tidak diperlukan:** Node.js, npm, atau proses build frontend. CSS (Tailwind) dan JS (Alpine.js) dimuat via CDN.

### Kebutuhan Database

Aplikasi menggunakan tiga fitur MySQL/MariaDB berikut — pastikan versi database mendukungnya:

| Fitur                | Digunakan untuk                                | Min. MySQL |
|----------------------|------------------------------------------------|------------|
| Foreign Key          | Relasi antar tabel (kunjungan → pasien, dll.)  | 5.6        |
| Soft Delete          | Tabel `pasien` (kolom `deleted_at`)            | 5.6        |
| Composite Index      | Optimasi query laporan (tanggal + status)      | 5.6        |
| `SUM(expr IN (...))` | Agregasi statistik di halaman laporan          | 5.7        |

### Kebutuhan Web Server

| Web Server | Konfigurasi Tambahan                                    |
|------------|---------------------------------------------------------|
| **Apache** | Aktifkan `mod_rewrite`, pastikan `.htaccess` dibaca (`AllowOverride All`) |
| **Nginx**  | Arahkan semua request ke `public/index.php` (lihat contoh di bawah)       |
| **Laragon**| Tidak perlu konfigurasi — sudah otomatis               |

Contoh konfigurasi Nginx minimal:

```nginx
server {
    listen 80;
    server_name klinik-sehat.test;
    root /var/www/klinik-sehat/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Kebutuhan Browser (Client)

Aplikasi berjalan di semua browser modern yang mendukung ES6 dan CSS Grid:

| Browser         | Versi Minimum | Keterangan                  |
|-----------------|---------------|-----------------------------|
| Google Chrome   | 90+           | Direkomendasikan            |
| Mozilla Firefox | 88+           | Didukung penuh              |
| Microsoft Edge  | 90+           | Didukung penuh              |
| Safari          | 14+           | Didukung penuh              |
| Opera           | 76+           | Didukung penuh              |

> Browser lawas seperti Internet Explorer **tidak didukung** (Alpine.js v3 memerlukan ES2017+).

---

## Instalasi

### 1. Clone & install dependensi

```bash
git clone <repo-url> klinik-sehat
cd klinik-sehat
composer install
```

### 2. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan koneksi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=klinik_sehat
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Jalankan migrasi & seeder

```bash
php artisan migrate
php artisan db:seed --class=PoliDokterSeeder
```

Seeder akan membuat data awal:

- **6 Poli:** Umum, Gigi, Anak, Kandungan, Mata, THT
- **8 Dokter** beserta akun user masing-masing

### 4. Jalankan server lokal

```bash
php artisan serve
```

Akses aplikasi di `http://localhost:8000`

> **Pengguna Laragon:** cukup letakkan folder project di `C:\laragon\www\` dan akses via `http://klinik-sehat.test` (atau nama folder project).

---

## Struktur Database

```
pasien        — Data master pasien (No. RM unik, soft delete)
kunjungan     — Setiap kunjungan pasien ke klinik
asesmen       — Catatan pemeriksaan per kunjungan (1-to-1 dengan kunjungan)
poli          — Master poli/unit pelayanan
dokter        — Master dokter (terhubung ke poli dan akun user)
users         — Akun sistem (dokter, admin, dll.)
```

Relasi utama:

```
Pasien ──< Kunjungan >── Poli
                │
                ├── Dokter
                │
                └── Asesmen (one-to-one)
```

---

## Alur Penggunaan Aplikasi

### Gambaran Besar

```
Pasien datang
     │
     ▼
[1] PENDAFTARAN (/daftar)
     Petugas mengisi data pasien + kunjungan
     → Sistem generate No. RM & No. Kunjungan
     │
     ▼
[2] DATA PASIEN (/pasien)
     Petugas/dokter melihat daftar kunjungan hari ini
     → Pilih pasien → klik Asesmen
     │
     ▼
[3] ASESMEN (/kunjungan/{id}/asesmen)
     Perawat/dokter mengisi keluhan, vital sign, diagnosis
     → Status kunjungan otomatis berubah: Menunggu → Dalam Pemeriksaan
     │
     ▼
[4] LAPORAN (/laporan)
     Admin/manajemen melihat rekap & filter data kunjungan
```

---

### 1. Pendaftaran Pasien Baru

**URL:** `/`  
**Menu Navigasi:** Daftar Baru

Digunakan oleh petugas front desk untuk mendaftarkan pasien yang datang ke klinik.

#### Langkah-langkah:

**Langkah 1 — Isi Data Pasien**

| Field           | Keterangan                              | Wajib |
|-----------------|-----------------------------------------|-------|
| Nama Pasien     | Nama lengkap sesuai identitas           | ✓     |
| Tanggal Lahir   | Harus sebelum hari ini                  | ✓     |
| Jenis Kelamin   | Laki-laki / Perempuan                   | ✓     |
| No. HP          | Nomor telepon aktif pasien              | ✓     |
| Alamat          | Alamat tempat tinggal                   | ✓     |

**Langkah 2 — Isi Data Kunjungan**

| Field             | Keterangan                                              | Wajib |
|-------------------|---------------------------------------------------------|-------|
| Tanggal Kunjungan | Default hari ini, dapat diubah                          | ✓     |
| Poli Tujuan       | Pilih dari daftar poli aktif                            | ✓     |
| Dokter            | Otomatis difilter berdasarkan poli yang dipilih         | –     |
| Jenis Pembayaran  | Umum / BPJS / Asuransi / Gratis                         | ✓     |

> **Tips:** Pilih **Poli Tujuan** terlebih dahulu — dropdown Dokter akan memperbarui dirinya secara otomatis tanpa reload halaman, hanya menampilkan dokter yang bertugas di poli tersebut.

**Langkah 3 — Klik "Daftarkan Pasien"**

Setelah berhasil tersimpan, muncul **banner konfirmasi hijau** berisi:

```
✓  Pasien berhasil didaftarkan!
   Nama       : Budi Santoso
   No. RM     : RM000042
   No. Kunjungan : KJG202505250003
```

Catat nomor-nomor ini dan berikan kepada pasien sebagai bukti pendaftaran. Setelah menutup banner, formulir akan kosong kembali dan siap untuk pendaftaran berikutnya.

---

### 2. Manajemen Data Pasien

**URL:** `/pasien`  
**Menu Navigasi:** Data Pasien

Halaman pusat untuk memantau seluruh kunjungan dan melakukan tindakan lanjut.

#### A. Kartu Statistik (bagian atas)

Empat angka real-time yang selalu diperbarui sesuai data terkini:

| Kartu       | Yang Dihitung                                          |
|-------------|--------------------------------------------------------|
| Total       | Seluruh kunjungan yang terdaftar                       |
| Menunggu    | Pasien terdaftar, belum diperiksa                      |
| Pemeriksaan | Sudah ada asesmen, pasien dalam/selesai pemeriksaan    |
| Selesai     | Kunjungan yang telah diselesaikan                      |

#### B. Pencarian & Filter Status

- **Kolom pencarian:** ketik nama pasien, No. RM, atau No. Kunjungan lalu tekan Enter
- **Filter status:** pilih dari dropdown (Menunggu / Dalam Pemeriksaan / Selesai / Batal)
- Hasil langsung difilter, URL diperbarui sehingga link dapat dibagikan/di-bookmark

#### C. Tindakan Per Baris Kunjungan

Setiap baris kunjungan memiliki tombol aksi di sebelah kanan:

| Tombol         | Kondisi                       | Fungsi                                        |
|----------------|-------------------------------|-----------------------------------------------|
| **Asesmen**    | Belum ada asesmen             | Buka form asesmen baru                        |
| **✓ Asesmen**  | Sudah ada asesmen (teal)      | Buka form edit asesmen yang sudah ada         |
| **Riwayat**    | Selalu tampil                 | Lihat semua asesmen pasien ini lintas kunjungan |
| **Edit**       | Selalu tampil                 | Edit data pasien dan kunjungan                |
| **Batal**      | Status bukan Selesai/Batal    | Batalkan kunjungan (ada konfirmasi modal)     |

> **Catatan:** Jika kunjungan sudah memiliki asesmen, menekan tombol **Asesmen** akan langsung diarahkan ke halaman edit asesmen — bukan membuat asesmen baru.

#### D. Edit Data Pasien & Kunjungan

Klik **Edit** untuk masuk ke form edit yang terbagi dua bagian:

**Bagian "Data Pasien"** — selalu dapat diedit:
- Nama, tanggal lahir, jenis kelamin, no. HP, alamat

**Bagian "Data Kunjungan"** — hanya bisa diedit jika status **bukan** `Selesai` atau `Batal`:
- Tanggal kunjungan, poli, dokter, jenis pembayaran
- Jika sudah dikunci, field tampil abu-abu dengan keterangan "Data kunjungan tidak dapat diubah karena status sudah [Selesai/Batal]"

#### E. Pembatalan Kunjungan

1. Klik tombol **Batal** (merah) di baris kunjungan
2. Modal konfirmasi muncul: "Batalkan kunjungan [No. Kunjungan] atas nama [Nama Pasien]?"
3. Klik **Ya, Batalkan** — status berubah menjadi `Batal` secara permanen
4. Kunjungan yang sudah `Batal` atau `Selesai` tidak dapat dibatalkan kembali

---

### 3. Asesmen Rawat Jalan

**URL baru:** `/kunjungan/{id}/asesmen`  
**URL edit:** `/asesmen/{id}/edit`  
**Akses:** Tombol **Asesmen** di halaman Data Pasien

Fitur untuk perawat atau dokter mencatat hasil pemeriksaan pasien.

> **Aturan:** Setiap kunjungan hanya memiliki **satu asesmen**. Sistem secara otomatis mendeteksi apakah asesmen sudah ada dan mengarahkan ke form yang tepat (buat / edit).

#### A. Info Bar Pasien

Di bagian atas form terdapat bar informasi berisi: nama pasien, No. RM, No. Kunjungan, tanggal, poli, dan dokter — untuk memastikan asesmen diisi untuk pasien yang benar.

#### B. Tiga Bagian Form Asesmen

**Bagian 1 — Keluhan Pasien** *(header biru-hijau/teal)*

| Field          | Keterangan                                      | Wajib |
|----------------|-------------------------------------------------|-------|
| Keluhan Utama  | Deskripsi keluhan utama yang dirasakan pasien   | ✓     |

**Bagian 2 — Tanda-Tanda Vital** *(header hijau/teal — semua opsional)*

| Field           | Input             | Satuan | Rentang Valid |
|-----------------|-------------------|--------|---------------|
| Tekanan Darah   | Sistolik/Diastolik | mmHg  | 50–300 / 30–200 |
| Suhu Tubuh      | Angka desimal     | °C     | 30.0–45.0     |
| Berat Badan     | Angka desimal     | kg     | 1–300         |

**Bagian 3 — Pemeriksaan & Tindakan** *(header ungu/indigo — semua opsional)*

| Field           | Keterangan                                          |
|-----------------|-----------------------------------------------------|
| Diagnosis Awal  | Nama penyakit / kode ICD-10 / deskripsi diagnosis   |
| Tindakan/Terapi | Tindakan medis, obat, atau terapi yang diberikan    |
| Catatan Dokter  | Catatan tambahan, instruksi kontrol, dll.           |

#### C. Menyimpan Asesmen Baru

1. Isi minimal field **Keluhan Utama**
2. Klik **Simpan Asesmen**
3. Data tersimpan → status kunjungan otomatis berubah `Menunggu` → `Dalam Pemeriksaan`
4. Diarahkan kembali ke halaman Data Pasien dengan notifikasi sukses (banner hijau di atas)

#### D. Mengedit Asesmen

Akses melalui:
- Tombol **✓ Asesmen** (berwarna teal) di Data Pasien
- Tombol **Edit** di halaman Riwayat Asesmen

Semua field dapat diubah. Klik **Simpan Perubahan** untuk menyimpan. Tombol **Kembali** kembali ke halaman Riwayat Asesmen pasien tersebut.

#### E. Riwayat Asesmen Pasien

**URL:** `/pasien/{id}/riwayat-asesmen`  
**Akses:** Tombol **Riwayat** di Data Pasien, atau link "Lihat Riwayat" di form asesmen

Menampilkan seluruh rekam medis asesmen pasien dalam format **timeline kartu**, dari yang paling baru ke yang paling lama.

Setiap kartu menampilkan:

```
┌─ 25 Mei 2025  [Poli: Umum]  [dr. Budi]        [Edit]
│
│  💊 TD: 120/80 mmHg  🌡 Suhu: 36.5°C  ⚖ BB: 65 kg
│
│  Keluhan Utama
│  Demam tiga hari, batuk berdahak, pilek.
│
│  [Diagnosis Awal]         [Tindakan/Terapi]
│  ISPA                     Parasetamol 3x500mg,
│                           Ambroxol 3x30mg
│
│  Catatan Dokter
│  Kontrol kembali jika demam tidak turun dalam 3 hari.
└──────────────────────────────────────────────────────
```

---

### 4. Laporan Kunjungan

**URL:** `/laporan`  
**Menu Navigasi:** Laporan

Halaman rekap data kunjungan dengan filter lanjutan. Dirancang untuk menangani data dalam jumlah besar dengan query yang dioptimalkan (select kolom spesifik + eager loading terbatas + paginasi 25 baris/halaman + index database).

#### A. Panel Filter

Tersedia 6 kriteria filter yang dapat dikombinasikan secara bebas:

| Filter           | Cara Filter                                              |
|------------------|----------------------------------------------------------|
| **Nama Pasien**  | Pencarian parsial (tidak case-sensitive)                 |
| **Tanggal Dari** | Menampilkan kunjungan mulai tanggal ini                  |
| **Tanggal Sampai** | Menampilkan kunjungan sampai tanggal ini               |
| **Dokter**       | Pilih dari dropdown, filter tepat berdasarkan dokter     |
| **Diagnosa**     | Pencarian parsial pada field diagnosis di tabel asesmen  |
| **Status**       | Terdaftar / Sudah Asesmen / Batal                        |

> Filter dapat dikosongkan semua untuk menampilkan **seluruh data**. Kombinasi filter seperti "Tanggal Dari + Tanggal Sampai" akan membentuk rentang tanggal.

**Keterangan nilai Status laporan:**

| Pilihan           | Kondisi data                                                   |
|-------------------|----------------------------------------------------------------|
| Terdaftar         | Status kunjungan = `Menunggu` (belum ada pemeriksaan)          |
| Sudah Asesmen     | Status kunjungan = `Dalam Pemeriksaan` atau `Selesai`          |
| Batal             | Status kunjungan = `Batal`                                     |

Setelah mengisi filter, klik **Terapkan Filter**. Filter yang aktif ditampilkan sebagai **chip abu-abu** di bawah panel filter, sehingga mudah diketahui filter apa saja yang sedang berlaku. Klik **Reset Filter** untuk menghapus semua filter.

#### B. Kartu Ringkasan

Empat kartu di bawah panel filter menampilkan angka **sesuai filter aktif**:

| Kartu             | Angka Yang Ditampilkan                          |
|-------------------|-------------------------------------------------|
| **Total**         | Jumlah seluruh kunjungan yang lolos filter      |
| **Terdaftar**     | Dari total, berapa yang masih menunggu          |
| **Sudah Asesmen** | Dari total, berapa yang sudah diperiksa         |
| **Batal**         | Dari total, berapa yang dibatalkan              |

#### C. Tabel Hasil

Tabel diacak berdasarkan tanggal kunjungan terbaru di atas. Kolom yang ditampilkan menyesuaikan lebar layar:

| Kolom           | Layar Kecil | Tablet (≥640px) | Desktop (≥1024px) | Wide (≥1280px) |
|-----------------|:-----------:|:---------------:|:-----------------:|:--------------:|
| No. urut        | ✓           | ✓               | ✓                 | ✓              |
| Tanggal         | ✓           | ✓               | ✓                 | ✓              |
| No. Kunjungan   | –           | ✓               | ✓                 | ✓              |
| Nama + No. RM   | ✓           | ✓               | ✓                 | ✓              |
| Poli            | –           | –               | ✓                 | ✓              |
| Dokter          | –           | ✓               | ✓                 | ✓              |
| Diagnosa Awal   | –           | –               | –                 | ✓              |
| Status          | ✓           | ✓               | ✓                 | ✓              |

Nomor urut bersifat **berkelanjutan antar halaman** (halaman 2 dimulai dari 26, bukan 1 kembali). Teks diagosa yang panjang dipotong otomatis (satu baris).

Di bawah tabel, terdapat informasi: `Menampilkan 1–25 dari 1.240 data` dan navigasi halaman.

---

## Status Kunjungan

```
[ Menunggu ] ──► [ Dalam Pemeriksaan ] ──► [ Selesai ]
      │
      └─────────────────────────────────► [ Batal ]
```

| Status              | Warna  | Deskripsi                                              |
|---------------------|--------|--------------------------------------------------------|
| Menunggu            | Kuning | Baru terdaftar, belum ada asesmen                      |
| Dalam Pemeriksaan   | Biru   | Asesmen sudah diisi, pasien sedang/selesai diperiksa   |
| Selesai             | Hijau  | Seluruh proses kunjungan selesai                       |
| Batal               | Merah  | Kunjungan dibatalkan oleh petugas                      |

**Transisi otomatis oleh sistem:**
- Saat **asesmen pertama kali disimpan** → `Menunggu` berubah menjadi `Dalam Pemeriksaan`

**Transisi manual oleh petugas:**
- Tombol **Batal** di Data Pasien → status berubah menjadi `Batal`

**Efek penguncian:**  
Kunjungan dengan status `Selesai` atau `Batal` — field Data Kunjungan (tanggal, poli, dokter, cara bayar) tidak dapat diubah lagi. Data Pasien (nama, TTL, kontak, alamat) tetap dapat diedit kapan saja.

---

## Penomoran Otomatis

### No. Rekam Medis (No. RM)

- **Format:** `RM` + 6 digit angka (dengan leading zero)
- **Contoh:** `RM000001`, `RM000042`, `RM001500`
- Digenerate saat **pendaftaran pertama** pasien
- **Unik dan permanen** — tidak berubah meski pasien berkunjung berkali-kali
- Pasien yang sama berkunjung ulang akan menggunakan No. RM yang sama dengan No. Kunjungan baru

### No. Kunjungan

- **Format:** `KJG` + `YYYYMMDD` + 4 digit urutan harian
- **Contoh:** `KJG202505250001` (kunjungan ke-1 tanggal 25 Mei 2025)
- Urutan **direset setiap hari** mulai dari `0001`
- Setiap kunjungan — bahkan dari pasien yang sama — mendapat No. Kunjungan baru dan unik

---

## Tech Stack

| Lapisan       | Teknologi                                     |
|---------------|-----------------------------------------------|
| Backend       | Laravel 12, PHP 8.2                           |
| Database      | MySQL 5.7+ / MariaDB 10.3+                    |
| CSS Framework | Tailwind CSS v3 (via CDN)                     |
| JS Framework  | Alpine.js v3 (via CDN)                        |
| Font          | Inter (Google Fonts)                          |
| Template      | Blade (server-side, tanpa build step)         |
| Dev Server    | Laragon (Windows) / php artisan serve         |
