<?php
/** 404 berbingkai tema. */
if (!defined('ABSPATH')) { exit; }
get_header();
?>
<section class="gn-404">
  <div class="gn-code">4<span>0</span>4</div>
  <h1><?php esc_html_e('Halaman Tidak Ditemukan', 'garuda-news'); ?></h1>
  <p><?php esc_html_e('Alamat yang Anda tuju tidak ada atau sudah berpindah. Cari artikel lain di sini:', 'garuda-news'); ?></p>
  <?php get_search_form(); ?>
  <p><a class="gn-btn" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Kembali ke Beranda', 'garuda-news'); ?></a></p>
</section>
<?php
$recent = new WP_Query(['posts_per_page' => 4, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
if ($recent->have_posts()) : ?>
  <section class="gn-block">
    <?php gn_ribbon(__('Artikel Terbaru', 'garuda-news')); ?>
    <div class="gn-life4">
      <?php while ($recent->have_posts()) : $recent->the_post(); gn_card('life'); endwhile; ?>
    </div>
  </section>
  <?php wp_reset_postdata(); ?>
<?php endif; ?>
<?php get_footer(); ?>
