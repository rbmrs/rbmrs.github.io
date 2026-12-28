<?php
/**
 * Fernhill Nursery: portfolio demo of a responsive layout repair.
 *
 * The page content is the same in both views. Only the layout stylesheet (and
 * the menu setting that belongs to it) changes between "before" and "after".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Which stylesheet to show: 'before' (broken on purpose) or 'after' (repaired). */
function fernhill_view() {
	$view = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : 'after';
	return 'before' === $view ? 'before' : 'after';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$ver = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'fernhill-base', get_theme_file_uri( 'assets/css/base.css' ), array(), $ver );
		wp_enqueue_style( 'fernhill-layout', get_theme_file_uri( 'assets/css/layout-' . fernhill_view() . '.css' ), array( 'fernhill-base' ), $ver );
	},
	20
);

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'fernhill-' . fernhill_view();
		return $classes;
	}
);

// Playground logs visitors in; the toolbar would only get in the way here.
add_filter( 'show_admin_bar', '__return_false' );

/** The contact form is a picture of a form: it never sends anything. */
add_action(
	'wp_footer',
	function () {
		echo '<script>document.querySelectorAll(".fh-form").forEach(function(f){f.addEventListener("submit",function(e){e.preventDefault();f.querySelector("[role=status]").textContent="This is a demo, so nothing was sent."})})</script>';
	}
);

/** /?compare=1 shows both versions next to each other at real device widths. */
add_action(
	'template_redirect',
	function () {
		if ( isset( $_GET['compare'] ) ) {
			require get_theme_file_path( 'compare.php' );
			exit;
		}
	}
);
