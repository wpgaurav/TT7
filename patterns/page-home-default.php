<?php
/**
 * Title: Default home page
 * Slug: twentytwentyseven/page-home-default
 * Categories: page, featured
 * Keywords: home, landing, page
 * Post Types: page
 */
?>
<!-- wp:pattern {"slug":"twentytwentyseven/hero-full-width-image"} /-->
<!-- wp:pattern {"slug":"twentytwentyseven/features-3-col"} /-->
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"600px"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}}} -->
<p class="has-text-align-center has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Style Variations', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(1.75rem, 3.5vw, 2.75rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h2 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.75rem, 3.5vw, 2.75rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Eight Looks, One Theme', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Switch between eight carefully crafted style variations to match any mood or brand.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:gallery {"columns":4,"linkTo":"none","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}} -->
<figure class="wp-block-gallery has-nested-images columns-4 is-cropped">
<!-- wp:image {"sizeSlug":"medium","linkDestination":"none","style":{"border":{"radius":"12px"},"shadow":"var:preset|shadow|natural"}} -->
<figure class="wp-block-image size-medium has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/variation-1.webp" alt="<?php echo esc_attr__( 'Autumn style variation', 'twentytwentyseven' ); ?>" style="border-radius:12px;box-shadow:var(--wp--preset--shadow--natural)"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Autumn', 'twentytwentyseven' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"medium","linkDestination":"none","style":{"border":{"radius":"12px"},"shadow":"var:preset|shadow|natural"}} -->
<figure class="wp-block-image size-medium has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/variation-2.webp" alt="<?php echo esc_attr__( 'Winter style variation', 'twentytwentyseven' ); ?>" style="border-radius:12px;box-shadow:var(--wp--preset--shadow--natural)"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Winter', 'twentytwentyseven' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"medium","linkDestination":"none","style":{"border":{"radius":"12px"},"shadow":"var:preset|shadow|natural"}} -->
<figure class="wp-block-image size-medium has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/variation-3.webp" alt="<?php echo esc_attr__( 'Spring style variation', 'twentytwentyseven' ); ?>" style="border-radius:12px;box-shadow:var(--wp--preset--shadow--natural)"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Spring', 'twentytwentyseven' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"medium","linkDestination":"none","style":{"border":{"radius":"12px"},"shadow":"var:preset|shadow|natural"}} -->
<figure class="wp-block-image size-medium has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/variation-4.webp" alt="<?php echo esc_attr__( 'Summer style variation', 'twentytwentyseven' ); ?>" style="border-radius:12px;box-shadow:var(--wp--preset--shadow--natural)"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Summer', 'twentytwentyseven' ); ?></figcaption></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"accent-5"} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"600px"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}}} -->
<p class="has-text-align-center has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Interactive Blocks', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(1.75rem, 3.5vw, 2.75rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h2 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.75rem, 3.5vw, 2.75rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Blocks That Come Alive', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Powered by the Interactivity API, experience smooth animations and dynamic content without page refreshes.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-base-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Lightbox Gallery', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Click any image to view it in a beautiful full-screen lightbox overlay with smooth transitions.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-base-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Search Filtering', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Real-time search results that update as you type, with no page reloads required.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-base-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Responsive Navigation', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Smooth mobile menu transitions that feel native, powered entirely by the Interactivity API.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"twentytwentyseven/testimonials-large-quote"} /-->
<!-- wp:pattern {"slug":"twentytwentyseven/cta-centered-heading"} /-->
