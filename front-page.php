<?php
/**
 * Beranda sama persis mockup final: Featured Trending (nomor) –
 * 3 berita besar overlay – Latest/Videos/Galleries; blok kategori
 * lebar penuh big overlay + mid + list (flip bergantian), Lifestyle
 * life2+life4, MORE magenta. Tanpa sidebar beranda.
 */
if (!defined('ABSPATH')) { exit; }
// Anti-duplikat homepage: Trending diambil SEBELUM header agar lima
// teratas tetap untuk seksi Trending yang terlihat; overlay pencarian
// header (Sedang Tren) dan semua seksi sesudahnya mengecualikan ID
// yang sudah terpakai lewat registri global gn_home_* (functions.php).
$GLOBALS['gn_home_used_ids'] = [];
$trend = gn_home_trending_query(5);
get_header();
?>
<h1 class="gn-sr"><?php bloginfo('name'); ?> — <?php bloginfo('description'); ?></h1>

<section class="gn-featured" aria-label="<?php esc_attr_e('Berita pilihan', 'garuda-news'); ?>">
  <div class="gn-feat-col gn-feat-trending">
    <?php gn_ribbon(__('Trending', 'garuda-news'), true); ?>
    <?php
    $n = 1;
    while ($trend->have_posts()) : $trend->the_post(); gn_card('trend', false, $n); $n++; endwhile;
    wp_reset_postdata();
    ?>
  </div>

  <div class="gn-feat-col gn-feat-main">
    <?php
    $main = gn_home_query(['posts_per_page' => 3]);
    $i = 1;
    while ($main->have_posts()) : $main->the_post();
        gn_card('big', $i === 1, 0, 'gn-big' . $i); $i++;
    endwhile;
    wp_reset_postdata();
    ?>
  </div>

  <div class="gn-feat-col gn-feat-tabs">
    <div class="gn-tabs" role="tablist" aria-label="<?php esc_attr_e('Terbaru, video, galeri', 'garuda-news'); ?>">
      <button type="button" role="tab" aria-selected="true" data-gn-tab="latest"><em><?php esc_html_e('Latest', 'garuda-news'); ?></em></button>
      <button type="button" role="tab" aria-selected="false" data-gn-tab="videos"><em><?php esc_html_e('Videos', 'garuda-news'); ?></em></button>
      <button type="button" role="tab" aria-selected="false" data-gn-tab="galleries"><em><?php esc_html_e('Galleries', 'garuda-news'); ?></em></button>
    </div>
    <?php
    $tab_queries = [
        'latest'    => ['posts_per_page' => 11],
        'videos'    => ['posts_per_page' => 11, 'tax_query' => [['taxonomy' => 'post_format', 'field' => 'slug', 'terms' => 'post-format-video']]],
        'galleries' => ['posts_per_page' => 11, 'tax_query' => [['taxonomy' => 'post_format', 'field' => 'slug', 'terms' => 'post-format-gallery']]],
    ];
    foreach ($tab_queries as $key => $extra) :
        $q = gn_home_query($extra);
        if (!$q->have_posts() && $key !== 'latest') {
            $q = gn_home_query(['posts_per_page' => 11]);
        }
    ?>
      <div class="gn-tab-panel" data-gn-panel="<?php echo esc_attr($key); ?>"<?php echo $key === 'latest' ? '' : ' hidden'; ?>>
        <?php while ($q->have_posts()) : $q->the_post(); gn_card('list'); endwhile; wp_reset_postdata(); ?>
      </div>
    <?php endforeach; ?>
    <?php gn_ad_slot('ad-featured', 'featured'); ?>
  </div>
</section>

<?php
$blocks = ['statistik', 'teknologi', 'wisata', 'lifestyle', 'sejarah', 'sosial-budaya', 'daerah', 'nasional', 'politik', 'bisnis'];
$done = 0;
foreach ($blocks as $slug) {
    $cat = get_category_by_slug($slug);
    if (!$cat) { continue; }
    $is_life = ($slug === 'lifestyle');
    $q = gn_home_query(['cat' => $cat->term_id, 'posts_per_page' => $is_life ? 6 : 9]);
    if (!$q->have_posts()) { continue; }
    $done++;
    gn_ribbon($cat->name);
    if ($is_life) {
        echo '<section class="gn-life" aria-label="' . esc_attr($cat->name) . '"><div class="gn-life2">';
        $i = 0;
        while ($q->have_posts()) {
            $q->the_post(); $i++;
            if ($i === 3) { echo '</div><div class="gn-life4">'; }
            gn_card($i <= 2 ? 'big' : 'life');
        }
        echo '</div></section>';
    } else {
        $flip = ($done % 3 === 0);
        echo '<section class="gn-block' . ($flip ? ' gn-block--flip' : '') . '" aria-label="' . esc_attr($cat->name) . '">';
        $i = 0;
        while ($q->have_posts()) {
            $q->the_post(); $i++;
            if ($i === 1) {
                echo '<div class="gn-col-big">'; gn_card('big'); echo '</div><div class="gn-col-mid">';
            } elseif ($i === 4) {
                echo '</div><div class="gn-col-list">';
                gn_card('list');
            } elseif ($i <= 3) {
                gn_card('mid');
            } else {
                gn_card('list');
            }
        }
        if ($i >= 1 && $i < 4) { echo '</div><div class="gn-col-list"></div>'; }
        echo '</div></section>';
    }
    echo '<a class="gn-more" href="' . esc_url(get_category_link($cat)) . '">More '
        . esc_html($cat->name) . ' &rarr;</a>';
    wp_reset_postdata();
    if ($slug === 'lifestyle') { gn_ad_slot('ad-infeed', 'infeed'); }
}
get_footer();
