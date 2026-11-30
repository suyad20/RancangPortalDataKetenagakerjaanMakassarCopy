# Portal Data Ketenagakerjaan & Layanan Penempatan — Bidang Penta Disnaker Kota Makassar

Sistem informasi pelaporan ketenagakerjaan, bursa lowongan kerja, penempatan tenaga kerja (AKL, AKAD, AKAN/PMI, AKSUS), serta pemantauan Bursa Kerja Khusus (BKK) untuk **Bidang Penempatan Tenaga Kerja dan Perluasan Kesempatan Kerja (Penta), Dinas Ketenagakerjaan Kota Makassar**.

> **Catatan Penamaan & HAKI:** Branch pengembangan aktif berada di `laravel-sksu`. Penyesuaian nama resmi aplikasi pengganti label *SKSU* sedang disiapkan sebelum proses pendaftaran Hak Kekayaan Intelektual (HAKI).

---

## Teknologi yang Digunakan

- **Backend:** Laravel (PHP 8.2+)
- **Frontend:** Blade Template, Tailwind CSS, Alpine.js, Chart.js
- **Database:** MySQL 8.x (via Laragon)
- **Bundler:** Vite & NPM

---

## Prasyarat Lingkungan (Local Setup)

Pastikan perangkat sudah terpasang:
1. **Laragon** (Apache + MySQL aktif)
2. **PHP** >= 8.2 & **Composer**
3. **Node.js** & **NPM**
4. **Git**

---

## Panduan Instalasi untuk Anggota Tim

### 1. Clone Repositori & Pindah ke Branch Kerja
```bash
git clone [https://github.com/suyad20/RancangPortalDataKetenagakerjaanMakassarCopy.git](https://github.com/suyad20/RancangPortalDataKetenagakerjaanMakassarCopy.git)
cd RancangPortalDataKetenagakerjaanMakassarCopy
git checkout laravel-sksu
git pull origin laravel-sksu


2. Install Dependency PHP & Frontend



Bash
composer install
npm install
npm run build


3. Konfigurasi File .env
Salin file .env.example menjadi .env, lalu generate application key:



Bash
cp .env.example .env
php artisan key:generate


Pastikan pengaturan database di dalam .env sesuai dengan MySQL Laragon:



Code snippet
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sksu_makassar
DB_USERNAME=root
DB_PASSWORD=


4. Setup Database (Pilih Salah Satu Cara)
Cara A — Import File SQL (Direkomendasikan, Data & Akun Langsung Lengkap)
Nyalakan Apache dan MySQL di Laragon.
Buka phpMyAdmin (http://localhost/phpmyadmin).
Klik New / Baru, buat database bernama sksu_makassar (Collation: utf8mb4_unicode_ci), lalu klik nama database sksu_makassar hingga terpilih.
Masuk ke tab Import → pilih file database/sksu_makassar.sql → klik Import / Go.
Cara B — Lewat Artisan Migration & Seeder
Jika sudah membuat database kosong sksu_makassar di phpMyAdmin/HeidiSQL, jalankan:



Bash
php artisan migrate:fresh --seed --seeder=RealData2026Seeder


(Catatan: Jika memakai Cara B, pastikan tabel users juga sudah terisi akun admin).
5. Jalankan Aplikasi
Buka melalui Virtual Host Laragon (misal http://sksu-makassar.test) atau jalankan server lokal:



Bash
php artisan serve


Akses di browser melalui http://127.0.0.1:8000.
Akun Login Dashboard (/monitoring)
Gunakan akun berikut untuk mengakses halaman verifikasi dan monitoring Bidang Penta (tersedia otomatis jika menggunakan database/sksu_makassar.sql):
Role
Email
Hak Akses
Super Admin
superadmin@disnaker.makassarkota.go.id
Verifikasi laporan, revisi, export CSV, cetak, dan persetujuan perubahan data profil NIB
Admin Penta
verifikator@disnaker.makassarkota.go.id
Verifikasi laporan masuk, catatan revisi, export CSV, dan cetak laporan

(Untuk password default, Admin itu penta123 trus Super Admin itu admin123).
Fitur Utama Sistem
Formulir Pelaporan Terpadu & Auto-Fill NIB: Pencarian otomatis profil perusahaan/lembaga berdasarkan NIB/Nomor Tanda Daftar sehingga pelapor tidak perlu mengetik ulang data induk.
Multi-Kategori Laporan Bidang Penta:
Pelaporan Tenaga Kerja Perusahaan (Lokal, TKA, Disabilitas)
Lowongan Kerja Multi-Posisi (rincian per jabatan, gender, pendidikan, dan inklusi disabilitas)
Penempatan Dalam Negeri (AKL & AKAD) dengan dropdown wilayah bertingkat (Provinsi → Kabupaten/Kota → Kecamatan → Kelurahan)
Penempatan Luar Negeri / PMI (AKAN) lengkap dengan Negara Tujuan, Skema Program (G to G, SSW, P to P, dll.), Nama P3MI, dan Kategori Sektor
Penempatan Inklusi Disabilitas (AKSUS)
Laporan Alumni & 8 Instrumen Pemantauan BKK
Dashboard Monitoring & Analitik 2026 (/monitoring):
Grafik perbandingan lowongan vs realisasi penempatan, sebaran jalur penempatan, 7 saluran layanan IPK (Visit Perusahaan, Job Fair, Walk-in Interview, BKK, CPMI/P3MI, SiapKerja, Koperasi/UMKM), dan statistik sektor usaha.
Panel pencarian data rekap 58 Sektor & 216 Jabatan (Jan–Sept 2026).
Alur verifikasi status (Menunggu, Terverifikasi, Perlu Revisi), modal detail laporan, Export CSV (Excel), dan Cetak Laporan.
Aturan Git Tim
Selalu bekerja di branch laravel-sksu (jangan push ke main karena main menyimpan arsip prototipe awal).
Biasakan git pull origin laravel-sksu sebelum mulai ngoding agar tidak terjadi konflik file.
Jangan pernah menghapus .env dari .gitignore atau meng-upload file .env ke GitHub.

Kalau sudah selesai atau ada kalian tambahkan terus mau kalian push ke Github
Masukkan ini di terminal

git add .
git commit -m "apa yang kalian tambahkan atau ubah"
git push origin laravel-sksu


