# 🔍 FindIt — Lost and Found UNEJ

FindIt merupakan aplikasi berbasis web untuk mengelola informasi barang hilang dan ditemukan di lingkungan Universitas Jember (UNEJ). Sistem ini membantu mahasiswa dan petugas dalam proses pelaporan kehilangan, pencatatan barang temuan, pengajuan klaim, hingga serah terima barang.

## 👥 Tim Pengembang

**Kelompok F6 — Pemrograman Berbasis Website**

| Nama | NIM | Modul |
|---|---|---|
| Augesta Yardha Husna | 252410103077 | Autentikasi, Pengguna & Kategori |
| Rizal Lazuardi | 252410103045 | Landing Page & Barang Temuan |
| Mohamad Febri Pratama | 252410103039 | Laporan Kehilangan & Dashboard |
| Felix Jericho Moniaga | 252410103014 | Klaim, Verifikasi & Report |

## 🛠️ Teknologi

- PHP 8.4
- Laravel
- PostgreSQL
- Laravel Blade
- CSS / JavaScript
- WhatsApp Click-to-Chat

## ✨ Fitur

- Katalog barang temuan dan laporan kehilangan.
- Registrasi dan login mahasiswa.
- Pengelolaan laporan kehilangan.
- Pengelolaan barang temuan oleh petugas.
- Pengajuan dan verifikasi klaim.
- Proses serah terima barang.
- Dashboard statistik petugas.
- Cetak dan ekspor laporan.
- Integrasi WhatsApp.

## 🚀 Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone <URL_REPOSITORY>
cd findit
```

### 2. Install Dependency

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

**Windows:**
```powershell
Copy-Item .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=findit
DB_USERNAME="username_kamu"
DB_PASSWORD="password_kamu"
```

Sesuaikan username dan password dengan konfigurasi MySQL di perangkat masing-masing.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

```bash
php artisan migrate --seed
```

### 6. Konfigurasi Storage

```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi

Jalankan frontend:

```bash
npm run dev
```

Buka terminal baru, kemudian jalankan Laravel:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

## 📌 Catatan

Pastikan PHP, Composer, Node.js, dan PostgreSQL sudah terinstal sebelum menjalankan aplikasi.

Jangan mengunggah file `.env` ke repository karena berisi konfigurasi dan kredensial pribadi.

---

**FindIt — Universitas Jember**

Proyek Akhir Semester Pemrograman Berbasis Website.
