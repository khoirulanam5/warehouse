# 📦 Warehouse Inventory System

Sistem ini merupakan aplikasi manajemen **inventaris gudang** berbasis web yang dibangun menggunakan **Laravel 12** dan **Bootstrap 5**.  
Tujuannya untuk membantu pengelolaan stok barang, pencatatan transaksi masuk/keluar, serta pelacakan posisi barang di gudang secara efisien dan terstruktur.

---

## 🚀 Fitur Utama

### 🧾 Manajemen Data
- CRUD Data Barang (kode, nama, kategori, satuan, stok minimum, lokasi rak)
- CRUD Kategori Barang
- CRUD Supplier dan Customer
- CRUP Barang Masuk
- CRUD Barang Keluar

### 📥 Transaksi Barang
- Pencatatan Barang Masuk (dari petugas)
- Pencatatan Barang Keluar (ke admin)
- Update otomatis stok barang

### 📊 Laporan & Monitoring
- Laporan Barang Masuk dan Keluar (berdasarkan periode tanggal)
- Laporan Stok Barang saat ini
- Export laporan ke **PDF**

### 👥 Manajemen Pengguna & Hak Akses
- Role-based Access (Admin, Petugas, Pimpinan)
- Login & Logout menggunakan sistem autentikasi Laravel
- Log aktivitas pengguna

### 🔍 Fitur Tambahan
- Pencarian dan filter data (Ajax Search)
- Dashboard ringkasan stok dan transaksi
- Notifikasi stok menipis
- Responsive UI dengan Bootstrap 5

---

## 🛠️ Teknologi yang Digunakan

| Kategori | Teknologi |
|-----------|------------|
| Framework Backend | [Laravel 12](https://laravel.com) |
| Frontend | [Bootstrap 5](https://getbootstrap.com) + jQuery |
| Database | MySQL |
| Template Engine | Blade Template |
| Authentication | Laravel Sanctum |
| Export File | PDF |
| Icon & UI | FontAwesome, Bootstrap Icons |

---

## ⚙️ Instalasi dan Konfigurasi

### 1️⃣ Clone Repository
```bash
git clone https://github.com/khoirulanam5/warehouse-inventory.git
cd warehouse-inventory
