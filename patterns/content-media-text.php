<?php
/**
 * Title: Alternating media and text
 * Slug: twentytwentyseven/content-media-text
 * Categories: text, media
 * Keywords: media, text, alternating, image
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|70"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:media-text {"mediaPosition":"left","mediaType":"image","mediaWidth":45,"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"imageFill":false} -->
<div class="wp-block-media-text is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:45% auto">
<figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/media-1.webp" alt="<?php echo esc_attr__( 'Design workspace', 'twentytwentyseven' ); ?>"/></figure>
<div class="wp-block-media-text__content">
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.5rem, 3vw, 2rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.5rem, 3vw, 2rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Designed for the Block Editor', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Every element is crafted as a block pattern, giving you complete control over layout and design without touching a single line of code. Drag, drop, and customize to your heart\'s content.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
</div>
<!-- /wp:media-text -->
<!-- wp:media-text {"mediaPosition":"right","mediaType":"image","mediaWidth":45,"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"imageFill":false} -->
<div class="wp-block-media-text has-media-on-the-right is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:auto 45%">
<div class="wp-block-media-text__content">
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.5rem, 3vw, 2rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.5rem, 3vw, 2rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Performance First', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Zero custom CSS, optimized assets, and lean markup mean your site loads fast and scores high on Core Web Vitals. Performance is not an afterthought — it is the foundation.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/media-2.webp" alt="<?php echo esc_attr__( 'Performance metrics dashboard', 'twentytwentyseven' ); ?>"/></figure>
</div>
<!-- /wp:media-text -->
<!-- wp:media-text {"mediaPosition":"left","mediaType":"image","mediaWidth":45,"verticalAlignment":"center","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"imageFill":false} -->
<div class="wp-block-media-text is-stacked-on-mobile is-vertically-aligned-center" style="grid-template-columns:45% auto">
<figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/media-3.webp" alt="<?php echo esc_attr__( 'Accessibility features', 'twentytwentyseven' ); ?>"/></figure>
<div class="wp-block-media-text__content">
<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"clamp(1.5rem, 3vw, 2rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.5rem, 3vw, 2rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Accessible by Default', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'WCAG 2.1 AA compliance is built into every pattern. Proper color contrast, semantic markup, keyboard navigation, and screen reader support are all included from the start.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
</div>
<!-- /wp:media-text -->
</div>
<!-- /wp:group -->
