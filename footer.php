<?php
/** Footer hitam Garuda News — logo, truly of Indonesia, sosial, menu
 *  redaksional. TANPA alamat kantor. Bilah bawah mobile halus. */
if (!defined('ABSPATH')) { exit; }
?>
</div><!-- .gn-wrap -->
</main>

<footer class="gn-footer">
  <div class="gn-wrap gn-foot-in">
    <?php gn_footer_logo(); /* logo footer sebelumnya, sudah memuat truly of Indonesia */ ?>
    <?php gn_social_icons(); ?>
    <nav class="gn-footer-menu" aria-label="<?php esc_attr_e('Menu footer', 'garuda-news'); ?>">
      <?php /* Menu footer desktop (pemilik 13 Des 2026 06:15 WIB):
       * Home, About, Privacy, Redaksional dan lainnya. Hanya
       * halaman yang ada yang ditampilkan (slug terverifikasi
       * live: about, privacy-policy, redaksional, contact,
       * disclaimer, daftar-harga-iklan-media-online,
       * pedoman-media-siber). */ ?>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'garuda-news'); ?></a></li>
        <?php foreach ([
            'about' => __('About', 'garuda-news'),
            'privacy-policy' => __('Privacy', 'garuda-news'),
            'redaksional' => __('Redaksional', 'garuda-news'),
            'contact' => __('Contact', 'garuda-news'),
            'disclaimer' => __('Disclaimer', 'garuda-news'),
            'daftar-harga-iklan-media-online' => __('Advertisement', 'garuda-news'),
            'pedoman-media-siber' => __('Pedoman Media Siber', 'garuda-news'),
            'syarat-dan-ketentuan' => __('Syarat dan Ketentuan', 'garuda-news'),
        ] as $slug => $label) :
            $page = get_page_by_path($slug);
            if (!$page) { continue; }
        ?>
        <li><a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html($label); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
  <div class="gn-copy">Copyright &copy; 2021 Garuda Citizen. Developed &amp; Optimized by <a href="<?php echo esc_url(home_url('/')); ?>">Garuda Website</a></div>
</footer>

<nav class="gn-bottombar" aria-label="<?php esc_attr_e('Navigasi bawah', 'garuda-news'); ?>">
  <a href="<?php echo esc_url(home_url('/')); ?>"<?php echo is_front_page() ? ' class="is-active" aria-current="page"' : ''; ?>>
    <span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l9 8h-3v9a1 1 0 0 1-1 1h-4v-6h-2v6H7a1 1 0 0 1-1-1v-9H3z"/></svg></span>
    <span>Home</span>
  </a>
  <button type="button" data-gn-share>
    <span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l4 4h-3v6h-2V7H8zm-6 9h4v2H8v5h8v-5h-2v-2h4a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6a2 2 0 0 1 2-2z"/></svg></span>
    <span>Share</span>
  </button>
  <button type="button" data-gn-fly-open aria-expanded="false">
    <span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zM4 10h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zM4 16h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4z"/></svg></span>
    <span>Menu</span>
  </button>
  <button type="button" data-gn-dark>
    <span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9c0-.46-.04-.92-.1-1.36a5.39 5.39 0 0 1-4.4 2.26 5.4 5.4 0 0 1-5.4-5.4c0-1.81.89-3.42 2.26-4.4C12.92 3.04 12.46 3 12 3z"/></svg></span>
    <span>Dark</span>
  </button>
  <button type="button" data-gn-top>
    <span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4l7 7h-4v9h-6v-9H5z"/></svg></span>
    <span>Go Top</span>
  </button>
</nav>
<?php wp_footer(); ?>
</body>
</html>
