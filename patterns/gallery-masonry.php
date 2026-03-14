<?php
/**
 * Title: Masonry gallery
 * Slug: twentytwentyseven/gallery-masonry
 * Categories: gallery, media
 * Keywords: gallery, masonry, images, grid
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"600px"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(1.75rem, 3.5vw, 2.75rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h2 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.75rem, 3.5vw, 2.75rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Our Work', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'A curated selection of projects and creative explorations.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:gallery {"columns":3,"linkTo":"none","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}} -->
<figure class="wp-block-gallery has-nested-images columns-3 is-cropped">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery-1.webp" alt="<?php echo esc_attr__( 'Gallery image', 'twentytwentyseven' ); ?>" style="border-radius:12px"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery-2.webp" alt="<?php echo esc_attr__( 'Gallery image', 'twentytwentyseven' ); ?>" style="border-radius:12px"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery-3.webp" alt="<?php echo esc_attr__( 'Gallery image', 'twentytwentyseven' ); ?>" style="border-radius:12px"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery-4.webp" alt="<?php echo esc_attr__( 'Gallery image', 'twentytwentyseven' ); ?>" style="border-radius:12px"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery-5.webp" alt="<?php echo esc_attr__( 'Gallery image', 'twentytwentyseven' ); ?>" style="border-radius:12px"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"12px"}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/gallery-6.webp" alt="<?php echo esc_attr__( 'Gallery image', 'twentytwentyseven' ); ?>" style="border-radius:12px"/></figure>
<!-- /wp:image -->
</figure>
<!-- /wp:gallery -->
</div>
<!-- /wp:group -->
