# 🕌 Aplikasi PSB - Pondok Cemerlang Annajach

Aplikasi berbasis web untuk **manajemen data santri dan wali santri** di Pondok Pesantren Cemerlang Annajach.  
Dibangun menggunakan **Laravel 10**, dengan fitur **QR Code untuk identifikasi wali**, serta **manajemen presensi** berbasis pemindaian QR.

---

## 📋 Fitur Utama

- 🔐 **Manajemen User**
  - Login, logout, dan hak akses (Admin & Operator)
- 👨‍🎓 **Data Santri**
  - Tambah, ubah, hapus, dan lihat data santri
- 👪 **Data Wali Santri**
  - Setiap santri memiliki wali (Ayah/Ibu)
  - Otomatis generate **QR Code** untuk masing-masing wali
- 📱 **Scan Kehadiran**
  - Absensi dengan **QR Code scanner**
- 📤 **Import / Export Excel**
  - Import data wali santri dari Excel
  - Unduh template Excel langsung dari sistem
- 📊 **Data Logs**
  - Riwayat aktivitas dan kehadiran wali/santri
- 🎨 **UI Modern**
  - Menggunakan Bootstrap dan DataTables interaktif

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Teknologi |
|-----------|------------|
| Framework Backend | Laravel 10 |
| Template Engine | Blade Template |
| Frontend | Bootstrap 5, jQuery, DataTables |
| Database | MySQL |
| QR Generator | Simple QrCode (Laravel Package) |
| Import/Export | Maatwebsite Excel |
| Autentikasi | Laravel Breeze / Auth Default |

---

## ⚙️ Cara Instalasi

1. **Clone Repositori**
   ```bash
   git clone https://github.com/username/pondok-cemerlang.git
   cd pondok-cemerlang
2. **Instal Dependensi**
   ```bash
   composer install
   npm install && npm run dev
3. **Salin File .env dan Atur Database**
   ```bash
   cp .env.example .env
   php artisan key:generate
4. **Migrasi Database**
   ```bash
   php artisan migrate --seed
5. **Jalankan Server Lokal**
   ```bash
   php artisan serve
6.**Akses di browser**
  ```bash
  http://localhost:8000


