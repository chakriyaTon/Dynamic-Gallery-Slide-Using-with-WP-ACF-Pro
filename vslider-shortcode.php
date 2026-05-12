<?php
/**
 * VSlider — WordPress Slider Shortcode
 * Usage: [vslider id="X" field="gallery" delay="4500" title="true" caption="true" progress="true"]
 *
 * @version 1.0.0
 */

add_shortcode('vslider', function ($atts) {

    if (!function_exists('get_field')) {
        return '<!-- vslider: ACF not active -->';
    }

    if (!is_singular()) {
        return '';
    }

    $atts = shortcode_atts([
        'id'       => 0,
        'field'    => 'gallery',
        'delay'    => 4500,
        'title'    => 'true',
        'caption'  => 'true',
        'progress' => 'true',
    ], $atts, 'vslider');

    $post_id = $atts['id']
        ? intval($atts['id'])
        : get_the_ID();

    if (!$post_id) return '<!-- vslider: no post ID -->';

    // ── Cache ────────────────────────────────────
    $cache_key = 'vslider_' . $post_id . '_' . md5(serialize($atts));
    $cached    = get_transient($cache_key);
    if ($cached !== false) {
        return $cached;
    }

    $delay = max(1000, (int) $atts['delay']);

    // ── Toggle Controls ──────────────────────────
    $show_title    = filter_var($atts['title'],    FILTER_VALIDATE_BOOLEAN);
    $show_caption  = filter_var($atts['caption'],  FILTER_VALIDATE_BOOLEAN);
    $show_progress = filter_var($atts['progress'], FILTER_VALIDATE_BOOLEAN);

    // ── Get Images ───────────────────────────────
    $raw = get_field(sanitize_key($atts['field']), $post_id);

    if (empty($raw) || !is_array($raw)) {
        return '<!-- vslider: gallery empty -->';
    }

    $images = array_values(array_filter(array_map(function ($img) {

        if (!is_array($img) || empty($img['url'])) {
            return null;
        }

        return [
            'id'      => (int) ($img['ID'] ?? 0),
            'url'     => $img['url'],
            'alt'     => $img['alt'] ?? '',
            'title'   => $img['title'] ?? '',
            'caption' => $img['caption'] ?? '',
        ];

    }, $raw)));

    // Allow developers to filter images
    $images = apply_filters('vslider_images', $images, $post_id);

    if (!$images) {
        return '<!-- vslider: no images -->';
    }

    // ── Instance Counter ─────────────────────────
    // Prevents ID conflicts when multiple sliders exist on the same page
    static $instance = 0;
    $instance++;

    $slider_id = 'vslider-' . $post_id . '-' . $instance;
    $n         = count($images);

    ob_start();
?>

<div class="vs-slider swiper js-vs-slider"
     role="region"
     aria-label="Image Slider"
     id="<?= esc_attr($slider_id); ?>"
     data-delay="<?= esc_attr($delay); ?>">

    <div class="swiper-wrapper">

        <?php foreach ($images as $i => $img): ?>

            <div class="swiper-slide">

                <?php if ($img['id']): ?>

                    <?= wp_get_attachment_image(
                        $img['id'],
                        'full',
                        false,
                        ['loading' => $i === 0 ? 'eager' : 'lazy']
                    ); ?>

                <?php else: ?>

                    <img src="<?= esc_url($img['url']); ?>"
                         alt="<?= esc_attr($img['alt']); ?>"
                         loading="<?= $i === 0 ? 'eager' : 'lazy'; ?>"
                         decoding="async">

                <?php endif; ?>

                <div class="vs-overlay"></div>

                <?php if (($show_title && $img['title']) || ($show_caption && $img['caption'])): ?>

                    <div class="vs-text">

                        <div class="vs-count">
                            <?= esc_html(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?>
                            /
                            <?= esc_html(str_pad($n, 2, '0', STR_PAD_LEFT)); ?>
                        </div>

                        <?php if ($show_title && $img['title']): ?>
                            <div class="vs-title">
                                <?= esc_html($img['title']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($show_caption && $img['caption']): ?>
                            <div class="vs-caption">
                                <?= esc_html($img['caption']); ?>
                            </div>
                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- Navigation -->
    <button class="vs-arrow vs-prev" aria-label="Previous slide">&#8592;</button>
    <button class="vs-arrow vs-next" aria-label="Next slide">&#8594;</button>

    <!-- Pagination -->
    <div class="swiper-pagination"></div>

    <!-- Progress -->
    <?php if ($show_progress): ?>
        <div class="vs-progress">
            <svg viewBox="0 0 46 46">
                <circle cx="23" cy="23" r="20"></circle>
            </svg>
            <span></span>
        </div>
    <?php endif; ?>

</div>

<?php
    $output = ob_get_clean();
    set_transient($cache_key, $output, HOUR_IN_SECONDS);
    return $output;
});

// ── Auto-clear cache on post save ───────────────────
add_action('save_post', function ($post_id) {
    global $wpdb;
    $wpdb->query(
        $wpdb->prepare(
            "DELETE FROM {$wpdb->options}
             WHERE option_name LIKE %s",
            '_transient_vslider_' . $post_id . '_%'
        )
    );
});
