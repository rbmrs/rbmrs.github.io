<?php
/**
 * Fills a fresh WordPress with the same content for both versions.
 * Run with: wp eval-file seed.php /path/to/photos
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
$photos   = rtrim( $args[0], '/' );
$projects = array(
	array( 'exterior', 'Ferry Terminal', 'Lysvik', 'Timber-clad terminal roof against a clear sky' ),
	array( 'gallery', 'Stairwell House', 'Old Harbour', 'Curved timber staircase seen from above' ),
	array( 'museum', 'Museum of Salt', 'Grasmoor', 'Long concrete hall lit by a glass roof' ),
	array( 'roof', 'Concert Barn', 'Eastfold', 'Angular timber roof on slim white columns' ),
	array( 'facade', 'Folded Screen', 'Lysvik', 'Facade of folded white panels' ),
	array( 'windows', 'Forty Windows', 'Grasmoor', 'White wall with rows of shuttered windows' ),
);
$ids = array();
foreach ( $projects as $i => $p ) {
	$id = wp_insert_post( array( 'post_type' => 'project', 'post_status' => 'publish', 'post_title' => $p[1], 'post_excerpt' => $p[3], 'menu_order' => $i, 'meta_input' => array( 'place' => $p[2] ) ) );
	$up = wp_upload_bits( $p[0] . '.jpg', null, file_get_contents( "$photos/{$p[0]}.jpg" ) );
	$at = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $p[1], 'post_status' => 'inherit' ), $up['file'], $id );
	wp_update_attachment_metadata( $at, wp_generate_attachment_metadata( $at, $up['file'] ) );
	set_post_thumbnail( $id, $at );
	$ids[] = $id;
}
// 2,400 journal articles, which is what a studio blogging since 2010 might have.
$subjects = array( 'the roof', 'the brief', 'the ground', 'the stair', 'the light', 'the joints', 'the model', 'the budget' );
$verbs    = array( 'Rethinking', 'Notes on', 'Finishing', 'Three ways into', 'What we changed about', 'A week with' );
$text     = str_repeat( "<p>We walked the site again this week and changed our minds about two things. The drawing says one thing and the ground says another, and the ground usually wins.</p>\n", 12 );
wp_defer_term_counting( true );
mt_srand( 7 );
for ( $n = 0; $n < 2400; $n++ ) {
	$k = mt_rand( 0, 5 );
	wp_insert_post(
		array(
			'post_status'  => 'publish',
			'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '2026-11-30' ) - $n * 2 * DAY_IN_SECONDS ),
			'post_title'   => $verbs[ $n % 6 ] . ' ' . $subjects[ $n % 8 ] . ' at ' . $projects[ $k ][1],
			'post_content' => $text,
			'meta_input'   => array( 'project_ref' => $ids[ $k ], 'views' => mt_rand( 20, 90000 ) ),
		)
	);
}
wp_defer_term_counting( false );
WP_CLI::success( 'Seeded.' );
