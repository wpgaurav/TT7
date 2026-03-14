<?php
/**
 * Title: About page
 * Slug: twentytwentyseven/page-about
 * Categories: page
 * Keywords: about, page
 * Post Types: page
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"800px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'About Us', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 3.75rem)","fontWeight":"700","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"contrast","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(2.5rem, 5vw, 3.75rem);font-weight:700;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html__( 'We Build Themes That People Actually Love to Use', 'twentytwentyseven' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"large","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-large-font-size"><?php echo esc_html__( 'Our journey began with a simple belief: the default WordPress experience should be extraordinary, not just adequate.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:image {"align":"full","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/about-hero.webp" alt="<?php echo esc_attr__( 'Our team working together', 'twentytwentyseven' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:pattern {"slug":"twentytwentyseven/about-mission-statement"} /-->
<!-- wp:pattern {"slug":"twentytwentyseven/content-two-columns"} /-->
<!-- wp:pattern {"slug":"twentytwentyseven/about-team-grid"} /-->
<!-- wp:pattern {"slug":"twentytwentyseven/cta-centered-heading"} /-->
