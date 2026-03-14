<?php
/**
 * Title: Post navigation
 * Slug: twentytwentyseven/post-navigation
 * Categories: posts
 * Keywords: navigation, previous, next, post
 * Block Types: core/post-navigation-link
 */
?>
<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:separator {"backgroundColor":"accent-4","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<hr class="wp-block-separator has-text-color has-accent-4-color has-alpha-channel-opacity has-accent-4-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--50)"/>
<!-- /wp:separator -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.05em","fontWeight":"600"}}} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Previous', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-navigation-link {"type":"previous","showTitle":true,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"right"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"right","textColor":"accent-2","fontSize":"small","fontFamily":"body","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.05em","fontWeight":"600"}}} -->
<p class="has-text-align-right has-accent-2-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Next', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-navigation-link {"type":"next","showTitle":true,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
