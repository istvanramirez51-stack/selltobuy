```markdown
# 🛍️ selltobuy - Marketplace Kampus

Platform jual beli online untuk mahasiswa yang mudah, cepat, dan terpercaya. Dibangun menggunakan Laravel 11 dengan antarmuka modern bergaya **Claymorphism** yang sepenuhnya responsif (Mobile & Desktop).

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

## ✨ Fitur Utama

### Untuk Pembeli (Customer)
- 🛒 **Keranjang Belanja:** Tambah produk ke keranjang dengan notifikasi real-time (AJAX).
- 📦 **Checkout Cepat:** Pilihan checkout langsung (buat pesanan) atau via WhatsApp.
- 🧾 **Struk Digital & Upload Bukti Bayar:** Upload bukti pembayaran langsung di halaman struk.
- 🚚 **Lacak Pesanan:** Status pesanan dan Nomor Resi otomatis muncul jika sudah dikirim.
- ❌ **Batalkan Pesanan:** Bisa membatalkan pesanan jika belum dibayar (stok otomatis kembali).

### Untuk Penjual (Seller)
- 📊 **Dashboard Pendapatan:** Grafik pendapatan 7 hari terakhir dan total uang masuk.
- 🔔 **Notifikasi Pesanan Real-time:** Badge merah muncul otomatis di sidebar saat ada pesanan baru.
- 📦 **Kelola Produk:** CRUD produk lengkap dengan preview foto sebelum upload.
- 🚚 **Manajemen Pesanan:** Verifikasi bukti bayar, proses pesanan, dan input nomor resi.

### Untuk Admin
- 👥 **Manajemen User:** Kelola role (Admin/Seller/Customer) dan hapus user.
- 📦 **Manajemen Produk:** Pantau dan hapus produk yang melanggar aturan.
- 🚩 **Sistem Laporan:** Pembeli bisa melaporkan produk penipuan/scam, admin bisa menyelesaikannya.

## 🎨 Tampilan (UI/UX)
- Desain modern menggunakan **Claymorphism** (bayangan empuk, sudut membulat).
- Navigasi bawah (Bottom Nav) melayang (floating) khusus untuk tampilan Mobile/Android.
- Responsif penuh di berbagai ukuran layar.

## 🛠️ Teknologi yang Digunakan
- **Backend:** Laravel 11 (PHP 8.2+)
- **Frontend:** Blade Templating Engine, Bootstrap 5.3, Bootstrap Icons, Chart.js, AOS (Animate On Scroll).
- **Database:** MySQL / PostgreSQL
- **Arsitektur:** MVC, Eloquent ORM, AJAX Fetch API.

## 🚀 Cara Instalasi (Lokal)

1. **Clone Repository**
   ```bash
   git clone https://github.com/USERNAME_ANDA/sell-and-buy.git
   cd sell-and-buy
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database di `.env`**
   ```env
   DB_DATABASE=sell_and_buy
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan Migrasi & Storage Link**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

6. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Buka `http://localhost:8000` di browser Anda.

## 📄 Lisensi
Proyek ini dibuat untuk tujuan edukasi dan portofolio.
```

---

### 2. Cara Setting File `.env`

File `.env` adalah file rahasia yang mengatur konfigurasi aplikasi Anda. **Jangan pernah meng-upload file ini ke GitHub** (pastikan `.env` ada di dalam file `.gitignore`).

Berikut adalah bagian-bagian penting yang harus Anda ubah di file `.env` (di komputer lokal Anda):

**A. Untuk XAMPP (Lokal):**
Pastikan bagian databasenya seperti ini (sesuaikan dengan nama database di phpMyAdmin Anda):
```env
APP_NAME="selltobuy"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sell_and_buy   # Ganti dengan nama database XAMPP Anda
DB_USERNAME=root           # Default XAMPP
DB_PASSWORD=               # Kosongkan jika XAMPP tidak pakai password
```

**B. Jika Anda ingin mencoba deploy ke cloud (misalnya pakai Supabase tadi):**
Ubah bagian database menjadi PostgreSQL dan masukkan koneksi Supabase:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://link-domain-online-anda.com

DB_CONNECTION=pgsql
DB_HOST=db.ilxalypytlgcvnwrspul.supabase.co  # Host dari Supabase
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=password_supabase_anda  # Password Supabase Anda
```

Silakan ganti isi `README.md` di GitHub Anda, dan pastikan file `.env` di komputer Anda sudah benar! Jika README sudah di-update, jangan lupa jalankan:
```bash
git add .
git commit -m "Update README.md"
git push
```