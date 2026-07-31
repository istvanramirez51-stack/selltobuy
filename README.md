<div align="center">

# 🛍️ selltobuy

### *Marketplace Kampus — Jual Beli Cepat, Aman, & Terpercaya*

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

<img src="https://img.shields.io/badge/Status-Production%20Ready-brightgreen?style=flat-square" />
<img src="https://img.shields.io/badge/Mobile%20First-Responsive-blueviolet?style=flat-square&logo=android" />

</div>

---

## 📸 Preview Aplikasi

> *Tampilan modern dengan desain **Claymorphism** yang responsif di semua perangkat.*

| 🖥️ Desktop View | 📱 Mobile View |
|:---:|:---:|
| *Dashboard Seller* | *Bottom Navigation* |
| <img src="https://via.placeholder.com/500x300/FF2D20/FFFFFF?text=Desktop+Preview" width="100%"> | <img src="https://via.placeholder.com/250x500/7952B3/FFFFFF?text=Mobile+Preview" width="60%"> |

---

## ✨ Fitur Unggulan

### 🛒 Untuk Pembeli (Customer)
| Fitur | Deskripsi |
|-------|-----------|
| 🛒 **Keranjang Belanja** | Tambah produk ke keranjang dengan notifikasi real-time via **AJAX** |
| 📦 **Checkout Cepat** | Pilihan checkout langsung (buat pesanan) atau via **WhatsApp** |
| 🧾 **Struk Digital** | Generate struk otomatis + upload bukti pembayaran langsung di halaman struk |
| 🚚 **Lacak Pesanan** | Status pesanan real-time & nomor resi otomatis muncul saat dikirim |
| ❌ **Batalkan Pesanan** | Pembatalan otomatis mengembalikan stok produk ke inventory |
| 🚩 **Laporkan Produk** | Sistem laporan untuk produk penipuan/scam |

### 📊 Untuk Penjual (Seller)
| Fitur | Deskripsi |
|-------|-----------|
| 📈 **Dashboard Pendapatan** | Grafik pendapatan 7 hari terakhir menggunakan **Chart.js** |
| 🔔 **Notifikasi Real-time** | Badge merah otomatis di sidebar saat ada pesanan baru |
| 📦 **Kelola Produk** | CRUD lengkap dengan **preview foto** sebelum upload |
| 🚚 **Manajemen Pesanan** | Verifikasi bukti bayar, proses pesanan, & input nomor resi |
| 📊 **Statistik Toko** | Total produk, total terjual, & rating otomatis |

### 👑 Untuk Admin
| Fitur | Deskripsi |
|-------|-----------|
| 👥 **Manajemen User** | Kelola role (Admin/Seller/Customer) & hapus user |
| 📦 **Manajemen Produk** | Pantau & hapus produk yang melanggar kebijakan |
| 🚩 **Sistem Laporan** | Tinjau & selesaikan laporan dari pembeli |
| 📊 **Overview Platform** | Statistik total user, produk, & transaksi keseluruhan |

---

## 🎨 Desain & UI/UX

```
┌─────────────────────────────────────────────────────────────┐
│  🎨 Claymorphism Design                                     │
│  ├── Soft shadows & rounded corners                         │
│  ├── Floating bottom navigation (Mobile)                    │
│  ├── Smooth animations with AOS.js                          │
│  └── Fully responsive (Mobile → Desktop)                    │
└─────────────────────────────────────────────────────────────┘
```

---

## 🛠️ Tech Stack

### Backend
```
Laravel 11  ──────────────►  PHP Framework
Eloquent ORM  ────────────►  Database Management
Blade Engine  ────────────►  Templating
```

### Frontend
```
Bootstrap 5.3  ───────────►  CSS Framework
Bootstrap Icons  ─────────►  Icon Library
Chart.js  ────────────────►  Data Visualization
AOS.js  ──────────────────►  Scroll Animations
```

### Database & Tools
```
MySQL / PostgreSQL  ──────►  Primary Database
AJAX Fetch API  ──────────►  Asynchronous Requests
```

---

## 🗂️ Struktur Database (Simplified)

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│    users    │────▶│   orders    │◀────│   products  │
├─────────────┤     ├─────────────┤     ├─────────────┤
│ id (PK)     │     │ id (PK)     │     │ id (PK)     │
│ name        │     │ user_id (FK)│     │ seller_id   │
│ email       │     │ product_id  │     │ name        │
│ role        │     │ status      │     │ price       │
│ phone       │     │ total       │     │ stock       │
└─────────────┘     │ proof_image │     │ image       │
                    │ resi_number │     └─────────────┘
                    └─────────────┘
                           │
                           ▼
                    ┌─────────────┐
                    │  reports    │
                    ├─────────────┤
                    │ id (PK)     │
                    │ order_id    │
                    │ reason      │
                    │ status      │
                    └─────────────┘
```

---

## 🚀 Quick Start

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js & NPM (opsional)

### Installation

```bash
# 1. Clone repository
git clone https://github.com/USERNAME_ANDA/sell-and-buy.git
cd sell-and-buy

# 2. Install PHP dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
# DB_DATABASE=sell_and_buy
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Jalankan migrasi & seeding
php artisan migrate
php artisan db:seed

# 6. Link storage
php artisan storage:link

# 7. Jalankan server
php artisan serve
```

> 🌐 Buka `http://localhost:8000` di browser Anda.

---

## ⚙️ Konfigurasi `.env`

### Untuk Development (XAMPP/Lokal)
```env
APP_NAME="selltobuy"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sell_and_buy
DB_USERNAME=root
DB_PASSWORD=
```

### Untuk Production (PostgreSQL/Supabase)
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=pgsql
DB_HOST=db.xxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=password_anda
```

> ⚠️ **PENTING:** Pastikan `.env` sudah ada di `.gitignore` agar tidak ter-upload ke GitHub!

---

## 📱 Responsive Breakpoints

| Breakpoint | Width | Target Device |
|------------|-------|---------------|
| `xs` | < 576px | Mobile Portrait |
| `sm` | ≥ 576px | Mobile Landscape |
| `md` | ≥ 768px | Tablet |
| `lg` | ≥ 992px | Desktop |
| `xl` | ≥ 1200px | Large Desktop |

---

## 🛡️ Security Features

- ✅ **CSRF Protection** — Laravel default
- ✅ **SQL Injection Prevention** — Eloquent ORM Parameter Binding
- ✅ **XSS Protection** — Blade `{{ }}` auto-escape
- ✅ **File Upload Validation** — Type & size checking
- ✅ **Role-based Access Control** — Middleware authorization

---

## 📈 Performance

- ⚡ **Lazy Loading** pada gambar produk
- ⚡ **AJAX Fetch** untuk keranjang & notifikasi (no page reload)
- ⚡ **Database Indexing** pada kolom pencarian
- ⚡ **Asset Caching** dengan Laravel Mix

---

## 🤝 Contributing

Kontribusi sangat diterima! Silakan fork repository ini dan buat Pull Request.

```bash
# Fork & clone
git clone https://github.com/USERNAME_ANDA/sell-and-buy.git

# Buat branch fitur
git checkout -b feature/nama-fitur

# Commit & push
git commit -m "feat: tambah fitur baru"
git push origin feature/nama-fitur
```

---

## 📝 Changelog

### v1.0.0 — Initial Release
- ✅ Sistem autentikasi multi-role (Admin/Seller/Customer)
- ✅ Keranjang belanja dengan AJAX
- ✅ Checkout & upload bukti bayar
- ✅ Dashboard seller dengan Chart.js
- ✅ Sistem laporan produk
- ✅ Desain Claymorphism responsif

---

## 📄 License

```
MIT License

Copyright (c) 2025 selltobuy Team

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.
```

---

<div align="center">

### 🌟 Dibuat oleh Tim selltobuy

[![GitHub](https://img.shields.io/badge/GitHub-100000?style=flat-square&logo=github&logoColor=white)](https://github.com/istvanramirez51-stack)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=flat-square&logo=instagram&logoColor=white)](https://github.com/istvanramirez51-stack)

**⭐ Jangan lupa star repository ini jika bermanfaat!**

</div>
