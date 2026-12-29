<?php
/** Halaman statis (Redaksional, Advertisement, Kebijakan Privasi, dll). */
if (!defined('ABSPATH')) { exit; }
get_header();
while (have_posts()) : the_post();
?>
<?php gn_breadcrumb(); ?>
<div class="gn-home-grid">
  <article <?php post_class('gn-article gn-home-main'); ?>>
    <h1><?php the_title(); ?></h1>
    <?php if (has_post_thumbnail()) : ?>
      <figure class="gn-hero">
        <?php the_post_thumbnail('gn-hero', ['loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 900px) 100vw, 825px', 'data-no-lazy' => '1']); ?>
        <?php $cap = get_the_post_thumbnail_caption(); if ($cap) : ?>
          <figcaption class="wp-element-caption"><?php echo esc_html($cap); ?></figcaption>
        <?php endif; ?>
      </figure>
    <?php endif; ?>
    <div class="gn-entry"><?php the_content(); ?></div>
  </article>
  <?php get_sidebar(); ?>
</div>
<?php endwhile; get_footer(); ?>
