<?php
/**
 * Plugin Name: Harbor Mutual Aid Dashboards
 * Description: Custom Ultimate Member dashboards for Volunteer and Sponsor roles.
 * Version: 1.0.0
 * Requires Plugins: ultimate-member
 * Text Domain: hma-dashboards
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HMA_VERSION', '1.0.0' );
define( 'HMA_PATH', plugin_dir_path( __FILE__ ) );
define( 'HMA_URL', plugin_dir_url( __FILE__ ) );

require_once HMA_PATH . 'includes/setup.php';
require_once HMA_PATH . 'includes/dashboard.php';

register_activation_hook( __FILE__, 'hma_activate' );

add_action( 'init', 'hma_register_cpt' );
add_action( 'init', 'hma_maybe_seed', 20 );
add_action( 'wp_enqueue_scripts', 'hma_assets' );
add_action( 'template_redirect', 'hma_handle_switch' );
add_filter( 'login_redirect', 'hma_login_redirect', 20, 3 );
add_action( 'um_on_login_before_redirect', 'hma_um_login_redirect', 10, 1 );
add_filter( 'show_admin_bar', 'hma_hide_admin_bar' );

function hma_hide_admin_bar( $show ) {
	if ( is_user_logged_in() && hma_demo_role_for_user( get_current_user_id() ) ) {
		return false;
	}
	return $show;
}

function hma_activate() {
	hma_register_cpt();
	hma_ensure_roles();
	flush_rewrite_rules();
	update_option( 'hma_needs_seed', 1 );
}

function hma_assets() {
	$load = is_singular();
	if ( function_exists( 'um_is_core_page' ) && um_is_core_page( 'user' ) ) {
		$load = true;
	}
	if ( ! $load ) {
		return;
	}
	wp_enqueue_style( 'hma-dashboards', HMA_URL . 'assets/dashboard.css', array(), HMA_VERSION );
	wp_enqueue_style(
		'hma-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&family=Source+Serif+4:opsz,wght@8..60,600&display=swap',
		array(),
		null
	);
}

function hma_login_redirect( $redirect, $request, $user ) {
	if ( $user instanceof WP_User ) {
		$page = hma_dashboard_url_for_user( $user->ID );
		if ( $page ) {
			return $page;
		}
	}
	return $redirect;
}

function hma_um_login_redirect( $user_id ) {
	$url = hma_dashboard_url_for_user( $user_id );
	if ( $url ) {
		wp_safe_redirect( $url );
		exit;
	}
}
