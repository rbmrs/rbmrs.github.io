<?php
/**
 * Plugin Name: Tidemark Prints shop (demo)
 * Description: Fills WooCommerce with a small fictional print shop: products with sizes, shipping, a coupon and a test payment. Nothing is ever charged.
 * Version: 1.0.0
 * Author: Rafael Moraes
 * Author URI: https://rbmrs.dev
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TIDEMARK_FREE_SHIPPING = 75;

require_once __DIR__ . '/seed.php';

/** "Spend $x more for free shipping", above the cart and in the product page. */
function tidemark_shipping_note() {
	$total = function_exists( 'WC' ) && WC()->cart ? (float) WC()->cart->get_displayed_subtotal() : 0;
	$left  = TIDEMARK_FREE_SHIPPING - $total;
	$text  = $left > 0
		? sprintf( 'Spend %s more and shipping is free.', wp_strip_all_tags( wc_price( $left ) ) )
		: 'Your order ships free.';
	return sprintf(
		'<div class="tm-ship"><p>%s</p><progress max="%d" value="%s" aria-label="Progress to free shipping"></progress></div>',
		esc_html( html_entity_decode( $text ) ),
		TIDEMARK_FREE_SHIPPING,
		esc_attr( min( $total, TIDEMARK_FREE_SHIPPING ) )
	);
}

add_filter(
	'render_block_woocommerce/filled-cart-block',
	fn( $html ) => tidemark_shipping_note() . $html
);

add_shortcode( 'tidemark_shipping_note', 'tidemark_shipping_note' );

/** Keep the note right while quantities change in the cart. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( function_exists( 'is_cart' ) && is_cart() ) {
			wp_enqueue_script( 'tidemark-cart', plugins_url( 'cart.js', __FILE__ ), array( 'wp-data', 'wc-blocks-data-store' ), '1.0.0', true );
			wp_localize_script( 'tidemark-cart', 'tidemarkCart', array( 'free' => TIDEMARK_FREE_SHIPPING ) );
		}
	}
);

/** Free shipping replaces the paid rate instead of sitting next to it. */
add_filter(
	'woocommerce_package_rates',
	function ( $rates ) {
		$free = array_filter( $rates, fn( $rate ) => 'free_shipping' === $rate->method_id );
		return $free ? $free : $rates;
	}
);

/** The order page has to be clear that nothing was bought. */
add_filter(
	'woocommerce_thankyou_order_received_text',
	fn() => 'Your test order went through. This is a demo shop, so nothing was charged and nothing will ship.'
);

/** A demo should not send mail. */
add_filter( 'pre_wp_mail', '__return_true' );
add_filter( 'show_admin_bar', '__return_false' );
