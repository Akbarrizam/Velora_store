# Velora — Temukan Gaya Terbaikmu

Aplikasi toko online (*e-commerce*) modern berbasis **Laravel 13** dan **Filament 5** dengan antarmuka responsif (*mobile-friendly*), sistem autentikasi terpisah antara pembeli dan admin, alur checkout lengkap dengan kupon diskon, unggah bukti pembayaran, pelacakan pesanan (*live tracking*), serta dasbor admin analitik.

---

## Teknologi Utama

- **Backend:** PHP `^8.3`, Laravel Framework `^13.17`
- **Admin Panel:** Filament `^5.11` (Tema Terang Kustom + Widget Analitik)
- **Autentikasi Pembeli:** Laravel Breeze `^2.4` (Guard terpisah: `web` untuk pembeli, `admin` untuk pengelola)
- **Frontend:** Blade, Tailwind CSS `^4.0`, Alpine.js `^3.4`, Vite `^8.0`
- **Database:** MySQL (Produksi / Laragon) & SQLite `:memory:` (Pengujian)
- **Testing & Formatter:** PHPUnit `^12.5`, Laravel Pint `^1.27`

---

## Fitur Utama

### 1. Halaman Toko & Pembeli (*Storefront*)
- **Katalog Produk Responsif:** Grid 2-kolom di perangkat mobile dan 4-kolom di desktop, dilengkapi *hero carousel*, pencarian, filter kategori, dan halaman detail produk.
- **Keranjang Belanja:** Tambah, ubah jumlah, dan hapus item keranjang untuk pengguna login maupun tamu (*guest*).
- **Checkout & Kupon Diskon:** Pemilihan metode pengiriman (*Bebas Ongkir*, *SiCepat Kilat*, *JNE Reguler*), metode pembayaran (*Transfer Bank Manual*, *QRIS*, *COD*), serta input kode promo dengan validasi *real-time* (persentase atau nominal rupiah).
- **Pembayaran & Unggah Bukti Bayar:** Pembeli dapat mengunggah foto bukti transfer/QRIS (dengan *live preview*) langsung pada halaman rincian pesanan maupun melalui pelacakan tamu.
- **Riwayat & Pelacakan Pesanan:** Dashboard pembeli (`/dashboard`), daftar pesanan dengan filter status (`/pesanan`), serta pelacakan publik menggunakan nomor pesanan dan email (`/lacak-pesanan`).

### 2. Panel Admin (`/admin`)
- **Sesi Terpisah:** Menggunakan auth guard `admin` sehingga sesi admin dan pembeli tidak saling menimpa di browser yang sama.
- **Dasbor Analitik Modern (Tema Terang & Mobile-Friendly):**
  - **Banner Sambutan & Aksi Cepat:** Informasi pesanan menunggu proses beserta pintasan tambah produk dan kelola pesanan.
  - **Kartu Statistik Keuangan (KPI):** Menampilkan **Keuntungan**, **Kerugian**, **Pendapatan Tahun Ini (Bersih)**, dan **Produk Aktif**.
  - **Grafik Batang Keuangan:** Perbandingan bulanan (Jan–Des) untuk Keuntungan, Kerugian, dan Pendapatan Bersih lengkap dengan filter tahun.
  - **Ringkasan Status Pesanan:** Persentase dan *progress bar* untuk setiap tahap pesanan.
  - **Pesanan Terbaru & Aksi Cepat:** Preview bukti pembayaran (*modal image*), tombol *Tandai Lunas*, *Input Resi*, dan *Selesai* langsung dari dasbor.
  - **Peringatan Stok Menipis & Habis:** Mendeteksi produk dengan stok $\le 5$ pcs lengkap dengan tombol cepat *Tambah Stok* (*restock*).
  - **Histori Barang Baru Ditambahkan:** Daftar produk terbaru yang masuk ke katalog.
- **Manajemen Data (CRUD):** Kelola **Pesanan**, **Produk**, **Kategori**, dan **Kupon Diskon** (kode promo, nilai diskon, minimal belanja, kuota pemakaian, serta masa berlaku).

---

## Panduan Instalasi Lokal

1. **Clone repository & masuk ke direktori proyek:**
   ```bash
   git clone <url-repository-anda> toko-online
   cd toko-online
   ```

2. **Install dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi `.env` dan buat *application key*:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database MySQL pada file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

4. **Jalankan migrasi, seeder, dan *storage link*:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset frontend:**
   ```bash
   npm run build
   ```

6. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

## Rute & Akses Utama

| Halaman | URL | Keterangan |
|---|---|---|
| Beranda Toko | `/` | Katalog produk, pencarian, dan kategori |
| Keranjang & Checkout | `/cart`, `/checkout` | Keranjang belanja dan pemakaian kupon |
| Lacak Pesanan Publik | `/lacak-pesanan` | Pelacakan pesanan tamu dengan nomor order & email |
| Login & Dashboard Pembeli | `/login`, `/dashboard`, `/pesanan` | Akun pembeli dan riwayat transaksi |
| Panel Admin | `/admin` (`/admin/login`) | Pengelolaan toko, pesanan, kupon, dan statistik |

**Kredensial Admin Default (Seeder):**
- **Email:** `admin@toko.com`
- **Password:** `password`

---

## Pengujian & Kualitas Kode

Jalankan seluruh pengujian otomatis (*feature & unit tests*):
```bash
php artisan test --compact
```

Jalankan pemeriksaan format kode PHP dengan Laravel Pint:
```bash
vendor/bin/pint
```

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
