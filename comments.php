<?php
/** Komentar konsep asli: pita magenta jumlah, daftar menjorok, form. */
if (!defined('ABSPATH')) { exit; }
if (post_password_required()) { return; }
?>
<section id="comments" class="gn-comments" aria-label="<?php esc_attr_e('Komentar', 'garuda-news'); ?>">
  <?php gn_ribbon(gn_comment_count_label(), true); ?>
  <?php if (have_comments()) : ?>
    <ol class="gn-comment-list">
      <?php wp_list_comments(['style' => 'ol', 'short_ping' => true, 'avatar_size' => 64,
          'callback' => 'gn_comment', 'max_depth' => 5]); ?>
    </ol>
    <?php the_comments_pagination(); ?>
  <?php endif; ?>
  <?php comment_form(['title_reply' => __('Tinggalkan Komentar', 'garuda-news')]); ?>
</section>
