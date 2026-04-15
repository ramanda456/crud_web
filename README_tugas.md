# CRUD Mahasiswa Laravel 12

Project ini adalah aplikasi **CRUD (Create, Read, Update, Delete)** sederhana menggunakan **Laravel 12** dan **MySQL** untuk mengelola data mahasiswa.

## Fitur Utama

* Menampilkan data mahasiswa
* Menambahkan data mahasiswa
* Mengedit data mahasiswa
* Menghapus data mahasiswa
* Menggunakan database MySQL
* Dibuat dengan Laravel 12

---

## Teknologi yang Digunakan

* Laravel 12
* PHP 8.4+
* MySQL
* Laragon
* Visual Studio Code

---

##  Struktur Data Mahasiswa

Field yang digunakan:

* `id`
* `nama`
* `nim`
* `jurusan`
* `created_at`
* `updated_at`

---

##  Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/ramanda456/crud_web.git

```

### 2. Masuk ke Folder Project

```bash
cd crud_web
```

### 3. Install Dependency

```bash
composer install
npm install
```

### 4. Copy File Environment

```bash
cp .env.example .env
```

### 5. Atur Database di `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_web
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Generate Key

```bash
php artisan key:generate
```

### 7. Jalankan Migration

```bash
php artisan migrate
```

### 8. Jalankan Server

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000/mahasiswa
```

---

## Tampilan Aplikasi

* Halaman daftar mahasiswa
* Form tambah mahasiswa
* Form edit mahasiswa

---

##  Tujuan Project

Project ini dibuat untuk memenuhi tugas mata kuliah pemrograman web / framework dengan mempelajari konsep CRUD menggunakan Laravel.

---


Nama: (Ramanda Arip)
Nim : 240180057
kelas : A2

GitHub: https://github.com/ramanda456