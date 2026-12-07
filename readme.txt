=== Awesome Parallax Effects ===
Contributors: saiarlen
Tags: parallax, animations, gutenberg, elementor, effects
Donate link: https://www.saiarlen.com
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add smooth, lightweight parallax animations to images, videos, and containers via Gutenberg, Elementor, WPBakery, or shortcodes.

== Description ==

**Awesome Parallax Effects** brings smooth, hardware-accelerated parallax scrolling animations to any image, video, or container on your WordPress site—powered by vanilla JavaScript (`simpleParallax`) with **zero jQuery dependency**.

Whether you design pages with the **WordPress Block Editor (Gutenberg)**, **Elementor**, **WPBakery**, or custom theme templates, you can apply subtle or dramatic parallax motion in seconds.

### Key Features

* **Gutenberg Block Editor Integration:** Select a parallax effect directly from the **Awesome Parallax Effect** panel in the right sidebar for Image, Cover, Video, Media & Text, and Group blocks—no manual CSS typing required.
* **13 Ready-to-Use Parallax Styles:** Choose from subtle (`1.3x`), strong (`1.6x`), multi-directional (`up`, `down`, `left`, `right`, diagonals), and overflow effects.
* **Shortcode Support:** Wrap any content with `[awp_parallax effect="awp_effect1_up" scale="1.4" delay="0.2"]...[/awp_parallax]` with optional custom scale and transition delay.
* **Page Builder Friendly:** Works with Elementor, WPBakery, Divi, or custom HTML—just paste any `awp_effect*` class (with one-click copy in **AWP Effects**).
* **Performance & Accessibility Built In:** Only initializes when parallax elements exist on the page, automatically respects `prefers-reduced-motion: reduce`, and includes an optional toggle to disable parallax on mobile screens.

### Available Effect Classes

* **Effect 1 (Subtle 1.3x):** `awp_effect1_up`, `awp_effect1_right`, `awp_effect1_down`, `awp_effect1_left`, `awp_effect1_up_left`, `awp_effect1_up_right`, `awp_effect1_down_left`, `awp_effect1_left_right`
* **Effect 2 (Strong 1.6x):** `awp_effect2_up`, `awp_effect2_right`, `awp_effect2_down`, `awp_effect2_left`
* **Effect 3 (Overflow):** `awp_effect3`

== Installation ==

= Automatic Installation =
1. Go to **Plugins → Add New** in your WordPress Admin.
2. Search for **Awesome Parallax Effects**.
3. Click **Install Now** and then **Activate**.

= Manual Installation =
1. Upload `Awesome-Parallax-Effects` to `/wp-content/plugins/` (or upload the `.zip` via **Plugins → Add New → Upload Plugin**).
2. Activate the plugin through the **Plugins** menu.
3. Select a parallax effect in the Gutenberg Block Inspector or open **AWP Effects** in WordPress Admin for class names, live demos, and settings.

== Frequently Asked Questions ==

= Can I use this plugin with Gutenberg, Elementor, or WPBakery? =
Yes! In Gutenberg, select any Image, Cover, Video, Media & Text, or Group block and use the **Awesome Parallax Effect** panel in the right sidebar. For Elementor, WPBakery, or custom HTML, add any `awp_effect*` class or use the `[awp_parallax]` shortcode.

= Does it work without jQuery? =
Yes. It runs on pure vanilla JavaScript (`simpleParallax`) and only initializes on pages where parallax elements are present.

= Can I disable parallax on mobile or for reduced-motion users? =
Yes! Open **AWP Effects** in your WordPress Admin to toggle `prefers-reduced-motion` support (enabled by default) and mobile disabling.

== Screenshots ==
1. AWP Effects admin page with one-click class copy, live demos, and settings
2. Gutenberg Block Editor sidebar with the Awesome Parallax Effect selector

== Changelog ==
= 1.1.0 =
* Added Gutenberg Block Editor **Awesome Parallax Effect** sidebar control for Image, Cover, Video, Media & Text, and Group blocks.
* Added `[awp_parallax]` shortcode support (with optional `scale` and `delay` attributes) and `uninstall.php` cleanup.
* Redesigned **AWP Effects** admin page with native WordPress UI, one-click class copy buttons, live demos, and Performance & Accessibility settings.
* Upgraded frontend initialization (`awp-frontend.js`) to only run when parallax elements exist, respect `prefers-reduced-motion`, and support disabling on mobile.
* Fixed `wp_enqueue_script()` dependency parameter type (`array()`) and verified compatibility with WordPress 7.1 and PHP 7.4–8.5.

= 1.0.0 =
09/11/2021 Initial release.

== Upgrade Notice ==
= 1.1.0 =
Major update: adds Gutenberg Block Editor parallax controls, `[awp_parallax]` shortcode, redesigned admin UI, accessibility/performance settings, and WordPress 7.1 & PHP 8+ compatibility.
