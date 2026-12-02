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
