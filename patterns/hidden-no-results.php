<?php
/**
 * Title: No results
 * Slug: twentytwentyseven/hidden-no-results
 * Inserter: no
 */
?>
<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'No results found', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"medium"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'twentytwentyseven' ); ?>","placeholder":"<?php echo esc_attr__( 'Try a different search...', 'twentytwentyseven' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'twentytwentyseven' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"width":100,"widthUnit":"%","style":{"border":{"radius":"100px"}}} /-->
</div>
<!-- /wp:group -->
