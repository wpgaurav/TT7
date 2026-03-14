<?php
/**
 * Title: Hero minimal text
 * Slug: twentytwentyseven/hero-minimal-text
 * Categories: banner, featured
 * Keywords: hero, header, minimal, text
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"800px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":"clamp(3rem, 7vw, 5.5rem)","fontWeight":"700","letterSpacing":"-0.03em","lineHeight":"1.05"}},"textColor":"contrast","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(3rem, 7vw, 5.5rem);font-weight:700;letter-spacing:-0.03em;line-height:1.05"><?php echo esc_html__( 'Less Noise. More Meaning.', 'twentytwentyseven' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"large","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-large-font-size"><?php echo esc_html__( 'A theme that steps aside and lets your content take center stage. Clean, minimal, and endlessly adaptable.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-1","textColor":"base","style":{"border":{"radius":"100px"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"typography":{"fontWeight":"600"}},"fontFamily":"body","fontSize":"medium"} -->
<div class="wp-block-button has-custom-font-size has-body-font-family has-medium-font-size" style="font-weight:600"><a class="wp-block-button__link has-accent-1-background-color has-base-color has-text-color has-background wp-element-button" style="border-radius:100px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50)"><?php echo esc_html__( 'Explore', 'twentytwentyseven' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
