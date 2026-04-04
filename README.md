# PERSISTEN (Platform Pembelajaran UTBK Berbasis Website) v1.0

![Build Status](https://img.shields.io/badge/build-passing-brightgreen)
![Version](https://img.shields.io/badge/version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php)
![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel)
![Tampilan Dashboard](/public/images/dashboard-admin.png)
![Tampilan Dashboard](/public/images/manajemen-user.png)
![Tampilan Dashboard](/public/images/manajemen-streak.png)
![Tampilan Dashboard](/public/images/manajemen-kuis.png)
![Tampilan Dashboard](/public/images/manajemen-latihan.png)
![Tampilan Dashboard](/public/images/manajemen-tryout.png)
![Tampilan Dashboard](/public/images/manajemen-video.png)
![Tampilan Dashboard](/public/images/manajemen-minatbakat.png)
![Tampilan Dashboard](/public/images/manajemen-peluangptn.png)
![Tampilan Dashboard](/public/images/monitoring-laporan.png)

**PERSISTEN** adalah platform pembelajaran UTBK berbasis website yang dirancang untuk membantu siswa menjaga konsistensi belajar melalui sistem monitoring progres, gamifikasi (XP & streak), serta evaluasi berbasis tryout yang terstruktur.

Dikembangkan oleh **SUPERNOVA (Muhammad Riki, Rizki Aditya, Dandan Darmawan)** sebagai bagian dari **Uji Kompetensi Keahlian (UKK) RPL 2026 - SMK Budi Bakti Ciwidey**.

---

## Fitur Utama (Core Features)

- [x] **Multi-Role Authentication**
    - Admin (akses penuh)
    - Peserta (akses fitur pembelajaran)

- [x] **Manajemen Data Master (Admin)**
    - Kuis
    - Latihan Soal
    - Tryout
    - Streak
    - Minat Bakat (RIASEC)
    - Video Pembelajaran
    - Peluang PTN
    - User Management
    - Log Aktivitas Admin

- [x] **Sistem Tryout UTBK**
    - 7 Subtes SNBT
    - Penilaian otomatis
    - Leaderboard (peringkat)
    - Pembahasan soal
    - Export hasil ke PDF

- [x] **Gamifikasi (Streak & XP System)**
    - Streak harian (konsistensi belajar)
    - Maksimal 140 XP/hari
    - Leveling system (200 XP naik level)
    - Evolusi karakter (Pet Evolution)
    - Reset streak jika tidak aktif 5 hari
    - Fitur recovery streak (1x/bulan)

- [x] **Fitur Pembelajaran Lengkap**
    - Kuis harian
    - Latihan soal
    - Tryout berkala
    - Tes Minat Bakat (RIASEC)
    - Video pembelajaran
    - Peluang PTN

---

## Teknologi yang Digunakan (Tech Stack)

- **Backend:** Laravel 12 (PHP 8.4)
- **Frontend:** Tailwind CSS
- **Database:** MySQL / MariaDB
- **Web Server:** Apache (XAMPP v3.3.0)

---

## Persyaratan Sistem (Prerequisites)

Pastikan perangkat Anda telah memenuhi kebutuhan berikut:

- Sistem Operasi: Windows 10 / 11
- XAMPP v3.3.0 atau lebih baru
- PHP 8.4
- Composer v2.8 (untuk Laravel)
- Browser: Google Chrome / Microsoft Edge (versi terbaru)

---

## Panduan Instalasi (Installation Guide)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di localhost:

### 1. Clone / Copy Repository

Pindahkan folder proyek ke direktori:
C:\xampp\htdocs\PERSISTEN

---

### 2. Menjalankan Server

Buka **XAMPP Control Panel**, lalu aktifkan:

- Apache
- MySQL

---

### 3. Setup Database

Buka browser dan akses:
http://localhost/phpmyadmin

Lalu:

- Buat database baru dengan nama:
  dbpersisten

- Import file:
  dbpersisten.sql

---

### 4. Konfigurasi Environment (Laravel)

Salin file `.env.example` menjadi `.env`:

``bash
cp .env.example .env

Sesuaikan konfigurasi database:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dbpersisten
DB_USERNAME=root
DB_PASSWORD=

### 5. Install Dependencies

Jalankan perintah berikut di terminal/CMD:
composer install
php artisan key:generate

### 6. Jalankan Aplikasi

``bash
php artisan serve

Akses aplikasi melalui:
http://localhost:8000

---

### Akses Login Default :

- Admin
  Email: admin@gmail.com
  Password: admin123

- Peserta
  Email: peserta@gmail.com
  Password: peserta123

---

## Panduan Penggunaan Singkat

### Admin

- Login ke sistem menggunakan akun admin
- Kelola data master (Tryout, Kuis, User, dll)
- Input soal secara manual atau melalui import Excel
- Publikasikan soal agar dapat diakses peserta

### Peserta

- Registrasi akun / Login
- Pilih fitur (Kuis, Latihan, Tryout, dll)
- Kerjakan soal sesuai waktu yang ditentukan
- Lihat skor, ranking (leaderboard), dan pembahasan
- Download hasil dalam bentuk PDF sebagai evaluasi

---

## Troubleshooting

### Error: Database Connection Failed

**Penyebab:** MySQL belum aktif  
**Solusi:** Jalankan MySQL melalui XAMPP Control Panel hingga status _Running_

### Lupa Password Admin

**Solusi:** Hubungi admin lain untuk melakukan reset password secara manual

---

## Catatan Sistem

- Aktivitas hanya dihitung **1x per hari per jenis**
- Maksimal XP yang bisa diperoleh: **140 XP/hari**
- Streak akan hangus jika tidak aktif selama **5 hari berturut-turut**
- Fitur recovery streak hanya dapat digunakan **1x per bulan**
- Setiap **200 XP** akan menaikkan level akun peserta

---

## Developer

**SUPERNOVA Team**

- Muhammad Riki
- Rizki Aditya
- Dandan Darmawan

---

## Lisensi

Project ini dibuat untuk keperluan edukasi dan pemenuhan **UKK RPL 2026**.
