# Dynamic-Gallery-Slide-Using-with-WP-ACF-Pro
ACF-powered image gallery with Fancybox lightbox and hero slider with Swiper.js — built as simple WordPress shortcodes.

# WP Gallery & Slider Shortcodes

Production-ready WordPress shortcodes for ACF-powered image galleries and sliders. Built with Fancybox and Swiper.js.

---

## Requirements

- WordPress 5.0+
- [Advanced Custom Fields (ACF)](https://www.advancedcustomfields.com/) — Free or Pro
- [Fancybox v5](https://fancyapps.com/fancybox/) — for Gallery lightbox
- [Swiper.js](https://swiperjs.com/) — for Slider

---

## File Structure

```
wp-gallery-slider/
├── gallery/
│   ├── vgallery-shortcode.php   ← PHP shortcode (paste into functions.php)
│   ├── vgallery.css             ← Gallery styles
│   └── vgallery.js              ← Fancybox init
│
├── slider/
│   ├── vslider-shortcode.php    ← PHP shortcode (paste into functions.php)
│   ├── vslider.css              ← Slider styles
│   └── vslider.js               ← Swiper init
│
└── README.md
```

---

## Installation

**1. Add PHP shortcodes**

Copy the contents of `vgallery-shortcode.php` and `vslider-shortcode.php` into your theme's `functions.php` or a custom plugin file.

**2. Enqueue CSS & JS**

Add to your theme's `functions.php`:

```php
function my_theme_assets() {
    // Gallery
    wp_enqueue_style('vgallery', get_template_directory_uri() . '/assets/css/vgallery.css');
    wp_enqueue_script('vgallery', get_template_directory_uri() . '/assets/js/vgallery.js', [], null, true);

    // Slider
    wp_enqueue_style('vslider', get_template_directory_uri() . '/assets/css/vslider.css');
    wp_enqueue_script('vslider', get_template_directory_uri() . '/assets/js/vslider.js', [], null, true);

    // Fancybox (CDN)
    wp_enqueue_style('fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.css');
    wp_enqueue_script('fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.umd.js', [], null, true);

    // Swiper (CDN)
    wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], null, true);
}
add_action('wp_enqueue_scripts', 'my_theme_assets');
```

**3. Set up ACF Gallery field**

Create a Gallery field in ACF named `gallery` and attach it to your post type.

---

## Gallery — `[vgallery]`

### Parameters

| Parameter | Default | Options | Description |
|-----------|---------|---------|-------------|
| `post_id` | current post | any post ID | Post to pull images from |
| `field` | `gallery` | any ACF field name | ACF Gallery field name |
| `layout` | `grid` | `grid` / `featured` | Layout style |
| `columns` | — | number | How many images to show |
| `cols` | `4` | number | Columns per row (columns mode) |
| `border-radius` | `0px` | any CSS value | Image corner radius |

### Layout: `grid`

1 large image on the left + 2 small images stacked on the right. Shows 3 images by default.

```
[vgallery post_id="123"]
[vgallery post_id="123" layout="grid"]
```

### Layout: `featured`

1 large image on the left + 4 small images in a 2×2 grid. Shows 5 images by default.

```
[vgallery post_id="123" layout="featured"]
```

### Columns Mode

Shows images in a custom grid. Remaining images are hidden and accessible via Fancybox lightbox.

```
[vgallery post_id="123" columns="8" cols="4"]
```

> `columns="8"` → show 8 images total  
> `cols="4"` → 4 images per row

### Border Radius

```
[vgallery post_id="123" border-radius="12px"]
[vgallery post_id="123" border-radius="50%"]
```

### Examples

```
// Basic
[vgallery post_id="123"]

// Featured layout with rounded corners
[vgallery post_id="123" layout="featured" border-radius="10px"]

// Custom grid — 8 images, 4 per row
[vgallery post_id="123" columns="8" cols="4"]

// Custom ACF field name
[vgallery post_id="123" field="property_photos"]
```

---

## Slider — `[vslider]`

### Parameters

| Parameter | Default | Options | Description |
|-----------|---------|---------|-------------|
| `id` | current post | any post ID | Post to pull images from |
| `field` | `gallery` | any ACF field name | ACF Gallery field name |
| `delay` | `4500` | number (ms) | Autoplay speed in milliseconds |
| `title` | `true` | `true` / `false` | Show or hide image title |
| `caption` | `true` | `true` / `false` | Show or hide image caption |
| `progress` | `true` | `true` / `false` | Show or hide progress circle |

### Examples

```
// Basic
[vslider id="123"]

// Fast autoplay
[vslider id="123" delay="2000"]

// Hide progress circle
[vslider id="123" progress="false"]

// Hide title and caption — image only
[vslider id="123" title="false" caption="false"]

// Hide everything
[vslider id="123" title="false" caption="false" progress="false"]

// Custom ACF field
[vslider id="123" field="hero_images"]

// Full example
[vslider id="123" delay="3000" title="true" caption="false" progress="true"]
```

### Image Title & Caption

Title and caption are pulled from the WordPress **Media Library** — not from ACF.

To add title/caption:
1. Go to **Media Library**
2. Click on an image
3. Fill in **Title** and **Caption** fields

---

## Caching

`[vslider]` uses WordPress Transients to cache HTML output for **1 hour** per post.

Cache is automatically cleared when a post is saved/updated.

To manually clear cache, save/update the post, or use:

```php
// Clear all vslider cache
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_vslider_%'");
```

---

## Developer Hooks

### Filter slider images

```php
// Add, remove, or reorder images before rendering
add_filter('vslider_images', function ($images, $post_id) {
    // Example: limit to 5 images
    return array_slice($images, 0, 5);
}, 10, 2);
```

---

## Multiple Galleries / Sliders on Same Page

Both shortcodes support multiple instances on the same page without conflicts. Each instance gets a unique ID automatically.

```
[vgallery post_id="10"]
[vgallery post_id="20"]

[vslider id="10"]
[vslider id="20"]
```

---

## License

MIT — free to use in personal and commercial projects.
By Chakriya
