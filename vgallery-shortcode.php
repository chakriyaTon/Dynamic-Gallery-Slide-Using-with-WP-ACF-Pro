<?php
/**
 * VGallery — WordPress Gallery Shortcode
 * Usage: [vgallery post_id="X" layout="grid" columns="5" cols="4" border-radius="12px"]
 *
 * @version 1.0.0
 */

add_shortcode('vgallery', function ($atts) {

    // ── Dependency check ────────────────────────
    if (!function_exists('get_field')) {
        return '<!-- vgallery: ACF plugin not active -->';
    }

    // ── Parameters ──────────────────────────────
    $atts = shortcode_atts([
        'post_id'       => 0,
        'field'         => 'gallery',
        'layout'        => 'grid',
        'columns'       => '',
        'cols'          => '4',
        'border-radius' => '0px',
    ], $atts, 'vgallery');

    // ── Post ID ─────────────────────────────────
    $post_id = (int) $atts['post_id'];

    if (!$post_id) {
        $post_id = get_the_ID();
    }

    if (!$post_id) {
        return '<!-- vgallery: no post ID found -->';
    }

    $field_name    = sanitize_key($atts['field']);
    $layout        = in_array($atts['layout'], ['grid', 'featured'], true) ? $atts['layout'] : 'grid';
    $columns       = (int) $atts['columns'];
    $cols_per_row  = (int) $atts['cols'];
    $visible_count = ($columns > 0) ? $columns : (($layout === 'featured') ? 5 : 3);

    // ── Instance Counter ─────────────────────────
    // Prevents fancybox from merging images when multiple galleries exist on the same page
    static $gallery_instance = 0;
    $gallery_instance++;

    $group      = 'vgallery-' . $post_id . '-' . $field_name . '-' . $gallery_instance;
    $gallery_id = 'vgallery-' . $post_id . '-' . $field_name . '-' . $gallery_instance;

    // ── Get & Validate Images ───────────────────
    $raw = get_field($field_name, $post_id);
    if (empty($raw) || !is_array($raw)) {
        return '<!-- vgallery: field "' . esc_html($field_name) . '" is empty or not an array -->';
    }

    $images = array_values(array_filter(array_map(function ($img) {
        if (!is_array($img) || empty($img['url']) || (int) ($img['ID'] ?? 0) < 1) {
            return null;
        }

        $id = (int) $img['ID'];

        return [
            'id'      => $id,
            'url'     => $img['url'],
            'alt'     => $img['alt'] ?: ($img['caption'] ?: ''),
            'title'   => $img['title'] ?? '',
            'caption' => $img['caption'] ?? '',
        ];

    }, $raw)));

    if (empty($images)) {
        return '<!-- vgallery: no valid image URLs found -->';
    }

    // ── Split Visible / Hidden ──────────────────
    $visible       = array_slice($images, 0, $visible_count);
    $hidden        = array_slice($images, $visible_count);
    $extra_desktop = (int) count($hidden);
    $extra_mobile  = (int) count($images) - 1;
    $last_index    = count($visible) - 1;

    // ── Custom Columns & Border Radius ──────────
    $actual_cols   = ($columns > 0) ? min($columns, count($visible)) : 0;
    $border_radius = esc_attr($atts['border-radius']);

    $col_attr = '';

    if ($actual_cols > 0) {
        $col_attr .= '--vg-cols:' . $actual_cols . '; --vg-cols-row:' . $cols_per_row . ';';
    }

    if ($border_radius && $border_radius !== '0px') {
        $col_attr .= ' --vg-radius:' . $border_radius . ';';
    }

    ob_start(); ?>

    <div id="<?= esc_attr($gallery_id) ?>"
         class="vgallery-wrap vgallery-layout-<?= esc_attr($layout) ?>"
         style="<?= esc_attr($col_attr) ?>">

        <?php foreach ($visible as $i => $img):
            $is_first = ($i === 0);
            $is_last  = ($i === $last_index);
            $classes  = $is_last ? 'vgallery-last' : '';
            $full_url = wp_get_attachment_image_url($img['id'], 'full') ?: $img['url'];
        ?>

            <a  class="<?= esc_attr($classes) ?>"
                data-fancybox="<?= esc_attr($group) ?>"
                data-caption="<?= esc_attr($img['caption'] ?: '') ?>"
                href="<?= esc_url($full_url) ?>">

                <?= wp_get_attachment_image(
                    $img['id'],
                    'large',
                    false,
                    [
                        'loading'  => $is_first ? 'eager' : 'lazy',
                        'decoding' => 'async',
                        'alt'      => esc_attr($img['alt']),
                        'title'    => esc_attr($img['title']),
                    ]
                ) ?>

                <?php if ($is_last && $extra_desktop > 0): ?>
                    <span class="vgallery-btn vgallery-btn--desktop">
                        Gallery <?= (int) $extra_desktop ?> +
                    </span>
                <?php endif; ?>

                <?php if ($is_first && $extra_mobile > 0): ?>
                    <span class="vgallery-btn vgallery-btn--mobile">
                        Gallery <?= (int) $extra_mobile ?> +
                    </span>
                <?php endif; ?>

            </a>

        <?php endforeach; ?>

        <?php foreach ($hidden as $img):
            $full_url = wp_get_attachment_image_url($img['id'], 'full') ?: $img['url'];
        ?>
            <a  data-fancybox="<?= esc_attr($group) ?>"
                data-caption="<?= esc_attr($img['caption'] ?: '') ?>"
                href="<?= esc_url($full_url) ?>"
                aria-hidden="true"
                tabindex="-1"
                style="display:none;">
            </a>
        <?php endforeach; ?>

    </div>

    <?php return ob_get_clean();
});
