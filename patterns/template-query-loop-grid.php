<?php
/**
 * Title: Grid query loop
 * Slug: twentytwentyseven/template-query-loop-grid
 * Categories: posts, query
 * Keywords: query, loop, posts, grid, cards
 * Block Types: core/query
 */
?>
<!-- wp:query {"queryId":0,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"0","bottom":"var:preset|spacing|30","left":"0","right":"0"}},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-base-background-color has-background" style="border-radius:16px;padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--30);padding-left:0;box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:post-featured-image {"isLink":true,"style":{"border":{"radius":{"topLeft":"16px","topRight":"16px"}},"spacing":{"margin":{"bottom":"var:preset|spacing|10"}}}} /-->
<!-- wp:group {"style":{"spacing":{"padding":{"left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-left:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30)">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:post-terms {"term":"category","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} /-->
</div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.01em"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} /-->
<!-- wp:post-excerpt {"moreText":"","excerptLength":15,"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"padding":{"left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap"},"fontSize":"small"} -->
<div class="wp-block-group has-small-font-size" style="padding-left:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30)">
<!-- wp:avatar {"size":24,"isLink":true,"style":{"border":{"radius":"100px"}}} /-->
<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"600"}},"textColor":"contrast","fontFamily":"body","fontSize":"small"} /-->
<!-- wp:paragraph {"textColor":"accent-3","fontSize":"small"} -->
<p class="has-accent-3-color has-text-color has-small-font-size">·</p>
<!-- /wp:paragraph -->
<!-- wp:post-date {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"},"fontSize":"small","fontFamily":"body"} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Previous', 'twentytwentyseven' ); ?>","style":{"typography":{"fontWeight":"600"}},"textColor":"accent-1"} /-->
<!-- wp:query-pagination-numbers {"textColor":"contrast"} /-->
<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Next', 'twentytwentyseven' ); ?>","style":{"typography":{"fontWeight":"600"}},"textColor":"accent-1"} /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"twentytwentyseven/hidden-no-results"} /-->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
