<?php
/**
 * Title: Fernhill in season
 * Slug: fernhill/in-season
 * Categories: featured
 * Inserter: no
 */
$plants = array(
	array( 'buttercup', 'Northern buttercup', 'Damp soil, full sun', '$9', 'Yellow buttercup flower, close up' ),
	array( 'hibiscus', 'Red hibiscus', 'Bright window, water often', '$28', 'Red hibiscus flower on a dark background' ),
	array( 'calla', 'Calla lily', 'Part shade, rich soil', '$16', 'White calla lilies with green leaves' ),
	array( 'columbine', 'Wild columbine', 'Dry shade, self-seeds', '$11', 'Red and yellow columbine flower' ),
);
?>
<!-- wp:group {"anchor":"in-season","className":"fh-season","layout":{"type":"default"}} -->
<div class="wp-block-group fh-season" id="in-season">
<!-- wp:group {"className":"fh-season__head","layout":{"type":"default"}} -->
<div class="wp-block-group fh-season__head">
<!-- wp:heading -->
<h2 class="wp-block-heading">On the benches this week</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Potted, hardened off and ready to go home with you.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"fh-cards","layout":{"type":"default"}} -->
<div class="wp-block-group fh-cards">
<?php foreach ( $plants as $p ) : ?>
<!-- wp:group {"className":"fh-card","layout":{"type":"default"}} -->
<div class="wp-block-group fh-card">
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $p[0] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $p[4] ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $p[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"fh-card__care"} -->
<p class="fh-card__care"><?php echo esc_html( $p[2] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"fh-card__price"} -->
<p class="fh-card__price"><?php echo esc_html( $p[3] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
