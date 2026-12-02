# PBKK Pertemuan 11 — Model-CI ShopEase

| Identitas | Keterangan |
| --- | --- |
| Nama | Antonius Andy Martono |
| NRP | 5025241191 |
| Kelas | PBKK-C |
| Pertemuan | 11 |

## Tujuan

Menerapkan Model pada CodeIgniter 4 untuk membaca, menyimpan, mengubah, dan menghapus data kategori serta mengelola data produk ShopEase. Admin dapat menonaktifkan produk sehingga produk tetap tercatat di halaman pengelolaan dan disembunyikan dari katalog publik.

## Teknologi dan arsitektur

ShopEase menggunakan PHP 8.2+, CodeIgniter 4.7.6, Composer, SQLite, Bootstrap 5, HTML, CSS, dan JavaScript.

| Komponen | Peran |
| --- | --- |
| [Routes](./app/Config/Routes.php) dan [AuthFilter](./app/Filters/AuthFilter.php) | Mengarahkan permintaan ke controller dan membatasi halaman pengelolaan untuk admin. |
| [CategoryController](./app/Controllers/CategoryController.php) dan [Admin ProductController](./app/Controllers/Admin/ProductController.php) | Menangani daftar, formulir, penyimpanan, dan tindakan admin. Controller produk juga menangani unggahan foto. |
| [CategoryModel](./app/Models/CategoryModel.php) | Mengelola tabel `categories`, membuat slug dari nama kategori, memvalidasi keunikannya, dan memeriksa relasi ke produk sebelum penghapusan. |
| [ProductModel](./app/Models/ProductModel.php) | Mengelola tabel `products`, memvalidasi data, menggabungkan nama kategori, dan menyediakan query produk aktif untuk katalog. |
| [UserModel](./app/Models/UserModel.php) | Menyediakan akses ke tabel `users` untuk registrasi, login, dan pengisian akun demo. |
| [Views](./app/Views/) | Menampilkan halaman admin, formulir, notifikasi, dan katalog publik. |

Relasi `products.category_id → categories.id` menghubungkan banyak produk dengan satu kategori. Kategori yang masih dirujuk oleh produk tidak dapat dihapus. Produk dinonaktifkan dengan mengubah `status` menjadi `inactive`.

## Menjalankan di Windows lewat CMD

1. Siapkan PHP 8.2 atau lebih baru. Contoh memakai PHP dari XAMPP di `C:\xampp\php\php.exe`. Untuk checkout baru, siapkan Composer 2 dan aktifkan `intl`, `mbstring`, dan `sqlite3` di `C:\xampp\php\php.ini` dengan mengaktifkan baris `extension=` terkait.
2. Buka **Command Prompt**, arahkan ke folder proyek, lalu jalankan perintah berikut. Sesuaikan lokasi pada `cd /d` jika folder disimpan di tempat lain.

   ```cmd
   cd /d "C:\KULIAH ITS\SEMESTER 5\PBKK\5025241191_Antonius Andy Martono_TugasPertemuan11"
   set "PATH=C:\xampp\php;%PATH%"
   if not exist "vendor\autoload.php" composer install --no-dev
   if not exist ".env" copy ".env.example" ".env"
   set "session_savePath=%TEMP%\PBKK11-ShopEase"
   set "PHP_FLAGS="
   php -m | findstr /i /x "intl" >nul
   if errorlevel 1 set "PHP_FLAGS=%PHP_FLAGS% -d extension=intl"
   php -m | findstr /i /x "sqlite3" >nul
   if errorlevel 1 set "PHP_FLAGS=%PHP_FLAGS% -d extension=sqlite3"
   php %PHP_FLAGS% spark migrate
   php %PHP_FLAGS% spark db:seed CatalogSeeder
   php %PHP_FLAGS% spark db:seed UserSeeder
   php %PHP_FLAGS% -d upload_tmp_dir= -S 127.0.0.1:8091 -t public vendor/codeigniter4/framework/system/rewrite.php
   ```

3. Saat terminal menampilkan `Development Server started`, buka [http://127.0.0.1:8091/](http://127.0.0.1:8091/). Database `writable/shopease.sqlite` dibuat otomatis. Migrasi dan seeder menyiapkan tiga kategori, sembilan produk, dan tiga akun demo untuk database baru.
4. Klik **Masuk** dan gunakan akun demo admin `admin@shopease.test` dengan kata sandi `Admin12345`. Pilih **Admin → Kelola Kategori** atau **Admin → Kelola Produk**. Tekan **Ctrl+C** di CMD untuk menghentikan server.

## Hasil demo

### 1. Membaca kategori

Halaman **Manajemen Kategori** menampilkan kategori awal Aksesoris, Fashion, dan Elektronik beserta slug dan tombol pengelolaannya.

![Daftar kategori awal di halaman admin](./img/KATEGORI_ADMIN.png)

### 2. Membuka formulir edit kategori

Formulir **Edit Kategori** memuat nama kategori Aksesoris dari data yang tersimpan. Nama dan deskripsi dapat diperbarui melalui formulir ini.

![Formulir edit kategori Aksesoris](./img/EDIT-KATEGORI_ADMIN.png)

### 3. Menambah kategori

Kategori `TEST` muncul di tabel dengan slug `test` dan notifikasi **Kategori berhasil ditambahkan**.

![Kategori TEST berhasil ditambahkan](./img/TAMBAH-KATEGORI.png)

### 4. Menghapus kategori

Setelah kategori `TEST` dihapus, halaman menampilkan notifikasi **Kategori berhasil dihapus** dan tabel kembali menampilkan tiga kategori awal.

![Daftar kategori setelah kategori TEST dihapus](./img/DELETE-KATEGORI.png)

### 5. Menampilkan produk di katalog

Katalog menampilkan kartu produk `TEST` di kategori Elektronik dengan foto bola basket dan harga Rp10.000. Halaman menampilkan delapan dari sepuluh produk.

![Produk TEST dengan foto bola basket di katalog](./img/PRODUK-BERHASIL-DITAMBAHKAN-DI-KATALOG.png)

### 6. Membaca produk aktif di halaman admin

Pada tangkapan layar **Manajemen Produk**, baris `TEST` tampil dengan harga Rp100.000, stok 10 dengan penanda **Menipis**, dan status **Active**. Ini adalah kondisi pada tangkapan layar admin yang berbeda dari kondisi pada tangkapan layar katalog.

![Produk TEST berstatus aktif di tabel admin](./img/TAMBAH_PRODUK_SUDAH-DI-EDIT.png)

### 7. Menonaktifkan produk

Setelah dinonaktifkan, baris `TEST` tetap tercatat di halaman admin dengan status **Inactive** dan notifikasi **Produk dinonaktifkan**.

![Produk TEST berstatus nonaktif di tabel admin](./img/NONAKTIFKAN-PRODUK.png)

## Pengujian

Sebanyak 95 file lulus pemeriksaan sintaks PHP dan 27 pemeriksaan HTTP lulus pada pengujian lokal. Cakupan uji meliputi login dan pembatasan akses admin, CRUD kategori, penolakan kategori duplikat, perlindungan kategori yang masih dipakai, penambahan dan pembaruan produk, validasi unggahan, penggantian foto, serta hilangnya produk nonaktif dari katalog dan halaman detail publik.
