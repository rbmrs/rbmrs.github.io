<?php
/** AFTER. Same content and design, with only the code the page needs. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_image_size( 'halden-card', 800, 0 );
		add_image_size( 'halden-card-small', 480, 0 );
		add_image_size( 'halden-wide', 1600, 0 );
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

/** Uploads stay as they are. The resized copies visitors get are WebP. */
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		return $formats;
	}
);
add_filter( 'wp_editor_set_quality', fn( $quality, $mime ) => 'image/webp' === $mime ? 74 : $quality, 10, 2 );

/** One small stylesheet, printed in the page, so the first paint waits for nothing. */
add_action(
	'wp_head',
	function () {
		$dir = get_theme_file_uri( 'assets' );
		foreach ( array( 'fira-200', 'fira-400' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( "$dir/$font.woff2" ) );
		}
		$css = file_get_contents( get_theme_file_path( 'assets/main.css' ) );
		echo '<style>' . str_replace( 'url(', 'url(' . esc_url( $dir ) . '/', $css ) . "</style>\n"; // phpcs:ignore
	},
	5
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_front_page() ) {
			wp_enqueue_script( 'halden', get_theme_file_uri( 'assets/main.js' ), array(), '1.0.0', array( 'strategy' => 'defer' ) );
		}
		// Block styles are not used by this theme's front page.
		if ( is_front_page() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	100
);
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/** One query for all the counts, kept until an article changes. */
function halden_article_counts() {
	$counts = get_transient( 'halden_counts' );
	if ( false === $counts ) {
		global $wpdb;
		$rows   = $wpdb->get_results(
			"SELECT m.meta_value AS project, COUNT(*) AS total
			 FROM {$wpdb->postmeta} m
			 JOIN {$wpdb->posts} p ON p.ID = m.post_id
			 WHERE m.meta_key = 'project_ref' AND p.post_type = 'post' AND p.post_status = 'publish'
			 GROUP BY m.meta_value"
		);
		$counts = wp_list_pluck( $rows, 'total', 'project' );
		set_transient( 'halden_counts', $counts, DAY_IN_SECONDS );
	}
	return $counts;
}

function halden_most_read() {
	$ids = get_transient( 'halden_most_read' );
	if ( false === $ids ) {
		$ids = get_posts(
			array(
				'posts_per_page' => 3,
				'meta_key'       => 'views',
				'orderby'        => 'meta_value_num',
				'order'          => 'DESC',
				'fields'         => 'ids',
			)
		);
		set_transient( 'halden_most_read', $ids, HOUR_IN_SECONDS );
	}
	return array_map( 'get_post', $ids );
}

function halden_projects() {
	static $projects = null;
	if ( null === $projects ) {
		$projects = get_posts( array( 'post_type' => 'project', 'posts_per_page' => 6, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
		update_post_thumbnail_cache( new WP_Query( array( 'post_type' => 'project', 'post__in' => wp_list_pluck( $projects, 'ID' ), 'posts_per_page' => 6 ) ) );
	}
	return $projects;
}

function halden_slides() {
	return array_slice( halden_projects(), 0, 3 );
}

add_action(
	'save_post',
	function () {
		delete_transient( 'halden_counts' );
		delete_transient( 'halden_most_read' );
		array_map( 'unlink', glob( WP_CONTENT_DIR . '/cache/halden/*.html' ) ?: array() );
	}
);

function halden_icon( $name ) {
	$paths = array(
		'drawing'  => '<path d="M12 3v3M12 6 5 21M12 6l7 15M7.5 15.5c2.6 2 6.4 2 9 0"/>',
		'material' => '<path d="M12 21v-6M12 3 6 11h3l-4 5h14l-4-5h3z"/>',
		'building' => '<path d="M3 17h18M5 17a7 7 0 0 1 14 0M10 10V6h4v4"/>',
	);
	return '<svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}
