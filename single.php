<?php
/**
 * Single post desktop sama asli: wadah 1200, rel kiri 340 (label,
 * judul kecil, bagikan berwarna, terkait se-kategori, iklan) +
 * jarak 35 + isi utama 825, tanpa sidebar kanan.
 * Equalizer+breadcrumb satu baris, meta satu baris kecil, gambar
 * unggulan cover 16:9, caption kecil tanpa latar, daftar isi
 * melayang. Tepat di bawah artikel: kotak penulis lalu
 * Berikutnya/Jangan Lewatkan, sebelum komentar, Artikel Terkait
 * (relevansi tag + kata judul, 2.0.47), dan Mungkin Anda Suka
 * (artikel lain, tanpa duplikat Artikel Terkait); rel kiri
 * mengecualikan kedua daftar itu agar tidak tampil dua kali.
 */
if (!defined('ABSPATH')) { exit; }
get_header();
while (have_posts()) : the_post();
$cat = gn_primary_category();
$related = gn_related_posts(6);
$related_ids = wp_list_pluck($related, 'ID');
$also_like = gn_also_like_posts(6, $related_ids);
$also_like_ids = wp_list_pluck($also_like, 'ID');
?>
<div class="gn-single">
  <aside class="gn-rail" aria-label="<?php esc_attr_e('Artikel terkait', 'garuda-news'); ?>">
    <div class="gn-rail-in">
      <?php if ($cat) : ?>
        <p class="gn-rail-cat"><?php echo esc_html(strtoupper($cat->name)); ?></p>
      <?php endif; ?>
      <p class="gn-rail-title"><?php the_title(); ?></p>
      <?php gn_share_buttons(); ?>
      <?php
      $rail = gn_related_query(8, array_merge($related_ids, $also_like_ids));
      while ($rail->have_posts()) : $rail->the_post();
      ?>
        <article class="gn-rail-item">
          <?php gn_card_meta(); ?>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        </article>
      <?php endwhile; wp_reset_postdata(); ?>
      <?php gn_ad_slot('ad-sidebar', 'sidebar'); ?>
    </div>
  </aside>

  <article <?php post_class('gn-article'); ?>>
    <?php gn_breadcrumb(); ?>
    <?php if ($cat) : ?>
      <p class="gn-cat-label"><a href="<?php echo esc_url(get_category_link($cat)); ?>"><em><?php echo esc_html($cat->name); ?></em></a></p>
    <?php endif; ?>
    <h1><?php the_title(); ?></h1>
    <?php if (has_excerpt()) : ?>
      <p class="gn-subtitle"><?php echo esc_html(get_the_excerpt()); ?></p>
    <?php endif; ?>

    <div class="gn-byline">
      <?php echo get_avatar(get_the_author_meta('ID'), 28, '', '', ['class' => 'gn-byline-avatar']); ?>
      <span class="gn-byline-text"><b><?php the_author(); ?></b>
        <span class="gn-byline-meta"><?php
          printf(esc_html__('Diperbarui: %s · %d menit baca', 'garuda-news'),
              esc_html(get_the_modified_date('j M Y')), gn_reading_time());
        ?></span>
      </span>
      <button class="gn-icon-btn gn-byline-share" type="button" data-gn-share aria-label="<?php esc_attr_e('Bagikan', 'garuda-news'); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l4 4h-3v6h-2V7H8zm-6 9h4v2H8v5h8v-5h-2v-2h4a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6a2 2 0 0 1 2-2z"/></svg>
      </button>
    </div>

    <?php if (has_post_thumbnail()) : ?>
      <figure class="gn-hero">
        <?php the_post_thumbnail('gn-hero', ['loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 900px) 100vw, 825px', 'data-no-lazy' => '1']); ?>
        <?php $cap = get_the_post_thumbnail_caption(); if ($cap) : ?>
          <figcaption class="wp-element-caption"><?php echo esc_html($cap); ?></figcaption>
        <?php endif; ?>
      </figure>
    <?php endif; ?>

    <div class="gn-entry">
      <?php the_content(); ?>
    </div>

    <?php gn_ad_slot('ad-inarticle', 'inarticle'); ?>

    <?php $tags = get_the_tags(); if ($tags) : ?>
      <p class="gn-tags"><span><?php esc_html_e('TOPIK TERKAIT:', 'garuda-news'); ?></span>
        <?php foreach ($tags as $tag) : ?>
          <a href="<?php echo esc_url(get_tag_link($tag)); ?>">#<?php echo esc_html($tag->name); ?></a>
        <?php endforeach; ?>
      </p>
    <?php endif; ?>

    <hr class="gn-artfoot-rule">
    <section class="gn-author-box" aria-label="<?php esc_attr_e('Tentang penulis', 'garuda-news'); ?>">
      <?php echo get_avatar(get_the_author_meta('ID'), 108, '', '', ['class' => 'gn-author-avatar']); ?>
      <div>
        <h2><?php the_author(); ?></h2>
        <?php $bio = get_the_author_meta('description'); if ($bio) : ?>
          <p class="gn-author-bio"><?php echo esc_html($bio); ?></p>
        <?php endif; ?>
      </div>
    </section>

    <nav class="gn-nextprev" aria-label="<?php esc_attr_e('Artikel berikut dan jangan lewatkan', 'garuda-news'); ?>">
      <?php $next = get_next_post(); if ($next) : ?>
        <div>
          <p class="gn-next-label"><?php esc_html_e('BERIKUTNYA', 'garuda-news'); ?></p>
          <h3><a href="<?php echo esc_url(get_permalink($next)); ?>"><?php echo esc_html(get_the_title($next)); ?></a></h3>
        </div>
      <?php endif; ?>
      <?php $prev = get_previous_post(); if ($prev) : ?>
        <div>
          <p class="gn-next-label"><?php esc_html_e('JANGAN LEWATKAN', 'garuda-news'); ?></p>
          <h3><a href="<?php echo esc_url(get_permalink($prev)); ?>"><?php echo esc_html(get_the_title($prev)); ?></a></h3>
        </div>
      <?php endif; ?>
    </nav>

    <?php if (comments_open() || get_comments_number()) { comments_template(); } ?>

    <?php if ($related) : ?>
      <section class="gn-related" aria-label="<?php esc_attr_e('Artikel Terkait', 'garuda-news'); ?>">
        <?php gn_ribbon(__('Artikel Terkait', 'garuda-news'), true); ?>
        <div class="gn-related-grid">
          <?php
          // setup_postdata() TIDAK mengganti global $post — ia hanya
          // menyiapkan global turunan ($id, $authordata, dst) dari
          // post yang diberikan. Global $post wajib ditunjuk ke
          // artikel terkait dulu, kalau tidak semua kartu merender
          // artikel saat ini (bug 2.0.48: 6 kartu duplikat artikel
          // sendiri). wp_reset_postdata() sesudah loop mengembalikan
          // global ke artikel utama query.
          global $post;
          foreach ($related as $related_post) :
              $post = $related_post;
              setup_postdata($post);
              gn_card('rel', false, 0, '', $cat);
          endforeach;
          ?>
        </div>
      </section>
      <?php wp_reset_postdata(); ?>
    <?php endif; ?>

    <?php if ($also_like) : ?>
      <section class="gn-related gn-also-like" aria-label="<?php esc_attr_e('Mungkin Anda Suka', 'garuda-news'); ?>">
        <?php gn_ribbon(__('Mungkin Anda Suka', 'garuda-news'), true); ?>
        <div class="gn-related-grid">
          <?php
          global $post;
          foreach ($also_like as $also_post) :
              $post = $also_post;
              setup_postdata($post);
              gn_card('rel', false, 0, '', $cat);
          endforeach;
          ?>
        </div>
      </section>
      <?php wp_reset_postdata(); ?>
    <?php endif; ?>
  </article>
</div>

<button class="gn-toc-btn" type="button" data-gn-toc-open aria-label="<?php esc_attr_e('Daftar isi', 'garuda-news'); ?>" aria-expanded="false">
  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h2v2H4zm4 0h12v2H8zM4 11h2v2H4zm4 0h12v2H8zM4 16h2v2H4zm4 0h12v2H8z"/></svg>
</button>
<div class="gn-toc" data-gn-toc hidden role="dialog" aria-label="<?php esc_attr_e('Daftar Isi', 'garuda-news'); ?>">
  <div class="gn-toc-head">
    <strong><?php esc_html_e('Daftar Isi', 'garuda-news'); ?></strong>
    <button class="gn-icon-btn" type="button" data-gn-toc-close aria-label="<?php esc_attr_e('Tutup daftar isi', 'garuda-news'); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 6.4 17.6 5 12 10.6 6.4 5 5 6.4 10.6 12 5 17.6 6.4 19 12 13.4 17.6 19 19 17.6 13.4 12z"/></svg>
    </button>
  </div>
  <nav data-gn-toc-list></nav>
</div>
<?php endwhile; get_footer(); ?>
