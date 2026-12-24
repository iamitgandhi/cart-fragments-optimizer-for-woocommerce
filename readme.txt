=== Cart Fragments Optimizer for WooCommerce ===
Contributors: iamitgandhi
Tags: woocommerce, performance, speed, cart-fragments, optimization
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Dequeues WooCommerce cart fragments script on non-store pages to improve page load speed.

== Description ==

WooCommerce loads `wc-cart-fragments` on every page, triggering an uncached AJAX request (`?wc-ajax=get_refreshed_fragments`) even on blog posts and landing pages.

Cart Fragments Optimizer for WooCommerce automatically dequeues `wc-cart-fragments` on non-WooCommerce pages while keeping it active on shop, product, cart, and checkout pages.

== Installation ==

1. Upload the `cart-fragments-optimizer-for-woocommerce` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. No configuration required.

== Changelog ==

= 1.0.0 =
* Initial release.
