<?php
/**
 * Title: Comments
 * Slug: twentytwentyseven/comments
 * Categories: posts
 * Keywords: comments, discussion
 * Block Types: core/comments
 */
?>
<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|80"}}}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:comments -->
<div class="wp-block-comments">
<!-- wp:heading {"level":2,"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Comments', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:comment-template -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"border":{"bottom":{"width":"1px","color":"var:preset|color|accent-4"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--accent-4);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:avatar {"size":48,"style":{"border":{"radius":"100px"}}} /-->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:comment-author-name {"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"body","fontSize":"small"} /-->
<!-- wp:comment-date {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
</div>
<!-- /wp:group -->
<!-- wp:comment-content {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:comment-reply-link {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} /-->
<!-- wp:comment-edit-link {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:comment-template -->
<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:comments-pagination-previous {"textColor":"accent-1","fontSize":"small","fontFamily":"body"} /-->
<!-- wp:comments-pagination-numbers {"textColor":"contrast","fontSize":"small","fontFamily":"body"} /-->
<!-- wp:comments-pagination-next {"textColor":"accent-1","fontSize":"small","fontFamily":"body"} /-->
<!-- /wp:comments-pagination -->
<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:post-comments-form {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} /-->
</div>
<!-- /wp:comments -->
</div>
<!-- /wp:group -->
