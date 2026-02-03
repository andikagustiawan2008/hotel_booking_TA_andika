# 🏨 Aplikasi Booking Hotel Online - HotelBook

Aplikasi booking hotel online dengan desain modern seperti Traveloka, dibuat menggunakan PHP dan MySQL.

## 📋 Fitur Utama

### 🔐 Sistem Autentikasi
- **Registrasi** - User membuat akun baru
- **Login** - User login dengan email dan password
- **Logout** - Keluar dari sistem
- **Role Management** - Admin dan Customer

### 🏠 Dashboard User
- **Profil User** - Nama, email, dan informasi pribadi
- **Riwayat Booking** - Daftar semua pemesanan
- **Menu Navigasi** - Cari Hotel, Booking Saya, Pembayaran, Notifikasi
- **Promo & Rekomendasi** - Hotel populer dan penawaran terbaik

### 🔍 Pencarian Hotel
- **Filter Lokasi** - Cari berdasarkan kota atau nama hotel
- **Filter Harga** - Rentang harga yang diinginkan
- **Filter Rating** - Hotel berdasarkan rating
- **Filter Fasilitas** - WiFi, kolam renang, restoran, dll
- **Tanggal Check-in & Check-out** - Pilih tanggal menginap
- **Jumlah Tamu** - Tentukan jumlah kamar dan tamu

### 🏨 Detail Hotel & Kamar
- **Informasi Hotel Lengkap** - Nama, lokasi, deskripsi, rating
- **Galeri Foto** - Foto hotel dan kamar
- **Daftar Fasilitas** - Semua fasilitas yang tersedia
- **Review & Rating** - Ulasan dari tamu sebelumnya
- **Pilihan Kamar** - Berbagai tipe kamar dengan harga berbeda
- **Detail Kamar** - Ukuran, tipe kasur, kapasitas, fasilitas

### 📝 Proses Booking
1. **Pilih Kamar** - User memilih kamar yang diinginkan
2. **Input Tanggal** - Masukkan tanggal check-in dan check-out
3. **Cek Ketersediaan** - Sistem mengecek availability
4. **Data Tamu** - Isi informasi tamu
5. **Review Booking** - Cek detail dan total harga

### 💳 Pembayaran
- **Metode Pembayaran**:
  - Transfer Bank (BCA, Mandiri, BNI, BRI)
  - Virtual Account
  - E-Wallet (GoPay, OVO, Dana)
  - Kartu Kredit/Debit
- **Bukti Transfer** - Upload bukti pembayaran
- **Status Pembayaran** - Pending, Lunas
- **Virtual Account Number** - Untuk transfer otomatis

### 📧 Konfirmasi & Notifikasi
- **Email Konfirmasi** - Detail booking dikirim ke email user
- **Notifikasi Hotel** - Hotel menerima notifikasi reservasi baru
- **Status Booking** - Pending, Confirmed, Completed
- **Voucher Booking** - Kode booking untuk check-in

### ✅ Check-in & Check-out
- **Check-in** - Scan QR code atau tunjukkan voucher
- **Check-out** - Sistem update status menjadi Completed
- **Review Hotel** - User bisa memberikan rating dan review

### 👨‍💼 Panel Admin
- **Dashboard Admin** - Statistik dan overview
- **Manajemen Hotel** - CRUD hotel
- **Manajemen Kamar** - CRUD kamar
- **Manajemen Booking** - Lihat dan kelola semua booking
- **Manajemen Pembayaran** - Verifikasi pembayaran
- **Manajemen User** - Lihat semua user
- **Laporan** - Export data booking dan pembayaran

## 🗄️ Database Schema

### Tabel: hotel
- id_hotel (PK)
- nama
- lokasi
- alamat
- kota
- rating
- deskripsi
- fasilitas
- foto_utama
- foto_galeri
- created_at

### Tabel: kamar
- id_kamar (PK)
- id_hotel (FK)
- jenis_kamar
- harga
- kapasitas
- ukuran
- tipe_kasur
- status (Tersedia/Terisi)
- deskripsi
- fasilitas
- foto
- jumlah_kamar

### Tabel: user
- id_user (PK)
- nama_lengkap
- password
- email (UNIQUE)
- no_telepon
- alamat
- foto_profil
- role (admin/customer)
- created_at

### Tabel: pemesanan
- id_pemesanan (PK)
- id_user (FK)
- id_kamar (FK)
- tanggal_masuk
- tanggal_keluar
- jumlah_kamar
- jumlah_tamu
- total_harga
- jumlah_malam
- status_pemesanan
- catatan
- created_at

### Tabel: pembayaran
- id_pembayaran (PK)
- id_pemesanan (FK)
- metode_pembayaran
- tanggal_pembayaran
- jumlah
- status
- bukti_transfer
- kode_pembayaran
- va_number

### Tabel: review
- id_review (PK, AUTO_INCREMENT)
- id_hotel (FK)
- id_user (FK)
- rating (1-5)
- komentar
- created_at

## 🚀 Cara Instalasi

### 1. Requirements
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache/Nginx Web Server
- XAMPP/WAMPP/LAMPP (untuk development)

### 2. Instalasi Database
```sql
1. Buat database baru: CREATE DATABASE db_hotel;
2. Import file: db_hotel_updated.sql
3. Database akan terisi dengan sample data
```

### 3. Konfigurasi
```php
Edit file: config/database.php
Sesuaikan:
- DB_HOST (default: localhost)
- DB_USER (default: root)
- DB_PASS (default: '')
- DB_NAME (default: db_hotel)
- SITE_URL (sesuaikan dengan URL lokal Anda)
```

### 4. Struktur Folder
```
hotel_booking/
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   └── images/
├── pages/
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── search.php
│   ├── hotel_detail.php
│   ├── booking.php
│   ├── payment.php
│   ├── my_bookings.php
│   └── logout.php
├── admin/
│   ├── dashboard.php
│   ├── hotels.php
│   ├── rooms.php
│   ├── bookings.php
│   └── payments.php
└── index.php
```

### 5. Jalankan Aplikasi
1. Copy folder `hotel_booking` ke folder `htdocs` (XAMPP) atau `www` (WAMP)
2. Start Apache dan MySQL
3. Buka browser: `http://localhost/hotel_booking`

## 👤 User Default

### Admin
- Email: admin@hotelbook.com
- Password: password (hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi)

### Customer
- Email: john.doe@email.com
- Password: password

## 🎨 Desain & UI

### Color Palette
- Primary: #0064D2 (Biru Traveloka)
- Secondary: #FF5A00 (Orange)
- Success: #00B14F
- Danger: #FF424F
- Dark: #1A1A1A
- Gray: #687176

### Font
- Plus Jakarta Sans (Google Fonts)

### Design Features
- Modern & Clean
- Responsive Design
- Smooth Animations
- Card-based Layout
- Gradient Backgrounds
- Interactive Components

## 📱 Fitur Responsive
- ✅ Desktop (1280px+)
- ✅ Tablet (768px - 1279px)
- ✅ Mobile (< 768px)

## 🔒 Keamanan
- Password hashing menggunakan PHP password_hash()
- SQL Injection protection dengan mysqli_real_escape_string()
- XSS protection dengan htmlspecialchars()
- Session management untuk autentikasi
- Input validation dan sanitization

## 📊 Sample Data
Database sudah terisi dengan:
- 4 Hotel (Bandung)
- 8 Tipe Kamar
- 3 User (1 Admin, 2 Customer)
- 2 Booking
- 2 Pembayaran
- 3 Review

## 🛠️ Teknologi
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Design**: Custom CSS (Traveloka-inspired)
- **Font**: Google Fonts (Plus Jakarta Sans)

## 📝 To-Do / Future Features
- [ ] Email notifications
- [ ] SMS notifications
- [ ] Payment gateway integration
- [ ] Multi-language support
- [ ] Mobile app (Android/iOS)
- [ ] Advanced search filters
- [ ] Map integration
- [ ] Loyalty program
- [ ] Promo codes
- [ ] Chat support

## 👨‍💻 Developer
- Design inspired by Traveloka
- Built with ❤️ using PHP & MySQL

## 📄 License
Free to use for educational purposes

---

**Selamat mencoba! 🎉**
