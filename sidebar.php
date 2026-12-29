<?php
/** Sidebar beranda/arsip: iklan sidebar, Terpopuler, widget. Sticky CSS. */
if (!defined('ABSPATH')) { exit; }
?>
<aside class="gn-sidebar" aria-label="<?php esc_attr_e('Sidebar', 'garuda-news'); ?>">
  <div class="gn-sticky">
    <?php gn_ad_slot('ad-sidebar', 'sidebar'); ?>
    <section class="gn-widget" aria-label="<?php esc_attr_e('Terpopuler', 'garuda-news'); ?>">
      <?php gn_ribbon(__('Terpopuler', 'garuda-news')); ?>
      <?php gn_popular(5); ?>
    </section>
    <?php if (is_active_sidebar('sidebar-1')) { dynamic_sidebar('sidebar-1'); } ?>
  </div>
</aside>
