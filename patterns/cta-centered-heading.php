<?php
/**
 * Title: Centered heading with CTA
 * Slug: twentytwentyseven/cta-centered-heading
 * Categories: call-to-action
 * Keywords: cta, heading, button
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"800px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"accent-6"} -->
<div class="wp-block-group alignfull has-accent-6-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(2rem, 5vw, 3.5rem)","fontWeight":"700","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"base","fontFamily":"heading"} -->
<h2 class="wp-block-heading has-text-align-center has-base-color has-text-color has-heading-font-family" style="font-size:clamp(2rem, 5vw, 3.5rem);font-weight:700;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html__( 'Ready to Build With Seasons?', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"large","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-body-font-family has-large-font-size"><?php echo esc_html__( 'Join thousands of creators already using Twenty Twenty-Seven to build beautiful, accessible websites.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"base","textColor":"contrast","style":{"border":{"radius":"100px"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"typography":{"fontWeight":"600"}},"fontFamily":"body","fontSize":"medium"} -->
<div class="wp-block-button has-custom-font-size has-body-font-family has-medium-font-size" style="font-weight:600"><a class="wp-block-button__link has-base-background-color has-contrast-color has-text-color has-background wp-element-button" style="border-radius:100px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'Download Now', 'twentytwentyseven' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"backgroundColor":"accent-6","textColor":"base","className":"is-style-outline","style":{"border":{"radius":"100px","width":"1px","color":"var:preset|color|accent-4"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"typography":{"fontWeight":"600"}},"fontFamily":"body","fontSize":"medium"} -->
<div class="wp-block-button has-custom-font-size is-style-outline has-body-font-family has-medium-font-size" style="font-weight:600"><a class="wp-block-button__link has-accent-6-background-color has-base-color has-text-color has-background wp-element-button" style="border-radius:100px;border-color:var(--wp--preset--color--accent-4);border-width:1px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'View Documentation', 'twentytwentyseven' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
