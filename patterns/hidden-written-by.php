<?php
/**
 * Title: Written by
 * Slug: twentytwentyseven/hidden-written-by
 * Inserter: no
 */
?>
<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:separator {"backgroundColor":"accent-4","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<hr class="wp-block-separator has-text-color has-accent-4-color has-alpha-channel-opacity has-accent-4-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--50)"/>
<!-- /wp:separator -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group">
<!-- wp:avatar {"size":72,"isLink":true,"style":{"border":{"radius":"100px"}}} /-->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Written by', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} /-->
<!-- wp:post-author-biography {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
