<?php
/**
 * Title: Default blog home
 * Slug: twentytwentyseven/template-home-default
 * Categories: posts, query
 * Keywords: home, blog, featured, grid
 * Block Types: core/query
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2rem, 4vw, 3rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(2rem, 4vw, 3rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Latest Stories', 'twentytwentyseven' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Thoughts, ideas, and explorations from our team.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:query {"queryId":1,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"only","inherit":false},"layout":{"type":"default"}} -->
<div class="wp-block-query">
<!-- wp:post-template -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:post-featured-image {"isLink":true,"style":{"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"}} /-->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"border":{"radius":"100px"},"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}},"backgroundColor":"accent-5","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:100px;padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Featured', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:post-terms {"term":"category","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} /-->
<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"clamp(1.5rem, 3vw, 2.25rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} /-->
<!-- wp:post-excerpt {"moreText":"","excerptLength":25,"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} /-->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:avatar {"size":32,"isLink":true,"style":{"border":{"radius":"100px"}}} /-->
<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"600"}},"textColor":"contrast","fontFamily":"body","fontSize":"small"} /-->
<!-- wp:paragraph {"textColor":"accent-3","fontSize":"small"} -->
<p class="has-accent-3-color has-text-color has-small-font-size">·</p>
<!-- /wp:paragraph -->
<!-- wp:post-date {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|80"}}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:separator {"backgroundColor":"accent-4","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<hr class="wp-block-separator has-text-color has-accent-4-color has-alpha-channel-opacity has-accent-4-background-color has-background" style="margin-bottom:var(--wp--preset--spacing--50)"/>
<!-- /wp:separator -->
<!-- wp:heading {"level":2,"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Recent Posts', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:spacer {"height":"var:preset|spacing|20"} -->
<div style="height:var(--wp--preset--spacing--20)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:query {"queryId":2,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"0","bottom":"var:preset|spacing|30","left":"0","right":"0"}},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"accent-5","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:16px;padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--30);padding-left:0;box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:post-featured-image {"isLink":true,"style":{"border":{"radius":{"topLeft":"16px","topRight":"16px"}}}} /-->
<!-- wp:group {"style":{"spacing":{"padding":{"left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-left:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30)">
<!-- wp:post-terms {"term":"category","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} /-->
<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} /-->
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
</div>
<!-- /wp:group -->
