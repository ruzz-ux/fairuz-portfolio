# Portofolio Mohammad Fairuz Amrullah

Website portofolio pribadi menggunakan **PHP Native**, HTML, CSS, dan JavaScript tanpa framework. Proyek ini disiapkan untuk dijalankan secara lokal menggunakan Laragon.

## Fitur

- Desain modern, responsif, dan nyaman dibuka melalui desktop maupun ponsel.
- Navigasi ke bagian Tentang, Keahlian, Proyek, Pendidikan, dan Kontak.
- Data profil dan daftar proyek dapat diubah dari satu file `config.php`.
- Formulir kontak dengan validasi server-side, token CSRF, dan honeypot sederhana.
- Pesan formulir disimpan ke `storage/messages.json` (tidak memerlukan database).
- Folder penyimpanan dilindungi dari akses web langsung melalui `.htaccess`.

## Cara menjalankan di Laragon

1. Ekstrak folder `fairuz-portfolio` ke folder `C:\laragon\www\`.
2. Buka Laragon, lalu klik **Start All**.
3. Buka browser dan kunjungi `http://localhost/fairuz-portfolio/`.
4. Jika Virtual Hosts Laragon aktif, alamat `http://fairuz-portfolio.test` juga dapat digunakan.

## Mengubah profil

Buka `config.php`, lalu sesuaikan:

- `name`, `role`, `tagline`, `short_bio`, dan `about`.
- `school`, `major`, dan `education_period`.
- `email` dan `whatsapp`.
- URL akun pada bagian `socials`.
- Daftar `projects` beserta deskripsi dan teknologi yang digunakan.

WhatsApp harus menggunakan format internasional tanpa tanda `+`, misalnya `6281234567890`. Jangan mengisi data contoh tersebut sebagai nomor sungguhan.

## Tentang formulir kontak

Formulir menyimpan pesan ke `storage/messages.json`. Fitur ini **tidak mengirim email otomatis**. Untuk melihat pesan, buka file tersebut melalui editor kode di komputer lokal. Jangan unggah file pesan ke repositori publik. Pastikan konfigurasi Apache mengizinkan penggunaan `.htaccess` agar folder `storage` terlindungi; untuk server produksi, simpan data di luar document root atau gunakan pengaturan akses server yang sesuai.

## Persyaratan

- Laragon dengan Apache dan PHP 8.0 atau lebih baru.
- Tidak membutuhkan ekstensi tambahan di luar PHP standar.
- Tidak membutuhkan Composer, framework, Node.js, atau database.
