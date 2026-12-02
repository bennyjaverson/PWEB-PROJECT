# PWEB-PROJECT

## Pembagian tugas

| No. | Nama anggota | Tanggung jawab |
|---|---|---|
| 1 | Veda | Mengembangkan modul divisi dan karyawan yang mencakup penambahan, penampilan, perubahan, serta pengaturan hubungan karyawan dengan divisinya. |
| 2 | Andrew | Mengembangkan modul pengelolaan akun pengguna, menyusun struktur dan relasi database melalui migration, menyiapkan data awal melalui seeder, serta membuat dashboard pimpinan dan karyawan sesuai hak akses masing-masing. |
| 3 | Galih | Mengembangkan modul kehadiran untuk mencatat dan menampilkan data kehadiran, serta modul kontributor untuk mengelola keterlibatan karyawan dalam program kerja. |
| 4 | Benny | Mengembangkan modul program kerja yang mencakup penambahan, penampilan, perubahan program kerja, serta pencatatan dan penampilan laporan progres program kerja. |

Panduan menjalankan proyek Laravel 12 untuk anggota kelompok. Contoh ini memakai Windows, PowerShell, dan MySQL dari Laragon.

## Persiapan

Siapkan Git, PHP 8.2 atau lebih baru, Composer, dan MySQL. Buka terminal Laragon agar PHP dan Composer dikenali.

## 1. Clone repository

Buka terminal, lalu jalankan:

```powershell
cd C:\laragon\www
git clone https://github.com/bennyjaverson/PWEB-PROJECT.git
cd PWEB-PROJECT
```

Kalau sudah clone, cukup buka terminal di folder `PWEB-PROJECT`. Semua perintah berikut dijalankan dari folder tersebut.

Jika memakai Visual Studio Code, buka folder proyek dengan `code .` atau lewat menu **File > Open Folder**.

## 2. Buat file .env

Salin template konfigurasi:

```powershell
Copy-Item .env.example .env
```

Lakukan hanya jika `.env` belum ada agar konfigurasi lokal tidak tertimpa. File ini berisi konfigurasi komputer masing-masing dan tidak ikut diunggah ke Git.

## 3. Install dependensi

```powershell
composer install
```

`composer install` memasang Laravel dan library PHP ke folder `vendor`, mengikuti versi di `composer.lock`.

Tunggu sampai instalasi selesai. Folder `vendor` tidak ikut di Git, sehingga harus dipasang setelah clone.

Untuk halaman yang digunakan saat ini, **tidak perlu menjalankan `npm install` atau `npm run dev`**. Halaman login memuat CSS langsung dari `public/css/login.css`.

## 4. Generate application key

```powershell
php artisan key:generate
```

Perintah ini mengisi `APP_KEY` di `.env`. Cukup jalankan saat setup pertama jika `APP_KEY` masih kosong.

## 5. Atur koneksi database dan jalankan migrasi

Nyalakan MySQL di Laragon. Buka pengelola database dari Laragon, lalu buat database bernama `pweb_project`. Bisa juga menjalankan SQL berikut melalui pengelola database:

```sql
CREATE DATABASE pweb_project;
```

Buka `.env` dan atur bagian database seperti berikut:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pweb_project
DB_USERNAME=root
DB_PASSWORD=
```

Template `.env.example` memakai SQLite. Ubah `DB_CONNECTION` menjadi `mysql` dan hapus tanda `#` di depan baris pengaturan MySQL agar aktif. Sesuaikan nama database, port, username, dan password dengan komputer masing-masing. Contoh di atas memakai akun `root` tanpa password.

Atur juga alamat aplikasi di `.env`:

```dotenv
APP_URL=http://127.0.0.1:8000
```

Simpan `.env`, lalu jalankan:

```powershell
php artisan config:clear
php artisan migrate
```

`migrate` membuat tabel yang diperlukan aplikasi. Database harus sudah dibuat sebelum menjalankan perintah ini.

## 6. Jalankan aplikasi

Jalankan di terminal:

```powershell
php artisan serve
```

Biarkan terminal tetap berjalan. Buka **http://127.0.0.1:8000** di browser. Halaman awal mengarahkan ke halaman login.

Untuk menghentikan aplikasi, tekan `Ctrl+C` di terminal.

