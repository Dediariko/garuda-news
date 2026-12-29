<?php
/**
 * Garuda News — functions.php
 * Gaya sama seperti tema sekarang, mesin ringan baru: SEO friendly +
 * Core Web Vitals (spesifikasi pemilik 12 Des 2026, mockup final).
 * Schema/canonical/meta milik Rank Math — tema tidak mencetak sendiri.
 */
if (!defined('ABSPATH')) { exit; }
define('GN_VERSION', '2.0.60');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('custom-logo', ['height' => 104, 'width' => 480, 'flex-height' => true, 'flex-width' => true]);
    add_image_size('gn-hero', 1200, 675, true);   // cover 16:9
    add_image_size('gn-card', 640, 360, true);
    add_image_size('gn-thumb', 320, 180, true);
    register_nav_menus([
        'top'     => __('Menu Atas', 'garuda-news'),
        'primary' => __('Menu Kategori Utama', 'garuda-news'),
        'fly'     => __('Menu Drawer (Beranda, Tentang, Kontak)', 'garuda-news'),
        'footer'  => __('Menu Footer / Redaksional', 'garuda-news'),
    ]);
});

/* Mode gelap tanpa kedip: baca pilihan tersimpan sebelum digambar. */
add_action('wp_head', function () {
    echo "<script>try{if(localStorage.getItem('gn-theme')==='dark')document.documentElement.dataset.theme='dark'}catch(e){}</script>\n";
}, 1);

add_filter('wp_resource_hints', function ($urls, $relation) {
    if ($relation === 'preconnect') {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin'];
    }
    return $urls;
}, 10, 2);

/* Font Google dimuat async (preload + onload) agar tidak render-blocking;
 * display=swap tetap, teks tampil dulu dengan font cadangan. */
add_filter('style_loader_tag', function ($tag, $handle) {
    if ($handle !== 'garuda-news-fonts' || is_admin()) { return $tag; }
    if (preg_match("/href=['\"]([^'\"]+)['\"]/", $tag, $m)) {
        $href = esc_url($m[1]);
        return '<link rel="preload" as="style" href="' . $href . '" onload="this.onload=null;this.rel=\'stylesheet\'">'
            . '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>' . "\n";
    }
    return $tag;
}, 10, 2);

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('garuda-news-fonts',
        'https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Roboto:ital,wght@0,400;0,500;0,700;1,400&display=swap',
        [], null);
    wp_enqueue_style('garuda-news', get_stylesheet_uri(), ['garuda-news-fonts'], GN_VERSION);
    wp_enqueue_script('garuda-news', get_template_directory_uri() . '/assets/js/garuda-news.js', [], GN_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
    /* jQuery dicabut untuk pengunjung biasa (CWV), TAPI tidak saat
     * pratinjau Customizer: skrip customize-preview WordPress
     * bergantung jQuery untuk menjaga changeset saat klik tautan
     * di iframe pratinjau. Mencabutnya di sana memutus navigasi
     * pratinjau — klik artikel/arsip memuat halaman live tema lama
     * (diagnosis pratinjau 12 Des 2026). */
    if (!is_admin() && !is_customize_preview()) { wp_deregister_script('jquery'); }
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
});

/* Preload gambar LCP (featured artikel / berita besar beranda). */
add_action('wp_head', function () {
    $id = 0;
    if (is_singular()) {
        $id = get_post_thumbnail_id();
    } elseif (is_front_page()) {
        $q = get_posts(['posts_per_page' => 1, 'fields' => 'ids', 'ignore_sticky_posts' => true]);
        $id = $q ? get_post_thumbnail_id($q[0]) : 0;
    }
    if ($id && ($src = wp_get_attachment_image_url($id, 'gn-hero'))) {
        $srcset = wp_get_attachment_image_srcset($id, 'gn-hero');
        $sizes = is_singular() ? '(max-width: 900px) 100vw, 825px'
            : '(max-width: 900px) 100vw, (max-width: 1240px) 50vw, 640px';
        echo '<link rel="preload" as="image" fetchpriority="high" href="' . esc_url($src) . '"'
            . ($srcset ? ' imagesrcset="' . esc_attr($srcset) . '" imagesizes="' . esc_attr($sizes) . '"' : '')
            . '>' . "\n";
    }
}, 2);

/* Gambar isi artikel lazy+async (featured tetap eager). */
add_filter('the_content', function ($content) {
    return preg_replace_callback('/<img(?![^>]*\bloading=)([^>]*)>/i', function ($m) {
        return '<img loading="lazy" decoding="async"' . $m[1] . '>';
    }, $content);
});

add_action('widgets_init', function () {
    register_sidebar([
        'id' => 'sidebar-1', 'name' => __('Sidebar Beranda', 'garuda-news'),
        'before_widget' => '<section class="gn-widget %2$s">', 'after_widget' => '</section>',
        'before_title' => '<h2 class="gn-ribbon-wrap"><span class="gn-ribbon"><em>', 'after_title' => '</em></span></h2>',
    ]);
    foreach ([
        'ad-leaderboard' => __('Iklan: Atas Header', 'garuda-news'),
        'ad-header'      => __('Iklan: Samping Logo', 'garuda-news'),
        'ad-sidebar'     => __('Iklan: Sidebar / Rel Artikel', 'garuda-news'),
        'ad-inarticle'   => __('Iklan: Dalam Artikel', 'garuda-news'),
        'ad-featured'    => __('Iklan: Daftar Featured Beranda', 'garuda-news'),
        'ad-infeed'      => __('Iklan: Antar-Blok Beranda', 'garuda-news'),
    ] as $id => $name) {
        register_sidebar(['id' => $id, 'name' => $name,
            'before_widget' => '', 'after_widget' => '', 'before_title' => '', 'after_title' => '']);
    }
});

/**
 * Slot iklan: struktur slot/widget dipertahankan untuk nanti, TETAPI
 * iklan SEO bawaan DIHAPUS SEMENTARA atas perintah pemilik 12 Des 2026
 * 21:48 WIB ("Iklan nya.. sementara di hapus ya"). Widget kosong =
 * tidak menampilkan apa-apa: tanpa iklan animasi, tanpa label "Iklan",
 * tanpa ruang kosong/jarak sisa. Widget yang diisi pemilik tetap
 * tampil seperti sebelumnya (full-bleed, label overlay kanan atas,
 * ruang dipesan anti-CLS, ruang bawah via CSS).
 */
function gn_ad_slot($id, $variant) {
    if (!is_active_sidebar($id)) {
        return;
    }
    echo '<div class="gn-ad gn-ad--' . esc_attr($variant) . '">';
    echo '<span class="gn-ad-label">' . esc_html__('Iklan', 'garuda-news') . '</span>';
    dynamic_sidebar($id);
    echo '</div>';
}

add_action('customize_register', function ($wp) {
    $wp->add_section('gn_ads', ['title' => __('Garuda News: Iklan SEO', 'garuda-news'), 'priority' => 160]);
    foreach ([
        'gn_ad_seo_url'      => ['Jasa SEO Bergaransi — URL', 'https://www.garuda.website/'],
        'gn_ad_backlink_url' => ['Garuda Backlink — URL', 'https://www.garuda.website/backlink/'],
        'gn_ad_website_url'  => ['Jasa Pembuatan Website — URL', 'https://www.garuda.website/'],
    ] as $id => $cfg) {
        $wp->add_setting($id, ['default' => $cfg[1], 'sanitize_callback' => 'esc_url_raw']);
        $wp->add_control($id, ['label' => $cfg[0], 'section' => 'gn_ads', 'type' => 'url']);
    }
    $wp->add_section('gn_social', ['title' => __('Garuda News: Sosial & Pencarian', 'garuda-news'), 'priority' => 161]);
    foreach (['facebook', 'instagram', 'x', 'youtube', 'telegram', 'pinterest', 'linkedin'] as $net) {
        $wp->add_setting('gn_social_' . $net, ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
        $wp->add_control('gn_social_' . $net, ['label' => ucfirst($net), 'section' => 'gn_social', 'type' => 'url']);
    }
    $wp->add_setting('gn_popular_searches', [
        'default' => 'UMP 2027, Inflasi, Harga Emas, Provinsi NTB, Benua Asia, Kemiskinan, Produksi Beras, Internet Indonesia, IPM, Backlink, SEO, Wisata, Sejarah, Daerah',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp->add_setting('gn_header_logo_url', ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
    $wp->add_control('gn_header_logo_url', ['label' => __('Logo Header (URL gambar, kosong = logo lama situs)', 'garuda-news'), 'section' => 'gn_social', 'type' => 'url']);
    $wp->add_setting('gn_footer_logo_url', ['default' => '', 'sanitize_callback' => 'esc_url_raw']);
    $wp->add_control('gn_footer_logo_url', ['label' => __('Logo Footer (URL gambar, kosong = logo footer lama situs)', 'garuda-news'), 'section' => 'gn_social', 'type' => 'url']);
    $wp->add_control('gn_popular_searches', ['label' => __('Pencarian Populer (pisah koma)', 'garuda-news'), 'section' => 'gn_social', 'type' => 'text']);
});

/* ---------- Pembantu tampilan ---------- */

/** Ikon garis drawer — TIAP item ikonnya berbeda (perintah pemilik
 *  13 Des 2026 06:06 WIB "Variasikan iconnya jangan sama").
 *  SVG stroke currentColor gaya pezmp3, tanpa pustaka ikon. */
function gn_drawer_icon($name) {
    $icons = [
        'home'      => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/>',
        'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 8h.01"/>',
        'id-card'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="11" r="2"/><path d="M5.5 16.5c.6-1.6 1.7-2.4 3-2.4s2.4.8 3 2.4M14.5 9.5H18M14.5 13H18"/>',
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'newspaper' => '<path d="M4 5h13v14H6a2 2 0 0 1-2-2z"/><path d="M17 8h2a1 1 0 0 1 1 1v8a2 2 0 0 1-2 2"/><path d="M7 9h7M7 13h7M7 17h4"/>',
        'megaphone' => '<path d="m3 11 14-5v12L3 13z"/><path d="M7 13v5a2 2 0 0 0 4 0v-3.6"/>',
        'flag'      => '<path d="M5 21V4"/><path d="M5 4h12l-2.5 4L17 12H5"/>',
        'landmark'  => '<path d="M3 21h18M5 21v-8M9.5 21v-8M14.5 21v-8M19 21v-8"/><path d="m12 3 9 6H3z"/>',
        'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.7 2.6 4 5.6 4 9s-1.3 6.4-4 9c-2.7-2.6-4-5.6-4-9s1.3-6.4 4-9z"/>',
        'file-search' => '<path d="M6 2h8l5 5v15H6z"/><path d="M14 2v5h5"/><circle cx="11" cy="14" r="3"/><path d="m13.5 16.5 3 3"/>',
        'scale'     => '<path d="M12 3v18M7 21h10M12 6H5m7 0h7"/><path d="m5 6-2.5 6a3.5 3.5 0 0 0 5 0zM19 6l-2.5 6a3.5 3.5 0 0 0 5 0z"/>',
        'message'   => '<path d="M21 12a8 8 0 0 1-8 8H4l-1 1V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/><path d="M8 11h8M8 14.5h5"/>',
        'map'       => '<path d="m9 4-5 2v14l5-2 6 2 5-2V4l-5 2-6-2z"/><path d="M9 4v14M15 6v14"/>',
        'map-pin'   => '<path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.8"/>',
        'camera'    => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
        'compass'   => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
        'trending'  => '<path d="m3 17 6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
        'briefcase' => '<rect x="3" y="8" width="18" height="12" rx="2"/><path d="M9 8V6a3 3 0 0 1 6 0v2M3 13h18"/>',
        'wallet'    => '<path d="M4 7a2 2 0 0 1 2-2h13v3"/><path d="M4 7v11a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-8a1 1 0 0 0-1-1H6a2 2 0 0 1-2-2z"/><circle cx="17" cy="15" r="1"/>',
        'building'  => '<rect x="5" y="3" width="11" height="18"/><path d="M16 9h3v12H3"/><path d="M8.5 7h.01M12 7h.01M8.5 11h.01M12 11h.01M8.5 15h.01M12 15h.01"/>',
        'chart'     => '<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
        'cpu'       => '<rect x="6" y="6" width="12" height="12" rx="2"/><rect x="10" y="10" width="4" height="4"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
        'laptop'    => '<rect x="5" y="5" width="14" height="10" rx="1"/><path d="M3 19h18l-1.5-4h-15z"/>',
        'wifi'      => '<path d="M2.5 9a15 15 0 0 1 19 0M5.5 12.5a10 10 0 0 1 13 0M8.6 16a5 5 0 0 1 6.8 0"/><path d="M12 19.5h.01"/>',
        'book-open' => '<path d="M12 6c-2-1.6-4.5-2-8-2v14c3.5 0 6 .4 8 2 2-1.6 4.5-2 8-2V4c-3.5 0-6 .4-8 2z"/><path d="M12 6v14"/>',
        'gamepad'   => '<path d="M7 8h10a5 5 0 0 1 5 5c0 2.4-1.9 4-4 4-1.4 0-2.4-.7-3.2-1.7H9.2C8.4 16.3 7.4 17 6 17c-2.1 0-4-1.6-4-4a5 5 0 0 1 5-5z"/><path d="M7 11v4M5 13h4"/><path d="M16 11h.01M18.5 13.5h.01"/>',
        'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M3 20c.6-3.2 2.8-5 6-5s5.4 1.8 6 5"/><path d="M16 5.2a3.5 3.5 0 0 1 0 5.9M18.5 15.4c1.4.8 2.3 2.3 2.6 4.6"/>',
        'handshake' => '<path d="m8 12 3.5 3.5a2 2 0 0 0 3 0L20 10"/><path d="m8 12-4.5-2L7 6.5a2 2 0 0 1 2.2-.3L12 8l2.8-1.8A2 2 0 0 1 17 6.5L20.5 10"/><path d="m5.5 14 2 2M8.5 17l1.5 1.5"/>',
        'music'     => '<path d="M9 18V5l11-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="17" cy="16" r="3"/>',
        'clapper'   => '<path d="M3 10h18v10H3z"/><path d="m3 10 2-6 16 3-1.5 3"/><path d="m8 5 3 4M14 6.2l3 3.8"/>',
        'feather'   => '<path d="M20 4c-6 0-12 5-13.5 12.5L5 21l4.5-1.5C17 18 20 11 20 4z"/><path d="M6.5 16.5C9 12 13 8.5 17 6.5"/>',
        'pen'       => '<path d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5z"/><path d="m14.5 5.5 4 4"/>',
        'layers'    => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/>',
        'file-text' => '<path d="M6 2h8l5 5v15H6z"/><path d="M14 2v5h5M9 13h6M9 17h6"/>',
        'hourglass' => '<path d="M6 2h12M6 22h12M7 2v5l5 5 5-5V2M7 22v-5l5-5 5 5v5"/>',
        'crown'     => '<path d="m3 8 4.5 4L12 5l4.5 7L21 8l-1.5 10h-15z"/><path d="M5 21h14"/>',
        'sparkles'  => '<path d="M12 3l1.7 5.3L19 10l-5.3 1.7L12 17l-1.7-5.3L5 10l5.3-1.7z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>',
        'coffee'    => '<path d="M4 9h13v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/><path d="M17 10h2a2.5 2.5 0 0 1 0 5h-2M7 3v2M11 3v2"/>',
        'bulb'      => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 1 3.5 10.9c-.7.5-1 1.2-1 2.1h-5c0-.9-.3-1.6-1-2.1A6 6 0 0 1 12 3z"/>',
        'trophy'    => '<path d="M8 4h8v6a4 4 0 0 1-8 0z"/><path d="M8 5H4a4 4 0 0 0 4 5M16 5h4a4 4 0 0 1-4 5M12 14v4M8 21h8M10 18h4v3h-4z"/>',
        'play'      => '<circle cx="12" cy="12" r="9"/><path d="m10 8.5 6 3.5-6 3.5z"/>',
        'star'      => '<path d="m12 3 2.7 5.6 6.1.8-4.5 4.2 1.1 6L12 16.8 6.6 19.6l1.1-6L3.2 9.4l6.1-.8z"/>',
        'list-checks' => '<path d="m3 6 1.5 1.5L7 5M3 12l1.5 1.5L7 11M3 18l1.5 1.5L7 17"/><path d="M11 6h10M11 12h10M11 18h10"/>',
        'tag'       => '<path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-8 8z"/><circle cx="8" cy="8" r="1.6"/>',
        'shuffle'   => '<path d="M3 7h4l10 10h4M3 17h4l2.5-2.5M14.5 9.5 17 7h4"/><path d="m18 4 3 3-3 3M18 14l3 3-3 3"/>',
        'folder'    => '<path d="M3 6a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        'bookmark'  => '<path d="M6 3h12v18l-6-4-6 4z"/>',
        'pin'       => '<path d="M9 4h6l-1 6 3 3H7l3-3z"/><path d="M12 13v8"/>',
        'leaf'      => '<path d="M5 19C5 10 11 4 20 4c0 9-6 15-15 15z"/><path d="M5 19c3-6 7-10 12-12"/>',
        'sun'       => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.5 4.5l1.5 1.5M18 18l1.5 1.5M19.5 4.5 18 6M6 18l-1.5 1.5"/>',
        'zap'       => '<path d="M13 2 4 14h6l-1 8 9-12h-6z"/>',
        'grid'      => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'chevron'   => '<path d="m6 9 6 6 6-6"/>',
    ];
    $body = $icons[$name] ?? $icons['bookmark'];
    return '<svg class="gn-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" '
        . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
}

/** Susunan menu drawer: beberapa menu INDUK, kategori lain
 *  diklasifikasikan sebagai SUB MENU di bawah induknya
 *  (perintah pemilik 13 Des 2026 06:06 WIB). Slug = kategori
 *  live Garuda Citizen; ikon sub menu berbeda-beda per item.
 *  Kategori baru yang belum terpetakan otomatis masuk induk
 *  "Lainnya" (lihat header.php) agar tidak hilang. */
function gn_drawer_groups() {
    return [
        [__('Berita & Politik', 'garuda-news'), 'newspaper', [
            'berita' => 'megaphone', 'nasional' => 'flag', 'politik' => 'landmark',
            'dunia' => 'globe', 'investigasi' => 'file-search',
            'hukum-dan-kriminal' => 'scale', 'opini' => 'message',
        ]],
        [__('Daerah & Wisata', 'garuda-news'), 'map', [
            'daerah' => 'map-pin', 'wisata' => 'camera', 'travelling' => 'compass',
        ]],
        [__('Ekonomi & Bisnis', 'garuda-news'), 'trending', [
            'bisnis' => 'briefcase', 'ekonomi' => 'wallet',
            'properti' => 'building', 'statistik' => 'chart',
        ]],
        [__('Teknologi', 'garuda-news'), 'cpu', [
            'teknologi' => 'laptop', 'internet' => 'wifi',
            'knowledge' => 'book-open', 'games' => 'gamepad',
        ]],
        [__('Sosial & Budaya', 'garuda-news'), 'users', [
            'sosial-budaya' => 'handshake', 'musik' => 'music',
            'entertainment' => 'clapper', 'sastra' => 'feather',
            'puisi' => 'pen', 'cerbung' => 'layers', 'cerpen' => 'file-text',
            'sejarah' => 'hourglass', 'tokoh' => 'crown',
        ]],
        [__('Gaya Hidup & Lainnya', 'garuda-news'), 'sparkles', [
            'lifestyle' => 'coffee', 'tips' => 'bulb', 'olahraga' => 'trophy',
            'video' => 'play', 'featured' => 'star',
            'panduan-praktis' => 'list-checks', 'advetorial' => 'tag',
            'uncategorized' => 'shuffle', 'uncategorized-en' => 'folder',
        ]],
    ];
}



/** Logo lama situs (gambar kuning-putih) dipakai lagi UNTUK SEMENTARA
 *  atas perintah pemilik 12 Des 2026 21:45 WIB: "Untuk logo nya.
 *  Gunakan logo lama. Warna kuning untuk sementara ya". Logo lama
 *  diatur di Zox News Options, BUKAN logo kustom WordPress (pratinjau
 *  2.0.3/2.0.4 membuktikan logo kustom tidak diatur), jadi berkasnya
 *  dirujuk langsung dari media situs seperti logo footer:
 *  uploads/2026/12/logo-garuda-citizen-header.webp (1000x209, logo
 *  header yang tampil di tema lama, terverifikasi HTTP 200).
 *  Bisa diganti lewat Customizer "Logo Header"; kosong = berkas lama
 *  itu. Kuning hanya pada logo ini; palet lain hitam/mint/magenta.
 *  Footer tetap logo footer lama serif (gn_footer_logo). */
function gn_logo($class = 'gn-logo') {
    $url = get_theme_mod('gn_header_logo_url', '');
    if (!$url) {
        $url = content_url('/uploads/2026/12/logo-garuda-citizen-header.webp');
    }
    echo '<a class="' . esc_attr($class) . '" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(get_bloginfo('name')) . '">';
    echo '<img class="gn-logo-img" src="' . esc_url($url) . '" width="1000" height="209" alt="' . esc_attr(get_bloginfo('name')) . '" loading="eager" decoding="async">';
    echo '</a>';
}

/** Label waktu relatif mengikuti bahasa website (lokalisasi
 *  WordPress), bukan hardcode satu bahasa: human_time_diff()
 *  mengembalikan satuan terjemahan inti sesuai locale situs
 *  (id_ID: menit/jam/hari/minggu/bulan/tahun; en: mins/hours/
 *  days/weeks/months/years), dan akhiran memakai string inti
 *  WordPress '%s ago' TANPA text domain tema agar ikut terjemahan
 *  inti (id_ID: '%s yang lalu'; en: '%s ago'). Bug lama 13 Des
 *  2026: akhiran memakai text domain 'garuda-news' yang tidak
 *  punya berkas terjemahan, sehingga tampil campur "1 HARI AGO".
 *  Di bawah 1 menit (dan waktu mendatang) tampil "baru saja"
 *  pada locale Indonesia, "just now" pada bahasa lain. Dipakai
 *  gn_card_meta() untuk semua kartu di semua halaman. */
function gn_time_ago($post = null) {
    $from = (int) get_post_time('U', false, $post);
    $now  = (int) current_time('timestamp');
    if ($now - $from < MINUTE_IN_SECONDS) {
        return str_starts_with(determine_locale(), 'id')
            ? 'baru saja'
            : __('just now');
    }
    return sprintf(__('%s ago'), human_time_diff($from, $now));
}

function gn_reading_time($post = null) {
    $words = str_word_count(wp_strip_all_tags(get_post_field('post_content', $post)));
    return max(1, (int) ceil($words / 200));
}

function gn_primary_category($post = null) {
    $cats = get_the_category($post);
    return $cats ? $cats[0] : null;
}

/** Equalizer warna-warni 9 batang, satu baris dengan breadcrumb. */
function gn_equalizer() {
    echo '<span class="gn-eq" aria-hidden="true">';
    for ($i = 0; $i < 9; $i++) { echo '<i></i>'; }
    echo '</span>';
}

function gn_breadcrumb() {
    echo '<nav class="gn-crumb" aria-label="' . esc_attr__('Breadcrumb', 'garuda-news') . '">';
    gn_equalizer();
    echo '<span><a href="' . esc_url(home_url('/')) . '">Home</a>';
    if (is_singular()) {
        $cat = gn_primary_category();
        if ($cat) {
            echo ' <span aria-hidden="true">›</span> <a class="gn-crumb-cat" href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a>';
        }
        echo ' <span aria-hidden="true">›</span> <span aria-current="page">' . esc_html(get_the_title()) . '</span>';
    } elseif (is_category()) {
        echo ' <span aria-hidden="true">›</span> <span aria-current="page">' . esc_html(single_cat_title('', false)) . '</span>';
    } elseif (is_search()) {
        echo ' <span aria-hidden="true">›</span> <span aria-current="page">' . esc_html__('Pencarian', 'garuda-news') . '</span>';
    } elseif (is_page()) {
        echo ' <span aria-hidden="true">›</span> <span aria-current="page">' . esc_html(get_the_title()) . '</span>';
    }
    echo '</span></nav>';
}

/** Pita miring judul seksi (magenta: Trending, Artikel Terkait, komentar). */
function gn_ribbon($title, $magenta = false) {
    echo '<h2 class="gn-ribbon-wrap"><span class="gn-ribbon' . ($magenta ? ' gn-ribbon--magenta' : '') . '"><em>' . esc_html($title) . '</em></span></h2>';
}

/** Meta kartu: KATEGORI / waktu — magenta di putih, mint di gelap. */
function gn_card_meta($post = null, $onimg = false, $forced_cat = null) {
    // Kartu Artikel Terkait wajib memakai kategori bersama/utama
    // artikel yang sedang dibaca. Kandidat memang dipilih dari
    // kategori itu, tetapi kategori pertamanya sendiri bisa berbeda
    // (mis. Video + Wisata), sehingga label tidak boleh menebak dari
    // urutan kategori kandidat.
    $cat = $forced_cat ?: gn_primary_category($post);
    echo '<p class="gn-meta' . ($onimg ? ' gn-meta--onimg' : '') . '">';
    if ($cat) {
        echo '<a href="' . esc_url(get_category_link($cat)) . '"><b>' . esc_html($cat->name) . '</b></a> / ';
    }
    echo esc_html(strtoupper(gn_time_ago($post))) . '</p>';
}

function gn_card($variant = 'list', $eager = false, $num = 0, $big_class = '', $forced_cat = null) {
    get_template_part('template-parts/card', null,
        ['variant' => $variant, 'eager' => $eager, 'num' => $num,
         'big_class' => $big_class, 'forced_cat' => $forced_cat]);
}


/**
 * Registri ID artikel yang sudah tampil di homepage (2.0.58, perintah
 * pemilik 17 Des 2026: artikel homepage tidak boleh duplikat antar
 * seksi). Setiap query seksi homepage — Trending, hero, tab
 * Latest/Videos/Galleries, blok kategori, Terpopuler, dan Sedang Tren
 * di overlay pencarian header — mengecualikan ID yang sudah terpakai
 * lewat post__not_in, lalu mendaftarkan ID hasilnya. Karena
 * pengecualian terjadi di query (bukan penyaringan sesudah ambil),
 * jumlah tiap seksi tetap penuh selama stok artikel cukup: slot yang
 * tadinya duplikat otomatis diisi artikel cadangan berikutnya.
 */
function gn_home_used_ids() {
    return isset($GLOBALS['gn_home_used_ids']) && is_array($GLOBALS['gn_home_used_ids'])
        ? array_values($GLOBALS['gn_home_used_ids']) : [];
}
function gn_home_mark_used($ids) {
    if (!isset($GLOBALS['gn_home_used_ids']) || !is_array($GLOBALS['gn_home_used_ids'])) {
        $GLOBALS['gn_home_used_ids'] = [];
    }
    foreach ((array) $ids as $id) {
        $id = (int) $id;
        if ($id > 0) { $GLOBALS['gn_home_used_ids'][$id] = $id; }
    }
}
function gn_home_mark_query($q) {
    if ($q instanceof WP_Query) {
        gn_home_mark_used(wp_list_pluck($q->posts, 'ID'));
    }
    return $q;
}
/** Query seksi homepage: kecualikan yang sudah tampil, daftarkan hasil. */
function gn_home_query($args) {
    $args = array_merge(['ignore_sticky_posts' => true, 'no_found_rows' => true], (array) $args);
    $exclude = array_values(array_unique(array_merge(
        gn_home_used_ids(), array_map('intval', (array) ($args['post__not_in'] ?? [])))));
    if ($exclude) { $args['post__not_in'] = $exclude; }
    return gn_home_mark_query(new WP_Query($args));
}
/** Trending homepage: sama, dengan pengecualian + pendaftaran global. */
function gn_home_trending_query($count = 5) {
    return gn_home_mark_query(gn_trending_query($count, gn_home_used_ids()));
}

/**
 * Trending/Terpopuler segar: hanya artikel 30 hari terakhir, diurutkan
 * jumlah komentar lalu tanggal terbaru. Tanpa jendela tanggal, artikel
 * lama 10-14 tahun menang selamanya karena komentarnya terakumulasi.
 * Bila 30 hari belum cukup, jendela diperlebar ke 90 hari, lalu
 * artikel terbaru — tidak pernah kembali ke arsip lama.
 */
function gn_trending_query($count = 5, $exclude = []) {
    $exclude = array_values(array_unique(array_filter(array_map('intval', (array) $exclude))));
    foreach ([30, 90] as $days) {
        $q = new WP_Query(['posts_per_page' => $count, 'ignore_sticky_posts' => true,
            'post__not_in' => $exclude,
            'orderby' => ['comment_count' => 'DESC', 'date' => 'DESC'],
            'date_query' => [['after' => $days . ' days ago', 'inclusive' => true]],
            'no_found_rows' => true]);
        if ($q->post_count >= $count) { return $q; }
    }
    return new WP_Query(['posts_per_page' => $count, 'ignore_sticky_posts' => true,
        'post__not_in' => $exclude,
        'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true]);
}

/** Terpopuler: angka miring rata atas sejajar label. */
function gn_popular($count = 5) {
    // Di homepage Terpopuler ikut registri anti-duplikat; di halaman
    // lain perilaku lama (trending teratas) tidak berubah.
    $q = is_front_page() ? gn_home_trending_query($count) : gn_trending_query($count);
    echo '<ol class="gn-pop">';
    $n = 1;
    while ($q->have_posts()) {
        $q->the_post();
        echo '<li><span class="gn-pop-num" aria-hidden="true">' . $n . '</span><div>';
        gn_card_meta();
        echo '<h3><a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a></h3></div></li>';
        $n++;
    }
    echo '</ol>';
    wp_reset_postdata();
}

function gn_related_query($count, $exclude = [], $post_id = null) {
    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    $cat = $post_id ? gn_primary_category($post_id) : null;
    $exclude = array_values(array_unique(array_filter(array_map('intval',
        array_merge([$post_id], (array) $exclude)))));
    return new WP_Query(['posts_per_page' => $count, 'ignore_sticky_posts' => true,
        'post__not_in' => $exclude,
        'category__in' => $cat ? [$cat->term_id] : [], 'no_found_rows' => true]);
}

/** Kata bermakna dari judul untuk skor relevansi: huruf kecil tanpa
 *  aksen, tanda baca dibuang, kata penghubung Indonesia/Inggris dan
 *  kata <3 huruf disisihkan (angka >=3 digit seperti tahun tetap
 *  dihitung), duplikat digabung, maks 12 kata. */
function gn_title_words($title) {
    static $stop = null;
    if ($stop === null) {
        $stop = array_flip([
            'yang', 'dan', 'untuk', 'dengan', 'pada', 'adalah', 'ini', 'itu',
            'tidak', 'akan', 'juga', 'atau', 'dalam', 'sebagai', 'oleh',
            'karena', 'saat', 'telah', 'sudah', 'ada', 'para', 'lebih',
            'dapat', 'menjadi', 'antara', 'setelah', 'sebelum', 'tentang',
            'hingga', 'sampai', 'bagi', 'sejak', 'tanpa', 'atas', 'bawah',
            'lagi', 'saja', 'pun', 'nya', 'bisa', 'harus', 'ingin', 'mau',
            'the', 'and', 'for', 'with', 'from', 'that', 'this', 'are',
            'was', 'were', 'has', 'have', 'will', 'can', 'not', 'but',
            'all', 'any', 'how', 'why', 'what', 'when', 'who', 'its',
            // Kata generik judul SEO/berita: sering sama di artikel
            // yang sebenarnya tidak berhubungan, jadi tidak boleh
            // mengangkat artikel lama hanya karena kata umum ini.
            'cara', 'panduan', 'lengkap', 'terbaik', 'terbaru', 'fakta',
            'definisi', 'pengertian', 'fungsi', 'jenis', 'contoh', 'tips',
            'langkah', 'mudah', 'praktis', 'efektif', 'ampuh', 'jitu',
            'rahasia', 'kenali', 'ketahui', 'simak', 'berikut', 'inilah',
            'daftar', 'rekomendasi', 'pilihan', 'populer', 'viral',
            'ternyata', 'kabar', 'berita', 'artikel', 'informasi', 'info',
            'update', 'terkini', 'hari', 'tahun', 'guide', 'complete',
            'best', 'latest', 'top', 'ultimate', 'everything', 'need',
            'know', 'tips', 'ways', 'things', 'secrets',
        ]);
    }
    $text = remove_accents(mb_strtolower(wp_strip_all_tags((string) $title), 'UTF-8'));
    $words = [];
    foreach (preg_split('/[^a-z0-9]+/', $text) as $word) {
        // Angka/tahun murni bukan bukti topik yang sama.
        if (strlen($word) >= 3 && !ctype_digit($word) && !isset($stop[$word])) {
            $words[$word] = true;
        }
    }
    return array_slice(array_keys($words), 0, 12);
}

function gn_title_bigrams($title) {
    $words = gn_title_words($title);
    $pairs = [];
    for ($i = 0; $i + 1 < count($words); $i++) {
        $pairs[$words[$i] . ' ' . $words[$i + 1]] = true;
    }
    return array_keys($pairs);
}

function gn_freshness_bonus($post_date) {
    $age_days = max(0, (int) floor((current_time('timestamp') - strtotime((string) $post_date)) / DAY_IN_SECONDS));
    if ($age_days <= 30) { return 6; }
    if ($age_days <= 90) { return 5; }
    if ($age_days <= 180) { return 4; }
    if ($age_days <= 365) { return 3; }
    if ($age_days <= 730) { return 2; }
    if ($age_days <= 1460) { return 1; }
    return 0;
}

/**
 * Artikel Terkait sesudah komentar (2.0.47; urutan akhir artikel 2.0.54): 4-6 artikel kategori
 * utama yang sama, diurutkan RELEVANSI KONTEN — bukan terbaru dan
 * bukan acak. Skor 2.0.50 = tag bersama (16/tag, maks 48) + kata
 * judul spesifik (3-7/kata menurut panjang) + frasa dua kata yang
 * sama (8/frasa, maks 16) + kategori bersama selain kategori utama
 * (3/kategori, maks 6) + bonus kesegaran wajar (maks 6, meluruh
 * sampai 0 sesudah 4 tahun). Kata generik judul dan angka/tahun
 * disisihkan, sehingga artikel lama tidak naik hanya karena kata
 * umum; artikel lama yang benar-benar se-tag/se-frasa tetap bisa
 * menang atas artikel baru yang lemah relevansinya.
 *
 * Kandidat tidak dibatasi pool artikel terbaru: satu query SQL
 * memindai SEMUA artikel terbit se-kategori (tanpa kata sandi,
 * artikel saat ini dikecualikan), menghitung tag bersama + kata
 * judul yang cocok di basis data, lalu mengambil 120 kandidat
 * berskor tertinggi untuk dinilai ulang persis di PHP (kata judul
 * dicocokkan per kata utuh, bukan potongan kata). Artikel lama
 * yang sangat relevan karena itu tidak kalah hanya karena pool
 * terbaru sempit, sementara query tetap satu, deterministik
 * (tanpa RAND), dan hanya memuat ID/judul/tanggal kandidat —
 * ramah cache halaman. Bila artikel relevan kurang dari jumlah
 * yang diminta, sisa slot diisi artikel se-kategori berskor
 * tertinggi berikutnya (skor 0 = yang terbaru di antara yang
 * tidak relevan); bila se-kategori memang kurang, tampil apa
 * adanya tanpa meminjam kategori lain.
 */
function gn_related_posts($count = 6, $post_id = null, $exclude = []) {
    global $wpdb;
    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    $cat = $post_id ? gn_primary_category($post_id) : null;
    if (!$post_id || !$cat) {
        return [];
    }
    $count = max(1, min(6, (int) $count));
    $exclude = array_values(array_unique(array_filter(array_map('intval',
        array_merge([$post_id], (array) $exclude)))));

    $tag_tt = [];
    foreach ((array) get_the_tags($post_id) as $tag) {
        $tag_tt[] = (int) $tag->term_taxonomy_id;
    }
    $words = gn_title_words(get_the_title($post_id));
    $bigrams = gn_title_bigrams(get_the_title($post_id));
    $current_cats = array_map('intval', wp_list_pluck((array) get_the_category($post_id), 'term_id'));

    $args = [];
    $title_hits = '0';
    if ($words) {
        $cases = [];
        foreach ($words as $word) {
            $cases[] = 'CASE WHEN p.post_title LIKE %s THEN 1 ELSE 0 END';
            $args[] = '%' . $wpdb->esc_like($word) . '%';
        }
        $title_hits = '(' . implode(' + ', $cases) . ')';
    }
    $tag_join = '';
    $shared_tags = '0';
    if ($tag_tt) {
        $tag_join = "LEFT JOIN {$wpdb->term_relationships} tr_tag"
            . ' ON tr_tag.object_id = p.ID AND tr_tag.term_taxonomy_id IN ('
            . implode(',', array_fill(0, count($tag_tt), '%d')) . ')';
        $shared_tags = 'COUNT(DISTINCT tr_tag.term_taxonomy_id)';
    }
    $args[] = (int) $cat->term_taxonomy_id;
    foreach ($tag_tt as $tt) {
        $args[] = $tt;
    }
    foreach ($exclude as $excluded_id) {
        $args[] = $excluded_id;
    }
    $args[] = get_post_type($post_id) ?: 'post';
    $args[] = max(120, $count * 20);
    $exclude_placeholders = implode(',', array_fill(0, count($exclude), '%d'));

    // Derived table WAJIB: MySQL menolak alias hasil SELECT
    // (shared_tags/title_hits) di dalam EKSPRESI ORDER BY query yang
    // sama ("Unknown column ... in 'order clause'") — itulah sebab
    // 2.0.47 query ini selalu gagal diam-diam dan blok Artikel
    // Terkait tidak pernah tampil live, padahal kategori/tag ada
    // dan rel kiri (WP_Query) terisi. Alias hanya sah berdiri
    // sendiri di ORDER BY; skor gabungan karena itu dihitung di
    // query luar atas derived table.
    // phpcs:ignore WordPress.DB.PreparedSQL -- placeholder dirakit di atas, semua nilai lewat prepare().
    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT gn_rel.ID, gn_rel.post_title, gn_rel.post_date,
                gn_rel.shared_tags, gn_rel.title_hits,
                CASE
                    WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 30 THEN 6
                    WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 90 THEN 5
                    WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 180 THEN 4
                    WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 365 THEN 3
                    WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 730 THEN 2
                    WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 1460 THEN 1
                    ELSE 0 END AS freshness
         FROM (
             SELECT p.ID, p.post_title, p.post_date,
                    {$shared_tags} AS shared_tags, {$title_hits} AS title_hits
             FROM {$wpdb->posts} p
             INNER JOIN {$wpdb->term_relationships} tr_cat
                ON tr_cat.object_id = p.ID AND tr_cat.term_taxonomy_id = %d
             {$tag_join}
             WHERE p.ID NOT IN ({$exclude_placeholders}) AND p.post_type = %s
               AND p.post_status = 'publish' AND p.post_password = ''
             GROUP BY p.ID, p.post_title, p.post_date
         ) gn_rel
         ORDER BY (LEAST(gn_rel.shared_tags, 3) * 16 + gn_rel.title_hits * 5 +
                   CASE
                       WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 30 THEN 6
                       WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 90 THEN 5
                       WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 180 THEN 4
                       WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 365 THEN 3
                       WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 730 THEN 2
                       WHEN DATEDIFF(NOW(), gn_rel.post_date) <= 1460 THEN 1
                       ELSE 0 END) DESC,
                  gn_rel.shared_tags DESC, gn_rel.title_hits DESC,
                  gn_rel.post_date DESC, gn_rel.ID DESC
         LIMIT %d",
        $args
    ));

    $posts = [];
    if ($rows) {
        foreach ($rows as $row) {
            $row->shared_tags = (int) $row->shared_tags;
            $matched_words = array_intersect($words, gn_title_words($row->post_title));
            $row->title_hits = count($matched_words);
            $title_score = 0;
            foreach ($matched_words as $word) {
                $title_score += min(7, max(3, strlen($word) - 1));
            }
            $row->bigram_hits = count(array_intersect($bigrams, gn_title_bigrams($row->post_title)));
            $candidate_cats = array_map('intval', wp_list_pluck((array) get_the_category((int) $row->ID), 'term_id'));
            $shared_cats = count(array_diff(array_intersect($current_cats, $candidate_cats), [(int) $cat->term_id]));
            $row->freshness = gn_freshness_bonus($row->post_date);
            $row->gn_score = min(3, $row->shared_tags) * 16
                + $title_score
                + min(2, $row->bigram_hits) * 8
                + min(2, $shared_cats) * 3
                + $row->freshness;
        }
        usort($rows, function ($a, $b) {
            return [$b->gn_score, $b->shared_tags, $b->bigram_hits, $b->title_hits, $b->freshness, $b->post_date, (int) $b->ID]
                <=> [$a->gn_score, $a->shared_tags, $a->bigram_hits, $a->title_hits, $a->freshness, $a->post_date, (int) $a->ID];
        });
        // Pengaman PHP di atas SQL: artikel saat ini tidak boleh
        // lolos dan ID tidak boleh dobel, apa pun hasil query-nya.
        $seen = array_fill_keys($exclude, true);
        foreach ($rows as $row) {
            if (count($posts) >= $count) {
                break;
            }
            $related_id = (int) $row->ID;
            if (isset($seen[$related_id])) {
                continue;
            }
            $related = get_post($related_id);
            if ($related) {
                $seen[$related_id] = true;
                $posts[] = $related;
            }
        }
    }

    // Jaring pengaman: query skor gagal/kurang tidak boleh membuat
    // blok hilang selama kategori utama punya artikel lain — sisa
    // slot diisi WP_Query se-kategori yang sama dengan rel kiri
    // (terbukti terisi live), tanpa meminjam kategori lain.
    if (count($posts) < $count) {
        $have = wp_list_pluck($posts, 'ID');
        $seen = array_fill_keys(array_merge($exclude, $have), true);
        $fill = gn_related_query($count - count($posts),
            array_merge($exclude, $have), $post_id);
        foreach ($fill->posts as $related) {
            if (count($posts) >= $count || isset($seen[(int) $related->ID])) {
                continue;
            }
            $seen[(int) $related->ID] = true;
            $posts[] = $related;
        }
    }
    return array_slice($posts, 0, $count);
}

/**
 * Mungkin Anda Suka sesudah Artikel Terkait (2.0.54): enam artikel
 * se-kategori utama berikutnya menurut skor relevansi yang sama,
 * dengan artikel saat ini dan seluruh Artikel Terkait dikecualikan
 * di SQL, pengaman PHP, dan query pengisi — tidak ada duplikat
 * antar kedua daftar. Deterministik, tanpa RAND.
 */
function gn_also_like_posts($count = 6, $exclude = [], $post_id = null) {
    return gn_related_posts($count, $post_id, $exclude);
}

/** Tombol bagikan berwarna rel kiri: Facebook/Twitter/Pinterest/email. */
function gn_share_buttons() {
    $url = urlencode(get_permalink());
    $title = urlencode(get_the_title());
    $links = [
        'facebook'  => ['Facebook', 'f', 'https://www.facebook.com/sharer/sharer.php?u=' . $url],
        'twitter'   => ['Twitter', '𝕏', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title],
        'pinterest' => ['Pinterest', 'P', 'https://pinterest.com/pin/create/button/?url=' . $url . '&description=' . $title],
        'email'     => ['Email', '✉', 'mailto:?subject=' . $title . '&body=' . $url],
    ];
    echo '<div class="gn-share-row">';
    foreach ($links as $net => [$label, $glyph, $href]) {
        echo '<a class="gn-share gn-share--' . esc_attr($net) . '" href="' . esc_url($href) . '" target="_blank" rel="noopener" aria-label="'
            . esc_attr(sprintf(__('Bagikan ke %s', 'garuda-news'), $label)) . '">' . esc_html($glyph) . '</a>';
    }
    echo '</div>';
}

function gn_social_icons() {
    // Lima ikon sosial selalu tampil seperti pezmp3 (pemilik 12 Des 2026):
    // URL Customizer bila diatur, bila kosong tautan ke beranda layanan.
    $nets = [
        'facebook'  => ['Facebook', 'https://www.facebook.com/',
            '<path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2-.1-2 0-3.4 1.2-3.4 3.5V11H8.5v3H11v7h2.5z" fill="currentColor"/>'],
        'instagram' => ['Instagram', 'https://www.instagram.com/',
            '<rect x="4" y="4" width="16" height="16" rx="4.5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.6" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="7" r="1.2" fill="currentColor"/>'],
        'x'         => ['X', 'https://x.com/',
            '<path d="M4 4l6.1 8.2L4.3 20h2.3l4.5-6 4.5 6H20l-6.4-8.6L19.1 4h-2.3l-4.1 5.5L8.4 4H4z" fill="currentColor"/>'],
        'youtube'   => ['YouTube', 'https://www.youtube.com/',
            '<rect x="3" y="6" width="18" height="12" rx="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M10.2 9.3v5.4L15 12z" fill="currentColor"/>'],
        'telegram'  => ['Telegram', 'https://telegram.org/',
            '<path d="M20.5 4.5L3.8 11l5.7 2.1 2.2 6.3 3-4.1 5 3.6 1.8-14.4zM9.5 13.1l8.6-5.4-6.9 6.4-.3 3-1.4-4z" fill="currentColor"/>'],
        'pinterest' => ['Pinterest', '', '<text x="12" y="16" text-anchor="middle" font-size="11" font-weight="700" fill="currentColor">P</text>'],
        'linkedin'  => ['LinkedIn', '', '<text x="12" y="15.5" text-anchor="middle" font-size="9" font-weight="700" fill="currentColor">in</text>'],
    ];
    echo '<div class="gn-social">';
    foreach ($nets as $net => [$label, $fallback, $icon]) {
        $url = get_theme_mod('gn_social_' . $net, '');
        if (!$url) {
            $url = $fallback;
        }
        if ($url) {
            echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener" aria-label="' . esc_attr($label) . '">'
                . '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">' . $icon . '</svg></a>';
        }
    }
    echo '</div>';
}

function gn_comment_count_label() {
    $n = (int) get_comments_number();
    return sprintf(_n('%s Komentar', '%s Komentar', $n, 'garuda-news'), number_format_i18n($n));
}

/** Komentar konsep asli: avatar, nama kapital (terdaftar magenta), tanggal,
 *  tombol "Balas" untuk semua (tamu membuka form), balasan menjorok via CSS. */
function gn_comment($comment, $args, $depth) {
    echo '<li class="' . esc_attr(implode(' ', get_comment_class('gn-comment', $comment))) . '" id="comment-' . esc_attr($comment->comment_ID) . '">';
    echo '<div class="gn-comment-body">';
    echo get_avatar($comment, 64, '', '', ['class' => 'gn-comment-avatar']);
    echo '<div class="gn-comment-main">';
    echo '<p class="gn-comment-name' . ($comment->user_id ? ' is-registered' : '') . '">' . esc_html(strtoupper(get_comment_author($comment))) . '</p>';
    echo '<p class="gn-comment-date">' . esc_html(get_comment_date('', $comment)) . '</p>';
    echo '<div class="gn-comment-text">';
    comment_text($comment);
    echo '</div><div class="gn-comment-actions">';
    comment_reply_link(array_merge($args, ['depth' => $depth, 'max_depth' => $args['max_depth'],
        'reply_text' => __('Balas', 'garuda-news')]));
    echo '</div></div></div>';
}

add_filter('excerpt_length', function () { return 22; });
add_filter('excerpt_more', function () { return '…'; });

/** Logo footer TETAP logo footer sebelumnya (perintah pemilik 12 Des 2026
 *  21:46 WIB), bukan logo header lama: gambar footer lama situs
 *  (GARUDA CITIZEN serif + truly of Indonesia, 300x182) dari media situs,
 *  bisa diganti lewat Customizer; bila berkas tidak ada, susunan teks
 *  serif seperti mockup final. */
function gn_footer_logo() {
    $url = get_theme_mod('gn_footer_logo_url', '');
    if (!$url) {
        $url = content_url('/uploads/2026/11/logo-jateng-footer-truly-of-indonesia.png');
    }
    echo '<a class="gn-logo gn-logo--footer" href="' . esc_url(home_url('/')) . '" rel="home" aria-label="' . esc_attr(get_bloginfo('name')) . '">';
    echo '<img class="gn-footer-logo-img" src="' . esc_url($url) . '" width="300" height="182" alt="' . esc_attr(get_bloginfo('name')) . '" loading="lazy" decoding="async" onerror="this.remove()">';
    echo '</a>';
}

add_filter( 'wp_enable_random_content_redirect', '__return_false' );
