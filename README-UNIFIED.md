# SIPEMA UNIFIED - Sistem Pengaduan Mahasiswa

Project ini adalah hasil penggabungan dari dua project Laravel:
- **sipema**: Frontend dengan Blade templates
- **sipema-b**: Backend API dengan Laravel Sanctum

## Fitur yang Tersedia

### Frontend (Blade Templates)
- Dashboard untuk Mahasiswa, Admin, dan Kajur
- Halaman pengaduan mahasiswa
- Halaman profil dan manajemen password
- Halaman laporan untuk admin dan kajur

### Backend API (Laravel Sanctum)
- Authentication dengan token
- CRUD pengaduan
- Role-based access control (Mahasiswa, Admin, Kajur)
- Export PDF untuk laporan

## Struktur Project

```
sipema-unified/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                    # API Controllers
│   │   │   │   ├── Admin/              # Admin API endpoints
│   │   │   │   ├── Kajur/              # Kajur API endpoints
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── PengaduanController.php
│   │   │   │   └── ProfileController.php
│   │   │   ├── Auth/                   # Authentication controllers
│   │   │   ├── Kajur/                  # Kajur controllers (Blade)
│   │   │   ├── Mahasiswa/              # Mahasiswa controllers (Blade)
│   │   │   └── Controller.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php      # Role-based access control
│   └── Models/
│       ├── User.php                    # User model dengan role
│       └── Pengaduan.php               # Pengaduan model
├── database/
│   └── migrations/                     # Database migrations
├── resources/
│   └── views/                          # Blade templates
│       ├── admin/                      # Admin views
│       ├── kajur/                      # Kajur views
│       ├── mahasiswa/                  # Mahasiswa views
│       └── auth/                       # Authentication views
└── routes/
    ├── web.php                         # Web routes (Blade)
    └── api.php                         # API routes
```

## Setup dan Instalasi

1. **Clone atau copy project**
   ```bash
   cd sipema-unified
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Setup database**
   - Edit file `.env` dan sesuaikan konfigurasi database
   ```bash
   php artisan migrate
   ```

5. **Jalankan server**
   ```bash
   php artisan serve
   npm run dev
   ```

## Cara Penggunaan

### Frontend (Web Interface)
- Akses `http://localhost:8000` untuk halaman utama
- Login sebagai mahasiswa, admin, atau kajur
- Gunakan interface Blade untuk navigasi

### Backend API
- Base URL: `http://localhost:8000/api`
- Authentication menggunakan Laravel Sanctum
- Semua request API memerlukan token (kecuali login)

#### Endpoint Authentication
```bash
POST /api/login
{
    "email": "user@example.com",
    "password": "password"
}
```

#### Endpoint Pengaduan (Mahasiswa)
```bash
GET    /api/pengaduan              # List pengaduan
POST   /api/pengaduan              # Buat pengaduan baru
GET    /api/pengaduan/{id}         # Detail pengaduan
PUT    /api/pengaduan/{id}         # Update pengaduan
DELETE /api/pengaduan/{id}         # Hapus pengaduan
```

#### Endpoint Admin
```bash
GET    /api/admin/pengaduan        # List semua pengaduan
PUT    /api/admin/pengaduan/{id}   # Update status pengaduan
GET    /api/admin/dashboard        # Dashboard admin
GET    /api/admin/users            # List users
POST   /api/admin/users            # Tambah user
```

#### Endpoint Kajur
```bash
GET    /api/kajur/dashboard        # Dashboard kajur
GET    /api/kajur/pengaduan        # List pengaduan
GET    /api/kajur/pengaduan/{id}   # Detail pengaduan
GET    /api/kajur/pengaduan-download # Download laporan PDF
```

## Role dan Permission

### Mahasiswa
- Membuat, melihat, mengupdate, dan menghapus pengaduan sendiri
- Mengupdate profil dan password

### Admin
- Melihat semua pengaduan
- Mengupdate status pengaduan
- Mengelola users
- Export laporan

### Kajur
- Melihat pengaduan berdasarkan prodi
- Export laporan PDF
- Dashboard dengan statistik

## Database Schema

### Users Table
- `id` - Primary key
- `name` - Nama lengkap
- `email` - Email (unique)
- `password` - Password (hashed)
- `role` - Role user (mahasiswa, admin, kajur)
- `jabatan` - Jabatan (untuk admin/kajur)
- `username` - Username (optional)

### Pengaduans Table
- `id` - Primary key
- `user_id` - Foreign key ke users
- `judul` - Judul pengaduan
- `isi` - Isi pengaduan
- `tujuan` - Tujuan pengaduan
- `prodi` - Program studi
- `bukti` - File bukti (path)
- `status` - Status (menunggu, diproses, selesai)
- `tanggapan` - Tanggapan dari admin/kajur

## Dependencies

### PHP Packages
- `laravel/framework` - Laravel framework
- `laravel/sanctum` - API authentication
- `laravel/ui` - UI scaffolding
- `barryvdh/laravel-dompdf` - PDF generation

### Node Packages
- `vite` - Build tool
- `tailwindcss` - CSS framework

## Troubleshooting

### Masalah Namespace
Jika ada error namespace, pastikan:
1. Folder controller menggunakan PascalCase (Kajur, Mahasiswa)
2. Namespace di file controller sesuai dengan struktur folder

### Masalah Database
1. Pastikan database sudah dibuat
2. Jalankan `php artisan migrate:fresh` jika perlu reset
3. Periksa konfigurasi database di `.env`

### Masalah Authentication
1. Pastikan Sanctum sudah terinstall dan dikonfigurasi
2. Periksa middleware di `bootstrap/app.php`
3. Pastikan token dikirim dengan header `Authorization: Bearer {token}`

## Pengembangan Selanjutnya

1. **Integrasi Frontend-Backend**
   - Hubungkan Blade templates dengan API
   - Implementasi AJAX untuk interaksi real-time

2. **Fitur Tambahan**
   - Notifikasi email
   - Upload file bukti
   - Dashboard dengan grafik
   - Export Excel

3. **Security**
   - Rate limiting
   - Input validation yang lebih ketat
   - Audit log

4. **Testing**
   - Unit tests
   - Feature tests
   - API tests 