# MielleLsp

**MielleLsp** adalah aplikasi web untuk **Lembaga Sertifikasi Profesi (LSP) Mielle** yang dibangun menggunakan **CodeIgniter 4**.

Aplikasi ini menyediakan pengelolaan produk, transaksi, dashboard, dan laporan dalam satu sistem.

## ✨ Fitur

- 📊 **Dashboard**
  - Halaman utama aplikasi
  - Ringkasan data sistem

- 📦 **Manajemen Produk**
  - Menampilkan daftar produk
  - Menambahkan produk
  - Mengubah data produk
  - Menghapus produk
  - Pengelolaan harga dan stok
  - Kode produk unik

- 🛒 **Transaksi**
  - Menampilkan transaksi
  - Membuat transaksi baru
  - Menghitung total harga transaksi
  - Mengurangi stok berdasarkan transaksi

- 📑 **Laporan**
  - Menampilkan laporan produk
  - Mencetak laporan produk

## 🛠️ Teknologi

| Teknologi | Versi |
|---|---|
| PHP | `8.2+` |
| CodeIgniter | `4.7+` |
| MariaDB / MySQL | `10.4+ / kompatibel` |
| Composer | Latest |
| PHPUnit | `10.5+` |

Konfigurasi dependensi utama dapat dilihat pada `composer.json`.

## 📁 Struktur Project

```text
MielleLsp/
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Database/
│   ├── Models/
│   └── Views/
├── builds/
├── mielle/
├── public/
├── tests/
├── writable/
├── db.sql
├── composer.json
├── composer.lock
├── env
├── phpunit.dist.xml
├── preload.php
└── README.md
```

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/cinnammore/MielleLsp.git
cd MielleLsp
```

### 2. Install Dependency

Pastikan **PHP** dan **Composer** sudah terpasang.

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file environment:

```bash
cp env .env
```

Pada Windows, bisa menggunakan:

```cmd
copy env .env
```

Kemudian sesuaikan konfigurasi aplikasi dan database pada `.env`.

Contoh konfigurasi database:

```ini
database.default.hostname = localhost
database.default.database = miellelsp
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

> Sesuaikan username, password, hostname, dan port dengan konfigurasi database lokal.

### 4. Membuat Database

Repository menyediakan file `db.sql` yang berisi struktur database `miellelsp`, termasuk tabel `produk` dan `transaksi`.

Import file tersebut menggunakan MySQL/MariaDB:

```bash
mysql -u root -p < db.sql
```

Atau import `db.sql` melalui **phpMyAdmin**.

Database yang digunakan:

```text
miellelsp
```

Struktur utama:

```text
produk
├── id_produk
├── kode_produk
├── nama_produk
├── harga
├── stok
├── created_at
└── updated_at

transaksi
├── id_transaksi
├── id_produk
├── jumlah
├── total_harga
├── created_at
└── updated_at
```

### 5. Jalankan Development Server

Gunakan:

```bash
php spark serve
```

Secara default aplikasi dapat diakses melalui:

```text
http://localhost:8080
```

## 🧭 Routing

Beberapa endpoint utama aplikasi:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/` | Dashboard |
| GET | `/produk` | Daftar produk |
| GET | `/produk/create` | Form tambah produk |
| POST | `/produk/save` | Menyimpan produk |
| GET | `/produk/edit/:id` | Form edit produk |
| POST | `/produk/update/:id` | Memperbarui produk |
| DELETE | `/produk/:id` | Menghapus produk |
| GET | `/transaksi` | Daftar transaksi |
| GET | `/transaksi/create` | Form transaksi |
| POST | `/transaksi/save` | Menyimpan transaksi |
| GET | `/laporan` | Halaman laporan |
| GET | `/laporan/cetak_produk` | Mencetak laporan produk |

Routing tersebut didefinisikan pada `app/Config/Routes.php`.

## 🧪 Testing

Project menggunakan **PHPUnit** untuk testing.

Jalankan:

```bash
composer test
```

atau:

```bash
vendor/bin/phpunit
```

## 🔧 Development

Untuk menjalankan aplikasi selama proses development:

```bash
php spark serve
```

Untuk melihat seluruh command CodeIgniter:

```bash
php spark
```

## 📌 Catatan

Project ini menggunakan CodeIgniter 4 sebagai framework utama. Dependency framework dan versi PHP minimum ditentukan melalui `composer.json`.

Database menggunakan karakter `utf8mb4` dan engine `InnoDB` pada schema yang disediakan di `db.sql`.

## 📄 License

Project ini menggunakan **MIT License**.

Lihat file [`LICENSE`](LICENSE) untuk informasi selengkapnya.

---

Made with ❤️ by **cinnammore**
