<?php
/** Arsip kategori/tag/penulis/tanggal. Permalink tidak disentuh tema. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<?php gn_breadcrumb(); ?>
<div class="gn-home-grid">
  <div class="gn-home-main">
    <header class="gn-archive-head">
      <h1><?php echo esc_html(single_cat_title('', false) ?: get_the_archive_title()); ?></h1>
      <?php $desc = get_the_archive_description(); if ($desc) : ?>
        <div class="gn-archive-desc"><?php echo wp_kses_post($desc); ?></div>
      <?php endif; ?>
    </header>
    <?php if (have_posts()) : $i = 0; ?>
      <?php while (have_posts()) : the_post(); $i++; gn_card('list', $i === 1); endwhile; ?>
      <nav class="gn-pagination" aria-label="<?php esc_attr_e('Navigasi halaman', 'garuda-news'); ?>">
        <?php echo paginate_links(['prev_text' => '&larr;', 'next_text' => '&rarr;']); ?>
      </nav>
    <?php else : ?>
      <p><?php esc_html_e('Belum ada artikel di arsip ini.', 'garuda-news'); ?></p>
    <?php endif; ?>
  </div>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
