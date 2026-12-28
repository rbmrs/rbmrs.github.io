<?php
/** Tidemark Prints: styles and WooCommerce settings for the demo shop theme. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 640, 'single_image_width' => 1000 ) );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
		add_editor_style( 'assets/shop.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	fn() => wp_enqueue_style( 'tidemark', get_theme_file_uri( 'assets/shop.css' ), array(), wp_get_theme()->get( 'Version' ) ),
	30
);

/** WooCommerce adds an account icon to the header by itself. This shop has no accounts. */
add_filter(
	'hooked_block_types',
	fn( $blocks ) => array_values( array_diff( $blocks, array( 'woocommerce/customer-account' ) ) ),
	100
);

/** Links in the templates are written as "/shop/". Make them right when WordPress lives in a subfolder. */
add_filter(
	'render_block',
	fn( $html ) => str_contains( $html, 'href="/' ) ? preg_replace( '#href="/(?!/)#', 'href="' . esc_url( home_url( '/' ) ), $html ) : $html
);
