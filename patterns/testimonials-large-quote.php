<?php
/**
 * Title: Large testimonial quote
 * Slug: twentytwentyseven/testimonials-large-quote
 * Categories: testimonials, text
 * Keywords: testimonial, quote, blockquote
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"800px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:paragraph {"align":"center","textColor":"accent-1","style":{"typography":{"fontSize":"64px","lineHeight":"1"}},"fontFamily":"heading"} -->
<p class="has-text-align-center has-accent-1-color has-text-color has-heading-font-family" style="font-size:64px;line-height:1">&ldquo;</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"clamp(1.5rem, 3vw, 2.25rem)","fontWeight":"500","lineHeight":"1.4","letterSpacing":"-0.01em"}},"textColor":"contrast","fontFamily":"heading"} -->
<p class="has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.5rem, 3vw, 2.25rem);font-weight:500;line-height:1.4;letter-spacing:-0.01em"><?php echo esc_html__( 'Twenty Twenty-Seven represents a new era for WordPress default themes. It proves that beautiful design and technical excellence can coexist in perfect harmony.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:image {"width":"56px","height":"56px","sizeSlug":"thumbnail","linkDestination":"none","style":{"border":{"radius":"100px"}},"className":"is-resized"} -->
<figure class="wp-block-image size-thumbnail is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/avatar-featured.webp" alt="" style="border-radius:100px;width:56px;height:56px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"contrast","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-contrast-color has-text-color has-body-font-family has-small-font-size" style="font-weight:700"><?php echo esc_html__( 'Matt Mullenweg', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'WordPress Co-Founder', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
