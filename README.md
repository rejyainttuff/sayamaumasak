<p align="center">
  <img src="public/Assets/images/baliculinarylogo.png" alt="Bali Culinary Guide" width="110">
</p>

<h1 align="center">Bali Culinary Guide</h1>

<p align="center">
  Kenali kuliner Bali lewat berbagai makanan, resep, dan cerita menarik di balik setiap hidangan.
</p>

---

## Tentang Proyek

Bali Culinary Guide merupakan website yang mengenalkan kuliner tradisional Bali melalui informasi makanan, resep, dan cerita kuliner. Di sini, pengunjung bisa menjelajahi berbagai hidangan dari daerah-daerah di Bali, melihat bahan dan cara memasaknya, serta mengetahui cerita di balik setiap makanan.

Pengguna juga bisa ikut berkontribusi di website ini. Pengguna yang sudah mendapat izin atau role helper dapat mengirim resep, sedangkan helper dengan level tertentu bisa mengirim cerita kuliner. Sebelum ditampilkan untuk umum, setiap kiriman akan diperiksa terlebih dahulu oleh admin.

Website ini dibuat sebagai tempat untuk mencari informasi dan mengenal lebih jauh kuliner Bali. **!! BALI CULINARY GUIDE BUKAN WEBSITE UNTUK MEMESAN MAKANAN ATAU LAYANAN PENGIRIMAN !!**

## Apa yang Bisa Dilakukan di Website?

### Menjelajahi kuliner Bali

Pengunjung bisa membuka halaman Beranda, mencari makanan, melihat detail hidangan, dan membaca resep. Semua konten publik bisa diakses tanpa harus membuat akun.

Beberapa halaman utama yang tersedia:

- **Beranda** — pengantar website dan pilihan konten kuliner.
- **Jelajahi** — tempat mencari dan melihat daftar makanan.
- **Detail Makanan** — informasi hidangan, asal daerah, dan konten yang berkaitan.
- **Resep** — daftar resep beserta bahan dan langkah memasak.
- **Cerita Kuliner** — artikel tentang makanan dan tradisi kuliner Bali.
- **Photo of the Day** — halaman untuk menampilkan foto kuliner pilihan.
- **Tentang Kami** — informasi mengenai proyek dan cara berkontribusi.

### Menggunakan akun

Setelah login, pengguna bisa mengatur profil, menyimpan makanan ke daftar favorit, memberikan ulasan, dan melihat aktivitas mereka.

Di halaman **Aktivitas Saya**, pengguna bisa melihat tiga bagian berikut:

- **Favorit Saya** — makanan yang disimpan pengguna.
- **Ulasan Saya** — ulasan yang pernah diberikan.
- **Terakhir Dilihat** — riwayat konten kuliner yang dibuka.

Pengguna juga bisa mengubah informasi profil, bio, dan foto profil.

### Memberikan rating dan ulasan

Pengguna yang sudah login bisa memberi rating 1–5 bintang dan menulis komentar pada makanan. Ulasan yang sudah dibuat juga bisa diubah atau dihapus oleh pemiliknya. Jika memberikan rating rendah, pengguna dapat memilih alasan feedback agar masukan yang disampaikan lebih jelas.

### Mengirim resep dan cerita

Pengguna yang sudah mendapat izin Contributor bisa mengirim resep kuliner Bali. Form resep berisi informasi hidangan, waktu persiapan dan memasak, jumlah porsi, tingkat kesulitan, bahan-bahan, serta langkah memasak. Resep bisa disimpan sebagai draft terlebih dahulu atau langsung dikirim untuk ditinjau.

Ada persyaratan level khusus untuk mengirim cerita kuliner. Cerita yang dikirim bisa berisi judul, tulisan, foto utama, tautan video, dan beberapa foto pendukung.

Kiriman yang masih dalam proses peninjauan belum akan ditampilkan untuk umum. Pemilik kiriman bisa melihat status dan alasan penolakan melalui halaman **Kiriman Saya**, kemudian memperbaikinya jika diperlukan.

## Jenis Akun dan Hak Akses

Bali Culinary Guide memiliki tiga role utama, yaitu `user`, `helper`, dan `admin`. Sementara itu, Guest adalah pengunjung yang belum login. **Contributor bukan role tambahan**, melainkan izin khusus yang diberikan kepada akun `user` agar bisa mengirim resep.

| Jenis akun | Akses utama |
|---|---|
| Guest | Melihat halaman dan konten publik. Fitur yang membutuhkan akun akan meminta pengguna login atau mendaftar. |
| User | Mengelola profil, favorit, ulasan, aktivitas, dan mengajukan izin Contributor. |
| Contributor | User yang sudah mendapat izin mengirim resep dan melihat status kirimannya. Akses mengirim cerita terbuka mulai Level 3. |
| Helper | Meninjau pengajuan resep dan cerita yang menunggu, serta menggunakan Dasbor Saya khusus Helper. |
| Admin | Mengelola pengguna, katalog makanan, permohonan Contributor, konten, dan dashboard administrasi. |

### Sistem Contributor dan level

Pengguna bisa mendapat izin mengirim resep setelah permohonan Contributor disetujui oleh Admin. Persetujuan ini tidak mengubah role akun. Pengguna tetap memiliki role `user`, tetapi mendapat izin tambahan untuk mengirim resep.

Level Contributor akan meningkat berdasarkan aktivitas membaca dan bonus dari resep yang disetujui:

- Waktu membaca pengguna dicatat melalui sistem heartbeat saat mereka sedang membaca konten.
- Total waktu membaca tersebut digunakan untuk menghitung perkembangan level.
- Resep yang disetujui memberikan bonus **5 level** kepada pemilik resep. Bonus dicatat agar tidak diberikan berulang untuk resep yang sama.
- Pengguna yang sudah mencapai Level 3 atau lebih bisa mengirim cerita kuliner lengkap.

Sistem pencatatan waktu membaca memiliki batas untuk setiap sesi dan akan divalidasi oleh server. Dengan begitu, waktu membaca tidak bisa ditambah begitu saja dengan mengirim angka secara bebas.

### Helper

Helper bertugas membantu memeriksa konten, tetapi tidak memiliki semua akses yang dimiliki Admin.

Pada Dasbor Helper, terdapat informasi seperti:

- Jumlah pengajuan yang menunggu peninjauan.
- Jumlah resep yang disetujui.
- Jumlah resep yang ditolak.
- Jumlah kiriman milik Helper.
- Grafik kunjungan konten milik Helper untuk rentang 7 atau 30 hari.
- Aktivitas terbaru dan akses cepat ke halaman moderasi.

Grafik kunjungan memisahkan jumlah kunjungan pada konten makanan/resep dan cerita. Data yang ditampilkan hanya berasal dari konten yang diterbitkan oleh Helper tersebut, bukan dari seluruh kunjungan website.

Helper bisa memeriksa kiriman yang masih menunggu peninjauan. Namun, pengelolaan pengguna, permohonan Contributor, dan fitur administrasi lainnya tetap menjadi akses khusus Admin.

### Admin

Admin memiliki akses utama untuk mengelola website, di antaranya:

- Dashboard statistik website.
- Persetujuan dan penolakan resep.
- Persetujuan dan penolakan cerita kuliner.
- Peninjauan permohonan Contributor.
- Pengelolaan akun dan role pengguna.
- Pengelolaan katalog makanan dan kategori.

## Teknologi yang Digunakan

| Teknologi | Penggunaan |
|---|---|
| PHP 8.3 atau lebih baru | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi |
| MySQL | Database yang digunakan pada konfigurasi pengembangan tim |
| Blade | Template halaman Laravel |
| HTML dan CSS | Struktur dan tampilan halaman |
| JavaScript | Interaksi dan perilaku antarmuka |
| Tailwind CSS 4 | Tooling CSS yang terintegrasi dengan Vite |
| Vite | Proses development dan build asset frontend |
| Composer | Manajemen dependensi PHP |
| npm | Manajemen dependensi frontend |

Tampilan menggunakan pendekatan editorial dengan foto makanan sebagai bagian penting dari konten. Beberapa halaman menggunakan Playfair Display dan Poppins, dilengkapi stylesheet khusus di folder `public/Assets`.

## Menjalankan Proyek di Komputer Lokal

Panduan ini menggunakan **XAMPP dan MySQL**. Laravel dijalankan melalui development server dari Artisan, sehingga Apache di XAMPP tidak harus dinyalakan. Namun, MySQL tetap perlu aktif jika website menggunakan database MySQL.

### Persiapan

Sebelum menjalankan proyek, pastikan perangkat sudah memiliki:

- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan npm.
- MySQL, misalnya melalui XAMPP.
- Git (jika mengambil proyek dari repository).

Pastikan ekstensi PHP yang dibutuhkan Laravel aktif, terutama `openssl`, `pdo_mysql`, `mbstring`, `fileinfo`, dan `zip`.

### 1. Ambil project

Ambil project dari repository dengan melakukan clone, lalu masuk ke folder project:

```bash
git clone <URL-REPOSITORY>
cd baliculinary
```

Kalau project sudah ada di komputer, kamu cukup membuka foldernya menggunakan VS Code.

### 2. Install dependensi

```bash
composer install
npm install
```

### 3. Siapkan file environment

Salin file `.env.example`, lalu ubah namanya menjadi `.env`.

Windows Command Prompt:

```bat
copy .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Buat database MySQL

1. Jalankan MySQL melalui XAMPP Control Panel.
2. Buka phpMyAdmin.
3. Buat database baru, misalnya `bali_culinary_guide`.
4. Buka file `.env` dan sesuaikan konfigurasi database:

```env
APP_NAME="Bali Culinary Guide"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bali_culinary_guide
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan pengaturan MySQL di komputer masing-masing. Jangan mengunggah file `.env` ke GitHub karena di dalamnya bisa terdapat informasi akun dan pengaturan lokal.

### 5. Buat application key

```bash
php artisan key:generate
```

### 6. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat tabel database sekaligus mengisi data awal dari seeder. Jika database sudah berisi data penting, jangan gunakan `migrate:fresh` karena perintah tersebut akan menghapus tabel dan seluruh datanya.

### 7. Siapkan penyimpanan file

```bash
php artisan storage:link
```

Langkah ini diperlukan supaya file yang disimpan di public storage, seperti foto profil dan gambar kiriman, bisa ditampilkan melalui website.

### 8. Build asset frontend

```bash
npm run build
```

### 9. Jalankan website

```bash
php artisan serve
```

Buka alamat berikut di browser:


http://127.0.0.1:8000
```

Jika perubahan konfigurasi belum terbaca, coba bersihkan cache Laravel dengan perintah berikut:

```bash
php artisan optimize:clear
```

## Menjalankan Pengujian

Aplikasi dapat diuji menggunakan PHPUnit melalui Laravel dengan perintah berikut:

```bash
php artisan test
```

Test yang tersedia mencakup beberapa alur penting, seperti:

- Halaman publik dan dashboard.
- Hak akses berdasarkan role.
- Pengajuan dan persetujuan Contributor.
- Pengiriman, revisi, persetujuan, dan penolakan resep.
- Pengiriman serta moderasi cerita kuliner.
- Sistem level dan pencatatan waktu membaca.
- Rating, ulasan, dan aktivitas pengguna.
- Pembatasan akses terhadap kiriman milik pengguna lain.

Untuk memeriksa format kode menggunakan Laravel Pint:

```bash
vendor/bin/pint --test
```

## Struktur Folder Penting

Berikut beberapa folder dan file penting yang sering digunakan saat mengembangkan project:

```text
baliculinary/
├── app/
│   ├── Http/Controllers/   # Controller aplikasi
│   ├── Models/             # Model dan relasi database
│   └── Services/           # Logika layanan, termasuk sistem level
├── bootstrap/
├── config/
├── database/
│   ├── migrations/         # Perubahan struktur database
│   ├── seeders/            # Data awal aplikasi
│   └── factories/           # Factory untuk kebutuhan pengujian
├── public/
│   └── Assets/              # Gambar, CSS, dan JavaScript publik
├── resources/
│   ├── css/
│   ├── js/
│   └── views/               # Blade templates
├── routes/
│   └── web.php              # Route website
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Catatan untuk Pengembangan

- Setiap anggota tim perlu membuat file `.env` dan menyiapkan database lokal di komputer masing-masing.
- GitHub digunakan untuk menyimpan kode project, bukan database MySQL yang ada di komputer masing-masing.
- Jangan commit `.env`, folder `vendor`, atau file hasil build/dependensi yang dikecualikan oleh `.gitignore`.
- Setelah mengambil perubahan terbaru dari GitHub, periksa dulu apakah ada migration baru sebelum menjalankan aplikasi.
- Jika ada migration yang belum dijalankan, gunakan perintah `php artisan migrate`. Hindari menghapus database yang sudah berisi data penting.
- Akun contoh yang dibuat oleh seeder hanya digunakan untuk keperluan pengembangan lokal. Ganti informasi login tersebut sebelum website digunakan secara publik.

## Tim Pengembang

Bali Culinary Guide dibuat melalui kerja sama tim. Bagian ini bisa diisi dengan nama setiap anggota dan tugas atau kontribusi masing-masing sesuai susunan tim akhir.

---

<p align="center">
  <strong>Bali Culinary Guide</strong><br>
  Yuk, kenali kuliner Bali lewat setiap hidangan dan ceritanya.
</p>
