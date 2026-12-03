# PBKK Pertemuan 13 — Hello World Laravel

| Identitas | Keterangan |
| --- | --- |
| Nama | Antonius Andy Martono |
| NRP | 5025241191 |
| Kelas | PBKK-C |
| Pertemuan | 13 |

## Tujuan

Mempelajari dasar framework Laravel dengan membuat halaman pertama yang menampilkan pesan Hello World. Aplikasi memperkenalkan hubungan antara routing, controller, dan Blade view melalui navigasi dari beranda ke halaman salam dan kembali ke beranda tanpa memerlukan database.

## Teknologi dan arsitektur

Aplikasi menggunakan PHP 8.2.12, Laravel 12.75.0, Composer, Blade, HTML, dan CSS.

| Komponen | Peran |
| --- | --- |
| [Routing](./routes/web.php) | Mengarahkan URL `/` ke beranda dan `/hello` ke controller. |
| [Controller](./app/Http/Controllers/WelcomeController.php) | Method `beriSalam()` mengembalikan view Hello World. |
| [Blade beranda](./resources/views/welcome.blade.php) | Menampilkan identitas mahasiswa dan tombol navigasi. |
| [Blade Hello World](./resources/views/hello.blade.php) | Menampilkan pesan salam dan tautan kembali. |
| [Composer](./composer.json) | Mengelola dependency Laravel. |

Alur permintaan: Browser → Route → Controller → Blade View → Browser. Pada beranda, route langsung mengembalikan view tanpa controller.

## Hasil demo

### 1. Halaman beranda

Halaman awal menampilkan judul Selamat datang di Laravel, identitas mahasiswa, serta tombol merah Buka Hello World yang mengarahkan pengguna ke halaman salam.

![Halaman beranda](./img/Home.png)

### 2. Halaman Hello World

Halaman salam menampilkan tulisan Hello World!, keterangan bahwa halaman pertama Laravel berhasil dijalankan, identitas mahasiswa, serta tautan Kembali ke beranda untuk navigasi kembali.

![Halaman Hello World](./img/hello-world.png)

