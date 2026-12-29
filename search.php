<?php
/** Hasil pencarian. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<?php gn_breadcrumb(); ?>
<div class="gn-home-grid">
  <div class="gn-home-main">
    <header class="gn-archive-head">
      <h1><?php printf(esc_html__('Hasil pencarian: %s', 'garuda-news'), esc_html(get_search_query())); ?></h1>
    </header>
    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); gn_card('list'); endwhile; ?>
      <nav class="gn-pagination" aria-label="<?php esc_attr_e('Navigasi halaman', 'garuda-news'); ?>">
        <?php echo paginate_links(['prev_text' => '&larr;', 'next_text' => '&rarr;']); ?>
      </nav>
    <?php else : ?>
      <p><?php esc_html_e('Tidak ada hasil. Coba kata kunci lain:', 'garuda-news'); ?></p>
      <?php get_search_form(); ?>
    <?php endif; ?>
  </div>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
