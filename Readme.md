# Awesome Parallax Effects

Add smooth, lightweight, vanilla JavaScript parallax animations to images, videos, and containers in WordPress—with zero jQuery dependency.

## Features

- **Gutenberg Block Editor Integration:** Select a parallax effect directly in the **Awesome Parallax Effect** sidebar panel on Image, Cover, Video, Media & Text, and Group blocks.
- **Page Builder Ready:** Works with Elementor, WPBakery, and custom HTML via CSS classes (`awp_effect1_up`, `awp_effect2_right`, `awp_effect3`, etc.).
- **Shortcode Support:** `[awp_parallax effect="awp_effect1_up" scale="1.4" delay="0.2"]...[/awp_parallax]`
- **Smart & Accessible:** Only initializes `simpleParallax` when matching elements exist on the page, respects `prefers-reduced-motion`, and includes an optional mobile disable setting.
- **WordPress 7.1 & PHP 7.4–8.5 Compatible.**

## Shortcode Reference

| Attribute | Default | Description |
| --- | --- | --- |
| `effect` | `awp_effect1_up` | Any `awp_effect*` class name. |
| `scale` | Preset (`1.3` / `1.6`) | Optional custom parallax scale (`1.0`–`3.0`). |
| `delay` | `0` | Optional transition delay in seconds (`0.0`–`5.0`). |
| `class` | `""` | Optional extra CSS class on the wrapper. |

## Available Effect Classes

- **Effect 1 (Subtle 1.3x):** `awp_effect1_up`, `awp_effect1_right`, `awp_effect1_down`, `awp_effect1_left`, `awp_effect1_up_left`, `awp_effect1_up_right`, `awp_effect1_down_left`, `awp_effect1_left_right`
- **Effect 2 (Strong 1.6x):** `awp_effect2_up`, `awp_effect2_right`, `awp_effect2_down`, `awp_effect2_left`
- **Effect 3 (Overflow):** `awp_effect3`

## Installation

1. Upload `Awesome-Parallax-Effects` to `/wp-content/plugins/` (or install **Awesome Parallax Effects** from the WordPress Plugin Directory).
2. Activate the plugin in **Plugins → Installed Plugins**.
3. Use the **Awesome Parallax Effect** panel in Gutenberg or open **AWP Effects** in WordPress Admin.

## Changelog

### 1.1.0
- Added Gutenberg Block Editor **Awesome Parallax Effect** sidebar control.
- Added `[awp_parallax]` shortcode support (with optional `scale` and `delay` attributes) and `uninstall.php` cleanup.
- Redesigned **AWP Effects** admin page with one-click class copy buttons, live demos, and Performance & Accessibility settings.
- Upgraded frontend initialization (`awp-frontend.js`) to skip pages without parallax elements, respect `prefers-reduced-motion`, and support disabling on mobile.
- Fixed `wp_enqueue_script()` dependency parameter type and verified compatibility with WordPress 7.1 and PHP 7.4–8.5.

### 1.0.0
- Initial release.
