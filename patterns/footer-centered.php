<?php
/**
 * Title: Footer centered
 * Slug: twentytwentyseven/footer-centered
 * Categories: footer
 * Block Types: core/template-part/footer
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"600px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"accent-5"} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:site-title {"textAlign":"center","style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"large"} /-->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Designed with care. Built with blocks.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:navigation {"textColor":"contrast","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"fontSize":"small","fontFamily":"body"} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Home', 'twentytwentyseven' ); ?>","url":"/"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'About', 'twentytwentyseven' ); ?>","url":"/about"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Blog', 'twentytwentyseven' ); ?>","url":"/blog"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contact', 'twentytwentyseven' ); ?>","url":"/contact"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy', 'twentytwentyseven' ); ?>","url":"/privacy"} /-->
<!-- /wp:navigation -->
<!-- wp:separator {"backgroundColor":"accent-4"} -->
<hr class="wp-block-separator has-text-color has-accent-4-color has-alpha-channel-opacity has-accent-4-background-color has-background"/>
<!-- /wp:separator -->
<!-- wp:paragraph {"align":"center","textColor":"accent-3","fontSize":"small","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-3-color has-text-color has-body-font-family has-small-font-size"><?php
printf( esc_html__( '&copy; %s Twenty Twenty-Seven. All rights reserved.', 'twentytwentyseven' ), esc_html( date_i18n( 'Y' ) ) );
?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
