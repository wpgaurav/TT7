<?php
/**
 * Title: Hero split layout
 * Slug: twentytwentyseven/hero-split
 * Categories: banner, featured
 * Keywords: hero, header, cta, columns
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"border":{"radius":"100px"},"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}},"backgroundColor":"accent-5","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:100px;padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'New in 2027', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 3.75rem)","fontWeight":"700","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"contrast","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(2.5rem, 5vw, 3.75rem);font-weight:700;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html__( 'Create Something Beautiful Today', 'twentytwentyseven' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'A versatile theme designed for creators, businesses, and everyone in between. Build stunning pages without writing a single line of code.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"accent-1","textColor":"base","style":{"border":{"radius":"100px"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"typography":{"fontWeight":"600"}},"fontFamily":"body"} -->
<div class="wp-block-button" style="font-weight:600"><a class="wp-block-button__link has-accent-1-background-color has-base-color has-text-color has-background wp-element-button" style="border-radius:100px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Start Building', 'twentytwentyseven' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"backgroundColor":"base","textColor":"contrast","className":"is-style-outline","style":{"border":{"radius":"100px","width":"1px","color":"var:preset|color|accent-4"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"typography":{"fontWeight":"600"}},"fontFamily":"body"} -->
<div class="wp-block-button is-style-outline" style="font-weight:600"><a class="wp-block-button__link has-base-background-color has-contrast-color has-text-color has-background wp-element-button" style="border-radius:100px;border-color:var(--wp--preset--color--accent-4);border-width:1px;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Learn More', 'twentytwentyseven' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-split.webp" alt="<?php echo esc_attr__( 'Creative workspace with modern design elements', 'twentytwentyseven' ); ?>" style="border-radius:16px;box-shadow:var(--wp--preset--shadow--natural)"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
