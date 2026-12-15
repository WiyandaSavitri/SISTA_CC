# SISTA
## Sistem Informasi Pengajuan Judul Skripsi

SISTA (Sistem Informasi Pengajuan Judul Skripsi) merupakan aplikasi berbasis web yang dikembangkan untuk mempermudah proses pengajuan, pemeriksaan, revisi, dan pengesahan judul skripsi mahasiswa.

Aplikasi ini memiliki tiga jenis pengguna, yaitu Mahasiswa, Dosen Pembimbing (Dospem), dan Ketua Program Studi (Kaprodi). Setiap pengguna memiliki hak akses dan fitur sesuai dengan perannya masing-masing.

Repository ini dikembangkan sebagai proyek Ujian Akhir Praktikum (UAP) Cloud Computing dengan menerapkan Docker dan Docker Compose untuk mengemas dan menjalankan aplikasi beserta database PostgreSQL.

## Teknologi yang Digunakan

- Laravel 12 dan PHP 8.3
- Composer 2
- PostgreSQL 16
- Blade Template
- Tailwind CSS 4
- JavaScript
- Node.js 22
- Vite 6
- Docker dan Docker Compose

---

# 1. Menjalankan Aplikasi Menggunakan Docker

Docker Compose digunakan untuk menjalankan aplikasi Laravel dan database PostgreSQL melalui dua container yang saling terhubung. Dengan cara ini, pengguna tidak perlu memasang PHP, Composer, Node.js, dan PostgreSQL secara terpisah untuk menjalankan aplikasi.

## A. Persyaratan

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- Docker Desktop atau Docker Engine.
- Docker Compose v2.
- Git.
- Koneksi internet untuk proses build pertama.

Pastikan Docker sudah berjalan, kemudian periksa melalui terminal:

```bash
docker --version
docker compose version
```

## B. Clone Repository

Clone repository GitHub menggunakan perintah berikut:

```bash
git clone https://github.com/WiyandaSavitri/SISTA_CC.git
```

Masuk ke direktori proyek:

```bash
cd SISTA_CC
```

Seluruh perintah Docker Compose selanjutnya dijalankan dari direktori utama proyek.

## C. Konfigurasi Environment

Buat file `.env` berdasarkan `.env.example`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

File `.env` digunakan untuk menyimpan konfigurasi aplikasi, termasuk Application Key.

Buat Application Key menggunakan perintah berikut:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

Salin hasil Application Key yang ditampilkan, kemudian masukkan ke variabel `APP_KEY` pada file `.env`.

Contoh:

```env
APP_KEY=base64:isi_application_key
```

Jangan membagikan atau mengunggah file `.env` ke repository GitHub karena berisi konfigurasi dan informasi sensitif.

**Catatan:** File `.env` tidak dimasukkan ke dalam Docker image karena telah dikecualikan melalui `.dockerignore`. Namun, Docker Compose tetap dapat membaca file tersebut untuk mengisi variabel environment yang digunakan pada `compose.yaml`.

## D. Konfigurasi Docker

Proyek ini menggunakan tiga file utama untuk proses Dockerization:

| File | Fungsi |
|---|---|
| `Dockerfile` | Menentukan proses pembuatan Docker image aplikasi. |
| `compose.yaml` | Mengatur container aplikasi dan database PostgreSQL. |
| `.dockerignore` | Mengecualikan file dan direktori yang tidak diperlukan selama proses build. |

### Struktur Dockerfile

Dockerfile menggunakan pendekatan *multi-stage build* dengan tiga tahap:

1. **Tahap Composer (`composer:2`)**

   Menginstal dependency Laravel yang dibutuhkan aplikasi tanpa menyertakan dependency pengembangan.

2. **Tahap Frontend (`node:22-alpine`)**

   Menginstal dependency frontend menggunakan `npm ci` dan membangun aset aplikasi menggunakan `npm run build`.

3. **Tahap Runtime (`php:8.3-cli`)**

   Menyiapkan PHP beserta ekstensi yang dibutuhkan, termasuk ekstensi PostgreSQL, menyalin source code dan hasil build frontend, kemudian menjalankan server Laravel pada port 8000.

### Konfigurasi Docker Compose

Docker Compose mengatur dua service utama:

| Service | Container | Image | Port Host | Port Container |
|---|---|---|---|---|
| `app` | `sista_app` | Image hasil build Dockerfile | 8000 | 8000 |
| `db` | `sista_db` | `postgres:16-alpine` | 5433 | 5432 |

Koneksi database menggunakan konfigurasi berikut:

| Variabel | Nilai |
|---|---|
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `db` |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `db_pengajuan_judul_skripsi` |
| `DB_USERNAME` | `postgres` |
| `DB_PASSWORD` | `postgres` |

Container aplikasi menggunakan `DB_HOST=db` karena database diakses melalui jaringan internal Docker Compose.

Service aplikasi menggunakan `depends_on` dengan kondisi `service_healthy`, sehingga aplikasi menunggu database dinyatakan sehat sebelum dijalankan.

Database menggunakan volume `sista_data` agar data tetap tersimpan meskipun container dihentikan atau dihapus menggunakan `docker compose down`.

## E. Validasi Konfigurasi dan Build Docker Image

Sebelum membangun image, periksa konfigurasi Docker Compose:

```bash
docker compose config --quiet
```

Jika tidak terdapat error, lanjutkan dengan membangun Docker image:

```bash
docker compose build
```

Proses ini menjalankan tahapan build pada Dockerfile, mulai dari instalasi dependency hingga pembuatan image aplikasi.

## F. Menjalankan Container

Jalankan seluruh service menggunakan:

```bash
docker compose up -d
```

Perintah tersebut membuat dan menjalankan container di background.

Periksa status container:

```bash
docker compose ps
```

Pastikan container `sista_app` berstatus `Up` dan container `sista_db` berstatus `Up (healthy)`.

Setelah mengisi `APP_KEY` pada file `.env`, buat ulang container aplikasi agar mendapatkan nilai environment terbaru:

```bash
docker compose up -d --force-recreate app
```

## G. Migrasi Database

Setelah container berjalan, lakukan migrasi untuk membuat tabel-tabel yang dibutuhkan aplikasi:

```bash
docker compose exec app php artisan migrate --force
```

Untuk memasukkan data awal akun pengujian, jalankan:

```bash
docker compose exec app php artisan db:seed --force
```

Seeder digunakan untuk membuat data awal, termasuk akun mahasiswa pengujian, dosen pembimbing, dan kaprodi.

## H. Storage Link

Jalankan perintah berikut untuk membuat symbolic link penyimpanan file Laravel:

```bash
docker compose exec app php artisan storage:link
```

Perintah ini menghubungkan direktori `public/storage` dengan `storage/app/public` sehingga file yang disimpan pada disk publik dapat diakses melalui aplikasi.

## I. Mengakses Aplikasi

Setelah seluruh proses selesai, buka browser dan akses:

**http://localhost:8000**

Aplikasi SISTA dapat digunakan melalui browser selama container aplikasi dan database berjalan.

## J. Akun Pengujian

Akun berikut disediakan melalui seeder pada proyek:

| Role | Email | Password |
|---|---|---|
| Mahasiswa | `test@example.com` | `password` |
| Dosen Pembimbing 1 | `dospem@sista.com` | `dospem12345` |
| Dosen Pembimbing 2 | `dospem2@sista.com` | `dospem12345` |
| Kaprodi | `kaprodi@sista.com` | `kaprodi12345` |

Akun tersebut digunakan untuk kebutuhan demonstrasi dan pengujian aplikasi secara lokal.

Mahasiswa juga dapat membuat akun melalui halaman registrasi.

## K. Mengelola Container

Beberapa perintah Docker Compose yang dapat digunakan:

| Kebutuhan | Perintah |
|---|---|
| Melihat status container | `docker compose ps` |
| Melihat log aplikasi | `docker compose logs app` |
| Melihat log database | `docker compose logs db` |
| Memeriksa status migration | `docker compose exec app php artisan migrate:status` |
| Menghentikan container | `docker compose stop` |
| Menjalankan kembali container | `docker compose start` |
| Build ulang dan menjalankan container | `docker compose up -d --build` |
| Menghentikan dan menghapus container | `docker compose down` |

**Catatan penyimpanan data:**

Volume `sista_data` mempertahankan data PostgreSQL ketika container dihapus menggunakan `docker compose down`.

Namun, konfigurasi saat ini belum menggunakan volume khusus untuk file `.env` dan file proposal pada container aplikasi. Oleh karena itu, apabila container aplikasi dibuat ulang, konfigurasi environment dan storage link perlu diperiksa kembali. File proposal yang sebelumnya diunggah juga berpotensi hilang.

Hindari menggunakan:

```bash
docker compose down -v
```

apabila data database masih diperlukan karena opsi `-v` akan menghapus volume database.

---

# 2. Menjalankan Aplikasi Secara Lokal (Tanpa Docker)

Selain menggunakan Docker, aplikasi SISTA juga dapat dijalankan secara lokal untuk kebutuhan pengembangan.

## A. Persyaratan

- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan NPM.
- PostgreSQL.
- Git.
- Visual Studio Code atau Laragon (opsional).

Pastikan ekstensi PHP `pdo_pgsql` telah aktif.

## B. Clone Repository dan Instalasi Dependency

```bash
git clone https://github.com/WiyandaSavitri/SISTA_CC.git
cd SISTA_CC
composer install
npm ci
```

## C. Konfigurasi Environment

Buat file `.env` dari `.env.example`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux atau macOS:

```bash
cp .env.example .env
```

Buat Application Key:

```bash
php artisan key:generate
```

## D. Konfigurasi Database

Buat database PostgreSQL dengan nama `db_pengajuan_judul_skripsi`.

Sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME=SISTA
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_pengajuan_judul_skripsi
DB_USERNAME=postgres
DB_PASSWORD=
```

Sesuaikan username, password, dan port dengan konfigurasi PostgreSQL lokal.

## E. Migrasi, Seeder, dan Storage Link

Jalankan perintah berikut:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

## F. Menjalankan Aplikasi

Jalankan server Laravel pada terminal pertama:

```bash
php artisan serve
```

Jalankan Vite pada terminal kedua:

```bash
npm run dev
```

Buka browser dan akses:

**http://127.0.0.1:8000**

Jika port 8000 sedang digunakan oleh container Docker, hentikan container terlebih dahulu.

---

# 3. Database

SISTA menggunakan PostgreSQL sebagai sistem manajemen basis data. Struktur tabel dikelola menggunakan Laravel Migration.

Berikut beberapa tabel utama yang digunakan:

| Tabel | Fungsi |
|---|---|
| `users` | Menyimpan data pengguna dan role mahasiswa, dosen pembimbing, serta kaprodi. |
| `pengajuan_judul` | Menyimpan data judul, abstrak, proposal, dosen pembimbing, dan status pengajuan. |
| `catatan_revisi` | Menyimpan catatan dan keputusan review dosen pada setiap putaran review. |
| `surat_pengesahan` | Menyimpan data pengesahan, nomor SK, dan tanggal persetujuan. |

---

# 4. Fitur Aplikasi

## A. Mahasiswa

- Melakukan registrasi dan login.
- Melihat dashboard mahasiswa.
- Mengajukan judul dan abstrak skripsi.
- Memilih satu dosen yang diusulkan.
- Mengunggah proposal dalam format PDF.
- Melihat status, detail, dan riwayat pengajuan.
- Melihat catatan revisi atau penolakan.
- Memperbaiki pengajuan yang mendapatkan revisi.
- Mengakses surat pengesahan setelah memperoleh ACC Final.
- Mengelola profil.

## B. Dosen Pembimbing

- Login dan melihat dashboard.
- Melihat pengajuan mahasiswa yang ditugaskan kepadanya.
- Memeriksa detail pengajuan dan proposal.
- Memberikan keputusan ACC, revisi, atau ditolak.
- Memberikan catatan untuk revisi atau penolakan.
- Melihat riwayat review dan daftar mahasiswa bimbingan.

## C. Kaprodi

- Login dan melihat dashboard.
- Melihat daftar dan detail pengajuan mahasiswa.
- Menentukan dua dosen pembimbing yang berbeda.
- Memantau status pengajuan.
- Melakukan pengesahan setelah kedua dosen memberikan ACC.
- Menerbitkan nomor SK melalui proses pengesahan.

---

# 5. Alur Proses Pengajuan Judul Skripsi

1. Mahasiswa login dan mengisi formulir pengajuan judul, abstrak, serta satu dosen usulan.
2. Mahasiswa mengunggah proposal PDF dan mengirim pengajuan.
3. Kaprodi menentukan dua dosen pembimbing.
4. Kedua dosen pembimbing melakukan review terhadap pengajuan.
5. Dosen memberikan keputusan berupa ACC, revisi, atau ditolak.
6. Jika pengajuan memerlukan revisi, mahasiswa memperbaiki dan mengirimkannya kembali untuk putaran review berikutnya.
7. Setelah kedua dosen memberikan ACC pada putaran review yang sama, status berubah menjadi **Menunggu Persetujuan Kaprodi**.
8. Kaprodi melakukan pengesahan akhir dan sistem menghasilkan nomor SK.
9. Status berubah menjadi **ACC Final** dan mahasiswa dapat mengakses surat pengesahan.

## Status Pengajuan

| Status | Keterangan |
|---|---|
| Menunggu Penunjukan (`menunggu`) | Menunggu penentuan dosen pembimbing oleh Kaprodi. |
| Menunggu Review Dospem | Menunggu pemeriksaan dosen pembimbing. |
| ACC Dospem | Salah satu dosen pembimbing telah menyetujui pengajuan. |
| Menunggu Persetujuan Kaprodi | Kedua dosen pembimbing telah memberikan ACC pada putaran review terbaru. |
| Revisi (`revisi`) | Pengajuan memerlukan perbaikan. |
| Ditolak (`ditolak`) | Pengajuan tidak disetujui. |
| ACC Final | Pengajuan telah disahkan dan nomor SK tersedia. |

---

# 6. Informasi Repository

**Nama Aplikasi:** SISTA – Sistem Informasi Pengajuan Judul Skripsi

**Program Studi:** Ilmu Komputer

**Fakultas:** Matematika dan Ilmu Pengetahuan Alam

**Universitas:** Universitas Lampung

**Repository UAP Cloud Computing:**

https://github.com/WiyandaSavitri/SISTA_CC

**Repository proyek PWL sebelumnya:**

https://github.com/KadekAyu/UAS_PWL_SistemPengajuanJudulSkripsi

**Akses aplikasi melalui Docker lokal:**

http://localhost:8000