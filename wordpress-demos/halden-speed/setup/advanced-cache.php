<?php
/**
 * Page cache for logged-out visitors: saves the finished page as a file and
 * sends that file next time, for an hour. Short on purpose, to show the idea.
 * On a live site I would use the host's cache or a maintained plugin.
 */
if ( 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! empty( $_GET ) || preg_grep( '/^(wordpress_logged_in|wp-postpass|comment_author)/', array_keys( $_COOKIE ) ) ) {
	return;
}
$halden_dir  = WP_CONTENT_DIR . '/cache/halden';
$halden_file = $halden_dir . '/' . md5( ( $_SERVER['HTTP_HOST'] ?? '' ) . $_SERVER['REQUEST_URI'] ) . '.html';
if ( is_file( $halden_file ) && filemtime( $halden_file ) > time() - 3600 ) {
	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'X-Page-Cache: hit' );
	readfile( $halden_file );
	exit;
}
ob_start(
	function ( $html ) use ( $halden_dir, $halden_file ) {
		if ( 200 === http_response_code() && false !== stripos( $html, '</html>' ) && ! ( defined( 'DONOTCACHEPAGE' ) && DONOTCACHEPAGE ) ) {
			if ( ! is_dir( $halden_dir ) ) {
				mkdir( $halden_dir, 0755, true );
			}
			file_put_contents( $halden_file, $html, LOCK_EX );
		}
		return $html;
	}
);
