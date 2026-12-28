<?php
/**
 * Title: Fernhill visit
 * Slug: fernhill/visit
 * Categories: contact
 * Inserter: no
 */
$hours = array(
	array( 'Monday', 'Closed', 'Closed' ),
	array( 'Tuesday to Friday', '9:00 to 17:30', '10:00 to 16:00' ),
	array( 'Saturday', '8:30 to 18:00', '9:00 to 17:00' ),
	array( 'Sunday', '10:00 to 16:00', '10:00 to 16:00' ),
);
?>
<!-- wp:group {"anchor":"visit","className":"fh-visit","layout":{"type":"default"}} -->
<div class="wp-block-group fh-visit" id="visit">
<!-- wp:group {"className":"fh-visit__hours","layout":{"type":"default"}} -->
<div class="wp-block-group fh-visit__hours">
<!-- wp:heading -->
<h2 class="wp-block-heading">Opening hours</h2>
<!-- /wp:heading -->
<!-- wp:table {"className":"fh-hours"} -->
<figure class="wp-block-table fh-hours"><table><thead><tr><th>Day</th><th>Nursery</th><th>Glasshouse</th></tr></thead><tbody><?php foreach ( $hours as $h ) : ?><tr><td><?php echo esc_html( $h[0] ); ?></td><td><?php echo esc_html( $h[1] ); ?></td><td><?php echo esc_html( $h[2] ); ?></td></tr><?php endforeach; ?></tbody></table></figure>
<!-- /wp:table -->
</div>
<!-- /wp:group -->
<!-- wp:group {"anchor":"ask","className":"fh-visit__form","layout":{"type":"default"}} -->
<div class="wp-block-group fh-visit__form" id="ask">
<!-- wp:heading -->
<h2 class="wp-block-heading">Ask a grower</h2>
<!-- /wp:heading -->
<!-- wp:html -->
<form class="fh-form">
<label for="fh-email">Your email</label>
<input id="fh-email" type="email" autocomplete="email" required>
<label for="fh-q">What is going wrong?</label>
<textarea id="fh-q" rows="4" required></textarea>
<button type="submit" class="wp-element-button">Send question</button>
<p role="status"></p>
</form>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
