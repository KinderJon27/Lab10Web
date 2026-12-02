# Lab10Web — PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web. Proyek ini memperkenalkan OOP pada PHP (class, object, constructor,
visibility), membuat class library **Form** dan **Database**, lalu menyusunnya menjadi aplikasi
modular dengan **front controller**, **routing whitelist**, **template**, dan **URL rewrite**
(`.htaccess`). Studi kasus aplikasi: CRUD **Artikel** dan **Kategori**.

## Kebutuhan Perangkat

- PHP 7.4 atau lebih baru (disarankan PHP 8.x) dengan ekstensi `mysqli` dan `mbstring`
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP atau Laragon)
- MySQL / MariaDB
- Browser dan Visual Studio Code

## Instalasi

1. Salin folder `lab10_php_oop` ke document root web server
   (XAMPP: `C:\xampp\htdocs\`, Laragon: `C:\laragon\www\`).
2. Jalankan Apache dan MySQL.
3. Impor `database.sql` lewat phpMyAdmin (tab **SQL**/**Import**) atau perintah:
   `mysql -u root -P 3307 < database.sql`
4. Sesuaikan `config.php` bila username/password MySQL berbeda.
5. Buka `http://localhost/lab10_php_oop/`.

> Bila nama folder bukan `lab10_php_oop`, ubah `RewriteBase` di `.htaccess` dan `base_url` di `config.php`.

## Konfigurasi Database

File `config.php`:

| Kunci      | Nilai bawaan      | Keterangan                                   |
|------------|-------------------|----------------------------------------------|
| `host`     | `127.0.0.1`       | Alamat server MySQL                          |
| `port`     | `3307`            | Port MySQL XAMPP (ubah ke `3306` jika standar)|
| `username` | `root`            | Pengguna MySQL                               |
| `password` | *(kosong)*        | Kata sandi MySQL                             |
| `db_name`  | `latihan_oop`     | Nama database (dibuat oleh `database.sql`)   |
| `base_url` | `/lab10_php_oop/` | Alamat dasar aplikasi, sama dengan RewriteBase |

Tabel: `users` (Latihan 3 dan bagian 6), `kategori`, dan `artikel` (tugas integrasi).
Jangan mengunggah kredensial database produksi ke repository.

## Struktur Folder

```
lab10_php_oop/
├── .htaccess              # URL rewrite -> index.php
├── config.php             # konfigurasi koneksi database
├── index.php              # front controller + router (whitelist)
├── database.sql           # skema dan data contoh
├── class/
│   ├── Database.php       # class library koneksi dan operasi data (prepared statement)
│   └── Form.php           # class library form dinamis
├── module/
│   ├── artikel/           # index, tambah, ubah, hapus
│   └── kategori/          # index, tambah, ubah, hapus
├── template/
│   ├── header.php         # layout atas (memuat sidebar)
│   ├── sidebar.php        # menu navigasi
│   └── footer.php         # layout bawah
├── mobil.php              # 2.2  Praktik class Mobil
├── mahasiswa.php          # Latihan 1  Class dan Object
├── form_input.php         # 4.2  Menggunakan class Form + Latihan 2
├── form_hasil.php         # Latihan 2  Penerima POST (escaping HTML)
├── test_database.php      # 5.3 + Latihan 3  Uji class Database
├── form_user.php          # 6    Integrasi Form + Database
└── produk.php             # Pengayaan A  Class Produk
```

## Daftar Route

Format URL: `/lab10_php_oop/<modul>/<halaman>`

| Route             | File                          | Fungsi                              |
|-------------------|-------------------------------|-------------------------------------|
| `artikel/index`   | `module/artikel/index.php`    | Daftar artikel (default/beranda)    |
| `artikel/tambah`  | `module/artikel/tambah.php`   | Form tambah artikel                 |
| `artikel/ubah`    | `module/artikel/ubah.php`     | Form ubah artikel (`?id=...`)       |
| `artikel/hapus`   | `module/artikel/hapus.php`    | Hapus artikel (POST)                |
| `kategori/index`  | `module/kategori/index.php`   | Daftar kategori                     |
| `kategori/tambah` | `module/kategori/tambah.php`  | Form tambah kategori                |
| `kategori/ubah`   | `module/kategori/ubah.php`    | Form ubah kategori (`?id=...`)      |
| `kategori/hapus`  | `module/kategori/hapus.php`   | Hapus kategori (POST)               |

Route di luar tabel ini (mis. `/admin/rahasia`) menghasilkan halaman **404**.

## Alur Kerja Aplikasi

```
Browser -> Apache + .htaccess -> index.php (front controller / router)
        -> memuat class library -> memilih route dari whitelist
        -> template/header.php -> module/<modul>/<halaman>.php (memakai Form & Database)
        -> template/footer.php -> Response HTML ke Browser
```

## Langkah Pengujian

**Routing (bagian 8.3)**
1. Buka `/lab10_php_oop/artikel/index` — daftar artikel tampil.
2. Buka `/lab10_php_oop/artikel/tambah` — form tampil.
3. Buka `/lab10_php_oop/artikel/ubah?id=1` — form terisi data artikel.
4. Buka `/lab10_php_oop/admin/rahasia` — harus tampil **404**.

**CRUD artikel dan kategori**
1. Tambah kategori baru, pastikan muncul di daftar dan di pilihan kategori pada form artikel.
2. Tambah artikel dengan semua field; coba kosongkan judul/isi — pesan kesalahan muncul
   **tanpa menghapus isian lain**.
3. Ubah artikel, lalu hapus artikel (konfirmasi muncul).
4. Coba isi judul dengan tanda kutip dan karakter khusus, misalnya `O'Reilly "PHP" <b>`:
   data harus tersimpan dan tampil apa adanya.
5. Hapus kategori yang dipakai artikel: artikel tetap ada, kategorinya menjadi `-`.

**Latihan**
- `mobil.php`, `mahasiswa.php`, `produk.php`: periksa output dan independensi object.
- `form_input.php`: coba semua tipe input, termasuk beberapa checkbox hobi, lalu cek `form_hasil.php`.
- `test_database.php`: uji koneksi, tambah data uji, dan hapus data.
- `form_user.php`: tambah pengguna; coba email tidak valid dan email yang sama dua kali.

## Kendala dan Solusi

| Gejala                       | Penyebab                         | Solusi                                              |
|------------------------------|----------------------------------|-----------------------------------------------------|
| `Class not found`            | Path `require_once` salah        | Gunakan `__DIR__` pada path                         |
| `Cannot redeclare class`     | Class dimuat berulang            | Gunakan `require_once`                              |
| Koneksi database gagal       | `config.php` salah / MySQL mati  | Periksa `config.php` dan jalankan service MySQL     |
| `Unknown table/column`       | Database belum diimpor           | Impor `database.sql`                                |
| 404 pada semua route         | `mod_rewrite` / `RewriteBase`    | Aktifkan `mod_rewrite`, `AllowOverride All`, cek `RewriteBase` |
| `.htaccess` tidak bekerja    | `AllowOverride None`             | Ubah menjadi `AllowOverride All` lalu restart Apache |

## Catatan Keamanan

- Semua nilai input memakai **prepared statement**; nama tabel dibatasi whitelist dan nama kolom
  divalidasi pola karakternya.
- Semua nilai yang dicetak memakai `htmlspecialchars()` (fungsi `e()` dan `Form::e()`).
- Router memakai **whitelist route**, path file tidak dibentuk dari input URL.
- Penghapusan hanya menerima **POST**.

**Screenshot halaman `artikel,kategori,latihan,form, database dan penambahan database`:**
![Tampilan halaman awal](gambar/artikel1.PNG)
![Tampilan tambah artikel](gambar/tambah%20artikel.PNG)
![Tampilan kategori](gambar/daftarkategori.PNG)
![Tampilan tambah kategori](gambar/tambahkategori.PNG)
![Tampilan halaman praktikum](gambar/praktik1.PNG)
![Tampilan halaman praktikum](gambar/praktik1.2.PNG)
![Tampilan halaman praktikum](gambar/praktik14.PNG)
![Tampilan halaman praktikum](gambar/praktik1.5.PNG)
![Tampilan halaman praktikum](gambar/database%20class.PNG)
![Tampilan halaman praktikum](gambar/formmahasiswa.PNG)
![Tampilan halaman praktikum](gambar/latihandatabase.PNG)
![Tampilan penambahan](gambar/penambahan%20artikel.PNG)
![Tampilan penambahan](gambar/penambahan%20data.PNG)
![Tampilan penambahan](gambar/penambahan%20kategori.PNG)

