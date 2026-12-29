<?php
/** Header Garuda News 2.0 — iklan atas full-bleed, masthead hitam logo
 *  tengah + iklan samping (desktop), header mobile hitam lengket
 *  hamburger–logo–pencarian, bar kategori hitam satu baris
 *  (desktop saja), drawer Garuda Lite, pencarian layar penuh hitam. */
if (!defined('ABSPATH')) { exit; }
$gn_cats = get_categories(['hide_empty' => true, 'number' => 100]);
/* Menu induk/sub bersama header desktop + drawer (pemilik
 * 13 Des 2026 06:06 + 06:14 WIB). */
$gn_by_slug = [];
foreach ($gn_cats as $c) { $gn_by_slug[$c->slug] = $c; }
$gn_groups = [];
$gn_used = [];
foreach (gn_drawer_groups() as [$g_label, $g_icon, $g_subs]) {
    $items = [];
    foreach ($g_subs as $slug => $icon) {
        if (isset($gn_by_slug[$slug])) {
            $items[] = [$gn_by_slug[$slug], $icon];
            $gn_used[$slug] = true;
        }
    }
    if ($items) { $gn_groups[] = [$g_label, $g_icon, $items]; }
}
$gn_rest = [];
$gn_rest_icons = ['bookmark', 'pin', 'leaf', 'sun', 'zap'];
foreach ($gn_cats as $c) {
    if (!isset($gn_used[$c->slug])) {
        $gn_rest[] = [$c, $gn_rest_icons[count($gn_rest) % count($gn_rest_icons)]];
    }
}
if ($gn_rest) {
    $gn_groups[] = [__('Lainnya', 'garuda-news'), 'grid', $gn_rest];
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); /* canonical/meta/schema: Rank Math saja */ ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="gn-skip" href="#gn-content"><?php esc_html_e('Lewati ke isi', 'garuda-news'); ?></a>

<?php gn_ad_slot('ad-leaderboard', 'leaderboard'); ?>

<?php /* Header desktop meniru Garuda blog: satu baris lengket 72px
 * membentang penuh — burger kiri, logo kiri, menu sebaris, cari kanan.
 * Logo/menu/warna tetap Garuda Citizen; tanggal/tagline tidak tampil. */ ?>
<div class="gn-masthead-ad"><?php gn_ad_slot('ad-header', 'header'); ?></div>

<div class="gn-mobilebar">
  <button class="gn-burger" type="button" data-gn-fly-open aria-label="<?php esc_attr_e('Buka menu', 'garuda-news'); ?>" aria-expanded="false">
    <i></i><i></i><i></i>
  </button>
  <?php gn_logo('gn-logo gn-logo--mobile'); ?>
  <button class="gn-icon-btn" type="button" data-gn-search-open aria-label="<?php esc_attr_e('Cari', 'garuda-news'); ?>">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z"/></svg>
  </button>
</div>

<div class="gn-catnav">
  <div class="gn-wrap gn-catnav-in">
    <button class="gn-burger" type="button" data-gn-fly-open aria-label="<?php esc_attr_e('Buka menu', 'garuda-news'); ?>" aria-expanded="false">
      <i></i><i></i><i></i>
    </button>
    <?php gn_logo('gn-logo gn-logo--desk'); ?>
    <nav class="gn-topmenu" aria-label="<?php esc_attr_e('Menu utama', 'garuda-news'); ?>">
      <ul>
        <li class="gn-top-home"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'garuda-news'); ?></a></li>
        <?php foreach ($gn_groups as [$g_label, $g_icon, $items]) :
            $g_short = ($g_label === __('Gaya Hidup & Lainnya', 'garuda-news')) ? __('Gaya Hidup', 'garuda-news') : $g_label;
        ?>
        <li class="gn-top-item">
          <button class="gn-top-btn" type="button" data-gn-top-toggle aria-expanded="false" aria-haspopup="true">
            <span><?php echo esc_html($g_short); ?></span>
            <?php echo gn_drawer_icon('chevron'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </button>
          <ul class="gn-dropdown">
            <?php foreach ($items as [$c, $icon]) : ?>
            <li<?php echo is_category($c->term_id) ? ' class="current-cat"' : ''; ?>>
              <a href="<?php echo esc_url(get_category_link($c)); ?>">
                <?php echo gn_drawer_icon($icon); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                <span><?php echo esc_html($c->name); ?></span>
                <span class="gn-badge"><?php echo esc_html(number_format_i18n($c->count)); ?></span>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <button class="gn-search-open" type="button" data-gn-search-open aria-label="<?php esc_attr_e('Cari', 'garuda-news'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z"/></svg>
    </button>
  </div>
</div>

<div class="gn-overlay" data-gn-overlay></div>
<aside class="gn-drawer" data-gn-fly aria-label="<?php esc_attr_e('Menu samping', 'garuda-news'); ?>">
  <div class="gn-drawer-head">
    <?php gn_logo('gn-logo gn-logo--drawer'); ?>
    <button class="gn-icon-btn" type="button" data-gn-fly-close aria-label="<?php esc_attr_e('Tutup menu', 'garuda-news'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 6.4 17.6 5 12 10.6 6.4 5 5 6.4 10.6 12 5 17.6 6.4 19 12 13.4 17.6 19 19 17.6 13.4 12z"/></svg>
    </button>
  </div>
  <div class="gn-drawer-scroll">
  <button class="gn-drawer-dark" type="button" data-gn-dark aria-label="<?php esc_attr_e('Mode gelap', 'garuda-news'); ?>">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9c0-.46-.04-.92-.1-1.36a5.39 5.39 0 0 1-4.4 2.26 5.4 5.4 0 0 1-5.4-5.4c0-1.81.89-3.42 2.26-4.4C12.92 3.04 12.46 3 12 3z"/></svg>
    <span><?php esc_html_e('Mode gelap', 'garuda-news'); ?></span>
  </button>
  <nav class="gn-drawer-menu" aria-label="<?php esc_attr_e('Menu', 'garuda-news'); ?>">
    <ul>
      <?php /* Drawer dua bagian (pemilik 13 Des 2026 06:12 WIB):
       * atas Home/About/Redaksional, pemisah, lalu Kategori.
       * Halaman about + redaksional terverifikasi live. */ ?>
      <li><a href="<?php echo esc_url(home_url('/')); ?>">
        <?php echo gn_drawer_icon('home'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <span><?php esc_html_e('Home', 'garuda-news'); ?></span>
      </a></li>
      <?php foreach (['about' => ['info', __('About', 'garuda-news')],
                      'redaksional' => ['id-card', __('Redaksional', 'garuda-news')]] as $slug => [$icon, $label]) :
          $page = get_page_by_path($slug);
          $href = $page ? get_permalink($page) : home_url('/' . $slug . '/');
      ?>
      <li><a href="<?php echo esc_url($href); ?>">
        <?php echo gn_drawer_icon($icon); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <span><?php echo esc_html($label); ?></span>
      </a></li>
      <?php endforeach; ?>
      <li aria-hidden="true"><hr class="gn-drawer-sep"></li>
      <li class="gn-drawer-catlabel" aria-hidden="true"><?php esc_html_e('Kategori', 'garuda-news'); ?></li>
      <?php foreach ($gn_groups as $gi => [$g_label, $g_icon, $items]) :
          $g_open = false;
          foreach ($items as [$c]) { if (is_category($c->term_id)) { $g_open = true; break; } }
      ?>
      <li class="gn-has-sub<?php echo $g_open ? ' is-open' : ''; ?>">
        <button class="gn-drawer-parent" type="button" data-gn-sub-toggle
          aria-expanded="<?php echo $g_open ? 'true' : 'false'; ?>"
          aria-controls="gn-sub-<?php echo (int) $gi; ?>">
          <?php echo gn_drawer_icon($g_icon); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          <span><?php echo esc_html($g_label); ?></span>
          <?php echo gn_drawer_icon('chevron'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </button>
        <ul class="gn-submenu" id="gn-sub-<?php echo (int) $gi; ?>"<?php echo $g_open ? '' : ' hidden'; ?>>
          <?php foreach ($items as [$c, $icon]) : ?>
          <li<?php echo is_category($c->term_id) ? ' class="current-cat"' : ''; ?>>
            <a href="<?php echo esc_url(get_category_link($c)); ?>">
              <?php echo gn_drawer_icon($icon); // phpcs:ignore WordPress.Security.EscapeOutput ?>
              <span><?php echo esc_html($c->name); ?></span>
              <span class="gn-badge"><?php echo esc_html(number_format_i18n($c->count)); ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </li>
      <?php endforeach; ?>
    </ul>
  </nav>
  </div>
  <div class="gn-drawer-foot">
  <?php gn_social_icons(); ?>
  <div class="gn-drawer-legal">
    <nav class="gn-legal-links" aria-label="Legal">
    <?php
    // Tautan legal selalu tampil tidak tebal sebaris seperti pezmp3: pakai
    // halaman yang ada (privasi situs: privacy-policy), bila belum ada
    // tetap tautkan ke slug Indonesia agar barisnya tidak hilang.
    foreach ([[['kebijakan-privasi', 'privacy-policy'], __('Kebijakan Privasi', 'garuda-news')],
              [['syarat-dan-ketentuan', 'terms-and-conditions'], __('Syarat dan Ketentuan', 'garuda-news')]] as [$slugs, $label]) {
        $href = '';
        foreach ($slugs as $slug) {
            $page = get_page_by_path($slug);
            if ($page) {
                $href = get_permalink($page);
                break;
            }
        }
        if (!$href) {
            $href = home_url('/' . $slugs[0] . '/');
        }
        echo '<a href="' . esc_url($href) . '">' . esc_html($label) . '</a>';
    }
    ?>
    </nav>
    <p>&copy; <?php echo esc_html(wp_date('Y')); ?> Garuda Citizen &middot; Theme by Garuda Website</p>
  </div>
  </div>
</aside>

<div class="gn-search" data-gn-search hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Pencarian', 'garuda-news'); ?>">
  <div class="gn-search-head">
    <button class="gn-burger" type="button" data-gn-fly-open aria-label="<?php esc_attr_e('Buka menu', 'garuda-news'); ?>">
      <i></i><i></i><i></i>
    </button>
    <?php gn_logo('gn-logo gn-logo--search'); ?>
    <button class="gn-icon-btn" type="button" data-gn-search-close aria-label="<?php esc_attr_e('Tutup pencarian', 'garuda-news'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 6.4 17.6 5 12 10.6 6.4 5 5 6.4 10.6 12 5 17.6 6.4 19 12 13.4 17.6 19 19 17.6 13.4 12z"/></svg>
    </button>
  </div>
  <div class="gn-search-body">
    <p class="gn-search-title"><?php esc_html_e('Mau Cari Apa?', 'garuda-news'); ?></p>
    <?php get_search_form(); ?>
    <p class="gn-search-sub"><?php esc_html_e('Pencarian Populer', 'garuda-news'); ?></p>
    <div class="gn-chips">
      <?php foreach (array_filter(array_map('trim', explode(',', get_theme_mod('gn_popular_searches', '')))) as $chip) : ?>
        <button type="button" class="gn-chip" data-gn-chip><?php echo esc_html($chip); ?></button>
      <?php endforeach; ?>
    </div>
    <hr class="gn-search-rule">
    <p class="gn-search-sub"><?php esc_html_e('Sedang Tren', 'garuda-news'); ?></p>
    <div class="gn-trending">
      <?php
      $trend = is_front_page() ? gn_home_trending_query(5) : gn_trending_query(5);
      while ($trend->have_posts()) : $trend->the_post();
      ?>
        <article class="gn-trend-item">
          <?php if (has_post_thumbnail()) : ?>
            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
              <?php the_post_thumbnail('gn-thumb', ['loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?>
            </a>
          <?php endif; ?>
          <div>
            <?php gn_card_meta(); ?>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          </div>
        </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</div>

<main id="gn-content" class="gn-main">
<div class="gn-wrap">
