<?php
/** Creates the demo catalogue once. Safe to run again: it stops if the shop exists. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function tidemark_image( $file, $alt ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$up = wp_upload_bits( $file, null, file_get_contents( __DIR__ . '/images/' . $file ) );
	$id = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $alt, 'post_status' => 'inherit' ), $up['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

function tidemark_seed() {
	if ( get_option( 'tidemark_seeded' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	WC_Install::install(); // makes sure the shop tables exist, also right after activation
	WC_Install::create_pages();

	// This shop has no terms page, so checkout should not ask anyone to agree to one.
	$checkout = get_post( wc_get_page_id( 'checkout' ) );
	wp_update_post(
		array(
			'ID'           => $checkout->ID,
			'post_content' => wp_slash( str_replace( '"showTerms":true', '"showTerms":false', $checkout->post_content ) ),
		)
	);

	foreach ( array(
		'woocommerce_store_address'          => '1 Example Street',
		'woocommerce_store_city'             => 'Portland',
		'woocommerce_default_country'        => 'US:ME',
		'woocommerce_store_postcode'         => '04101',
		'woocommerce_currency'               => 'USD',
		'woocommerce_thumbnail_cropping'     => 'custom',
		'woocommerce_thumbnail_cropping_custom_width' => 4,
		'woocommerce_thumbnail_cropping_custom_height' => 5,
		'woocommerce_calc_taxes'             => 'no',
		'woocommerce_coming_soon'            => 'no',
		'woocommerce_enable_guest_checkout'  => 'yes',
		'woocommerce_onboarding_profile'     => array( 'skipped' => true ),
		'woocommerce_task_list_hidden'       => 'yes',
		'woocommerce_show_marketplace_suggestions' => 'no',
		'woocommerce_allow_tracking'         => 'no',
		// WooCommerce's own cheque method, renamed. It never contacts a payment company.
		'woocommerce_cheque_settings'        => array(
			'enabled'      => 'yes',
			'title'        => 'Test payment',
			'description'  => 'This is a demo shop. No card is needed and nothing is charged.',
			'instructions' => 'Demo order. Nothing was charged.',
		),
	) as $key => $value ) {
		update_option( $key, $value );
	}

	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'Everywhere' );
	$zone->save();
	$flat = $zone->add_shipping_method( 'flat_rate' );
	update_option( "woocommerce_flat_rate_{$flat}_settings", array( 'title' => 'Rolled in a tube', 'tax_status' => 'none', 'cost' => '6' ) );
	$free = $zone->add_shipping_method( 'free_shipping' );
	update_option( "woocommerce_free_shipping_{$free}_settings", array( 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => TIDEMARK_FREE_SHIPPING ) );

	$coupon = new WC_Coupon();
	$coupon->set_code( 'demo10' );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 10 );
	$coupon->save();

	$cats = array();
	foreach ( array( 'Open water', 'Shoreline', 'Harbour' ) as $name ) {
		$cats[ $name ] = wp_insert_term( $name, 'product_cat' )['term_id'];
	}

	$prints = array(
		array( 'low-water', 'Low Water', 'Shoreline', 'Seven bands of tide, from wet sand to deep channel, with the sun nearly gone.', true ),
		array( 'spring-tide', 'Spring Tide', 'Open water', 'The moon pulls and the water follows. Two inks, thirty lines.', true ),
		array( 'harbour-lights', 'Harbour Lights', 'Harbour', 'Fifteen lamps on the quay and the long way they travel across the water.', true ),
		array( 'kelp', 'Kelp', 'Open water', 'Thirteen fronds overprinted, so every crossing makes a new green.', true ),
		array( 'breakwater', 'Breakwater', 'Harbour', 'Concrete blocks stacked against the weather, with a little rust.', false ),
		array( 'fog-signal', 'Fog Signal', 'Harbour', 'What a lighthouse sounds like when you cannot see it.', false ),
		array( 'skerries', 'Skerries', 'Shoreline', 'Six rows of islands at the end of a warm day.', false ),
		array( 'chart-48', 'Chart 48', 'Shoreline', 'An island that does not exist, surveyed with great care. Depths in fathoms.', false ),
	);
	$prices = array( 'A4' => 24, 'A3' => 38, 'A2' => 58 );

	foreach ( $prints as $i => list( $slug, $name, $cat, $text, $featured ) ) {
		$size = new WC_Product_Attribute();
		$size->set_name( 'Size' );
		$size->set_options( array_keys( $prices ) );
		$size->set_visible( true );
		$size->set_variation( true );

		$p = new WC_Product_Variable();
		$p->set_name( $name );
		$p->set_slug( $slug );
		$p->set_menu_order( $i );
		$p->set_short_description( $text );
		$p->set_description( '<p>Pigment print on 230 g matte cotton paper with a white border. Unframed, shipped rolled.</p><p>A4 is 21 × 30 cm, A3 is 30 × 42 cm and A2 is 42 × 59 cm.</p>' );
		$p->set_category_ids( array( $cats[ $cat ] ) );
		$p->set_featured( $featured );
		$p->set_attributes( array( $size ) );
		$p->set_default_attributes( array( 'size' => 'A3' ) );
		$p->set_image_id( tidemark_image( "$slug.webp", "$name, art print with a white border" ) );
		$p->set_gallery_image_ids( array( tidemark_image( "$slug-detail.webp", "$name, close-up of the print" ) ) );
		$p->save();

		foreach ( $prices as $label => $price ) {
			$v = new WC_Product_Variation();
			$v->set_parent_id( $p->get_id() );
			$v->set_attributes( array( 'size' => $label ) );
			$v->set_regular_price( (string) $price );
			$v->set_sku( strtoupper( "TM-$slug-$label" ) );
			if ( 'breakwater' === $slug ) {
				$v->set_sale_price( (string) ( $price - 8 ) );
			}
			if ( 'kelp' === $slug && 'A2' === $label ) {
				$v->set_stock_status( 'outofstock' );
			}
			$v->save();
		}
		WC_Product_Variable::sync( $p->get_id() );
	}

	// Playground signs visitors in, so checkout can open with a made-up address filled in.
	$address = array( 'first_name' => 'Demo', 'last_name' => 'Visitor', 'address_1' => '1 Example Street', 'city' => 'Portland', 'state' => 'ME', 'postcode' => '04101', 'country' => 'US', 'phone' => '207-555-0100' );
	foreach ( get_users( array( 'role' => 'administrator', 'fields' => 'ID' ) ) as $user ) {
		foreach ( $address as $key => $value ) {
			update_user_meta( $user, "billing_$key", $value );
			update_user_meta( $user, "shipping_$key", $value );
		}
		update_user_meta( $user, 'billing_email', 'visitor@example.com' );
	}

	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules();
	wc_update_product_lookup_tables();
	update_option( 'tidemark_seeded', 1 );
}
