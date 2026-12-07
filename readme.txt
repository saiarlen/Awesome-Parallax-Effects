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
**Awesome Parallax Effects** adds smooth, hardware-accelerated parallax animations to images, videos, and containers using a tiny vanilla JavaScript library (`simpleParallax`)—with zero jQuery dependency.

**Features:**
* **Gutenberg Block Editor Control:** Select a parallax effect directly from the **Awesome Parallax Effect** sidebar panel on Image, Cover, Video, Media & Text, and Group blocks.
* **Page Builder & Shortcode Support:** Works seamlessly with Elementor, WPBakery, custom HTML, or the `[awp_parallax effect="awp_effect1_up"]...[/awp_parallax]` shortcode.
* **Smart & Accessible Frontend:** Only initializes `simpleParallax` when matching elements exist on the page, respects `prefers-reduced-motion`, and includes an optional mobile disable toggle.
* **13 Ready-to-Use Effects** across subtle (`1.3x`), strong (`1.6x`), and overflow styles.

**Open `AWP Effects` in WordPress Admin for one-click class copying, live demos, and settings.**


== Installation ==
Automatic Plugin Installation 

Navigate to Plugins > Add New.
Use the search form in the top-right to search by keyword, author or tag.
On the search results that appear, click a plugin’s title to read more about it. This page may contain installation notes, plugin documentation or other useful information.
Click the Install Now button to install the plugin.
Click Activate to activate the plugin.
Top ↑

Manual Upload via WordPress Admin 

Navigate to Plugins > Add New.
Click the Upload Plugin button at the top of the screen.
Select the zip file from your local filesystem.
Click the Install Now button.
When the installation is complete, you’ll see “Plugin installed successfully.” Click the Activate Plugin button at the bottom of the page.


== Frequently Asked Questions ==
= Can I use this plugin with Gutenberg, Elementor, or WPBakery? =
Yes! In Gutenberg, select any Image, Cover, Video, Media & Text, or Group block and use the Awesome Parallax Effect panel in the right sidebar. For Elementor, WPBakery, or custom HTML, add any `awp_effect*` class or use the `[awp_parallax]` shortcode.

= Does it work without jQuery? =
Yes, it runs on vanilla JavaScript (`simpleParallax`) and only initializes when parallax elements exist on the page.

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