<?php
/**
 * Title: Fernhill header
 * Slug: fernhill/header
 * Categories: header
 * Inserter: no
 */
// Part of the repair: the menu was set to never collapse.
$overlay = 'before' === fernhill_view() ? 'never' : 'mobile';
?>
<!-- wp:group {"tagName":"header","className":"fh-header","layout":{"type":"default"}} -->
<header class="wp-block-group fh-header">
<!-- wp:site-title {"level":0,"className":"fh-logo"} /-->
<!-- wp:navigation {"overlayMenu":"<?php echo esc_attr( $overlay ); ?>","className":"fh-nav","ariaLabel":"Main","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<!-- wp:navigation-link {"label":"In season","url":"#in-season","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Workshops","url":"#workshops","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Opening hours","url":"#visit","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Ask a grower","url":"#ask","kind":"custom"} /-->
<!-- /wp:navigation -->
<!-- wp:buttons {"className":"fh-header__cta"} -->
<div class="wp-block-buttons fh-header__cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#visit">Plan a visit</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</header>
<!-- /wp:group -->
<!-- wp:group {"className":"fh-pill","layout":{"type":"default"}} -->
<div class="wp-block-group fh-pill">
<!-- wp:paragraph -->
<p><strong>Open today until 17:30.</strong> Glasshouse closes at 16:00.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
