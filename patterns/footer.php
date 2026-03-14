<?php
/**
 * Title: Footer
 * Slug: twentytwentyseven/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"accent-6"} -->
<div class="wp-block-group alignfull has-accent-6-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"35%"} -->
<div class="wp-block-column" style="flex-basis:35%">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:site-title {"style":{"typography":{"fontWeight":"700","fontSize":"1.5rem"}},"textColor":"base","fontFamily":"heading"} /-->
<!-- wp:paragraph {"textColor":"accent-4","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-4-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'A WordPress theme that adapts beautifully to every context. Clean typography, warm tones, and flexible layouts for modern websites.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%">
<!-- wp:heading {"level":4,"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"base","fontFamily":"body","fontSize":"small"} -->
<h4 class="wp-block-heading has-base-color has-text-color has-body-font-family has-small-font-size" style="font-weight:700;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Theme', 'twentytwentyseven' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:navigation {"textColor":"accent-4","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"fontSize":"small","fontFamily":"body"} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Features', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Style Variations', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Block Patterns', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Templates', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- /wp:navigation -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%">
<!-- wp:heading {"level":4,"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"base","fontFamily":"body","fontSize":"small"} -->
<h4 class="wp-block-heading has-base-color has-text-color has-body-font-family has-small-font-size" style="font-weight:700;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Resources', 'twentytwentyseven' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:navigation {"textColor":"accent-4","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"fontSize":"small","fontFamily":"body"} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Documentation', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Changelog', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Support', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'GitHub', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- /wp:navigation -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%">
<!-- wp:heading {"level":4,"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"base","fontFamily":"body","fontSize":"small"} -->
<h4 class="wp-block-heading has-base-color has-text-color has-body-font-family has-small-font-size" style="font-weight:700;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Community', 'twentytwentyseven' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:navigation {"textColor":"accent-4","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"fontSize":"small","fontFamily":"body"} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'WordPress.org', 'twentytwentyseven' ); ?>","url":"https://wordpress.org"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Forums', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contribute', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'WordCamp', 'twentytwentyseven' ); ?>","url":"#"} /-->
<!-- /wp:navigation -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:separator {"style":{"color":{"background":"rgba(255,255,255,0.15)"}}} -->
<hr class="wp-block-separator has-text-color has-alpha-channel-opacity has-background" style="background-color:rgba(255,255,255,0.15);color:rgba(255,255,255,0.15)"/>
<!-- /wp:separator -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"accent-3","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-3-color has-text-color has-body-font-family has-small-font-size"><?php
/* translators: %s: current year */
printf( esc_html__( '&copy; %s Twenty Twenty-Seven. Built with WordPress.', 'twentytwentyseven' ), esc_html( date_i18n( 'Y' ) ) );
?></p>
<!-- /wp:paragraph -->
<!-- wp:social-links {"iconColor":"accent-7","iconColorValue":"#8A8480","size":"has-small-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
<ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only">
<!-- wp:social-link {"url":"#","service":"twitter"} /-->
<!-- wp:social-link {"url":"#","service":"github"} /-->
<!-- wp:social-link {"url":"#","service":"wordpress"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
