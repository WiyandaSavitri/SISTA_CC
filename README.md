# SISTA
## Sistem Informasi Pengajuan Judul Skripsi

SISTA (Sistem Informasi Pengajuan Judul Skripsi) merupakan aplikasi berbasis web yang dikembangkan untuk mempermudah proses pengajuan, pemeriksaan, dan pengesahan judul skripsi mahasiswa.

Aplikasi ini mengintegrasikan tiga jenis pengguna, yaitu Mahasiswa, Dosen Pembimbing, dan Ketua Program Studi (Kaprodi). Setiap pengguna memiliki hak akses dan fitur sesuai dengan perannya masing-masing.

---

## Teknologi yang Digunakan

- Laravel 12
- PHP
- PostgreSQL
- Blade Template
- Tailwind CSS
- JavaScript
- Vite

---

# 1. Instalasi dan Menjalankan Aplikasi Secara Lokal

Bagian ini ditujukan bagi pengembang yang ingin menjalankan aplikasi SISTA pada komputer masing-masing.

### A. Persyaratan

Pastikan perangkat telah memiliki:
- PHP sesuai persyaratan proyek.
- Composer.
- Node.js dan NPM.
- PostgreSQL.
- Git.
- Visual Studio Code (opsional).
- Laragon (opsional).

### B. Clone Repository

Buka terminal atau Command Prompt, kemudian jalankan:

```bash
git clone https://github.com/KadekAyu/UAS_PWL_SistemPengajuanJudulSkripsi.git
```

Masuk ke folder proyek:

```bash
cd UAS_PWL_SistemPengajuanJudulSkripsi
```

### C. Install Dependency

Install dependency Laravel:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### D. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows:

```bash
copy .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### E. Konfigurasi Database

Buat database baru melalui PostgreSQL dengan nama:

```text
db_pengajuan_judul_skripsi
```

Buka file `.env`, kemudian sesuaikan konfigurasi database:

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

Sesuaikan username dan password dengan konfigurasi PostgreSQL masing-masing.

### F. Migrasi Database

Jalankan perintah berikut untuk membuat tabel-tabel yang dibutuhkan aplikasi:

```bash
php artisan migrate
```

Jika tersedia seeder untuk data awal, jalankan:

```bash
php artisan db:seed
```

### G. Storage Link

Jalankan perintah:

```bash
php artisan storage:link
```

### H. Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Kemudian buka terminal baru dan jalankan Vite:

```bash
npm run dev
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

Aplikasi SISTA sudah dapat dijalankan secara lokal.

---

# 2. Mengakses Aplikasi Melalui Hosting

Selain dijalankan secara lokal, aplikasi SISTA juga telah di-deploy sehingga dapat digunakan secara online melalui layanan hosting Railway.

### A. Tautan Hosting

**Link Aplikasi SISTA:**

https://sista-pwl.up.railway.app/

### B. Cara Mengakses

1. Pastikan perangkat terhubung dengan internet.
2. Buka browser seperti Google Chrome.
3. Masukkan alamat https://sista-pwl.up.railway.app/.
4. Halaman aplikasi SISTA akan ditampilkan.
5. Login menggunakan akun yang telah terdaftar.
6. Gunakan aplikasi sesuai dengan hak akses masing-masing pengguna.

### C. Konfigurasi Database Hosting

Pada lingkungan hosting, aplikasi menggunakan database PostgreSQL yang dikonfigurasikan melalui environment variables pada Railway.

Konfigurasi database hosting berbeda dengan konfigurasi database lokal. Pengguna tidak perlu membuat database PostgreSQL sendiri untuk mengakses aplikasi yang sudah online.

---

# 3. Database

SISTA menggunakan PostgreSQL sebagai sistem manajemen basis data untuk menyimpan dan mengelola informasi aplikasi.

Database digunakan untuk menyimpan:
- Data pengguna dan hak akses.
- Data mahasiswa.
- Data dosen pembimbing.
- Data pengajuan judul skripsi.
- Data review dan catatan revisi.
- Data pengesahan dan nomor SK.

Pengelolaan struktur tabel database dilakukan menggunakan Laravel Migration.

---

# 4. Alur dan Fitur Aplikasi

SISTA memiliki tiga jenis pengguna dengan fitur yang berbeda.

### A. Mahasiswa

Mahasiswa dapat:
- Login ke aplikasi.
- Melihat dashboard mahasiswa.
- Mengajukan judul skripsi.
- Mengisi judul dan abstrak skripsi.
- Memilih dosen pilihan.
- Mengunggah proposal dalam format PDF.
- Melihat status dan riwayat pengajuan.
- Melihat catatan revisi atau penolakan.
- Memperbaiki pengajuan yang mendapatkan revisi.
- Melihat informasi pengesahan judul skripsi.

### B. Dosen Pembimbing

Dosen pembimbing dapat:
- Login ke aplikasi.
- Melihat dashboard dosen pembimbing.
- Melihat daftar pengajuan mahasiswa yang menjadi tanggung jawabnya.
- Memeriksa detail pengajuan dan proposal.
- Memberikan persetujuan (ACC).
- Memberikan revisi disertai catatan perbaikan.
- Menolak pengajuan disertai catatan.
- Melihat riwayat review.

### C. Kaprodi

Kaprodi dapat:
- Login ke aplikasi.
- Melihat dashboard Kaprodi.
- Melihat daftar pengajuan judul skripsi mahasiswa.
- Menentukan dua dosen pembimbing.
- Memantau proses review kedua dosen pembimbing.
- Melihat status pengajuan melalui fitur monitoring.
- Melakukan pengesahan akhir.
- Mengelola informasi pengesahan dan nomor SK.

---

# 5. Alur Proses Pengajuan Judul Skripsi

Berikut tahapan proses pengajuan judul skripsi pada aplikasi SISTA:

1. Mahasiswa login dan mengisi formulir pengajuan judul skripsi.
2. Mahasiswa mengunggah proposal skripsi.
3. Kaprodi menentukan dua dosen pembimbing.
4. Kedua dosen pembimbing melakukan pemeriksaan terhadap pengajuan.
5. Dosen pembimbing memberikan keputusan berupa ACC, revisi, atau ditolak.
6. Jika mendapatkan revisi, mahasiswa memperbaiki pengajuan sesuai catatan dosen.
7. Setelah kedua dosen pembimbing menyetujui pengajuan, status berubah menjadi ACC Dosen.
8. Kaprodi melakukan pengesahan akhir.
9. Setelah pengesahan selesai dan nomor SK tersedia, status berubah menjadi ACC Final.

### Status Pengajuan

| Status | Keterangan |
|---|---|
| Menunggu Penunjukan | Menunggu penentuan dosen pembimbing oleh Kaprodi. |
| Menunggu Review Dospem | Menunggu pemeriksaan dosen pembimbing. |
| ACC Dospem | Salah satu dosen pembimbing telah menyetujui. |
| ACC Dosen | Kedua dosen pembimbing telah menyetujui. |
| Revisi | Pengajuan memerlukan perbaikan. |
| Ditolak | Pengajuan tidak disetujui. |
| ACC Final | Judul telah disahkan dan nomor SK tersedia. |

---

## Pengembang

**SISTA – Sistem Informasi Pengajuan Judul Skripsi**

Program Studi Ilmu Komputer  
Fakultas Matematika dan Ilmu Pengetahuan Alam  
Universitas Lampung

Repository GitHub:

https://github.com/KadekAyu/UAS_PWL_SistemPengajuanJudulSkripsi

Akses Aplikasi:

https://sista-pwl.up.railway.app/
