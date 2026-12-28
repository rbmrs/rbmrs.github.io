<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Fictional architecture studio, built as a WordPress speed demo.">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="top">
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">Halden<br>Architects</a>
	<nav aria-label="Main">
		<a href="#projects">Projects</a>
		<a href="#practice">Practice</a>
		<a href="#journal">Journal</a>
		<a href="#contact">Contact</a>
	</nav>
</header>
