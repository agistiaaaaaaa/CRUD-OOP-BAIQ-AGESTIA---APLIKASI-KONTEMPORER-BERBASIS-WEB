# 📚 Aplikasi CRUD Mahasiswa dengan OOP

Aplikasi web sederhana untuk manajemen data mahasiswa menggunakan konsep **Object-Oriented Programming (OOP)** dengan PHP. Aplikasi ini dibangun dengan arsitektur MVC (Model-View-Controller) yang modern dan profesional.

## ✨ Fitur

- ✅ **Create** - Tambah data mahasiswa baru
- 👁️ **Read** - Tampilkan semua data mahasiswa dalam tabel
- ✏️ **Update** - Edit data mahasiswa yang sudah ada
- 🗑️ **Delete** - Hapus data mahasiswa
- 🎨 **UI Modern** - Desain kontemporer dengan gradient dan animasi halus
- 📱 **Responsive** - Tampilan optimal di berbagai perangkat

## 🏗️ Struktur File

```
Tugas CRUD OOP/
├── config/
│   └── Database.php              # Class untuk koneksi database
├── models/
│   └── Mahasiswa.php             # Model dengan method CRUD
├── controllers/
│   └── MahasiswaController.php   # Controller untuk handle request
├── views/
│   └── index.php                 # View/tampilan aplikasi
├── dashboard.php                 # Halaman dashboard
├── crud.php                      # Entry point halaman CRUD
├── index.php                     # Redirect ke dashboard
├── setup_db.php                  # Script setup database
└── README.md                     # Dokumentasi
```

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/agistiaaaaaaa/CRUD-OOP-BAIQ-AGESTIA---APLIKASI-KONTEMPORER-BERBASIS-WEB.git
cd CRUD-OOP-BAIQ-AGESTIA---APLIKASI-KONTEMPORER-BERBASIS-WEB
```

### 2. Setup Database

**Opsi 1: Menggunakan Script Otomatis**
```bash
php setup_db.php
```

**Opsi 2: Manual Setup**
1. Buat database MySQL dengan nama `db_mahasiswa`
2. Import struktur tabel berikut:

```sql
CREATE DATABASE IF NOT EXISTS db_mahasiswa;
USE db_mahasiswa;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    semester INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 3. Konfigurasi Database

Buka file `config/Database.php` dan sesuaikan kredensial database:

```php
private $host = "localhost";
private $db_name = "db_mahasiswa";
private $username = "root";      // Sesuaikan dengan username MySQL Anda
private $password = "";           // Sesuaikan dengan password MySQL Anda
```

### 4. Jalankan Aplikasi

**Menggunakan PHP Built-in Server:**
```bash
php -S localhost:8000
```

Kemudian buka browser dan akses: `http://localhost:8000`

**Menggunakan XAMPP/WAMP:**
1. Copy folder project ke `htdocs` (XAMPP) atau `www` (WAMP)
2. Akses melalui: `http://localhost/Tugas CRUD OOP/`

## 🎯 Cara Menggunakan

1. **Dashboard** - Halaman utama yang menampilkan overview aplikasi
2. **Masuk ke Sistem** - Klik tombol untuk mengakses halaman CRUD
3. **Tambah Data** - Isi form dengan data mahasiswa baru
4. **Lihat Data** - Data ditampilkan dalam tabel yang rapi
5. **Edit Data** - Klik tombol "Edit" pada baris data yang ingin diubah
6. **Hapus Data** - Klik tombol "Hapus" dan konfirmasi penghapusan

## 🛠️ Teknologi yang Digunakan

- **PHP 7.4+** - Bahasa pemrograman backend
- **MySQL/MariaDB** - Database management system
- **PDO** - PHP Data Objects untuk koneksi database yang aman
- **HTML5 & CSS3** - Struktur dan styling
- **Font Awesome 6.4.0** - Icon library
- **JavaScript** - Interaktivitas dasar

## 📋 Konsep OOP yang Diterapkan

1. **Class Database** - Encapsulation untuk koneksi database
2. **Class Mahasiswa** - Model dengan method CRUD (Create, Read, Update, Delete)
3. **Class MahasiswaController** - Controller untuk handle request dan business logic
4. **Separation of Concerns** - Pemisahan antara Model, View, dan Controller (MVC)
5. **Dependency Injection** - Database connection di-inject ke model

## 🔒 Keamanan

- ✅ Prepared Statements untuk mencegah SQL Injection
- ✅ Input Sanitization dengan `htmlspecialchars()` dan `strip_tags()`
- ✅ PDO untuk koneksi database yang aman
- ✅ Validasi form di sisi client dan server

## 📸 Screenshot

### Dashboard
Halaman dashboard dengan desain modern dan informasi fitur CRUD.

### Halaman CRUD
Interface untuk mengelola data mahasiswa dengan form dan tabel yang responsif.

## 👤 Author

**Baik Agestia**
- GitHub: [@agistiaaaaaaa](https://github.com/agistiaaaaaaa)

## 📝 License

Project ini dibuat untuk keperluan pembelajaran dan tugas akademik.

## 🙏 Acknowledgments

- Font Awesome untuk icon library
- Komunitas PHP Indonesia untuk referensi dan best practices

---

⭐ Jika project ini membantu, jangan lupa berikan star!

