<?php
/**
 * BEFORE. Slow on purpose, with habits I kept to things that turn up on real
 * sites: every library on every page, full-size photos, no caching.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
	}
);

add_action( 'init', 'halden_register' );
function halden_register() {
	register_post_type(
		'project',
		array(
			'label'       => 'Projects',
			'public'      => true,
			'has_archive' => true,
			'supports'    => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		)
	);
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$v = get_theme_file_uri( 'vendor' );
		wp_enqueue_style( 'bootstrap', "$v/bootstrap/bootstrap.css" );
		wp_enqueue_style( 'font-awesome', "$v/fontawesome/css/all.css" );
		wp_enqueue_style( 'animate', "$v/animate/animate.css" );
		wp_enqueue_style( 'slick', "$v/slick/slick.css" );
		wp_enqueue_style( 'slick-theme', "$v/slick/slick-theme.css" );
		wp_enqueue_style( 'halden-fonts', get_theme_file_uri( 'fonts/fonts.css' ) );
		wp_enqueue_style( 'halden', get_theme_file_uri( 'main.css' ) );
		// All of it in the head, so nothing shows until it has loaded.
		wp_enqueue_script( 'jquery' );
		wp_enqueue_script( 'bootstrap', "$v/bootstrap/bootstrap.bundle.js", array( 'jquery' ), null, false );
		wp_enqueue_script( 'slick', "$v/slick/slick.js", array( 'jquery' ), null, false );
		wp_enqueue_script( 'halden', get_theme_file_uri( 'main.js' ), array( 'slick' ), null, false );
	}
);

/** Loads every article about a project just to count them. Runs once per project. */
function halden_article_count( $project_id ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'post',
			'posts_per_page' => -1,
			'meta_query'     => array( array( 'key' => 'project_ref', 'value' => $project_id ) ),
		)
	);
	return count( $q->posts );
}

function halden_most_read() {
	return get_posts(
		array(
			'posts_per_page' => 3,
			'meta_key'       => 'views',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
		)
	);
}

function halden_slides() {
	return get_posts( array( 'post_type' => 'project', 'posts_per_page' => 3, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
}

function halden_projects() {
	return get_posts( array( 'post_type' => 'project', 'posts_per_page' => 6, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
}
