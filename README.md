# GeoSales — Aplikasi Kunjungan Toko

Aplikasi web berbasis **Laravel 11** untuk memverifikasi kehadiran sales di lokasi toko menggunakan **Geolocation API** dan formula **Haversine**.

---

## Fitur Utama

| Fitur | Keterangan |
|---|---|
| **Manajemen Toko** | CRUD toko dengan barcode 8 karakter, koordinat (lat/lng/accuracy) |
| **Titik Awal** | Update koordinat titik awal toko langsung dari lokasi fisik |
| **Cetak Barcode** | Generate label barcode CODE128 siap cetak (via JsBarcode) |
| **Scan Barcode** | Input barcode manual / scan (input keyboard dari scanner fisik) |
| **Geolokasi Akurat** | `getAccuratePosition()` — watchPosition hingga accuracy ≤ 50m atau timeout 20 detik |
| **Haversine** | Hitung jarak aktual (pusat toko → posisi sales) dalam meter |
| **Threshold Efektif** | `threshold_dasar (300m) + accuracy_toko + accuracy_sales` |
| **Verifikasi** | Terima / tolak kunjungan berdasarkan threshold efektif |
| **Riwayat** | Log semua kunjungan (diterima/ditolak) dengan detail perhitungan |

---

## Persyaratan

- **PHP** ≥ 8.2
- **Composer** ≥ 2.x
- **Database**: SQLite (default, tanpa setup), MySQL, atau PostgreSQL

---

## Instalasi

### 1. Clone / Ekstrak project

```bash
git clone <repo-url> geosales
cd geosales
```

### 2. Install dependensi PHP

```bash
composer install
```

### 3. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

**Untuk SQLite** (paling mudah):
```bash
touch database/database.sqlite
# Pastikan DB_CONNECTION=sqlite di .env
```

**Untuk MySQL**, edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=geosales
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Jalankan migrasi + seeder

```bash
php artisan migrate
php artisan db:seed
```

Seeder akan membuat 5 toko contoh di area Surabaya.

### 5. Jalankan server development

```bash
php artisan serve
```

Buka: **http://localhost:8000**

---

## Struktur Database

### Tabel `lokasi_toko`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `barcode` | VARCHAR(8) PK | Barcode unik toko |
| `nama_toko` | VARCHAR(50) | Nama toko |
| `latitude` | DOUBLE | Koordinat latitude |
| `longitude` | DOUBLE | Koordinat longitude |
| `accuracy` | DOUBLE | Accuracy GPS saat titik diambil (meter) |
| `created_at` / `updated_at` | TIMESTAMP | Auto |

### Tabel `kunjungan`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT PK | Auto increment |
| `barcode_toko` | VARCHAR(8) FK | Referensi ke lokasi_toko |
| `nama_toko` | VARCHAR(50) | Snapshot nama toko saat kunjungan |
| `lat_toko / lng_toko / acc_toko` | DOUBLE | Snapshot koordinat toko |
| `lat_sales / lng_sales / acc_sales` | DOUBLE | Koordinat sales saat kunjungan |
| `jarak_aktual` | DOUBLE | Hasil Haversine (meter) |
| `threshold_efektif` | DOUBLE | 300 + acc_toko + acc_sales |
| `status` | ENUM | `diterima` / `ditolak` |
| `created_at` / `updated_at` | TIMESTAMP | Auto |

---

## Formula Haversine (PHP)

```php
function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $R    = 6371000;
    $dLat = ($lat2 - $lat1) * M_PI / 180;
    $dLng = ($lng2 - $lng1) * M_PI / 180;
    $a    = sin($dLat/2)**2 + cos($lat1*M_PI/180) * cos($lat2*M_PI/180) * sin($dLng/2)**2;
    $c    = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $R * $c;
}
```

---

## Alur Verifikasi Kunjungan

```
Sales tiba di toko
       │
       ▼
[1] Scan barcode toko
       │  → Fetch data toko (lat, lng, accuracy) dari DB
       ▼
[2] Ambil lokasi GPS sales
       │  → getAccuratePosition(50m, 20s)
       │  → lat_sales, lng_sales, acc_sales
       ▼
[3] Hitung jarak Haversine
       │  → jarak_aktual = haversine(lat_toko, lng_toko, lat_sales, lng_sales)
       ▼
[4] Hitung threshold efektif
       │  → threshold_efektif = 300 + acc_toko + acc_sales
       ▼
[5] Bandingkan
       │
       ├─ jarak_aktual ≤ threshold_efektif → DITERIMA ✓
       └─ jarak_aktual >  threshold_efektif → DITOLAK  ✗
       │
       ▼
[6] Simpan log ke tabel kunjungan
```

---

## Route List

| Method | URI | Nama | Keterangan |
|---|---|---|---|
| GET | `/` | — | Redirect ke kunjungan |
| GET | `/toko` | `toko.index` | Daftar + form tambah toko |
| POST | `/toko` | `toko.store` | Simpan toko baru |
| PATCH | `/toko/{barcode}/titik-awal` | `toko.titik-awal` | Update koordinat toko |
| DELETE | `/toko/{barcode}` | `toko.destroy` | Hapus toko |
| GET | `/toko/{barcode}/cetak` | `toko.cetak-barcode` | Halaman cetak barcode |
| GET | `/kunjungan` | `kunjungan.index` | Halaman kunjungan toko |
| GET | `/kunjungan/riwayat` | `kunjungan.riwayat` | JSON riwayat (AJAX) |
| POST | `/kunjungan/verifikasi` | `kunjungan.verifikasi` | Proses verifikasi (AJAX) |
| GET | `/api/toko/{barcode}` | `api.toko.barcode` | JSON data toko (AJAX scan) |

---

## Catatan Teknis

- **HTTPS wajib** di production untuk Geolocation API browser.
- Threshold default 300 m bisa diubah di konstanta `KunjunganController::THRESHOLD`.
- Scanner barcode fisik (USB/Bluetooth) bekerja langsung — input ke field teks lalu otomatis trigger pencarian.
- Halaman cetak barcode menggunakan **JsBarcode** (CODE128), tanpa dependensi server.
