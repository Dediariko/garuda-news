<?php
/** Form pencarian (panel layar penuh + halaman hasil). */
if (!defined('ABSPATH')) { exit; }
$gn_uid = wp_unique_id('gn-search-');
?>
<form class="gn-search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="gn-sr" for="<?php echo esc_attr($gn_uid); ?>"><?php esc_html_e('Cari artikel', 'garuda-news'); ?></label>
  <input id="<?php echo esc_attr($gn_uid); ?>" type="search" name="s"
         value="<?php echo esc_attr(get_search_query()); ?>"
         placeholder="<?php esc_attr_e('Cari berita…', 'garuda-news'); ?>" required>
  <button type="submit" aria-label="<?php esc_attr_e('Cari', 'garuda-news'); ?>">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 1 0-.7.7l.27.28v.79l5 4.99L20.49 19zm-6 0A4.5 4.5 0 1 1 14 9.5 4.5 4.5 0 0 1 9.5 14z"/></svg>
  </button>
</form>
