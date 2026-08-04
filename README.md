# Futsal Jaya - Sistem Reservasi Lapangan Futsal

Aplikasi web reservasi lapangan futsal berbasis PHP Prosedural dengan MySQL.

## Fitur Utama

### Pelanggan
- 🔐 Register & Login akun
- 📅 Cek ketersediaan jadwal lapangan
- 🏟️ Booking lapangan dengan pilihan jam
- 💳 Upload bukti pembayaran
- 📋 Riwayat reservasi

### Admin
- 📊 Dashboard statistik real-time
- ✅ Verifikasi & konfirmasi pembayaran
- 🗄️ CRUD manajemen data lapangan
- 📈 Laporan rekapitulasi harian & bulanan

## Teknologi

| Komponen | Teknologi |
|----------|-----------|
| Backend | PHP Prosedural |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, JavaScript |
| Font | Inter (Google Fonts) |
| Icons | Material Icons |

## Struktur Folder

```
Program/
├── admin/              # Halaman admin panel
│   ├── dashboard.php
│   ├── reservasi.php
│   ├── master-data.php
│   ├── laporan.php
│   └── ...
├── assets/css/         # Stylesheet
├── config/             # Konfigurasi database
├── database/           # SQL schema
├── functions/          # Modul fungsi prosedural
│   ├── auth.php
│   ├── reservasi.php
│   ├── lapangan.php
│   └── laporan.php
├── proses/             # File pemrosesan form
├── uploads/            # Upload bukti transfer
├── index.php           # Halaman utama
├── login.php           # Login pelanggan
├── register.php        # Registrasi pelanggan
├── jadwal.php          # Jadwal & booking
├── pembayaran.php      # Pembayaran
└── ...
```

## Instalasi

1. **Clone repository:**
   ```bash
   git clone https://github.com/Limitsss147a/ReservasiFutsal.git
   ```

2. **Import database:**
   - Buka phpMyAdmin
   - Import file `database/futsal_jaya.sql`

3. **Konfigurasi database:**
   - Edit `config/database.php` sesuai setting MySQL lokal

4. **Jalankan:**
   - Tempatkan folder di `htdocs` (XAMPP) atau `www` (WAMP)
   - Akses `http://localhost/Program/`

## Akun Default

| Role | Username/Email | Password |
|------|---------------|----------|
| Admin | admin | admin123 |
| Pelanggan | budi@email.com | user123 |

## Penulis

**Angga Adhya Pratama**  
Teknik Informatika - Universitas Komputer Indonesia (UNIKOM)

---
© 2024 Futsal Jaya
