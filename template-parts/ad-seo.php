<?php
/**
 * Iklan SEO animasi gaya Remotion (CSS murni). Slot widget kosong
 * langsung terisi ini — arahan pemilik 12 Des 2026.
 * Palet hitam/mint/magenta; hormati prefers-reduced-motion (CSS).
 * URL tujuan: Customizer → Garuda News: Iklan SEO.
 */
if (!defined('ABSPATH')) { exit; }
$variant = $args['variant'] ?? 'sidebar';
$ads = [
    ['kicker' => 'Garuda SEO', 'title' => 'Jasa SEO <em>Bergaransi</em>',
     'sub' => 'Naik peringkat Google, terukur, tanpa janji kosong.',
     'cta' => 'Minta Audit Gratis',
     'url' => get_theme_mod('gn_ad_seo_url', 'https://www.garuda.website/')],
    ['kicker' => 'Garuda Backlink', 'title' => 'Naik ke <em>Halaman Satu</em> Google',
     'sub' => 'SEO bergaransi untuk portal berita dan bisnis Indonesia.',
     'cta' => 'Audit Gratis',
     'url' => get_theme_mod('gn_ad_backlink_url', 'https://www.garuda.website/backlink/')],
    ['kicker' => 'Garuda Website', 'title' => 'Website Sepi <em>Pengunjung?</em>',
     'sub' => 'Audit SEO gratis: temukan yang menahan peringkat Anda di Google.',
     'cta' => 'Audit Gratis',
     'url' => get_theme_mod('gn_ad_website_url', 'https://www.garuda.website/')],
];
$rotate = in_array($variant, ['sidebar', 'inarticle', 'featured', 'infeed'], true);
?>
<div class="gn-seo-rotator" <?php echo $rotate ? 'data-gn-rotator' : ''; ?>>
<?php foreach ($ads as $i => $ad) : ?>
  <a class="gn-seo-ad gn-seo-slide<?php echo $i === 0 ? ' is-on' : ''; ?>"
     href="<?php echo esc_url($ad['url']); ?>" rel="sponsored noopener" target="_blank">
    <span class="gn-seo-kicker"><?php echo esc_html($ad['kicker']); ?></span>
    <span class="gn-seo-title"><?php echo wp_kses($ad['title'], ['em' => []]); ?></span>
    <span class="gn-seo-sub"><?php echo esc_html($ad['sub']); ?></span>
    <span class="gn-seo-cta"><?php echo esc_html($ad['cta']); ?> &rarr;</span>
  </a>
  <?php if (!$rotate) { break; } ?>
<?php endforeach; ?>
</div>
