# 🎉 Event Management System

> Sistem Manajemen Event Kampus berbasis web dengan role-based access control menggunakan CodeIgniter 4

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.6.1-orange?style=flat-square&logo=codeigniter)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-blue?style=flat-square&logo=mysql)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## 📋 Deskripsi Project

Sistem Manajemen Event adalah aplikasi web yang dirancang untuk mengelola event-event kampus dengan sistem role-based yang membagi akses berdasarkan 3 level pengguna: **Superadmin**, **Admin**, dan **Mahasiswa**. Sistem ini memungkinkan pembuatan event, pendaftaran peserta, verifikasi pembayaran, dan manajemen kapasitas event secara real-time.

## ✨ Fitur Utama

### 🔐 Role-Based Access Control

#### 👑 Superadmin

- ✅ Mengelola seluruh event (create, read, update, delete)
- ✅ Melihat dan mengelola event dari semua admin
- ✅ Verifikasi pendaftaran mahasiswa untuk semua event
- ✅ Filter event berdasarkan creator (superadmin/admin)
- ✅ Dashboard statistik lengkap
- ✅ Manajemen kategori event

#### 👔 Admin

- ✅ Membuat dan mengelola event sendiri
- ✅ Melihat hanya event yang dibuat sendiri
- ✅ Verifikasi pendaftaran untuk event miliknya
- ✅ Dashboard statistik untuk event sendiri
- ✅ Upload banner event
- ✅ Set periode registrasi dan kapasitas

#### 🎓 Mahasiswa

- ✅ Melihat daftar event aktif
- ✅ Mendaftar ke event yang tersedia
- ✅ Upload bukti pembayaran
- ✅ Cek status pendaftaran
- ✅ Download e-ticket setelah diterima
- ✅ Lihat QR code untuk absensi

### 🎨 Fitur Tambahan

- 📊 **Dashboard Interaktif** - Statistik real-time dengan card dan grafik
- 🔍 **Advanced Filtering** - Filter event berdasarkan role dan creator
- 📅 **Event Scheduling** - Manajemen periode registrasi dan pelaksanaan event
- 💳 **Payment Verification** - Upload dan verifikasi bukti pembayaran
- 🎫 **E-Ticket System** - Generate ticket dengan QR code
- 📱 **Responsive Design** - Mobile-friendly interface
- ⏰ **Timezone Support** - Waktu Indonesia Barat (WIB)
- 🔔 **Notification Badge** - Alert untuk pending registrations

## 🛠️ Tech Stack

- **Framework**: CodeIgniter 4.6.1
- **Backend**: PHP 8.1+
- **Database**: MySQL 8.0+ / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Icons**: Font Awesome 5
- **Server**: Apache (XAMPP)

## 📦 Instalasi

### Prerequisites

Pastikan Anda sudah menginstall:

- PHP >= 8.1
- MySQL >= 8.0 atau MariaDB
- Apache Web Server
- Composer
- XAMPP (recommended)

### Langkah Instalasi

1. **Clone Repository**

   ```bash
   git clone https://github.com/Kyz-Riki/Event-Management-System.git
   cd Event-Management-System
   ```

2. **Install Dependencies**

   ```bash
   composer install
   ```

3. **Setup Database**
   - Buat database baru di phpMyAdmin:
     ```sql
     CREATE DATABASE pemweb_db;
     ```
   - Import database schema dan sample data:

     ```bash
     # Import struktur database
     mysql -u root -p pemweb_db < "pemweb_db v2.sql"

     # Import sample data untuk testing (opsional)
     mysql -u root -p pemweb_db < sample_data.sql
     ```

   **Sample data includes**:
   - 4 Admin accounts (1 Superadmin + 3 Admin)
   - 8 Mahasiswa accounts
   - 6 Event categories
   - 8 Sample events (3 by Superadmin, 2 by Admin1, 3 by Admin2)
   - 18 Sample registrations

4. **Configure Environment**

   ```bash
   cp env .env
   ```

   Edit file `.env`:

   ```ini
   CI_ENVIRONMENT = development

   app.baseURL = 'http://localhost:8080/'
   app.appTimezone = 'Asia/Jakarta'

   database.default.hostname = localhost
   database.default.database = pemweb_db
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   ```

5. **Set Permissions (Linux/Mac)**

   ```bash
   chmod -R 777 writable/
   chmod -R 777 public/uploads/
   ```

6. **Run Development Server**

   ```bash
   php spark serve
   ```

   Atau gunakan XAMPP dan akses melalui:

   ```
   http://localhost/event_web/public/
   ```

## 🗂️ Struktur Database

### Tabel Utama

- **`admin`** - Data admin dan superadmin
- **`mahasiswa`** - Data mahasiswa
- **`categories`** - Kategori event
- **`events`** - Data event
- **`registrations`** - Pendaftaran mahasiswa ke event

### Relasi

```
admin (1) ──── (many) events
events (1) ──── (many) registrations
mahasiswa (1) ──── (many) registrations
categories (1) ──── (many) events
```

## 📁 Struktur Folder

```
event_web/
├── app/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardAdmin.php
│   │   │   ├── EventController.php
│   │   │   └── KelolaPesanan.php
│   │   ├── Superadmin/
│   │   │   ├── DashboardSuperadmin.php
│   │   │   ├── EventController.php
│   │   │   └── KelolaPesanan.php
│   │   ├── Mahasiswa/
│   │   │   ├── Dashboard.php
│   │   │   └── Registrasi.php
│   │   ├── Auth.php
│   │   └── Home.php
│   ├── Models/
│   │   ├── AdminModel.php
│   │   ├── MahasiswaModel.php
│   │   ├── EventModel.php
│   │   ├── CategoryModel.php
│   │   └── RegistrationModel.php
│   ├── Views/
│   │   ├── admin/
│   │   ├── superadmin/
│   │   ├── mahasiswa/
│   │   └── auth/
│   ├── Filters/
│   │   ├── AdminFilter.php
│   │   └── AuthSuperadmin.php
│   ├── Helpers/
│   │   └── indonesia_time_helper.php
│   └── Config/
│       ├── Routes.php
│       └── Database.php
├── public/
│   ├── uploads/
│   │   ├── events/
│   │   ├── bukti/
│   │   └── qr/
│   └── assets/
├── writable/
└── vendor/
```

## 🔑 Default Login Credentials

> **Note**: Credentials ini tersedia setelah import `sample_data.sql`

### 👑 Superadmin

```
Email: superadmin@example.com
Password: password123
```

### 👔 Admin Accounts

**Admin 1:**

```
Email: admin1@example.com
Password: password123
```

**Admin 2:**

```
Email: admin2@example.com
Password: password123
```

**Admin 3:**

```
Email: ahmad.hidayat@admin.com
Password: password123
```

### 🎓 Mahasiswa Accounts

**Sample accounts (password: mahasiswa123)**:

- NIM: `2023010001` - Budi Santoso (Teknik Informatika)
- NIM: `2023010002` - Siti Nurhaliza (Sistem Informasi)
- NIM: `2023010003` - Ahmad Fauzi (Teknik Informatika)
- NIM: `2023010004` - Dewi Lestari (Manajemen Informatika)
- NIM: `2023010005` - Rizky Pratama (Teknik Komputer)
- NIM: `2023010006` - Putri Amelia (Sistem Informasi)
- NIM: `2023010007` - Andi Wijaya (Teknik Informatika)
- NIM: `2023010008` - Nurul Hidayah (Manajemen Informatika)

> ⚠️ **PENTING**: Segera ubah password default setelah instalasi untuk keamanan!

## 🎯 Cara Penggunaan

### Untuk Superadmin/Admin

1. **Login** ke sistem menggunakan credentials
2. **Dashboard** akan menampilkan statistik event dan pendaftaran
3. **Buat Event Baru**:
   - Klik "Tambah Event"
   - Isi form (judul, deskripsi, kategori, lokasi, tanggal, kapasitas, harga)
   - Upload banner
   - Set periode registrasi
4. **Kelola Pendaftaran**:
   - Lihat list pendaftaran
   - Verifikasi bukti pembayaran
   - Terima/Tolak pendaftaran
5. **Filter & Search**:
   - Filter berdasarkan role creator
   - Filter berdasarkan admin tertentu

### Untuk Mahasiswa

1. **Login** dengan NIM dan password
2. **Browse Events** yang tersedia
3. **Daftar Event**:
   - Pilih event yang diinginkan
   - Upload bukti pembayaran
   - Submit pendaftaran
4. **Cek Status**:
   - Menu "Status Pendaftaran"
   - Lihat status (pending/diterima/ditolak)
5. **Download Ticket**:
   - Setelah diterima, download e-ticket
   - Gunakan QR code untuk absensi

## 🔧 Konfigurasi Timezone

Sistem sudah dikonfigurasi untuk menggunakan Waktu Indonesia Barat (WIB/GMT+7).

File konfigurasi: `app/Config/App.php`

```php
public string $appTimezone = 'Asia/Jakarta';
```

Helper functions tersedia:

```php
indonesia_time(); // Current time in WIB
format_indonesia_date($datetime); // Format tanggal Indonesia
```

## 🎨 Customization

### Mengubah Tema Warna

Edit file CSS di `public/assets/css/` atau inline styles di view files.

Primary colors:

- Blue: `#1877f2` (Facebook-inspired)
- Success: `#28a745`
- Warning: `#ffc107`
- Danger: `#dc3545`

### Menambah Kategori Event

Akses tabel `categories` di database atau buat CRUD untuk kategori di panel superadmin.

## 📝 API Endpoints (Routes)

### Authentication

- `GET/POST /login` - Login page
- `GET /logout` - Logout

### Admin Routes

- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/events` - List events
- `GET/POST /admin/events/create` - Create event
- `GET/POST /admin/events/edit/{id}` - Edit event
- `GET /admin/events/delete/{id}` - Delete event
- `GET /admin/pesanan` - Manage registrations
- `GET /admin/pesanan/verifikasi/{id}/{status}` - Verify registration

### Superadmin Routes

- `GET /superadmin/dashboard` - Superadmin dashboard
- `GET /superadmin/events` - List all events
- Similar CRUD operations as admin
- Advanced filtering options

### Mahasiswa Routes

- `GET /mahasiswa/dashboard` - Student dashboard
- `GET /mahasiswa/registrasi` - Browse events
- `GET /mahasiswa/registrasi/daftar/{id}` - Register form
- `POST /mahasiswa/registrasi/store` - Submit registration
- `GET /mahasiswa/registrasi/status` - Check status
- `GET /mahasiswa/registrasi/tiket/{id}` - Download ticket

## 🐛 Troubleshooting

### Error: Class not found

```bash
composer dump-autoload
```

### Database connection error

- Periksa credentials di `.env`
- Pastikan MySQL service berjalan
- Cek nama database sudah benar

### Upload file gagal

```bash
chmod -R 777 public/uploads/
```

### Timezone tidak sesuai

- Setting di `app/Config/App.php`
- Restart Apache setelah perubahan

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👥 Authors

- **Riki Ripaldi** - _Initial work_ - [Kyz-Riki](https://github.com/Kyz-Riki)

## 🙏 Acknowledgments

- CodeIgniter 4 Team
- Font Awesome for icons
- All contributors who helped with testing and feedback

---

⭐ **Star this repository if you find it helpful!**

Made with ❤️ using CodeIgniter 4
