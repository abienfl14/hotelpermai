# 🏨 Hotel Pamulang Permai

Sistem Informasi Reservasi Hotel Berbasis Web menggunakan Laravel dan MySQL.

## 📖 Deskripsi Project

Hotel Pamulang Permai merupakan aplikasi reservasi hotel berbasis web yang dikembangkan untuk mempermudah proses pemesanan kamar, pembayaran, verifikasi transaksi, check-in, check-out, serta pengelolaan data hotel secara terintegrasi.

Sistem ini memiliki tiga jenis pengguna utama yaitu:

* Customer
* Resepsionis
* Admin

Setiap pengguna memiliki hak akses yang berbeda sesuai tugas dan tanggung jawabnya.

---

# ✨ Fitur Utama

## Customer

* Registrasi akun
* Login & Logout
* Melihat daftar tipe kamar
* Melihat detail kamar
* Melakukan booking kamar
* Melihat jumlah kamar tersedia
* Memilih metode pembayaran
* Upload bukti pembayaran
* Melihat riwayat transaksi
* Membatalkan transaksi
* Cetak bukti reservasi

## Resepsionis

* Login sistem
* Melihat daftar transaksi
* Verifikasi pembayaran
* Reject pembayaran
* Check-In customer
* Check-Out customer
* Monitoring status transaksi
* Melihat log aktivitas

## Admin

* Login sistem
* Dashboard Admin
* CRUD Tipe Kamar
* CRUD Kamar
* CRUD Fasilitas Kamar
* CRUD Fasilitas Hotel
* Monitoring transaksi
* Monitoring log aktivitas

---

# 🛠️ Teknologi Yang Digunakan

### Backend

* Laravel
* PHP 8.x

### Frontend

* HTML
* CSS
* Bootstrap
* JavaScript
* jQuery

### Database

* MySQL

### Tools

* Visual Studio Code
* Composer
* XAMPP

---

# 🗄️ Database

Beberapa tabel utama yang digunakan:

* users
* room_types
* rooms
* room_facilities
* hotel_facilities
* transactions
* payments
* customers
* logs

---

# 📋 Alur Sistem

1. Customer melakukan registrasi akun.
2. Customer login ke sistem.
3. Customer memilih tipe kamar.
4. Customer melakukan reservasi.
5. Sistem membuat transaksi.
6. Customer melakukan pembayaran.
7. Customer mengupload bukti pembayaran.
8. Resepsionis melakukan verifikasi.
9. Status transaksi menjadi Verified.
10. Customer datang ke hotel.
11. Resepsionis melakukan Check-In.
12. Setelah masa inap selesai dilakukan Check-Out.
13. Status kamar kembali tersedia.

---

# ⚙️ Cara Instalasi

## Clone Repository

```bash
git clone https://github.com/username/hotel-pamulang-permai.git
```

## Masuk Folder Project

```bash
cd hotel-pamulang-permai
```

## Install Dependency

```bash
composer install
```

## Copy Environment

```bash
cp .env.example .env
```

## Generate Key

```bash
php artisan key:generate
```

## Konfigurasi Database

Edit file `.env`

```env
DB_DATABASE=hotel_pamulang_permai
DB_USERNAME=root
DB_PASSWORD=
```

## Jalankan Migration

```bash
php artisan migrate
```

## Jalankan Seeder

```bash
php artisan db:seed
```

## Menjalankan Server

```bash
php artisan serve
```

Akses:

```text
http://127.0.0.1:8000
```

---

# 🔐 Role Sistem

## Admin

Hak akses:

* Mengelola kamar
* Mengelola tipe kamar
* Mengelola fasilitas hotel
* Melihat log aktivitas

## Resepsionis

Hak akses:

* Verifikasi pembayaran
* Check-In
* Check-Out
* Monitoring transaksi

## Customer

Hak akses:

* Booking kamar
* Pembayaran
* Upload bukti pembayaran
* Melihat transaksi

---

# 📊 Modul Sistem

* Authentication
* Room Management
* Room Type Management
* Hotel Facility Management
* Reservation Management
* Payment Management
* Verification Management
* Check-In Management
* Check-Out Management
* Activity Log Management

---

# 👨‍💻 Developer

Project dibuat sebagai tugas Rekayasa Perangkat Lunak (SDLC) Program Studi Sistem Informasi Universitas Pamulang.

Nama Project:

**Sistem Informasi Reservasi Hotel Pamulang Permai**

Framework:

**Laravel**

Database:

**MySQL**
