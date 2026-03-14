<?php
/**
 * Title: Announcement bar
 * Slug: twentytwentyseven/banner-announcement
 * Categories: banner
 * Keywords: banner, announcement, notice
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"backgroundColor":"accent-1"} -->
<div class="wp-block-group alignfull has-accent-1-background-color has-background" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"base","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-base-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Introducing Twenty Twenty-Seven — Now available for WordPress 7.0', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"base","fontSize":"small","fontFamily":"body"} -->
<p class="has-base-color has-text-color has-body-font-family has-small-font-size"><a href="#" style="color: inherit; text-decoration: underline;"><?php echo esc_html__( 'Learn more →', 'twentytwentyseven' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
