<?php
/**
 * Title: Default query loop
 * Slug: twentytwentyseven/template-query-loop
 * Categories: posts, query
 * Keywords: query, loop, posts, blog
 * Block Types: core/query
 */
?>
<!-- wp:query {"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query">
<!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"bottom":{"width":"1px","color":"var:preset|color|accent-4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--accent-4);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:post-terms {"term":"category","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} /-->
<!-- wp:paragraph {"textColor":"accent-3","fontSize":"small"} -->
<p class="has-accent-3-color has-text-color has-small-font-size">·</p>
<!-- /wp:paragraph -->
<!-- wp:post-date {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
</div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"clamp(1.25rem, 2.5vw, 1.75rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} /-->
<!-- wp:post-excerpt {"moreText":"","excerptLength":30,"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} /-->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:avatar {"size":28,"isLink":true,"style":{"border":{"radius":"100px"}}} /-->
<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"600"}},"textColor":"contrast","fontFamily":"body","fontSize":"small"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"},"fontSize":"small","fontFamily":"body"} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Newer posts', 'twentytwentyseven' ); ?>","style":{"typography":{"fontWeight":"600"}},"textColor":"accent-1"} /-->
<!-- wp:query-pagination-numbers {"textColor":"contrast"} /-->
<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Older posts', 'twentytwentyseven' ); ?>","style":{"typography":{"fontWeight":"600"}},"textColor":"accent-1"} /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:pattern {"slug":"twentytwentyseven/hidden-no-results"} /-->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
