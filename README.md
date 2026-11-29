# PWEB-PROJECT

## Pembagian tugas

| No. | Nama anggota | Tanggung jawab |
|---|---|---|
| 1 | Veda | Mengembangkan modul divisi dan karyawan yang mencakup penambahan, penampilan, perubahan, dan penghapusan data, serta pengaturan hubungan karyawan dengan divisinya. |
| 2 | Andrew | Mengembangkan modul pengelolaan akun pengguna, menyusun struktur dan relasi database melalui migration, menyiapkan data awal melalui seeder, serta membuat dashboard pimpinan dan karyawan sesuai hak akses masing-masing. |
| 3 | Galih | Mengembangkan modul kehadiran untuk mencatat dan menampilkan data kehadiran, serta modul kontributor untuk mengelola keterlibatan karyawan dalam program kerja. |
| 4 | Benny | Mengembangkan modul program kerja yang mencakup penambahan, penampilan, perubahan, dan penghapusan data program kerja, serta pencatatan dan penampilan laporan progres program kerja. |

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

## 7. Pull, ubah atau tambah fitur, lalu push

Kerjakan dan push perubahan ke branch masing-masing:

| Branch | Perintah pindah branch |
| --- | --- |
| `nonamek` | `git switch nonamek` |
| `goxic` | `git switch goxic` |
| `gyukiii` | `git switch gyukiii` |
| `main` | `endru push di main aajaa` |

Contoh di bawah memakai branch `nonamek`. Ganti `nonamek` dengan `goxic` atau `gyukiii` sesuai branch kamu. Push fitur ke branch masing-masing, bukan langsung ke `main` `kecuali endru`.

### A. Sebelum mulai: pilih branch dan ambil kode terbaru

Pastikan pekerjaan sebelumnya sudah di-commit sebelum pindah branch. Semua perintah dijalankan dari terminal di folder proyek.

Contoh untuk pemilik branch `nonamek`:

```powershell
git fetch origin
git switch nonamek
git pull --no-rebase origin nonamek
git merge origin/main
```

Artinya:

1. `git fetch origin`: cek perubahan terbaru di GitHub.
2. `git switch nonamek`: pindah ke branch sendiri.
3. `git pull --no-rebase origin nonamek`: ambil kode terbaru dari branch sendiri.
4. `git merge origin/main`: masukkan kode terbaru dari `main` ke branch sendiri.

Kalau branch kamu `goxic` atau `gyukiii`, ganti setiap tulisan `nonamek` dengan nama branch kamu. Tulisan `origin/main` tetap sama.

Jika `git switch nonamek` gagal karena branch belum ada di komputer, jalankan `git switch --track origin/nonamek`, lalu lanjutkan perintah pull dan merge di atas.

**Khusus Endru yang bekerja di `main`:** gunakan langkah berikut sebagai pengganti contoh di atas:

```powershell
git switch main
git pull --no-rebase origin main
```

### B. Kerjakan fitur

Ubah atau tambahkan kode sesuai tugas. Jalankan aplikasi:

```powershell
php artisan serve
```

Buka aplikasi di browser dan coba fitur yang kamu kerjakan. Pastikan hasilnya sudah sesuai sebelum dikirim ke GitHub.

Kalau ada migration baru dari kelompok, jalankan `php artisan migrate`. Kalau dependensi PHP berubah, jalankan `composer install`.

### C. Simpan pekerjaan ke Git (commit)

Cek dulu file yang berubah:

```powershell
git status
```

Pastikan daftar file tersebut memang perubahan yang ingin kamu kirim. Lalu jalankan:

```powershell
git add .
git commit -m "Tambah fitur laporan karyawan"
```

- `git add .`: pilih semua perubahan dalam folder proyek untuk disimpan.
- `git commit`: simpan perubahan tersebut di Git pada komputer kamu.

Ganti pesan di dalam tanda kutip sesuai pekerjaanmu, misalnya `Perbaiki validasi login`. Jika hanya ingin memilih satu file, gunakan `git add nama-file` sebagai pengganti `git add .`.

File `.env`, `vendor`, dan `node_modules` sudah masuk `.gitignore`, jadi normalnya tidak ikut ditambahkan.

### D. Kirim pekerjaan ke GitHub (push)

Pastikan masih di branch sendiri dengan `git branch --show-current`. Setelah commit, pilih **satu contoh** sesuai branch kamu:

**Untuk `nonamek`:**

```powershell
git pull --no-rebase origin nonamek
git push -u origin nonamek
```

**Untuk `goxic`:**

```powershell
git pull --no-rebase origin goxic
git push -u origin goxic
```

**Untuk `gyukiii`:**

```powershell
git pull --no-rebase origin gyukiii
git push -u origin gyukiii
```

**Khusus Endru di `main`:**

```powershell
git pull --no-rebase origin main
git push -u origin main
```

Pull dulu agar perubahan terbaru dari branch tersebut masuk ke komputer, kemudian push untuk mengirim pekerjaanmu. Kalau muncul konflik, selesaikan lewat panduan di bawah sebelum push.

Setelah berhasil, buka GitHub dan pilih branch kamu untuk melihat hasilnya.

### E. Minta fitur digabungkan ke main

Untuk `nonamek`, `goxic`, dan `gyukiii`, push ke branch sendiri belum membuat fitur masuk ke `main`.

1. Buka repository di GitHub.
2. Pilih menu **Pull requests**, lalu **New pull request**.
3. Pilih `main` pada **base** (tujuan).
4. Pilih branch kamu pada **compare** (asal perubahan).
5. Klik **Create pull request**, lalu tulis fitur yang dikerjakan dan cara mencobanya.
6. Minta Endru mengecek dan menggabungkan perubahan ke `main`.

Setelah digabungkan, anggota lain bisa mengambil fitur terbaru dengan mengulangi langkah A sebelum mengerjakan tugas berikutnya.

### Kalau muncul konflik

Konflik berarti Git menemukan perubahan yang perlu dipilih atau digabungkan secara manual. Jangan lanjut push dulu.

1. Jalankan `git status` untuk melihat file yang konflik.
2. Buka file tersebut di VS Code. Cari bagian bertanda `<<<<<<<`, `=======`, dan `>>>>>>>`.
3. Diskusikan dengan teman yang mengubah bagian itu, lalu simpan kode yang disepakati dan hapus tanda konfliknya.
4. Setelah semua konflik selesai, jalankan:

```powershell
git add .
git commit -m "Selesaikan konflik perubahan kelompok"
```

Coba aplikasi lagi, lalu lanjutkan push sesuai branch kamu pada langkah D. Kalau belum yakin bagian mana yang harus dipakai, minta bantuan kelompok sebelum menghapus kode.
