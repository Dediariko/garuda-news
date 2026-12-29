# Garuda News 2.0.17 — Tema WordPress Garuda Citizen

Dibangun ulang lokal 12 Desember 2026 mengikuti mockup final
"Mockup Garuda News Sama Persis" dan spesifikasi pemilik hari itu.
Sudah terpasang untuk **pratinjau** di garudacitizen.com
(12 Des 2026), **tidak aktif** — tema aktif tetap Zox News.
Aktivasi menunggu persetujuan pemilik terpisah.

## Catatan versi 2.0.17 (12 Des 2026)

Drawer mobile pas setinggi layar dan tidak bergerak atas
pesan pemilik 22:27 WIB ("Ukuran pas tinggi nya dan tidak
bergerak"): panel fixed height 100dvh (fallback 100vh),
overlay setinggi viewport, isi scroll di dalam drawer
(overscroll-behavior contain), kepala sticky tetap. Halaman
belakang terkunci saat drawer terbuka — posisi scroll
disimpan dan body dipaku di posisi itu, dikembalikan persis
saat ditutup, jadi halaman tidak melompat/bergeser. Kunci
yang sama dipakai pencarian layar penuh.

## Catatan versi 2.0.16 (12 Des 2026)

Drawer mobile disamakan persis drawer pezmp3.com atas
perintah pemilik 22:26 WIB ("Seperti ini saja.. sama
persis ya"): panel putih kiri 88%, overlay kanan gelap,
kepala logo kiri + X kanan dengan garis bawah, menu ikon
garis tipis Beranda/Tentang/Kontak, garis pemisah inset,
kategori berikon dengan lencana pill abu, item aktif/hover
latar abu membulat penuh (lencana aktif transparan),
ikon sosial kotak membulat berbingkai tipis, Kebijakan
Privasi + Syarat dan Ketentuan tebal, garis, © Garuda
Citizen, Theme by Garuda Website. Jarak/padding/ukuran
font mengikuti proporsi tangkapan. Tombol Mode gelap tetap
di drawer; logo header mobile tengah tetap.

## Catatan versi 2.0.15 (12 Des 2026)

Drawer mobile diganti gaya pezmp3 atas perintah pemilik
22:22 WIB ("Seperti ini saja ya", tangkapan drawer
pezmp3.com), menggantikan drawer full layar 2.0.13: panel
kiri sekitar 88% lebar (maks 640px), sisa kanan overlay
gelap halaman terlihat, kepala logo + tombol tutup X,
menu ikon Beranda/Tentang/Kontak, tombol Mode gelap tetap
di drawer sebaris gaya menu, garis pemisah, daftar
kategori berikon dengan lencana jumlah, ikon sosial
berbingkai membulat, Kebijakan Privasi + Syarat dan
Ketentuan, © Garuda Citizen, Theme by Garuda Website.
Desktop drawer tetap panel gelap mockup. Tambahan pemilik
22:23 WIB ("Logo di tengah ya"): logo header mobile di
tengah persis — hamburger kiri, logo tengah, pencarian
kanan, kolom samping sama lebar.

## Catatan versi 2.0.14 (12 Des 2026)

Tombol mode gelap dihapus dari header mobile atas perintah
pemilik 22:21 WIB ("Hapus tempatkan di drawer saja") dan
ditempatkan di dalam drawer. Tombol Dark di bilah bawah
mobile tetap ada; mode gelap bekerja dari drawer + bilah
bawah, pilihan tersimpan.

## Catatan versi 2.0.13 (12 Des 2026)

Drawer/menu geser mobile full layar HP atas perintah
pemilik 22:19 WIB ("Ini full layar HP saja ya"): lebar
100vw penuh, logo + tombol tutup sticky di atas, daftar
kategori scroll di dalam drawer, menutupi bilah bawah
(z-index drawer di atasnya). Desktop drawer tetap panel
mockup.

## Catatan versi 2.0.12 (12 Des 2026)

Perbaikan overflow horizontal artikel mobile dari tangkapan
HP pemilik 22:16 WIB (artikel NTB bergeser, teks terpotong
kiri, ruang putih kanan). Penyebab: hanya body yang
overflow-x:clip (html tidak), dan anak grid .gn-single /
.gn-article tanpa min-width:0 sehingga lebar minimum isi
(tabel/motion embed/kata panjang) melebarkan kolom artikel
melewati layar. Kini html+body overflow-x:clip, anak grid
dan .gn-entry min-width:0 max-width:100%, semua
img/figure/iframe/video/embed/object max-width:100%,
alignwide/alignfull dibatasi 100%, tabel scroll dalam
wadahnya, pre scroll, tautan/kata panjang overflow-wrap,
hero full-bleed dibatasi 100vw. Desktop tidak berubah.

## Catatan versi 2.0.11 (12 Des 2026)

Gambar unggulan single post bingkai 16:9 cover tetap
(!important), tidak memanjang mengikuti rasio asli.

## Catatan versi 2.0.10 (12 Des 2026)

Perbaikan logo drawer mobile dari test live: logo lama
tampil hanya ikonnya karena teks putih logo hilang di atas
drawer terang (latar hitam logo dicabut di blok mobile).
Logo drawer kini utuh proporsional di atas latar hitam
membulat, terang maupun gelap, sesuai mockup.

## Catatan versi 2.0.9 (12 Des 2026)

Audit menyeluruh mockup final vs tema atas perintah pemilik
22:06 + 22:08 WIB ("Pastikan seperti mockup.. sekarang tidak
seperti mockup"; "Tidak sama.. bahkan font nya juga beda").
Font disamakan persis mockup: Oswald 400/500/600/700 +
Roboto 400/500/700 italic 400 dimuat Google Fonts
display=swap + preconnect (sebelumnya font sistem/Arial
Narrow). Great Vibes tidak dimuat: elemen script mockup
digantikan gambar logo footer lama (pengecualian pemilik).
Seluruh penyimpangan layout/ukuran/jarak/warna/tipografi
diperbaiki: featured overlay + trending bernomor, blok
kategori lebar penuh big/mid/list + Lifestyle life2/life4,
tab pita mint, nav magenta, drawer dua gaya, pencarian,
single desktop tanpa breadcrumb/subjudul, akhir artikel,
komentar, footer, bilah bawah pil mint. Rincian:
../audit-mockup-vs-tema-2.0.9.md. Pengecualian tetap: logo
header lama kuning sementara, logo footer lama, iklan
dihapus sementara. Breakpoint mobile tetap 900px.

## Catatan versi 2.0.8 (12 Des 2026)

Perbaikan bilah bawah mobile dari tangkapan HP pemilik
12 Des 2026 22:03 WIB: item kelima (Go Top) terpotong
keluar kanan layar. Item bilah bawah kini flex:1 1 0
dengan min-width:0 dan lebar 20%, label nowrap dengan
ellipsis, ikon tidak menyusut/mendorong, dan bilahnya
width:100% max-width:100vw overflow:hidden — lima item
muat penuh tanpa overflow horizontal.

## Catatan versi 2.0.7 (12 Des 2026)

Perbaikan urutan homepage mobile dari tangkapan HP pemilik
12 Des 2026 22:01 WIB: sesudah breakpoint 900px, homepage
mobile mulai dengan pita Trending, bukan berita utama.
Urutan mobile kini sesuai mockup final lewat CSS order di
blok max-width:900px: berita utama besar, lalu
Latest/Videos/Galleries, lalu Trending, disusul blok
kategori dan Terpopuler. Desktop tidak berubah.

## Catatan versi 2.0.6 (12 Des 2026)

Perbaikan responsif dari tangkapan HP pemilik 12 Des 2026
21:58 WIB: breakpoint mobile 680px tidak terpicu di HP
pemilik sehingga tampil layout tablet menyempit. Breakpoint
mobile dinaikkan ke max-width:900px (header mobile lengket,
tanpa bar kategori, satu kolom, bilah bawah, drawer; artikel
satu kolom rel kiri tersembunyi), tablet dibatasi
901-1024px, desktop >1024px tidak berubah.

## Catatan versi 2.0.5 (12 Des 2026)

Dua perintah pemilik 12 Des 2026 21:45-21:48 WIB:

1. Logo header memakai logo lama kuning untuk sementara.
   Pratinjau 2.0.3/2.0.4 membuktikan logo kustom WordPress
   TIDAK diatur (logo lama diatur di Zox News Options), jadi
   berkasnya kini dirujuk langsung dari media situs seperti
   logo footer: uploads/2026/12/logo-garuda-citizen-header.webp
   (1000x209, logo header tema lama, HTTP 200). Berlaku
   masthead desktop, header mobile, drawer, pencarian; bisa
   diganti lewat Customizer "Logo Header", kosong = berkas
   lama itu. Footer tetap logo footer lama serif.
2. "Iklan nya.. sementara di hapus ya" — iklan SEO bawaan
   dihapus sementara. Slot/widget tetap ada untuk nanti;
   widget kosong tidak menampilkan apa-apa (tanpa iklan
   animasi, label "Iklan", ruang kosong, atau jarak sisa).
   Widget yang diisi pemilik tetap tampil.

## Catatan versi 2.0.4 (12 Des 2026)

Perintah pemilik 12 Des 2026 21:46 WIB: "Logo footer tetap
Logo footer yaang sebelumnya". Footer kini memakai logo
footer sebelumnya (gambar footer lama situs GARUDA CITIZEN
serif + truly of Indonesia, 300x182, dari media situs
uploads/2026/11/logo-jateng-footer-truly-of-indonesia.png;
bisa diganti lewat Customizer "Logo Footer"), BUKAN logo
header lama. Header/mobile/drawer/pencarian tetap logo lama
kuning sementara (2.0.3). Baris tagline teks dihapus karena
gambar footer sudah memuat "truly of Indonesia".

## Catatan versi 2.0.3 (12 Des 2026)

Perintah pemilik 12 Des 2026 21:45 WIB: "Untuk logo nya.
Gunakan logo lama. Warna kuning untuk sementara ya". Logo
lama situs (gambar kuning-putih yang diatur sebagai logo
kustom WordPress) dipakai lagi untuk sementara di semua
tempat logo tampil — masthead desktop, header mobile,
drawer, pencarian, footer — menggantikan logo teks mint
bawaan tema 2.0.1/2.0.2. Dukungan `custom-logo` dikembalikan;
`gn_logo()` memakai logo kustom bila diatur dan jatuh ke
logo teks bila tidak ada. Logo proporsional, tidak terpotong,
tinggi dibatasi (masthead 52px, mobile 36px, drawer 38px
dengan latar hitam agar teks putih terbaca di drawer terang,
pencarian 40px, footer 72px). Kuning hanya pada logo lama
ini untuk sementara; palet lain tetap hitam/mint/magenta.

## Catatan versi 2.0.2 (12 Des 2026)

Diagnosis pratinjau: beranda pratinjau benar Garuda News,
tetapi klik artikel/arsip di dalam pratinjau menampilkan HTML
tema lama Zox utuh (logo kuning, menu kuning, YOU MAY
LIKE/DON'T MISS). Penyebab: `wp_deregister_script('jquery')`
di front-end memutus skrip pratinjau Customizer WordPress
(`customize-preview` bergantung jQuery untuk menjaga changeset
saat navigasi iframe), sehingga klik tautan kehilangan
changeset dan memuat halaman live tema lama. Perbaikan:
jQuery tidak dicabut saat `is_customize_preview()`; untuk
pengunjung biasa jQuery tetap dicabut demi CWV. JS tema
diperiksa: tidak ada `preventDefault`/penyadapan tautan yang
bisa memutus navigasi pratinjau. Sesudah unggah 2.0.2,
pratinjau ulang dan klik artikel + arsip dari dalam pratinjau
— keduanya harus tetap Garuda News.

## Catatan versi 2.0.1 (12 Des 2026)

Temuan pratinjau: halaman artikel menampilkan gambar logo
kuning-putih lama dan bar kategori kuning, beranda sudah benar.
Penyebab di tema: `gn_logo()` memakai logo kustom WordPress
bila diatur — logo lama situs berwarna kuning. Perbaikan:
logo kustom tidak lagi dipakai sama sekali (dukungan
custom-logo dicabut); semua halaman memakai logo teks bawaan
GARUDA putih + CITIZEN mint (drawer terang: CITIZEN magenta
agar tidak silau di putih). Masthead, bar kategori, header
mobile, dan footer dikunci `background:#000!important` agar
CSS plugin/tema lama tidak bisa mewarnainya. Sesudah unggah
2.0.1, pratinjau ulang beranda + artikel + arsip + pencarian +
404 dan pastikan tanpa kuning di semua halaman. Versi 1.0.0 (palet navy/teal/lime) sudah usang,
jangan dipakai.

## Spesifikasi yang diterapkan

- Gaya/layout sama persis tema sekarang (Zox News), mesin ringan
  baru: SEO friendly + Core Web Vitals. Tanpa jQuery, Font Awesome,
  jQuery UI, infinite scroll, auto-load artikel (ALP), WooCommerce.
- Palet hitam, mint `#0be6af`, magenta `#ff005b`, putih/abu netral.
  Tanpa kuning/teal/lime/navy. Teks mint di latar putih diganti
  magenta (silau); mint hanya di latar hitam/gelap dan pita mint
  berteks hitam. Hover/klik tautan kartu abu-abu. Tautan isi
  artikel biru standar garis bawah putus-putus mint (terang) /
  biru terang (gelap), hover garis solid. Logo CITIZEN + ikon
  mint, proporsional tidak terpotong (selalu logo teks bawaan
  tema; logo kustom lama berwarna kuning tidak dipakai).
- Desktop: iklan leaderboard atas header, masthead hitam logo
  tengah + iklan samping logo, bar kategori hitam satu baris,
  Featured 3 kolom Trending (pita magenta)–berita besar–
  Latest/Videos/Galleries (tab), blok kategori pita mint miring,
  tautan tengah `MORE <KATEGORI> →` magenta, angka Terpopuler
  miring rata atas, footer hitam logo + "truly of Indonesia" +
  sosial. **Tanpa alamat kantor.**
- Single post desktop sama asli: wadah 1200px, rel kiri 340px
  (label kategori, judul kecil, tombol bagikan berwarna
  Facebook/Twitter/Pinterest/email, daftar terkait se-kategori,
  iklan sidebar) + jarak 35px + isi utama 825px, tanpa sidebar
  kanan. Label kategori magenta miring di atas judul.
- Mobile: header hitam lengket hamburger–logo–pencarian–bulan,
  tanpa bar kategori hitam, bilah bawah tetap halus
  Home–Share–Menu–Dark–Go Top, drawer kiri gaya Garuda Lite
  (logo + X, Beranda/Tentang/Kontak, kategori + lencana jumlah,
  sosial, Kebijakan Privasi/Syarat dan Ketentuan,
  © Garuda Citizen, Theme by Garuda Website), teks drawer ringan.
- Artikel: equalizer warna-warni 9 batang satu baris sebelum
  breadcrumb; excerpt sebagai subjudul; meta satu baris kecil
  (avatar 28px, nama tebal, "Diperbarui: tanggal · menit baca",
  ikon bagikan kanan); gambar unggulan cover 16:9
  `object-fit: cover`; caption kecil abu tanpa latar abu
  (figcaption terstyling); daftar isi otomatis melayang (tombol
  pil kanan, panel dari H2 isi, sorotan aktif); akhir artikel
  Topik Terkait satu baris, Berikutnya/Jangan Lewatkan label
  magenta (desktop 2 kolom), kotak penulis + bio, pita magenta
  Mungkin Anda Suka + terkait (desktop grid 2 kolom); komentar
  konsep asli (pita magenta jumlah komentar, avatar, nama
  kapital — terdaftar magenta, tamu hitam — tanggal, tombol abu
  "Log masuk untuk membalas", balasan menjorok).
- Pencarian layar penuh hitam: hamburger–logo–tutup,
  "Mau Cari Apa?", kotak "Cari berita…", Pencarian Populer
  (chip, diatur di Customizer), Sedang Tren berthumbnail.
- Mode gelap bertingkat: header/footer/bilah bawah `#000`,
  latar halaman `#101010`, kartu `#1a1a1a`, teks isi `#c4c4c4`,
  judul `#e8e8e8`; pilihan tersimpan di peramban pembaca.
  Mode terang teks isi `#2b2b2b`, judul pekat.
- Teknis: satu H1 per halaman, judul kartu H3, semantik
  header/nav/main/article/aside/footer, tema tidak mencetak
  schema/canonical/meta (Rank Math satu-satunya), gambar
  width/height, featured eager + `fetchpriority=high` + preload,
  sisanya lazy, font sistem (nol unduhan), CSS/JS tunggal.

## Slot iklan (posisi lama dipertahankan)

| Area widget | Posisi |
|---|---|
| Iklan: Atas Header | leaderboard di atas header |
| Iklan: Samping Logo | masthead desktop |
| Iklan: Sidebar / Rel Artikel | sidebar beranda + rel kiri artikel |
| Iklan: Dalam Artikel | sesudah isi artikel |
| Iklan: Daftar Featured Beranda | kolom tab featured |
| Iklan: Antar-Blok Beranda | antar blok kategori |

Slot full-bleed tanpa jarak kiri/kanan/atas; label "Iklan" kecil
overlay pojok kanan atas; ada ruang bawah sebelum konten/pita
berikutnya; ruang slot dipesan sejak HTML pertama (anti-CLS).
Widget kosong = iklan SEO animasi CSS gaya Remotion langsung
tampil (palet hitam/mint/magenta, `rel="sponsored"`, hormati
`prefers-reduced-motion`, URL di Customizer → Garuda News:
Iklan SEO). Widget diisi pemilik = iklan bawaan terganti.

## Cara pasang (setelah pemilik menyetujui pratinjau)

1. Cadangkan situs (file + database). Tema lama Zox News
   **tetap terpasang** sebagai rollback — jangan dihapus.
2. Unggah zip tema: wp-admin → Tampilan → Tema → Tambah Baru →
   Unggah Tema. **Jangan langsung aktifkan di live.**
3. Pratinjau: Customizer → Pratinjau langsung, atau staging.
   Atur menu (Kategori Utama, Drawer,
   Footer/Redaksional), URL iklan + sosial + pencarian populer
   (Customizer → Garuda News), widget/slot iklan bila perlu.
   Aturan Custom CSS lama tinggi logo navigasi 36px boleh
   dihapus sesudah tema aktif (tema menangani proporsi logo).
4. Uji daftar di bawah. Lolos + pemilik menyetujui → aktifkan
   di jam sepi, purge LiteSpeed + Cloudflare, pantau GSC/CWV
   7–14 hari.
5. Rollback: Tampilan → Tema → aktifkan kembali Zox News.
   Konten/permalink tidak berubah oleh tema.

Plugin: Theia Sticky Sidebar + Zox ALP tidak lagi dibutuhkan
(sticky CSS, auto-load dibuang) — nonaktifkan sesudah tema aktif
dan terverifikasi. LiteSpeed Cache, Rank Math, Internal Link
Juicer tetap.

## Keputusan AMP (belum dibangun — menunggu pemilik)

AMP saat ini aktif (`?amp`); tema ini tidak membangun template
AMP. Pilihan: (a) pertahankan plugin AMP dan uji tampilannya
sesudah tukar tema; atau (b) matikan AMP dengan rencana
redirect `?amp` ke URL kanonis. Putuskan sebelum tukar tema;
jangan matikan AMP tanpa redirect.

## Daftar uji pratinjau

- [ ] PageSpeed mobile + desktop: beranda, artikel, arsip —
      hijau lab, LCP/CLS/INP lolos ambang CWV.
- [ ] Schema Rich Results: satu JSON-LD Rank Math, canonical/
      meta sama seperti sebelum tukar.
- [ ] Desktop: masthead logo tengah + iklan samping, bar
      kategori satu baris, featured 3 kolom, blok + MORE,
      Terpopuler miring rata atas, footer tanpa alamat.
- [ ] Single post desktop: rel 340 + isi 825, bagikan berwarna,
      terkait se-kategori; mobile rel hilang, isi penuh.
- [ ] Mobile 360px: header hitam, tanpa bar kategori, bilah
      bawah, drawer + lencana, pencarian layar penuh, meta satu
      baris, equalizer + breadcrumb satu baris.
- [ ] Artikel: subjudul excerpt, cover 16:9, caption kecil
      tanpa latar, daftar isi melayang bekerja, tabel geser,
      motion Penjelajah Data utuh, Topik Terkait satu baris,
      Berikutnya/Jangan Lewatkan, penulis + bio, Mungkin Anda
      Suka, komentar + balasan menjorok.
- [ ] Mode gelap bertingkat + teks lembut; terang teks #2b2b2b.
- [ ] Slot iklan semua posisi: full-bleed, label kanan atas,
      ruang bawah, tidak menggeser tampilan (CLS), animasi
      berhenti di prefers-reduced-motion, tautan benar.
- [ ] Arsip, pencarian, 404, halaman statis berbingkai tema.
- [ ] Satu H1 per halaman; judul kartu H3.
- [ ] AMP sesuai keputusan pemilik.

## Yang belum teruji

Dibangun lokal saja; belum dipasang/dipratinjau di WordPress
mana pun. `php -l` tidak bisa dijalankan (PHP tidak tersedia di
mesin bangun) — pratinjau adalah uji PHP pertama, awasi galat
fatal dan siapkan rollback Zox News. PageSpeed/schema/visual
live belum diuji.

- 2.0.18: ikon sosial drawer/footer selalu tampil (Facebook/Instagram/X/YouTube/Telegram berbingkai seperti pezmp3); URL Customizer kosong = tautan beranda layanan. Sebab sebelumnya tidak terlihat: ikon hanya dirender bila URL sosial diatur, dan pengaturannya kosong.
- 2.0.19: bagian bawah drawer mobile sama persis pezmp3 — lima ikon sosial satu baris (nowrap, kotak 44px menyusut di panel sempit, gap 10px; sebelumnya Telegram turun baris kedua); tautan Kebijakan Privasi + Syarat dan Ketentuan selalu tampil tebal sebaris di bawah ikon sosial. Privasi memakai halaman situs yang ada (slug privacy-policy, terverifikasi live 12 Des 2026); halaman syarat belum ada di situs, tautan tetap ditampilkan ke /syarat-dan-ketentuan/ sampai halamannya dibuat (template mencari slug kebijakan-privasi/privacy-policy dan syarat-dan-ketentuan/terms-and-conditions). © Garuda Citizen + Theme by Garuda Website tetap.
- 2.0.20: tautan legal drawer mobile sebaris berdampingan seperti pezmp3 di pratinjau Ponsel sempit — wadah .gn-legal-links flex nowrap gap 10px, font clamp(10.5px,3.4vw,16px) menyusut mengikuti lebar panel, tanpa overflow (sebelumnya inline-block clamp 13.5px bertumpuk dua baris).
- 2.0.21: tautan legal drawer mobile (Kebijakan Privasi + Syarat dan Ketentuan) tidak tebal atas perintah pemilik 12 Des 2026 22:37 WIB ("Jangan tebal") — font-weight 700 → 400, tetap sebaris berdampingan (flex nowrap, font clamp menyusut) di bawah ikon sosial.

- 2.0.22: kepala dan bagian bawah drawer mobile tidak bergerak seperti pezmp3 atas perintah pemilik 12 Des 2026 22:40 WIB — drawer flex kolom 100dvh, kepala logo+tutup flex none di atas, daftar menu/kategori tengah saja yang scroll (overflow-y auto, min-height 0), kaki flex none menempel di bawah berisi ikon sosial satu baris, Kebijakan Privasi/Syarat dan Ketentuan tidak tebal sebaris, © Garuda Citizen, Theme by Garuda Website, dengan latar + garis atas + safe-area. Desktop drawer tidak berubah (wadah scroll/kaki display:contents). Tambahan pemilik 22:41 WIB ("ukuran teks nya diperkecil ya"): teks drawer mobile diperkecil mengikuti proporsi pezmp3 — menu/kategori 17px → 15,5px, lencana 13,5px → 12,5px, legal maks 16px → 14px, copyright 15px → 13,5px, tetap terbaca.

- 2.0.23: kaki drawer mobile lebih rapat atas perintah pemilik 12 Des 2026 22:44 WIB ("Buat lebih rapat ya") — padding ikon sosial 20/6px → 12/2px, wadah legal 16/30px → 8/14px, padding tautan legal 4px → 2px, copyright margin+padding atas 20/20px → 10/10px dan line-height 1,6 → 1,45. Ikon sosial tetap 44px agar nyaman disentuh; kepala dan daftar tengah drawer tidak berubah.

- 2.0.24: space teks menu drawer mobile lebih rapat atas perintah pemilik 12 Des 2026 22:46 WIB ("Space teks menu nya juga ya") — padding vertikal baris menu/kategori/Mode gelap 15px → 11px dengan min-height 44px agar tetap nyaman disentuh, margin atas menu dan kategori 14px → 10px, padding seksi kategori 14px → 10px, lencana jumlah padding 4/13px → 3/12px. Mengikuti kaki drawer yang sudah rapat di 2.0.23; kepala/kaki drawer tidak berubah.

- 2.0.25: space teks drawer mobile dirapatkan lagi atas tangkapan pemilik 12 Des 2026 22:48 WIB ("Space teks ini juga ya", tanda merah di antara Beranda–Mode gelap dan antar kategori) — padding vertikal baris menu/kategori/Mode gelap 11px → 8px, min-height 44px → 40px, margin atas menu 10px → 6px, seksi kategori margin 10px → 6px dan padding 10px → 6px. Tetap terbaca dan bisa disentuh; kepala/kaki drawer tidak berubah.

- 2.0.26: ikon sosial kaki drawer mobile tanpa box atas perintah pemilik 12 Des 2026 22:50 WIB ("Tanpa box ya.. jadi bisa lebih rapat lagi atas bawah nya") — bingkai/latar/radius kotak 44px dihapus, hanya ikon 21px, baris ikon 40x34px gap 14px, padding sosial 12/2px → 8/0px, wadah legal 8/14px → 4/10px, copyright margin+padding atas 10/10px → 8/8px, sehingga kaki drawer lebih rapat atas-bawah. Footer desktop tidak berubah (lingkaran sosial footer tetap).

- 2.0.27: tautan isi artikel biru standar atas perintah pemilik 12 Des 2026 22:55 WIB ("Teks link nya tetap biru standar ya", tangkapan Referensi tautan mint tebal) — .gn-entry a warna mint font-weight 600 → biru standar #0645ad font-weight 400, garis bawah putus-putus mint tetap (aturan pemilik 19:37 WIB), hover tetap biru dengan garis bawah solid; mode gelap biru lebih terang #7ab8f5 (hover #a8d0f8). Berlaku tautan badan artikel + Referensi; tautan navigasi/kartu/drawer tidak berubah.

- 2.0.28 (12 Des 2026): optimasi PageSpeed — preload gambar LCP dengan imagesrcset/imagesizes (mobile tidak lagi dipaksa unduh 1200px), sizes responsif gambar unggulan + kartu, data-no-lazy pada gambar LCP agar tidak diubah placeholder lazy-load, font Google dimuat async preload+onload (display=swap tetap).

- 2.0.29: header desktop meniru Garuda blog (garuda.website/blog/): satu baris lengket 72px membentang penuh, burger kiri, logo Citizen lama kiri h36, menu kategori Citizen sebaris magenta Oswald hover mint, pencarian kanan; masthead tanggal/tagline/logo tengah dihapus dari desktop. Mobile tidak berubah.

- 2.0.30: ikon pencarian header desktop diperbaiki terlihat — sebabnya SVG .gn-search-open tidak punya fill:currentColor sehingga fill bawaan hitam di atas header hitam (tombol ada, ikon tidak terlihat). Kini fill:currentColor magenta 22px dalam tombol 44x44 di kanan, hover/fokus mint. Check-recheck header desktop vs Garuda blog: satu baris lengket 72px membentang penuh, burger kiri, logo Citizen lama kiri h36, menu kategori sebaris, pencarian kanan. Mobile tidak berubah.

- 2.0.31: label kategori kartu overlay foto berwarna teal/mint #0be6af atas perintah pemilik 12 Des 2026 23:16 WIB ("Bagian ini warnanya tale ya", tangkapan beranda mobile label DAERAH/SOSIAL BUDAYA magenta di atas foto) agar terbaca di atas foto gelap — .gn-meta--onimg b magenta → mint, berlaku beranda mobile + desktop dan mode terang/gelap. Label kategori di latar putih tetap magenta (mint di atas putih tidak cocok).

- 2.0.32: space halaman arsip kategori dirapatkan atas tangkapan pemilik 12 Des 2026 23:19 WIB (arsip TEKNOLOGI mobile, tanda merah antara header–breadcrumb dan breadcrumb–judul, "Space ini ya..") — khusus body.archive: breadcrumb margin-top 8px, margin-bottom 12px → 6px, line-height 1,6 warisan → 1,3; judul arsip margin-top 22px → 6px, sehingga jarak breadcrumb ke judul 34px → 12px. Berlaku arsip mobile + desktop (desktop breadcrumb tetap tersembunyi >=901px, margin atas judul yang mengecil terasa di desktop). Halaman lain (single/page/search) tidak berubah.

- 2.0.33: space arsip dilonggarkan sedikit atas laporan pemilik 12 Des 2026 23:24 WIB (arsip DAERAH, "Terlalu nempel ke header") — breadcrumb arsip terlalu nempel header sesudah perapatan 2.0.32, margin-top breadcrumb body.archive 8px → 15px; jarak breadcrumb ke judul tetap rapat (margin-bottom 6px, judul margin-top 6px). Berlaku arsip mobile + desktop (desktop breadcrumb tetap tersembunyi >=901px). Halaman lain tidak berubah.
- 2.0.34: teks menu header desktop putih atas perintah pemilik 12 Des 2026 23:27 WIB ("Teks menu pada header desktop warna nya putih ya") — menu kategori header desktop putih; HOME aktif tetap latar mint teks hitam, hover mint. Burger/pencarian tetap magenta. Mobile tidak berubah.
- 2.0.35: menu drawer induk/sub atas perintah pemilik 13 Des 2026 06:06 WIB ("Menu buat menu induk beberapa, lalu klasifikasikan menu lainnya masuk sebagai sub menu. Variasikan iconnya jangan sama") — Beranda + 6 menu induk (Berita & Politik; Daerah & Wisata; Ekonomi & Bisnis; Teknologi; Sosial & Budaya; Gaya Hidup & Lainnya), seluruh 36 kategori live terklasifikasi sebagai sub menu dengan badge hitungan artikel, ikon garis SVG tiap induk/sub/Beranda/Tentang/Kontak berbeda-beda (45 ikon unik; chevron buka/tutup sama sebagai penanda fungsi). Sub menu buka/tutup akordeon (aria-expanded), induk kategori aktif terbuka otomatis, kategori baru belum terpetakan otomatis masuk induk Lainnya. Gaya pezmp3 dipertahankan, kepala/kaki drawer tetap tidak bergerak, hanya daftar tengah yang scroll. Menu WordPress live tidak diubah; drawer kini disusun tema (lokasi menu fly tidak lagi dipakai drawer).


## 2.0.36 (13 Des 2026)
- Drawer dua bagian: Home, About (/about/), Redaksional (/redaksional/) — pemisah — Kategori (6 menu induk + sub menu ikon bervariasi). Ikon home/info/id-card berbeda. Mode gelap tetap di drawer. Tentang/Kontak lama di drawer diganti susunan ini.
- Header desktop satu baris: Home (mint) + menu induk sama seperti drawer (Berita & Politik, Daerah & Wisata, Ekonomi & Bisnis, Teknologi, Sosial & Budaya, Gaya Hidup) dengan sub menu dropdown hover/klik, ikon kecil + badge di sub menu, teks putih, pencarian kanan.
- Menu footer: Home, About, Privacy, Redaksional, Contact, Disclaimer, Advertisement, Pedoman Media Siber, Syarat dan Ketentuan — hanya halaman yang ada yang tampil.

## 2.0.37 (13 Des 2026)
- Kaki drawer satu baris atas perintah pemilik 13 Des 2026 06:19 WIB ("Bagian ini jadikan satu baris saja ya.. jangan terpisah"): "© Tahun Garuda Citizen · Theme by Garuda Website" (sebelumnya dua baris <br>), nowrap dengan font clamp(11px,3.4vw,13.5px) di mobile agar pas tidak terpotong di HP.

## 2.0.38 (13 Des 2026)
- Space breadcrumb halaman statis atas tangkapan pemilik 13 Des 2026 06:23 WIB (Redaksional, breadcrumb nempel header, "tolong space nya"): breadcrumb body.page margin-top 16px (sebelumnya 0/nempel), sama dengan single mobile 16px dan dekat arsip 15px agar konsisten tidak nempel dan tidak terlalu jauh. Desktop breadcrumb tersembunyi, jarak atas halaman desktop ke grid isi 28px sama seperti single.

## 2.0.39 (13 Des 2026)
- Kaki drawer atas perintah pemilik 13 Des 2026 06:24 WIB ("Ukuran font nya pertahankan, tidak apa2 baris. Tapi menyatu jadi satu kalimat"): ukuran font mobile dipertahankan 13,5px seperti semula (clamp pengecil 2.0.37 dicabut), boleh turun baris (white-space normal, bukan nowrap), teks tetap menyatu satu kalimat "© Tahun Garuda Citizen · Theme by Garuda Website" mengalir alami.

## 2.0.40 (13 Des 2026)
- Menu induk drawer tidak bold atas perintah pemilik 13 Des 2026 06:26 WIB ("Jangan bold ya", tangkapan drawer menu induk bold disilang): teks menu induk drawer berat normal 400 seperti Home/About/Redaksional (mobile sebelumnya 600, desktop 500).

## 2.0.41 (13 Des 2026)
- Komentar pindah tepat di bawah artikel atas perintah pemilik 13 Des 2026 16:25 WIB: sesudah isi artikel + Topik Terkait, sebelum Berikutnya/Jangan Lewatkan, kotak penulis, dan Mungkin Anda Suka (sebelumnya paling bawah sesudah Mungkin Anda Suka). Jarak bawah blok komentar 36px desktop / 30px mobile agar tidak menempel Berikutnya.

## 2.0.42 (13 Des 2026)
- Palet warna teks artikel terang/gelap dari riset komposisi warna 13 Des 2026: latar terang #FCFCFA teks #24282E judul #14181D sekunder #46515E caption/meta #59636E tautan #0645AD hover #003D8F visited #5B3A8E; latar gelap #121417 permukaan #1A1D21 teks #D6D9DE judul #F2F3F5 sekunder #B8BEC7 caption/meta #AEB6C0 tautan #8EC5FF hover #B9D9FF visited #C4A7F5. Paragraf/daftar/blockquote artikel dibatasi 70ch (gambar/tabel tetap selebar kolom), caption mobile 14px, fokus tautan outline terlihat.

## 2.0.43 (13 Des 2026)
- Bug komentar atas tangkapan pemilik 13 Des 2026 16:37 WIB: teks class="comment ..." tampil di atas tiap komentar karena comment_class() meng-echo langsung di dalam echo '<li ...>' — diganti get_comment_class() yang mengembalikan array kelas untuk atribut class <li>. Tombol tamu "Log masuk untuk membalas" diganti "Balas" yang membuka form komentar (comment_reply_link untuk semua pengunjung; form tamu tampil bila setelan Diskusi tidak mewajibkan masuk).

## 2.0.44 (13 Des 2026)
- Breadcrumb atas tangkapan pemilik 13 Des 2026 16:39 WIB: lebar total equalizer dikurangi dari 43px menjadi 26px (9 batang 3px→2px, jarak 2px→1px, tinggi 14px→12px). Teks breadcrumb tampil utuh tanpa pemotongan judul 6 kata, tanpa ellipsis/nowrap, boleh turun dua baris atau lebih mengikuti lebar layar. Kapitalisasi normal untuk Home, kategori, judul artikel/halaman, dan Pencarian (tidak kapital semua).

## 2.0.45 (13 Des 2026)
- Koreksi equalizer breadcrumb atas penegasan pemilik 13 Des 2026 16:40 WIB: yang dikurangi hanya lebarnya (tetap 26px, 9 batang ramping 2px jarak 1px), tingginya dikembalikan 12px→14px agar proporsional dengan teks breadcrumb 12px dan sejajar baris pertama, bukan dikecilkan menyeluruh.

## 2.0.46 (13 Des 2026)
- Label waktu relatif kartu mengikuti bahasa website, bukan hardcode satu bahasa, atas laporan pemilik 13 Des 2026 label campur "1 HARI AGO": gn_time_ago() memakai human_time_diff() (satuan terjemahan inti WordPress sesuai locale: id_ID menit/jam/hari/minggu/bulan/tahun, en mins/hours/days/weeks/months/years) + akhiran string inti WordPress '%s ago' tanpa text domain tema agar ikut terjemahan inti (id_ID "%s yang lalu", en "%s ago"). Penyebab lama: akhiran memakai text domain garuda-news tanpa berkas terjemahan sehingga "ago" tampil apa adanya di situs Indonesia. Di bawah 1 menit tampil "baru saja" (locale Indonesia) / "just now" (bahasa lain, determine_locale()). Berlaku semua kartu di semua halaman lewat gn_card_meta() (beranda, arsip, pencarian, indeks, 404, terkait, terpopuler).

## 2.0.47 (13 Des 2026)
- Artikel Terkait tepat sesudah komentar (sebelum Berikutnya/Jangan Lewatkan dan kotak penulis), mengganti "Mungkin Anda Suka" lama di bawah penulis — daftar yang sama tidak tampil dua kali; rel kiri desktop juga mengecualikan artikel yang sudah tampil di Artikel Terkait. Isi 6 artikel (4-6 bila se-kategori tersedia sebanyak itu) kategori utama yang sama, artikel saat ini dikecualikan, tiap kartu thumbnail + judul + kategori + waktu bahasa situs (gn_card 'rel' + gn_card_meta/gn_time_ago existing).
- Urutan relevansi konten, bukan terbaru/acak: skor = 10 x tag bersama + 5 x kata judul bermakna yang sama (kata penghubung Indonesia/Inggris dan kata <3 huruf disisihkan, maks 12 kata, cocok per kata utuh); tanggal hanya pemutus seri. Kandidat dipindai dari semua artikel terbit se-kategori dalam satu query SQL deterministik (tanpa RAND, hanya ID/judul/tanggal, 60 kandidat berskor tertinggi dinilai ulang di PHP) agar artikel lama yang relevan tidak kalah karena pool terbaru sempit; sisa slot bila yang relevan kurang diisi se-kategori berskor tertinggi berikutnya, tanpa meminjam kategori lain.
- Tampilan rapi HP + desktop tanpa overflow: grid repeat(2,minmax(0,1fr)) desktop / minmax(0,1fr) HP, min-width:0 pada grid/kartu/isi kartu, thumbnail proporsional 4:3 (152px desktop, 124px HP, dibatasi persen/vw) dengan gambar cover.

## 2.0.48 (13 Des 2026)
- Perbaikan Artikel Terkait 2.0.47 yang tidak tampil live sesudah komentar (Ombak Bono, Mentawai, dan artikel lain; HTML live tanpa gn-related padahal tema 2.0.47 aktif, CSS terkait ada, kategori/tag artikel ada, dan rel kiri se-kategori terisi 8 — bukan cache: muatan cache-buster cf-cache-status MISS tetap tanpa blok). Penyebab: query skor gn_related_posts() memakai alias hasil SELECT (shared_tags/title_hits) di dalam ekspresi ORDER BY (shared_tags * 10 + title_hits * 5) pada query yang sama; MySQL menolak alias di dalam ekspresi ORDER BY ("Unknown column ... in 'order clause'", alias hanya sah berdiri sendiri), sehingga query selalu gagal diam-diam, $related kosong, dan single.php melewati bloknya.
- Perbaikan: skor dihitung di query luar atas derived table (alias menjadi kolom gn_rel.shared_tags/title_hits), placeholder/urutan argumen prepare tidak berubah. Jaring pengaman: bila query skor gagal atau hasilnya kurang dari jumlah diminta, sisa slot diisi WP_Query se-kategori utama yang sama (gn_related_query, jalur rel kiri yang terbukti terisi live) agar blok tidak hilang selama kategori punya artikel lain; tetap tanpa meminjam kategori lain dan artikel saat ini dikecualikan. gn_related_query() menerima post_id opsional agar kategori/pengecualian mengikuti artikel yang dinilai, bukan global.

## 2.0.49 (13 Des 2026)
- Perbaikan Artikel Terkait 2.0.48: blok tampil sesudah komentar tetapi keenam kartunya duplikat artikel yang sedang dibaca. Penyebab di single.php: loop hanya memanggil setup_postdata($related_post) tanpa menunjuk global $post ke artikel terkait — setup_postdata() hanya menyiapkan global turunan ($id, $authordata, dst), tidak mengganti global $post, sehingga gn_card()/the_title()/the_permalink()/thumbnail tetap membaca artikel saat ini. Perbaikan: global $post ditunjuk ke tiap artikel terkait sebelum setup_postdata($post), lalu wp_reset_postdata() sesudah loop mengembalikan global ke artikel utama.
- Pengaman query: gn_related_posts() menyaring di PHP artikel saat ini + ID dobel dari hasil query skor maupun pengisi WP_Query, hasil akhir dipotong tepat sejumlah yang diminta (6); gn_related_query() menormalkan post__not_in (int, unik, tanpa nol) yang selalu memuat artikel saat ini. Isi tetap 6 artikel berbeda kategori utama yang sama, urutan relevansi tag + kata judul tidak berubah.

## 2.0.50 (13 Des 2026)
- Label kategori kartu Artikel Terkait wajib kategori bersama/utama artikel yang sedang dibaca: single.php meneruskan kategori utama artikel ke gn_card('rel', ..., $cat), template kartu meneruskannya ke gn_card_meta(..., $forced_cat). Kandidat memang dipilih dari kategori utama yang sama, tetapi kategori pertama kandidat bisa berbeda (mis. Video + Wisata); label kartu tidak lagi menebak dari urutan kategori kandidat.
- Relevansi Artikel Terkait diperkuat: tag bersama 16/tag (maks 48), kata judul spesifik 3-7/kata menurut panjang, frasa dua kata bermakna yang sama 8/frasa (maks 16), kategori bersama selain kategori utama 3/kategori (maks 6), dan bonus kesegaran wajar maks 6 yang meluruh (<=30 hari 6, <=90 hari 5, <=180 hari 4, <=1 tahun 3, <=2 tahun 2, <=4 tahun 1, lebih lama 0). Kata generik judul SEO/berita (cara, panduan, lengkap, terbaik, terbaru, fakta, definisi, pengertian, fungsi, jenis, contoh, tips, langkah, dan sejenisnya) serta angka/tahun murni disisihkan dari kata judul, sehingga artikel lama tidak naik hanya karena kata umum; artikel lama yang benar-benar se-tag/se-frasa tetap dapat menang atas artikel baru yang lemah relevansinya. Pool kandidat SQL dinaikkan 60 menjadi 120 dan urutan awal SQL memakai bobot tag/kesegaran yang sama sebelum penilaian persis di PHP.

## 2.0.56 (16 Des 2026)
- Warna menu aktif/hover header desktop saja diganti teal `#0e8a94` teks putih atas perintah pemilik 16 Des 2026 14:36 WIB (tangkapan header desktop, HOME kotak teal) — pola header keseluruhan tidak diubah: bilah hitam, logo kiri, menu kapital putih tetap. GN_VERSION diselaraskan 2.0.56.

## 2.0.57 (17 Des 2026)
- Nama tema jadi Garuda Newspaper (keputusan pemilik, diterapkan pada versi berikutnya ini). Kontras mode gelap badan artikel dikunci eksplisit di akhir style.css: teks utama #e8eaed, heading #f7f8fa, sekunder/caption #c3cad4, tautan #9fd0ff, visited #d3b8ff — tangkapan pemilik Referensi terlalu gelap di latar gelap. Mode terang tidak berubah. GN_VERSION 2.0.57.

## 2.0.58 (17 Des 2026)
- Homepage tanpa artikel duplikat antar seksi (perintah pemilik 17 Des 2026): registri global ID terpakai `gn_home_used_ids` di functions.php; Trending, hero 3 besar, tab Latest/Videos/Galleries (termasuk fallback Videos/Galleries kosong), blok kategori, Terpopuler, dan Sedang Tren overlay pencarian header semuanya query dengan `post__not_in` ID yang sudah tampil lalu mendaftarkan hasilnya (`gn_home_query`/`gn_home_trending_query`). Jumlah tiap seksi tetap penuh selama stok cukup karena slot duplikat diisi artikel cadangan berikutnya di level query. Trending homepage diambil sebelum header agar lima teratas tetap di seksi yang terlihat. Halaman selain homepage tidak berubah. GN_VERSION 2.0.58.
