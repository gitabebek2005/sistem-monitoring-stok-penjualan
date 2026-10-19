# Sistem Monitoring Stok dan Penjualan Real-Time Berbasis Web

## Tentang Proyek

Sistem Monitoring Stok dan Penjualan Real-Time Berbasis Web merupakan aplikasi yang dikembangkan untuk membantu pengelolaan dan pemantauan stok barang serta transaksi penjualan di PT. Netsolutions Infonet.

Proyek ini menggunakan Laravel sebagai framework aplikasi web dan MySQL sebagai basis data. Pada tahap Capstone Project, NEXORA TEAM melanjutkan pengembangan aplikasi dengan merencanakan implementasi algoritma Teunter-Syntetos-Babai (TSB) untuk mendukung prediksi kebutuhan restok berdasarkan data historis penjualan.

## Tim Pengembang

**NEXORA TEAM — Software Engineering (SE)**

- Brigita Juniati Mendrofa — Database
- Nayla Raina Nazhirah — Frontend
- Muhammad Zidhan Fadillah — Backend

## Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- HTML, CSS, dan JavaScript sesuai implementasi aplikasi
- Git dan GitHub untuk pengelolaan kode sumber

## Fitur Aplikasi

Fitur aplikasi yang telah dikembangkan meliputi:

- Dashboard
- Pengelolaan kategori dan produk
- Pengelolaan pelanggan
- Pemantauan stok barang
- Transaksi penjualan
- Pengelolaan retur
- Pengelolaan pesanan dan faktur
- Laporan

### Pengembangan Selanjutnya

Implementasi algoritma Teunter-Syntetos-Babai (TSB) direncanakan untuk membantu memprediksi kebutuhan restok menggunakan data historis penjualan. Fitur ini akan dikembangkan dan diuji pada tahap Capstone Project.

## Repository

https://github.com/gitabebek2005/sistem-monitoring-stok-penjualan

## Persyaratan Sistem

Siapkan perangkat lunak berikut sebelum menjalankan aplikasi:

- PHP dengan versi yang sesuai dengan konfigurasi proyek
- Composer
- MySQL
- Git
- Node.js dan npm apabila diperlukan untuk mengelola aset frontend

## Cara Menyiapkan Proyek

### 1. Clone Repository

```bash
git clone https://github.com/gitabebek2005/sistem-monitoring-stok-penjualan.git
cd sistem-monitoring-stok-penjualan
```

### 2. Instal Dependensi PHP

```bash
composer install
```

### 3. Siapkan File Konfigurasi

Salin file `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi basis data lokal.

Pastikan nama database, username, dan password sesuai dengan konfigurasi MySQL pada komputer masing-masing. Jangan mengunggah file `.env` atau kredensial ke repository.

### 4. Siapkan Database

Buat database lokal melalui MySQL sesuai konfigurasi aplikasi. Periksa struktur tabel dan migration yang tersedia sebelum menjalankan perintah perubahan database. Jika database sudah berisi data, lakukan backup terlebih dahulu.

### 5. Buat Application Key

```bash
php artisan key:generate
```

### 6. Siapkan Aset Frontend

Periksa konfigurasi `package.json`. Jika dependensi frontend diperlukan, instal dan jalankan perintah build sesuai script yang tersedia di proyek.

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka alamat lokal yang ditampilkan di terminal untuk mengakses aplikasi.

## Pengujian Awal

Setelah aplikasi dijalankan, lakukan pemeriksaan berikut:

- Aplikasi dapat dibuka melalui browser.
- Koneksi ke database berhasil.
- Fitur utama dapat diakses.
- Data stok dan transaksi penjualan dapat ditampilkan.
- Perubahan atau kendala selama pengujian dicatat oleh tim.

## Pengelolaan Proyek

Pengembangan dilakukan menggunakan Git dan GitHub. Pembagian branch, format commit, dan proses penggabungan kode akan disepakati bersama oleh seluruh anggota tim sebelum diterapkan.

Setiap perubahan kode perlu diuji dan didokumentasikan agar pengembangan fitur baru tidak mengganggu fitur yang sudah berjalan.
