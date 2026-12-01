# Kopi Kenangan Senja (Proyek Pemrograman Web)

Website toko kopi dengan menu produk, keranjang belanja, akun pengguna, dan pembayaran lewat Midtrans Snap (mode sandbox). Dibuat untuk mata kuliah Pemrograman Web.

## Fitur
- Halaman utama dengan bagian Home, About, Menu, Products, dan Contact.
- Keranjang belanja dan detail produk (modal).
- Signup, login, logout, dan ganti password. Password disimpan dengan `password_hash`, dan query memakai PDO prepared statement.
- Checkout dan pembayaran dengan Midtrans Snap (sandbox).

## Teknologi
PHP (PDO), MySQL, JavaScript, HTML, CSS, Midtrans PHP library.

## Cara menjalankan
1. Jalankan web server PHP dan MySQL (misalnya XAMPP), lalu letakkan proyek di folder `htdocs`.
2. Buat database `login` dengan tabel `list` (kolom `user_name`, `first_name`, `last_name`, `email`, `password`). Konfigurasi koneksi ada di `src/confiq.php`.
3. Salin `src/config.example.php` menjadi `src/config.local.php`, lalu isi server key Midtrans Sandbox milikmu. File ini tidak ikut di-commit.
4. Buka `src/index.php` di browser.

## Author
Muhammad Naufal Afriza, Informatika, Universitas Ahmad Dahlan
