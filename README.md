# SISTA
## Sistem Informasi Pengajuan Judul Skripsi

SISTA merupakan aplikasi berbasis web untuk mempermudah proses pengajuan, pemeriksaan, dan pengesahan judul skripsi mahasiswa. Aplikasi ini mengintegrasikan tiga jenis pengguna, yaitu Mahasiswa, Dosen Pembimbing (Dospem), dan Ketua Program Studi (Kaprodi), dengan fitur sesuai peran masing-masing.

Repository ini dikembangkan untuk proyek UAP Cloud Computing dengan menerapkan Docker dan Docker Compose pada aplikasi SISTA.

## Teknologi yang Digunakan

- Laravel 12 dan PHP (minimal 8.2 sesuai `composer.json`; PHP 8.3 pada Docker)
- Composer 2
- PostgreSQL (versi 16 pada Docker)
- Blade Template, Tailwind CSS 4, dan JavaScript
- Node.js 22 pada tahap build Docker dan Vite 6
- Docker dan Docker Compose

---

## 1. Instalasi dan Menjalankan Aplikasi Menggunakan Docker

Docker Compose digunakan untuk menjalankan aplikasi Laravel dan database PostgreSQL dalam dua container yang saling terhubung. Instalasi PHP, Composer, Node.js, dan PostgreSQL secara terpisah pada komputer tidak diperlukan untuk metode ini.

### A. Persyaratan

- Docker Desktop atau Docker Engine dengan Docker Compose v2.
- Git.
- Visual Studio Code (opsional).
- Koneksi internet untuk proses build pertama.

Pastikan Docker berjalan, kemudian periksa melalui terminal:

```bash
docker --version
docker compose version
```

### B. Clone Repository

```bash
git clone https://github.com/WiyandaSavitri/SISTA_CC.git
cd SISTA_CC
```

Jalankan seluruh perintah Docker Compose berikut dari direktori utama proyek.

### C. Konfigurasi Docker

| File | Fungsi |
| --- | --- |
| `Dockerfile` | Menentukan tahapan build dependency Composer, build frontend Vite, dan image runtime PHP. |
| `compose.yaml` | Mengatur layanan aplikasi, database, port, environment, healthcheck, dan volume. |
| `.dockerignore` | Mengecualikan file seperti `.git`, `.env`, `vendor`, `node_modules`, dan file sementara Laravel dari konteks build. |

Dockerfile menggunakan pendekatan *multi-stage build* dengan tiga tahap:

1. `composer:2` — menginstal dependency Laravel tanpa dependency pengembangan.
2. `node:22-alpine` — menginstal dependency frontend menggunakan `npm ci` dan membangun aset dengan `npm run build`.
3. `php:8.3-cli` — menginstal ekstensi PHP yang diperlukan, termasuk PostgreSQL, menyalin hasil build, dan menjalankan server Laravel pada port 8000.

Layanan dalam `compose.yaml`:

| Service | Container | Image | Port host | Port container |
| --- | --- | --- | --- | --- |
| `app` | `sista_app` | Image hasil build Dockerfile | 8000 | 8000 |
| `db` | `sista_db` | `postgres:16-alpine` | 5433 | 5432 |

Aplikasi menggunakan `DB_HOST=db` untuk mengakses database melalui jaringan internal Docker Compose. Layanan aplikasi dimulai setelah database dinyatakan sehat melalui healthcheck `pg_isready`.

Volume `sista_data` digunakan untuk menyimpan data PostgreSQL secara persisten.

### D. Build Docker Image

Validasi konfigurasi Docker Compose:

```bash
docker compose config --quiet
```

Build image aplikasi:

```bash
docker compose build
```

### E. Menjalankan Container

```bash
docker compose up -d
docker compose ps
```

Pastikan service `app` berjalan dan service `db` berstatus `healthy`.

### F. Inisialisasi Environment dan Application Key

Pada pembuatan container aplikasi yang baru, jalankan:

```bash
docker compose exec app cp .env.example .env
docker compose exec app php artisan key:generate --force
docker compose exec app php artisan config:clear
```

File `.env` dibuat di dalam container karena konfigurasi `.dockerignore` tidak memasukkan `.env` lokal ke image. Application key diperlukan untuk fungsi enkripsi Laravel.

Konfigurasi koneksi PostgreSQL sudah disediakan melalui `environment` pada `compose.yaml`, sehingga nilai tersebut mengesampingkan konfigurasi database bawaan `.env.example`:

| Variabel | Nilai pada Docker |
| --- | --- |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `db` |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `db_pengajuan_judul_skripsi` |
| `DB_USERNAME` | `postgres` |
| `DB_PASSWORD` | `postgres` |

Kredensial tersebut merupakan konfigurasi pengujian lokal sesuai `compose.yaml`, bukan untuk penggunaan produksi publik.

**Catatan:** Jangan menyalin ulang `.env.example` atau membuat ulang application key pada container yang sama jika sudah diinisialisasi.

### G. Migrasi dan Seeder Database

Jalankan migrasi untuk membuat tabel yang diperlukan:

```bash
docker compose exec app php artisan migrate --force
```

Pada pengaturan awal database untuk demonstrasi, jalankan seeder:

```bash
docker compose exec app php artisan db:seed --force
```

Seeder membuat akun mahasiswa pengujian, dua akun dosen pembimbing, dan satu akun kaprodi. Seeder dosen dan kaprodi menggunakan `updateOrCreate`, sehingga menjalankan seeder kembali dapat mengatur ulang kredensial akun pengujian tersebut.

### H. Storage Link

```bash
docker compose exec app php artisan storage:link
```

Perintah ini membuat tautan antara `public/storage` dan `storage/app/public` untuk akses file yang disimpan pada disk publik Laravel.

### I. Mengakses Aplikasi

Setelah inisialisasi selesai, buka browser dan akses:

http://localhost:8000

Untuk menguji aplikasi, mahasiswa dapat melakukan registrasi atau menggunakan akun mahasiswa pengujian. Akun dosen pembimbing dan kaprodi tersedia setelah seeder berhasil dijalankan.

### J. Akun Pengujian

Akun berikut berasal dari `DatabaseSeeder.php`, `DospemSeeder.php`, dan `KaprodiSeeder.php` pada proyek.

| Role | Email | Password |
| --- | --- | --- |
| Mahasiswa (akun uji) | `test@example.com` | `password` |
| Dosen Pembimbing 1 | `dospem@sista.com` | `dospem12345` |
| Dosen Pembimbing 2 | `dospem2@sista.com` | `dospem12345` |
| Kaprodi | `kaprodi@sista.com` | `kaprodi12345` |

Gunakan akun ini hanya untuk demonstrasi lokal. Mahasiswa juga dapat membuat akun dengan NPM melalui halaman registrasi.

### K. Mengelola Container

| Kebutuhan | Perintah |
| --- | --- |
| Melihat status container | `docker compose ps` |
| Melihat log aplikasi | `docker compose logs app` |
| Melihat log database | `docker compose logs db` |
| Memeriksa status migrasi | `docker compose exec app php artisan migrate:status` |
| Menghentikan sementara container | `docker compose stop` |
| Menjalankan kembali container yang sama | `docker compose start` |
| Build dan membuat ulang container bila diperlukan | `docker compose up -d --build` |
| Menghentikan dan menghapus container | `docker compose down` |

**Penyimpanan data:** Volume `sista_data` mempertahankan data PostgreSQL ketika container dihapus dengan `docker compose down`. Namun, konfigurasi saat ini belum memasang volume untuk `.env` dan file proposal pada container aplikasi. Jika container `app` dibuat ulang, inisialisasi environment dan storage link perlu diulang, dan file proposal yang sebelumnya diunggah dapat hilang. Untuk mempertahankan container yang sama selama demonstrasi, gunakan `docker compose stop` dan `docker compose start`.

Hindari `docker compose down -v` apabila data database masih diperlukan, karena perintah tersebut menghapus volume database.

---

## 2. Instalasi dan Menjalankan Aplikasi Secara Lokal (Tanpa Docker)

Metode alternatif ini digunakan apabila pengembang ingin menjalankan SISTA tanpa Docker.

### A. Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi PostgreSQL (`pdo_pgsql`).
- Composer.
- Node.js dan NPM.
- PostgreSQL.
- Git.
- Visual Studio Code atau Laragon (opsional).

### B. Clone Repository dan Install Dependency

```bash
git clone https://github.com/WiyandaSavitri/SISTA_CC.git
cd SISTA_CC
composer install
npm ci
```

### C. Konfigurasi Environment

Salin `.env.example` menjadi `.env`.

Windows (PowerShell):

```powershell
Copy-Item .env.example .env
```

Linux atau macOS:

```bash
cp .env.example .env
```

Jalankan:

```bash
php artisan key:generate
```

### D. Konfigurasi Database

Buat database PostgreSQL bernama `db_pengajuan_judul_skripsi`. Sesuaikan konfigurasi pada `.env`:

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

Sesuaikan username, password, dan port dengan PostgreSQL lokal masing-masing.

### E. Migrasi, Seeder, dan Storage Link

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### F. Menjalankan Aplikasi

Jalankan server Laravel pada terminal pertama:

```bash
php artisan serve
```

Jalankan Vite pada terminal kedua:

```bash
npm run dev
```

Buka http://127.0.0.1:8000 pada browser. Jika port 8000 sedang digunakan oleh container Docker, hentikan container terlebih dahulu.

---

## 3. Mengakses Aplikasi Melalui Hosting

Tautan deployment Railway pada proyek PWL sebelumnya:

https://sista-pwl.up.railway.app/

Tautan ini merupakan referensi deployment sebelumnya. Ketersediaannya bergantung pada status layanan Railway. Deployment tersebut terpisah dari pengujian Docker lokal untuk UAP Cloud Computing.

---

## 4. Database

SISTA menggunakan PostgreSQL sebagai sistem manajemen basis data. Struktur tabel dikelola melalui Laravel Migration.

Tabel utama:

| Tabel | Fungsi |
| --- | --- |
| `users` | Data pengguna dan role mahasiswa, dosen pembimbing, serta kaprodi. |
| `pengajuan_judul` | Data judul, abstrak, proposal, dosen, dan status pengajuan. |
| `catatan_revisi` | Catatan dan keputusan review dosen pada setiap putaran review. |
| `surat_pengesahan` | Data pengesahan, nomor SK, dan tanggal persetujuan. |

---

## 5. Alur dan Fitur Aplikasi

### A. Mahasiswa

- Melakukan registrasi dan login.
- Melihat dashboard mahasiswa.
- Mengajukan judul dan abstrak skripsi serta memilih satu dosen yang diusulkan.
- Mengunggah proposal dalam format PDF.
- Melihat status, detail, dan riwayat pengajuan.
- Melihat catatan revisi atau penolakan.
- Memperbaiki pengajuan yang mendapatkan revisi.
- Mengakses surat pengesahan setelah memperoleh ACC Final.
- Mengelola profil.

### B. Dosen Pembimbing

- Login dan melihat dashboard.
- Melihat pengajuan mahasiswa yang ditugaskan kepadanya.
- Memeriksa detail pengajuan dan proposal.
- Memberikan keputusan ACC, revisi, atau ditolak.
- Memberikan catatan untuk revisi atau penolakan.
- Melihat riwayat review dan daftar mahasiswa bimbingan.

### C. Kaprodi

- Login dan melihat dashboard.
- Melihat daftar dan detail pengajuan mahasiswa.
- Menentukan dua dosen pembimbing yang berbeda.
- Memantau status pengajuan melalui fitur monitoring.
- Melakukan pengesahan setelah kedua dosen memberikan ACC.
- Menerbitkan nomor SK melalui proses pengesahan.

---

## 6. Alur Proses Pengajuan Judul Skripsi

1. Mahasiswa login dan mengisi formulir pengajuan judul, abstrak, serta satu dosen usulan.
2. Mahasiswa mengunggah proposal PDF dan mengirim pengajuan.
3. Kaprodi menentukan dua dosen pembimbing.
4. Kedua dosen pembimbing melakukan review terhadap pengajuan.
5. Dosen memberikan keputusan berupa ACC, revisi, atau ditolak.
6. Jika pengajuan memerlukan revisi, mahasiswa memperbaiki dan mengirimkannya kembali untuk putaran review berikutnya.
7. Setelah kedua dosen memberikan ACC pada putaran review yang sama, status berubah menjadi **Menunggu Persetujuan Kaprodi**.
8. Kaprodi melakukan pengesahan akhir dan sistem menghasilkan nomor SK.
9. Status berubah menjadi **ACC Final** dan mahasiswa dapat mengakses surat pengesahan.

### Status Pengajuan

| Status | Keterangan |
| --- | --- |
| Menunggu Penunjukan (`menunggu`) | Menunggu penentuan dosen pembimbing oleh Kaprodi. |
| Menunggu Review Dospem | Menunggu pemeriksaan dosen pembimbing. |
| ACC Dospem | Salah satu dosen pembimbing telah menyetujui pengajuan. |
| Menunggu Persetujuan Kaprodi | Kedua dosen pembimbing telah memberikan ACC pada putaran review terbaru. |
| Revisi (`revisi`) | Pengajuan memerlukan perbaikan. |
| Ditolak (`ditolak`) | Pengajuan tidak disetujui. |
| ACC Final | Pengajuan telah disahkan dan nomor SK tersedia. |

---

## Pengembang

**SISTA – Sistem Informasi Pengajuan Judul Skripsi**

Program Studi Ilmu Komputer  
Fakultas Matematika dan Ilmu Pengetahuan Alam  
Universitas Lampung

**Repository UAP Cloud Computing:**  
https://github.com/WiyandaSavitri/SISTA_CC

**Repository proyek PWL sebelumnya:**  
https://github.com/KadekAyu/UAS_PWL_SistemPengajuanJudulSkripsi

**Akses Docker lokal:**  
http://localhost:8000
