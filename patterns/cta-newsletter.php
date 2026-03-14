<?php
/**
 * Title: Newsletter signup
 * Slug: twentytwentyseven/cta-newsletter
 * Categories: call-to-action
 * Keywords: newsletter, email, signup, subscribe
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"680px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"accent-5"} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(1.5rem, 3vw, 2.25rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h2 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.5rem, 3vw, 2.25rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Stay in the Loop', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Get the latest updates on theme development, WordPress news, and design inspiration delivered straight to your inbox.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:spacer {"height":"var:preset|spacing|20"} -->
<div style="height:var(--wp--preset--spacing--20)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:search {"label":"<?php echo esc_attr__( 'Email', 'twentytwentyseven' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Enter your email address', 'twentytwentyseven' ); ?>","buttonText":"<?php echo esc_attr__( 'Subscribe', 'twentytwentyseven' ); ?>","buttonPosition":"button-inside","style":{"border":{"radius":"100px"}},"width":100,"widthUnit":"%","backgroundColor":"base"} /-->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"align":"center","textColor":"accent-3","fontSize":"small","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-3-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'No spam, ever. Unsubscribe anytime.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
