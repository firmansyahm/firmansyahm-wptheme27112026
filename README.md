# HaoHaoMandarin

HaoHaoMandarin adalah tema Classic WordPress untuk landing page agensi digital, dengan editor blok untuk mengelola isi halaman. Proyek ini dibuat sebagai bagian dari tes pengembangan yang mencakup WordPress, penggunaan AI dalam proses desain, dan cara kerja yang dapat ditinjau melalui Git.

## Instalasi

Tema membutuhkan WordPress 6.6+ dan PHP 7.4+ dan dapat langsung dipasang tanpa langkah build.

1. Clone repositori ini ke `wp-content/themes/haohaomandarin` pada instalasi WordPress.
2. Aktifkan **HaoHaoMandarin** melalui **Appearance → Themes**.
3. Buka **Appearance → HaoHaoMandarin** dan klik **Set up homepage**. Penyiapan menyiapkan halaman Home, About, Services, Portfolio, Blog, dan Contact, lalu menetapkan Home sebagai halaman depan statis. Halaman yang sudah disiapkan akan dipakai kembali saat penyiapan diulang.
4. Penyiapan pertama mengisi enam layanan, lima konsep portofolio, satu artikel contoh, dan menu **Footer services**. Penyiapan berikutnya mempertahankan perubahan editor. Jika sudah ada menu utama atau footer kustom, tambahkan halaman Blog dan Contact ke menu tersebut.

## Mengatur tampilan global

- **Appearance → Customize → Site Identity** mengatur logo, nama situs, dan tagline.
- **Theme Styles** mengatur warna latar, warna teks, dua warna aksen, dan pilihan font utama.
- **Header** mengatur warna atau gambar latar serta teks, tautan, warna latar, dan warna teks tombol penawaran. Pengaturan tombol dipakai di desktop dan mobile.
- **Footer** mengatur warna atau gambar latar, pengantar, judul kolom, profil sosial, email, telepon, alamat, jam operasional, serta tautan penawaran opsional. Kosongkan teks atau URL untuk menyembunyikan tautan atau tombol penawaran.
- **Menus** mengatur item dan urutan navigasi. Buat menu, tambahkan halaman dari daftar **Pages**, lalu tetapkan ke lokasi **Primary menu**, **Footer menu**, atau **Footer services**. Lokasi Primary dan Footer menampilkan navigasi bawaan selama belum memiliki menu.

Spacing, breakpoint responsif, dan kerangka header serta footer ditentukan oleh tema agar tampilan konsisten antarhalaman.

## Mengedit halaman dan konten dinamis

- **Pages → Home** untuk mengubah teks, gambar, tombol, dan susunan bagian. Bagian **Pricing** memakai blok biasa. Ilustrasi, harga, daftar fitur, dan tombol dapat diubah langsung di halaman Home.
- **Pages → Home → Quote form** untuk mengubah label, pilihan proyek, teks tombol, serta pesan sukses dan gagal melalui panel **Block**. Susunan field wajib mengikuti struktur formulir tema. Gunakan **Preview** untuk melihat halaman lengkap bersama header dan footer.
- **Pages → About**, **Pages → Services**, dan **Pages → Portfolio** untuk mengubah judul, pengantar, dan susunan blok pada tiap halaman.
- **Services → All Services** untuk mengelola judul, isi detail, **Excerpt**, ikon, urutan, dan gambar unggulan. Home menampilkan hingga enam layanan sesuai urutan. Halaman Services menampilkan semua layanan yang dipublikasikan.
- **Portfolio → All Projects** untuk mengelola judul, isi detail, **Excerpt**, tag kategori, urutan, dan **Featured Image**. Query Loop pada Home mengambil hingga sepuluh proyek menurut urutan. Lima kartu terlihat sekaligus di desktop dan sisanya dapat digeser. Portfolio memakai daftar berhalaman. Jumlah dan urutan proyek dapat diatur pada blok **Query Loop**.
- **Pages → Blog** mengatur pengantar dan Query Loop artikel. Kelola isi setiap artikel di **Posts**. Template Classic `single-post.php` menampilkan tanggal, judul, gambar unggulan jika tersedia, dan isi artikel.
- **Pages → Contact** mengatur pengantar, langkah berikutnya dan formulir. Label, placeholder dan pilihan formulir dapat diubah melalui panel blok.

## Dasar implementasi

Tema memakai hierarki template PHP Classic. `front-page.php` dan template halaman menampilkan konten blok yang disimpan WordPress. `patterns/` menyediakan susunan awal saat penyiapan. `theme.json` mengatur palet dan tipografi blok, sementara `style.css` dan `assets/reference.css` mengatur layout responsif. `inc/services.php` dan `inc/portfolio.php` mendaftarkan post type, dan `inc/editor-blocks.php` menyediakan blok dinamis dengan pratinjau untuk editor.

## Permintaan penawaran

Permintaan yang valid disimpan di **Dashboard → Quote Requests** sebelum WordPress mencoba mengirim notifikasi ke email administrator. Daftar ini hanya tersedia bagi pengguna dengan izin **Manage Options**, yang secara bawaan dimiliki administrator. Buka entri untuk melihat rincian permintaan dan status percobaan email. Status diterima oleh sistem email menunjukkan bahwa `wp_mail()` menerima permintaan pengiriman. Penerimaan di kotak masuk perlu diverifikasi melalui layanan email.

Jika email gagal, permintaan tetap tersimpan dan pengunjung menerima konfirmasi. Pesan konfirmasi tersebut bisa diubah di **Pages → Home → Quote form**. WordPress Cron membersihkan log yang berumur lebih dari 30 hari secara berkala.

## Penggunaan AI dan Git

Referensi visual utama berukuran 772 × 2036 piksel. Sebanyak 37 ikon digambar ulang dengan garis vektor dan diekspor sebagai WebP transparan beresolusi tinggi. Grid hero dirender pada 2550 × 2130 piksel. Dua ilustrasi paket dan lima thumbnail proyek dibuat ulang dengan ImageGen mengikuti komposisi referensi. Thumbnail proyek berukuran 1200 × 600 piksel dan dapat diganti melalui Featured Image pada entri Portfolio. Barlow dan Barlow Semi Condensed dimuat dari tema dengan lisensi SIL Open Font License di `assets/fonts/OFL.txt`. Konten utama tetap berupa teks dan blok WordPress.

Harga dan statistik pada Home mengikuti mockup dan perlu dikonfirmasi sebelum publikasi. Garis pendek pada kartu dan footer mengikuti elemen dekoratif referensi. Isi detail kontak dan URL profil sosial di Customizer untuk mengaktifkannya.

Repositori ini disiapkan untuk reviewer agar kode, aset tema, dan riwayat perubahan dapat ditinjau. Gunakan `git log --oneline` untuk melihat riwayat dan `git show <commit>` untuk memeriksa perubahan tertentu.

## Verifikasi lokal

Verifikasi lokal mencakup Home pada lebar 772, 1440 dan 390 piksel, navigasi portofolio, halaman Blog, tautan artikel tunggal, serta formulir pada Contact. Untuk mengulang pemeriksaan, buka menu utama di Home, geser daftar proyek, lalu buka artikel melalui Blog dan periksa Contact di ponsel.

Pengiriman email penawaran sampai ke kotak masuk dan deployment publik masih perlu diverifikasi.
