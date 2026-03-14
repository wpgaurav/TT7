<?php
/**
 * Title: 404
 * Slug: twentytwentyseven/hidden-404
 * Inserter: no
 */
?>
<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":"clamp(4rem, 10vw, 10rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"accent-1","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-text-align-center has-accent-1-color has-text-color has-heading-font-family" style="font-size:clamp(4rem, 10vw, 10rem);font-weight:700;letter-spacing:-0.02em">404</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"large"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'The page you are looking for does not exist. It might have been moved or deleted.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'twentytwentyseven' ); ?>","placeholder":"<?php echo esc_attr__( 'Search...', 'twentytwentyseven' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'twentytwentyseven' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"width":100,"widthUnit":"%"} /-->
</div>
<!-- /wp:group -->
