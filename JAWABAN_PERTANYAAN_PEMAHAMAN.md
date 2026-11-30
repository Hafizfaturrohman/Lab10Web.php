# Jawaban Pertanyaan Pemahaman - Praktikum 10

1. **Class vs object.** Class adalah cetak biru yang mendefinisikan property dan method; object adalah instance nyata dari class. Contoh: `Mobil` adalah class, `$mobilA = new Mobil()` adalah object. Dari satu class dapat dibuat banyak object dengan data berbeda.

2. **Constructor.** Constructor (`__construct()`) berfungsi memberi nilai awal property dan menyiapkan object. Dijalankan otomatis saat object dibuat dengan `new`.

3. **public, private, protected.** `public`: dapat diakses dari dalam dan luar class. `private`: hanya dari class yang mendeklarasikannya. `protected`: dari class itu sendiri dan class turunannya.

4. **`$this`.** Referensi ke object yang sedang menjalankan method, dipakai untuk mengakses property/method milik object tersebut (mis. `$this->warna`).

5. **Class library tidak langsung menghasilkan halaman.** File class hanya berisi deklarasi (definisi) class. Tidak ada kode yang berjalan sampai file dimuat dengan `require_once` dan object dibuat/method dipanggil oleh halaman lain. Dengan begitu class dapat dipakai ulang di banyak halaman.

6. **Alur class Form.** (a) `require_once` Form.php, (b) `new Form($action, $submit)`, (c) `addField()` untuk tiap field, (d) opsional `setValues()`/`setErrors()`, (e) `displayForm()` untuk mencetak HTML form.

7. **Tanggung jawab Database.** Mengelola koneksi ke database dan menyediakan operasi data (baca, tambah, ubah, hapus) agar halaman aplikasi tidak menulis SQL dan koneksi sendiri.

8. **Konfigurasi dipisah dari Database.** Agar kredensial/pengaturan mudah diganti per lingkungan tanpa mengubah logika class, dan mudah dikecualikan dari repository publik.

9. **Module vs template.** Module berisi halaman/fitur per bidang (mis. artikel, kategori). Template berisi komponen layout bersama (header, sidebar, footer) yang membungkus konten semua module.

10. **Front controller.** `index.php` menjadi satu pintu masuk semua request: memuat class library, membaca path, memilih route, menyisipkan template, lalu memuat modul yang sesuai.

11. **`.htaccess`.** Dengan `RewriteCond` yang memastikan permintaan bukan file/direktori nyata, `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan URL ke `index.php` dengan sisa path di `PATH_INFO`, sehingga URL tidak perlu menuliskan `index.php`.

12. **Whitelist route.** Hanya route yang terdaftar yang boleh dimuat. Jika path file dibentuk langsung dari input URL, penyerang dapat memuat file yang tidak direncanakan (path traversal/file inclusion).

13. **SQL injection dan prepared statement.** SQL injection terjadi ketika input pengguna disisipkan ke string SQL sehingga mengubah makna query. Prepared statement mengirim struktur query dan nilai secara terpisah, sehingga input selalu diperlakukan sebagai data.

14. **Alur request.** Browser mengirim request → Apache menjalankan rewrite `.htaccess` → `index.php` membaca `PATH_INFO` dan memilih route di whitelist → `template/header.php` dimuat → file modul dijalankan (memakai Form/Database) → `template/footer.php` dimuat → HTML dikirim ke browser.
