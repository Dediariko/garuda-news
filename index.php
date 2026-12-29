<?php
/** Indeks umum. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<div class="gn-home-grid">
  <div class="gn-home-main">
    <h1 class="gn-sr"><?php bloginfo('name'); ?></h1>
    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); gn_card('list'); endwhile; ?>
      <nav class="gn-pagination" aria-label="<?php esc_attr_e('Navigasi halaman', 'garuda-news'); ?>">
        <?php echo paginate_links(['prev_text' => '&larr;', 'next_text' => '&rarr;']); ?>
      </nav>
    <?php else : ?>
      <p><?php esc_html_e('Belum ada artikel.', 'garuda-news'); ?></p>
    <?php endif; ?>
  </div>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
