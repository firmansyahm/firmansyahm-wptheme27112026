# HaoHaoMandarin

HaoHaoMandarin adalah tema classic WordPress yang menggunakan editor blok untuk isi halaman untuk landing page agensi digital. Proyek ini dibuat sebagai bagian dari tes untuk mendapatkan proyek, dengan fokus pada pengembangan WordPress, penggunaan AI dalam proses desain, dan cara kerja yang dapat ditinjau melalui Git.

## Menjalankan tema

Tema membutuhkan WordPress 6.6+ dan PHP 7.4+. Tema dapat langsung dipasang tanpa langkah build.

1. Clone repositori ini ke folder `wp-content/themes/haohaomandarin` pada instalasi WordPress.
2. Aktifkan **HaoHaoMandarin** melalui **Appearance → Themes**.
3. Buka **Appearance → HaoHaoMandarin**, lalu klik **Set up homepage**. Langkah ini membuat halaman awal yang dapat diedit dan menetapkannya sebagai halaman depan. Halaman yang sudah ada tetap tersimpan.
4. Buka situs untuk melihat hasilnya, lalu buka **Pages → Home** untuk mencoba mengedit judul, gambar, tombol, layanan, atau kartu portofolio.

Di **Appearance → Customize**, gunakan **Site Identity** untuk logo, nama situs, dan tagline, **Theme Styles** untuk warna dan tipografi, serta **Menus** untuk navigasi utama dan footer.

- **Header** mengatur warna atau gambar latar serta teks, tautan, dan warna tombol penawaran. Tombol desktop dan mobile memakai pengaturan yang sama.
- **Footer** mengatur warna atau gambar latar, judul menu, judul bagian penawaran, serta teks, tautan, dan warna tautan penawaran.

Kosongkan teks atau tautan penawaran untuk menyembunyikan tombol atau tautannya.

## Keputusan implementasi

- `patterns/landing.php` menyediakan konten awal. Saat penyiapan, WordPress menyimpannya sebagai blok di halaman **Home**, sehingga perubahan isi sehari-hari dapat dilakukan melalui dashboard.
- `front-page.php` memanggil `the_content()` untuk merender halaman depan yang dipilih di WordPress. `page.php`, `single.php`, dan `index.php` menangani hierarki template classic. `header.php` dan `footer.php` memuat bagian global. `theme.json` menyediakan pengaturan desain untuk editor blok, sementara `style.css` mengatur tampilan responsif.
- `functions.php` menangani penyiapan halaman dan shortcode formulir penawaran. Formulir menggunakan email administrator WordPress sebagai tujuan melalui `wp_mail()`. Fungsi pengiriman bergantung pada konfigurasi email instalasi. Jalur penolakan kiriman tidak valid sudah diuji secara lokal. Pengiriman email yang berhasil belum diverifikasi.

## Penggunaan AI dan Git

AI digunakan untuk membuat versi referensi visual yang lebih tajam dari gambar brief yang buram, serta menghasilkan ilustrasi latar hero dan tiga gambar konsep portofolio. Hasil penajaman membantu membaca hierarki dan susunan desain. Detail yang sulit dibaca, seperti harga, statistik, dan informasi kontak, masih memerlukan sumber asli. Portofolio pada tema ditampilkan sebagai contoh konsep.

Repositori ini dibuat publik agar reviewer dapat memeriksa kode, aset tema, dan riwayat perubahan. Untuk meninjau riwayat secara lokal, jalankan `git log --oneline` dari folder tema dan gunakan `git show <commit>` untuk membuka perubahan pada commit tertentu.

Verifikasi lokal mencakup render halaman depan, layout hero dua kolom di desktop, menu pada layar sempit, pemuatan aset hero, dan respons formulir terhadap kiriman tidak valid.
