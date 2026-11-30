# Lab10Web - PHP OOP dan Framework Modular

## Deskripsi Project
Praktikum 10 Pemrograman Web: penerapan PHP OOP (class, object, constructor, visibility),
class library (`Form`, `Database`), dan kerangka aplikasi modular dengan front controller,
routing whitelist, template bersama, serta URL rewrite `.htaccess`.
Aplikasi contoh: CRUD **Artikel** dan **Kategori**.

## Kebutuhan Perangkat
- PHP 7.4+ (disarankan 8.x) dengan ekstensi `mysqli` dan `mysqlnd`
- Apache (XAMPP/Laragon) dengan `mod_rewrite` aktif dan `AllowOverride All`
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke docroot (`htdocs` XAMPP / `www` Laragon).
2. Jalankan Apache dan MySQL.
3. Impor `lab10_php_oop/database.sql` lewat phpMyAdmin (atau `mysql -u root < database.sql`).

## Konfigurasi Database
Edit `lab10_php_oop/config.php`:
```php
"host" => "localhost", "username" => "root", "password" => "",
"db_name" => "latihan_oop", "base_url" => "/lab10_php_oop"
```
Jika nama folder berbeda, sesuaikan `base_url` di `config.php` dan `RewriteBase` di `.htaccess`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php                  # front controller + router
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/ (index, tambah, ubah, hapus)
│   └── kategori/ (index, tambah, ubah, hapus)
├── template/ (header, sidebar, footer)
├── mobil.php                  # praktik class Mobil
├── latihan1_mahasiswa.php     # Latihan 1
├── latihan_produk.php         # Pengayaan A
├── form_input.php, terima_post.php   # Latihan 2
├── test_koneksi.php, latihan3_database.php   # Latihan 3
└── form_user.php              # Integrasi Form + Database
```

## Daftar Route
| URL | File |
|-----|------|
| `http://localhost/Lab10Web/lab10_php_oop/artikel/index` | module/artikel/index.php |
| `http://localhost/Lab10Web/lab10_php_oop/artikel/tambah` | module/artikel/tambah.php |
| `http://localhost/Lab10Web/lab10_php_oop/artikel/ubah?id=N` | module/artikel/ubah.php |
| `http://localhost/Lab10Web/lab10_php_oop/artikel/hapus` (POST) | module/artikel/hapus.php |
| `http://localhost/Lab10Web/lab10_php_oop/kategori/index` | module/kategori/index.php |
| `http://localhost/Lab10Web/lab10_php_oop/kategori/tambah` | module/kategori/tambah.php |
| `http://localhost/Lab10Web/lab10_php_oop/kategori/ubah?id=N` | module/kategori/ubah.php |
| `http://localhost/Lab10Web/lab10_php_oop/kategori/hapus` (POST) | module/kategori/hapus.php |

URL lain (mis. `/lab10_php_oop/admin/rahasia`) menghasilkan halaman 404.

## Langkah Pengujian
1. `http://localhost/Lab10Web/lab10_php_oop/mobil.php`, `latihan1_mahasiswa.php`, `latihan_produk.php`: periksa output object.
2. `http://localhost/Lab10Web/lab10_php_oop/form_input.php`: isi semua jenis input (termasuk beberapa checkbox), kirim, periksa `terima_post.php`.
3. `http://localhost/Lab10Web/lab10_php_oop/test_koneksi.php`: harus tampil "Koneksi database berhasil."
4. `http://localhost/Lab10Web/lab10_php_oop/latihan3_database.php`: tambah dan hapus user; coba nama berisi tanda kutip `O'Brien`.
5. `http://localhost/Lab10Web/lab10_php_oop/form_user.php`: simpan user lewat Form + Database.
6. `http://localhost/Lab10Web/lab10_php_oop/artikel/index`: uji tambah (kosongkan judul untuk uji validasi: data input tidak hilang), ubah, hapus.
7. Ulangi untuk modul kategori, lalu uji `/lab10_php_oop/admin/rahasia` (harus 404).

## Kendala dan Solusi
(isi dengan kendala yang Anda alami saat praktikum, mis. `.htaccess` tidak terbaca → aktifkan mod_rewrite dan `AllowOverride All`)

# Screenshot tampilan dan latihan
## Gambar Tampilan Artikel
<img width="1361" height="607" alt="Screenshot 2026-11-30 144820" src="https://github.com/user-attachments/assets/55f40542-b9b9-43d8-b1b0-b3079a79bade" />
<img width="1363" height="613" alt="Screenshot 2026-11-30 150646" src="https://github.com/user-attachments/assets/2218484b-7627-48e5-ac66-604eb8dbffb2" />

## Gambar Tampilan Kategori
<img width="852" height="358" alt="Screenshot 2026-11-30 145404" src="https://github.com/user-attachments/assets/d3b12c5c-6c28-48fa-9964-1adafea92c4a" />
<img width="1365" height="605" alt="Screenshot 2026-11-30 145439" src="https://github.com/user-attachments/assets/8170432d-2ca2-4e48-9d58-c650511bfe44" />

## Gambar Latihan 
<img width="1350" height="474" alt="Screenshot 2026-11-30 142106" src="https://github.com/user-attachments/assets/0dfe07a4-c353-4125-bda7-6e241fdb0d27" />
<img width="681" height="616" alt="Screenshot 2026-11-30 143244" src="https://github.com/user-attachments/assets/b658fd9c-381c-4356-9183-dcd18eaaeac4" />
<img width="641" height="434" alt="Screenshot 2026-11-30 143727" src="https://github.com/user-attachments/assets/0567e1ee-ebc7-47b4-a1df-0fe05183d6ab" />
<img width="544" height="449" alt="Screenshot 2026-11-30 143743" src="https://github.com/user-attachments/assets/8396f1ad-8cc6-4d32-98da-3060dd137772" />



