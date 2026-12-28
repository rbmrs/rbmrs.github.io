<?php
/** Side by side view of the broken and the repaired layout. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$before = add_query_arg( 'view', 'before', home_url( '/' ) );
$after  = add_query_arg( 'view', 'after', home_url( '/' ) );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fernhill Nursery: before and after the layout repair</title>
<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/css/compare.css' ) ); ?>">
</head>
<body>
<header>
	<div>
		<h1>Fernhill Nursery, before and after</h1>
		<p>Fictional business. I broke the first layout on purpose to show the repair. Same WordPress content, two stylesheets.</p>
	</div>
	<div class="sizes" role="group" aria-label="Screen width">
		<button type="button" data-w="390" aria-pressed="true">Phone 390</button>
		<button type="button" data-w="820" aria-pressed="false">Tablet 820</button>
		<button type="button" data-w="1440" aria-pressed="false">Desktop 1440</button>
	</div>
</header>
<main>
	<figure><figcaption>Before <a href="<?php echo esc_url( $before ); ?>">Open alone</a></figcaption><div class="frame"><iframe title="Before the repair" src="<?php echo esc_url( $before ); ?>"></iframe></div></figure>
	<figure><figcaption>After <a href="<?php echo esc_url( $after ); ?>">Open alone</a></figcaption><div class="frame"><iframe title="After the repair" src="<?php echo esc_url( $after ); ?>"></iframe></div></figure>
</main>
<script src="<?php echo esc_url( get_theme_file_uri( 'assets/js/compare.js' ) ); ?>"></script>
</body>
</html>
