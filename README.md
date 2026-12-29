# Garuda Newspaper

Kami di [Garuda Website](https://www.garuda.website/) membuat Garuda Newspaper sebagai tema WordPress berita yang ringan dan cepat. Tema ini kami pakai dan rawat di [Garuda Citizen](https://www.garudacitizen.com/), dan kami bagikan di sini untuk siapa pun yang membutuhkan fondasi portal berita yang bersih.

**Versi:** 2.0.61

## Tentang

Garuda Newspaper adalah tema majalah/berita dua kolom buatan kami dengan palet hitam, mint, dan magenta. Tema ini dibangun untuk pembaca ponsel terlebih dahulu: tipografi Oswald untuk judul dan Roboto untuk isi, wadah konten 1240px, serta tata letak yang ringkas agar halaman artikel nyaman dibaca dan cepat dimuat.

Tema ini tidak memakai page builder dan tidak bergantung pada plugin tambahan untuk fungsi tampilannya. Pengaturan SEO diserahkan kepada plugin SEO yang aktif di situs.

## Fitur utama

- Tata letak berita: halaman depan dengan blok unggulan, kartu artikel per kategori, arsip, pencarian, dan halaman artikel tunggal.
- Mode gelap yang tersimpan di peramban pembaca, dengan tombol pengalih di header dan drawer.
- Drawer menu mobile setinggi layar dengan daftar kategori berikon dan lencana jumlah artikel.
- Header mobile tiga kolom: menu di kiri, logo di tengah, pencarian di kanan.
- Dukungan logo kustom, menu navigasi terdaftar, dan area widget sidebar.
- Gambar unggulan (featured image), komentar berulir, dan formulir pencarian bawaan.
- HTML5, embed responsif, dan blok lebar penuh (align-wide) untuk editor blok.
- Ramah SEO dan Core Web Vitals: markup bersih, aset minimal, dan tanpa redirect konten acak bawaan WordPress.
- Siap diterjemahkan (text domain `garuda-news`).

## Kebutuhan

- WordPress 6.0 atau lebih baru
- PHP 8.0 atau lebih baru

## Cara pasang

1. Unduh repositori ini sebagai ZIP, atau salin folder tema ke `wp-content/themes/garuda-news`.
2. Di dasbor WordPress, buka **Tampilan → Tema → Tambah Baru → Unggah Tema**, pilih berkas ZIP, lalu pasang.
3. Aktifkan tema **Garuda Newspaper**.
4. Atur logo dan menu melalui **Tampilan → Sesuaikan**, lalu susun widget sidebar bila diperlukan.

## Struktur berkas

- `style.css` — keterangan tema dan seluruh gaya tampilan.
- `functions.php` — dukungan tema, menu, widget, dan penyesuaian perilaku WordPress.
- `front-page.php`, `single.php`, `archive.php`, `page.php`, `search.php`, `404.php` — templat halaman.
- `header.php`, `footer.php`, `sidebar.php`, `comments.php`, `searchform.php` — bagian tata letak.
- `template-parts/` — kartu artikel dan blok pendukung.
- `assets/js/garuda-news.js` — interaksi antarmuka (drawer, mode gelap, pencarian).

## Lisensi

GNU General Public License v2 atau yang lebih baru. Lihat <https://www.gnu.org/licenses/gpl-2.0.html>.
