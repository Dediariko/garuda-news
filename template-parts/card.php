<?php
/** Kartu artikel sama persis mockup: trend (gambar + nomor), big
 *  (overlay judul di atas gambar), mid, list, life, rel, row.
 *  Judul H3, gambar cover. */
if (!defined('ABSPATH')) { exit; }
$variant = $args['variant'] ?? 'list';
$eager = !empty($args['eager']);
$num = $args['num'] ?? 0;
$big_class = $args['big_class'] ?? '';
$forced_cat = $args['forced_cat'] ?? null;
$size = $variant === 'big' ? 'gn-hero' : ($variant === 'mid' || $variant === 'life' || $variant === 'trend' ? 'gn-card' : 'gn-thumb');
$sizes = $variant === 'big' ? '(max-width: 900px) 100vw, (max-width: 1240px) 50vw, 640px'
    : ($size === 'gn-card' ? '(max-width: 900px) 100vw, 400px' : '(max-width: 900px) 50vw, 320px');
$thumb = has_post_thumbnail();
?>
<?php if ($variant === 'big') : ?>
<article <?php post_class('gn-card gn-card--big ' . $big_class); ?>>
  <?php if ($thumb) : ?>
    <a class="gn-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php the_post_thumbnail($size, ['loading' => $eager ? 'eager' : 'lazy',
          'fetchpriority' => $eager ? 'high' : 'auto', 'decoding' => 'async', 'alt' => '', 'sizes' => $sizes, 'data-no-lazy' => $eager ? '1' : '']); ?>
    </a>
  <?php endif; ?>
  <div class="gn-big-shade"></div>
  <div class="gn-big-cap">
    <?php gn_card_meta(null, true); ?>
    <h3 class="gn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <?php the_excerpt(); ?>
  </div>
</article>
<?php elseif ($variant === 'trend') : ?>
<article <?php post_class('gn-card gn-card--trend'); ?>>
  <?php if ($thumb) : ?>
    <a class="gn-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php the_post_thumbnail($size, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => '', 'sizes' => $sizes]); ?>
    </a>
  <?php endif; ?>
  <?php gn_card_meta(); ?>
  <div class="gn-trend-row">
    <span class="gn-trend-num" aria-hidden="true"><?php echo esc_html($num); ?></span>
    <h3 class="gn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
  </div>
</article>
<?php else : ?>
<article <?php post_class('gn-card gn-card--' . $variant); ?>>
  <?php if ($thumb) : ?>
    <a class="gn-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php the_post_thumbnail($size, ['loading' => $eager ? 'eager' : 'lazy',
          'fetchpriority' => $eager ? 'high' : 'auto', 'decoding' => 'async', 'alt' => '', 'sizes' => $sizes, 'data-no-lazy' => $eager ? '1' : '']); ?>
    </a>
  <?php endif; ?>
  <div class="gn-card-body">
    <?php gn_card_meta(null, false, $variant === 'rel' ? $forced_cat : null); ?>
    <h3 class="gn-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
  </div>
</article>
<?php endif; ?>
