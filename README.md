# Praktikum 9 - PHP Modular

Aplikasi manajemen inventori barang berbasis web menggunakan konsep **PHP Modular** dengan arsitektur MVC sederhana.

## Informasi Mahasiswa

- **Nama**: Abdi Putra Perdana
- **NIM**: 312410426
- **Kelas**: TI 24 A3
- **Mata Kuliah**: Pemrograman Web
---

## Deskripsi Project

Aplikasi ini adalah sistem manajemen inventori barang yang dibangun menggunakan PHP native dengan konsep modular programming. Aplikasi ini memungkinkan pengguna untuk melakukan operasi CRUD (Create, Read, Update, Delete) pada data barang dengan fitur upload gambar produk.

### Fitur Utama

-  **Dashboard Statistik** - Menampilkan ringkasan total barang, kategori, stok, dan nilai inventori
-  **Data Barang** - Melihat daftar semua barang dalam format tabel
-  **Tambah Barang** - Menambah data barang baru dengan upload gambar
-  **Edit Barang** - Mengubah data barang yang sudah ada
-  **Hapus Barang** - Menghapus data barang dari database
-  **Upload Gambar** - Fitur upload gambar produk (JPG, PNG, GIF)
-  **Responsive Design** - Tampilan yang menyesuaikan berbagai ukuran layar

---

## Struktur Project

```
LAB9_PHP_MODULAR/
│
├── assets/
│   └── css/
│       └── style.css          # Stylesheet utama
│
├── config/
│   └── database.php           # Konfigurasi database & helper functions
│
├── modules/
│   └── user/
│       ├── add.php            # Modul tambah barang
│       ├── delete.php         # Modul hapus barang
│       ├── edit.php           # Modul edit barang
│       └── list.php           # Modul daftar barang
│
├── views/
│   ├── dashboard.php          # Tampilan dashboard
│   ├── footer.php             # Template footer
│   └── header.php             # Template header
│
├── gambar/                    # Folder penyimpanan upload gambar
│
├── index.php                  # File routing utama
│
└── README.md                  # Dokumentasi project
```

---

### 1. Setup Database

Buat database di MySQL:

```sql
CREATE DATABASE latihan1;
```

Import struktur tabel:

```sql
USE latihan1;

CREATE TABLE data_barang (
    id_barang INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga_beli INT(11) NOT NULL,
    harga_jual INT(11) NOT NULL,
    stok INT(11) NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT NULL
);
```

### 2. Konfigurasi Database

Edit file `config/database.php` sesuai dengan konfigurasi database Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Password database Anda
define('DB_NAME', 'latihan1');
```

### 3. Setup Folder Upload

Pastikan folder `gambar/` memiliki permission write:

```bash
chmod 755 gambar/
```

### 4. Jalankan Aplikasi

- Pastikan Apache dan MySQL sudah running
- Buka browser dan akses: `http://localhost/lab9_php_modular/`

---

## Cara Penggunaan

### Dashboard
Akses halaman utama untuk melihat statistik inventori:
- Total barang
- Total kategori
- Total stok
- Nilai inventori

### Menambah Barang Baru
1. Klik menu **"Tambah Barang"** atau tombol **"Tambah Barang"**
2. Isi form dengan data barang:
   - Nama Barang (wajib)
   - Kategori (wajib)
   - Harga Beli (wajib)
   - Harga Jual (wajib)
   - Stok (wajib)
   - Gambar Produk (opsional)
3. Klik **"Simpan Data"**

### Melihat Data Barang
- Klik menu **"Data Barang"**
- Akan tampil tabel berisi semua data barang

### Mengedit Barang
1. Di halaman Data Barang, klik tombol **"✏️"** pada barang yang ingin diedit
2. Ubah data yang diperlukan
3. Klik **"Simpan Perubahan"**

### Menghapus Barang
1. Di halaman Data Barang, klik tombol **"🗑️"** pada barang yang ingin dihapus
2. Konfirmasi penghapusan
3. Data akan terhapus beserta gambarnya

---

## Konsep PHP Modular

Project ini menerapkan konsep **Modular Programming** dengan pemisahan sebagai berikut:

### 1. **Config Layer**
Berisi konfigurasi database dan fungsi-fungsi helper:
- `query()` - Menjalankan query SQL
- `fetch()` - Mengambil satu baris data
- `fetchAll()` - Mengambil semua data
- `escape()` - Mencegah SQL injection
- `countRows()` - Menghitung jumlah baris

### 2. **Views Layer**
Template tampilan yang dapat digunakan kembali:
- Header (navigasi)
- Footer (informasi copyright)
- Dashboard (halaman utama)

### 3. **Modules Layer**
Modul fungsional yang menangani logika bisnis:
- `user/list.php` - Menampilkan daftar barang
- `user/add.php` - Menambah barang baru
- `user/edit.php` - Mengubah data barang
- `user/delete.php` - Menghapus barang

### 4. **Routing**
File `index.php` bertindak sebagai router yang mengarahkan request ke modul yang sesuai berdasarkan parameter `page`.

---

## Screenshot

### Dashboard
<img width="1656" height="2754" alt="image" src="https://github.com/user-attachments/assets/cc39b606-093a-4064-b02c-cb89defb278c" />

### Data Barang
<img width="1656" height="1361" alt="image" src="https://github.com/user-attachments/assets/543e7fa0-1920-4e43-840b-a3770808fd76" />

### Form Tambah Barang
<img width="1656" height="2377" alt="image" src="https://github.com/user-attachments/assets/70938f84-3362-41f1-99b4-498a23f2b86f" />


---

Project ini dibuat untuk keperluan pembelajaran di Universitas Pelita Bangsa.

---

**© 2025 Universitas Pelita Bangsa - Informatika | Praktikum 9: PHP Modular**
