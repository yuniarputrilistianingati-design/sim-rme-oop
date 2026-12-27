# Aplikasi Rekam Medis Elektronik (RME) Sederhana - OOP PHP & MySQL

Mini-project pembelajaran Pemrograman Berorientasi Objek (OOP) menggunakan PHP Native dan MySQL (PDO).

## Struktur Folder
- `config/Database.php` — Koneksi database (menerapkan *Encapsulation*)
- `models/EntitasMedis.php` — Abstract Class (menerapkan *Abstraction*)
- `models/Pasien.php` — Model utama pasien (menerapkan *Class, Attribute, Method, Access Modifiers, Encapsulation, Inheritance, Polymorphism*)
- `index.php` — Halaman daftar & hapus pasien (*Read & Delete*)
- `tambah.php` — Form tambah data pasien (*Create*)
- `edit.php` — Form ubah data pasien (*Update*)
- `database.sql` — Skrip pembuatan database dan tabel `pasien`

## Cara Menjalankan
1. Ekstrak folder `rme_oop` ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan **Apache** dan **MySQL**.
3. Buka **phpMyAdmin**, buat database baru bernama `db_rme_sederhana` (atau langsung import file `database.sql`).
4. Akses aplikasi di browser melalui: `http://localhost/rme_oop`
