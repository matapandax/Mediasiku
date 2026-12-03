# Mediasiku

Aplikasi mediasi **full Laravel 13 + Blade**. Semua halaman dirender oleh PHP. Tidak membutuhkan React, Node.js, npm, atau Vite. CSS responsif tersedia langsung di `public/css/app.css`.

## Screenshot halaman

Tangkapan layar halaman publik dalam bahasa Indonesia, diambil dari aplikasi yang berjalan pada 3 Desember 2026. Tampilan desktop menggunakan viewport 1440 × 1000; tampilan mobile menggunakan 390 × 844. Gambar mencakup seluruh panjang halaman.

### Beranda

![Beranda Mediasiku](docs/screenshots/beranda.png)

<details>
<summary>Layanan</summary>

![Halaman layanan](docs/screenshots/layanan.png)

</details>

<details>
<summary>Tentang</summary>

![Tentang Mediasiku](docs/screenshots/tentang.png)

</details>

<details>
<summary>Bantuan dan FAQ</summary>

![Bantuan dan FAQ](docs/screenshots/bantuan.png)

</details>

<details>
<summary>Pustaka referensi</summary>

![Pustaka referensi](docs/screenshots/referensi.png)

</details>

<details>
<summary>Login</summary>

![Halaman login](docs/screenshots/login.png)

</details>

<details>
<summary>Registrasi</summary>

![Halaman registrasi](docs/screenshots/registrasi.png)

</details>

<details>
<summary>Beranda versi mobile</summary>

![Beranda versi mobile](docs/screenshots/beranda-mobile.png)

</details>

## Kebutuhan

- PHP 8.3+ dengan ekstensi standar Laravel, PDO SQLite, dan Fileinfo.
- Composer 2.

## Menjalankan

```sh
composer install
composer run setup
php artisan serve
```

Buka `http://127.0.0.1:8000`. `composer run setup` membuat `.env`, application key, database SQLite, dan tabel. Jalankan setup sekali saat instalasi pertama; jangan jalankan ulang `key:generate` pada aplikasi yang sudah digunakan.

Jika menggunakan Laravel Herd, akses `http://mediasiku2.test` setelah setup. Pastikan document root mengarah ke `public/`. Atur `APP_URL` di `.env` sesuai alamat yang digunakan.

Database default: `database/database.sqlite`. Untuk MySQL, ubah `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu jalankan `php artisan migrate`.

## Menjalankan dengan Docker

Pasang dan jalankan Docker Desktop dengan Docker Compose v2, lalu:

```sh
docker compose up -d --build
```

Buka `http://localhost:8080`. Image berisi PHP 8.3, Apache, dan dependensi Composer; tidak perlu PHP atau Composer di komputer host. Saat container dimulai, entrypoint menyiapkan application key, database SQLite, dan migrasi secara otomatis.

Database Docker terpisah dari database Laravel Herd. Akun lokal yang sudah dibuat **tidak otomatis disalin**. Untuk mencoba dengan akun demo yang tercantum di bawah:

```sh
docker compose exec --user www-data app php artisan db:seed --class=DemoSeeder
```

Atau buat akun administrator sendiri:

```sh
docker compose exec --user www-data app php artisan mediasiku:create-admin
```

Database, dokumen, sesi, dan application key disimpan pada named volume `app-storage`, sehingga tetap tersedia setelah `docker compose down` dan `up`. Perintah `docker compose down -v` menghapus volume beserta datanya. `.env`, database, dokumen lokal, dan folder `vendor` host tidak disertakan ke image.

Perintah sehari-hari:

```sh
docker compose ps
docker compose logs -f app
docker compose down
```

Kode aplikasi disalin saat build. Setelah mengubah kode, jalankan kembali `docker compose up -d --build`. Dependensi pengembangan dan pengujian tidak disertakan dalam image ini; jalankan `composer test` pada instalasi lokal.

Konfigurasi opsional dapat diberikan melalui environment shell atau `.env` host:

| Variabel | Default | Kegunaan |
| --- | --- | --- |
| `DOCKER_APP_PORT` | `8080` | Port HTTP pada host |
| `DOCKER_APP_URL` | `http://localhost:8080` | URL aplikasi, sesuaikan jika port/domain berubah |
| `DOCKER_APP_ENV` | `local` | Gunakan `production` untuk deployment; DemoSeeder hanya tersedia pada `local`/`testing` |
| `DOCKER_APP_KEY` | Dibuat otomatis | Opsional: application key Laravel dalam format `base64:`; jangan ubah key setelah data dipakai |

Contoh menggunakan port lain:

```sh
DOCKER_APP_PORT=8081 DOCKER_APP_URL=http://localhost:8081 docker compose up -d --build
```

Port default hanya dipublikasikan ke `127.0.0.1`. Untuk deployment, sesuaikan domain, environment, pengaturan HTTPS/reverse proxy, dan backup volume sesuai server yang digunakan.

## Akun dan peran

Registrasi publik membuat akun **pemohon**. Buat administrator dengan:

```sh
php artisan mediasiku:create-admin
```

Administrator dapat mengubah akun yang sudah terdaftar menjadi mediator lewat **Kelola pengguna**, menugaskan mediator ke kasus, serta mengatur status dan jadwal. Mediator hanya dapat melihat dan memperbarui kasus yang ditugaskan kepadanya. Pemohon hanya dapat melihat kasus dan dokumennya sendiri.

Untuk mencoba aplikasi lokal dengan data contoh:

```sh
php artisan db:seed --class=DemoSeeder
```

| Peran | Email | Kata sandi lokal |
| --- | --- | --- |
| Pemohon | john@example.com | password |
| Mediator | jane@example.com | password |
| Administrator | admin@example.com | password |

DemoSeeder hanya berjalan pada environment `local` atau `testing`, dan tidak dijalankan otomatis saat setup. Seeder tidak menimpa akun yang sudah ada.

## Fitur

- Beranda, tentang, layanan, dan bantuan dalam bahasa Indonesia/Inggris.
- Registrasi, login dengan password hash, sesi server, logout, CSRF, dan pembatasan percobaan login.
- Dashboard berdasarkan data database untuk pemohon, mediator, dan administrator.
- Pengajuan kasus dengan validasi dan unggahan hingga 10 berkas, masing-masing maksimal 10 MB.
- Dokumen disimpan privat di `storage/app/private`; unduhan memerlukan autentikasi dan izin akses kasus. Tidak perlu `storage:link`.
- Penugasan mediator, perubahan status, dan jadwal sesi dalam zona waktu Asia/Jakarta.
- Asisten hukum dengan pencarian referensi GitHub dan sumber wawancara, dilengkapi tautan sumber.

Sesuaikan `upload_max_filesize` dan `post_max_size` PHP bila ingin mengunggah berkas besar (misalnya 10M dan 110M untuk sepuluh berkas). Video konferensi, pembayaran, tanda tangan digital, dan konsultasi AI generatif belum terintegrasi.

## Asisten hukum

Tombol **Tanya asisten** tersedia pada halaman situs. Asisten menjawab pertanyaan dari referensi lokal, menampilkan tautan sumber, dan menawarkan **Ajukan mediasi** jika jawaban belum tersedia. Pengunjung dapat bertanya tanpa login; pengajuan mediasi tetap memerlukan akun pemohon. Tombol percakapan baru membersihkan tampilan percakapan, dan percakapan tidak disimpan di browser atau database. Pertanyaan dikirim ke endpoint Laravel `POST /legal-assistant`, maksimal 2.000 karakter dan 30 pertanyaan per menit.

Halaman **Ajukan kasus** langsung menampilkan formulir judul, uraian, kategori, prioritas, tanggal, dan dokumen pendukung. Pengajuan tidak memerlukan pemeriksaan pertanyaan melalui asisten. Kasus dan berkas baru disimpan ketika formulir dikirim. Asisten memerlukan JavaScript; formulir pengajuan dan halaman pustaka referensi tetap dapat digunakan tanpa JavaScript.

Jawaban hukum diambil dari snapshot 204 entri `Glosarium-MA` pada [NusantaraLaw-Corpus](https://github.com/Bayhaqieee/NusantaraLaw-Corpus), revisi `677c411d09027c2d8f98e4fdcc53dcb99ad40821`, disimpan di `resources/knowledge/legal-glossary.json`. Pencarian menggunakan pencocokan istilah, sinonim Indonesia/Inggris, toleransi salah ketik ringan, dan ambang relevansi. Pencarian tidak memakai AI generatif, embedding, API key, atau koneksi internet. Isi glosarium tetap berbahasa Indonesia. Dokumen lampiran kasus belum diekstrak/dianalisis otomatis.

Tautan sumber ditampilkan bersama hasil. Lisensi basis data **ODbL 1.0** dan atribusi ada di `resources/knowledge/NOTICE.md`. Halaman `/references` menjelaskan sumber, revisi, lisensi, dan batas cakupannya; snapshot tersedia di `/references/dataset`. URL halaman sumber lama tetap dialihkan ke halaman pustaka referensi. Docker menyertakan data referensi ketika image dibangun ulang.

Snapshot dapat memuat kekeliruan atau ketentuan lama. Kutipan glosarium merupakan referensi umum, bukan penilaian atau keputusan atas kasus. Periksa peraturan terbaru pada sumber resmi sebelum menerapkannya pada perkara.

### Sumber wawancara

Dokumen `daftar pertanyaan penelitian mediasi.docx` tersimpan sebagai data terstruktur pada `resources/knowledge/interview-mediasi-adat.json`: 30 pertanyaan dalam sembilan bagian, **belum berisi jawaban narasumber**. Nomor paragraf serta SHA-256 file asal dipertahankan; file DOCX asli tidak dipublikasikan sebagai unduhan.

Pertanyaan dengan `answer: null` dan `reviewed: false` tidak digunakan sebagai jawaban. Ketika jawaban wawancara yang diizinkan untuk dipublikasikan sudah tersedia, isi `answer`, tinjau materinya, dan ubah `reviewed` menjadi `true`. Kutipan jawaban tersebut mendapat label **Sumber wawancara**, dibedakan dari glosarium/peraturan. Topik yang belum dijawab tetap dapat dirujuk sebagai keterangan cakupan, kemudian pengguna melanjutkan ke formulir mediasi.

## Pengujian

```sh
composer test
```

Pengujian memakai SQLite in-memory, tidak mengubah database lokal. Mencakup autentikasi, validasi, akses berdasarkan peran, pengajuan kasus, unggahan privat, penugasan mediator, dan render halaman Blade.

## Struktur

`routes/web.php` mendefinisikan URL. `app/Http/Controllers` menangani request. `app/Models` dan `database/migrations` mengatur database. `app/Policies` membatasi akses kasus. Halaman berada di `resources/views`, terjemahan di `lang`, dan stylesheet di `public/css/app.css`.

Panduan framework: [dokumentasi Laravel](https://laravel.com/docs/13.x).
