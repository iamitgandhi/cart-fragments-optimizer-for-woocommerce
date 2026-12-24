<?php
/**
 * Plugin Name:       Cart Fragments Optimizer for WooCommerce
 * Plugin URI:        https://github.com/iamitgandhi/cart-fragments-optimizer-for-woocommerce
 * Description:       Dequeues WooCommerce cart fragments script on non-store pages to improve page load speed.
 * Version:           1.0.0
 * Author:            Amit Kumar Gandhi
 * Author URI:        https://www.amitkumargandhi.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       cart-fragments-optimizer-for-woocommerce
 * Requires at least: 6.0
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'wc_cfo_dequeue_cart_fragments', 99 );

/**
 * Dequeue wc-cart-fragments on non-WooCommerce pages.
 */
function wc_cfo_dequeue_cart_fragments() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	if ( is_woocommerce() || is_cart() || is_checkout() ) {
		return;
	}

	wp_dequeue_script( 'wc-cart-fragments' );
}
