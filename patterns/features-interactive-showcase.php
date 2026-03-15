<?php
/**
 * Title: Interactive showcase
 * Slug: twentytwentyseven/features-interactive-showcase
 * Categories: featured, twentytwentyseven-sections
 * Keywords: interactivity, features, search, dark mode
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"tagName":"section","align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"accent-5"} -->
<section class="wp-block-group alignfull has-accent-5-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"680px"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}}} -->
<p class="has-text-align-center has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Helpful by default', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"clamp(1.75rem, 3.5vw, 2.75rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h2 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(1.75rem, 3.5vw, 2.75rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'Small interactions that make reading easier', 'twentytwentyseven' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Each interactive block has a server-rendered baseline, so visitors get a clean experience first and enhanced behavior when JavaScript is available.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30","top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"tagName":"article","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|15"},"border":{"radius":"20px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<article class="wp-block-group has-base-background-color has-background" style="border-radius:20px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:heading {"level":3,"textColor":"contrast","fontFamily":"heading","fontSize":"medium","style":{"typography":{"fontWeight":"700"}}} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Search modal', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Open focused search from anywhere, with a clear overlay that helps visitors move quickly without losing context.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-checkmark","textColor":"contrast","fontSize":"small","fontFamily":"body"} -->
<ul class="wp-block-list is-style-checkmark has-contrast-color has-text-color has-body-font-family has-small-font-size"><li><?php echo esc_html__( 'Keyboard-friendly overlay', 'twentytwentyseven' ); ?></li><li><?php echo esc_html__( 'Useful on content-heavy sites', 'twentytwentyseven' ); ?></li></ul>
<!-- /wp:list -->
<!-- wp:twentytwentyseven/search-modal /-->
</article>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"tagName":"article","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|15"},"border":{"radius":"20px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<article class="wp-block-group has-base-background-color has-background" style="border-radius:20px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:heading {"level":3,"textColor":"contrast","fontFamily":"heading","fontSize":"medium","style":{"typography":{"fontWeight":"700"}}} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Reading progress', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Readers can see how far they have come and how long an article may take, which reduces friction on longer posts.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-checkmark","textColor":"contrast","fontSize":"small","fontFamily":"body"} -->
<ul class="wp-block-list is-style-checkmark has-contrast-color has-text-color has-body-font-family has-small-font-size"><li><?php echo esc_html__( 'Top progress indicator', 'twentytwentyseven' ); ?></li><li><?php echo esc_html__( 'Estimated reading time', 'twentytwentyseven' ); ?></li></ul>
<!-- /wp:list -->
<!-- wp:twentytwentyseven/reading-progress /-->
</article>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"tagName":"article","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|15"},"border":{"radius":"20px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"base","layout":{"type":"flex","orientation":"vertical"}} -->
<article class="wp-block-group has-base-background-color has-background" style="border-radius:20px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40);box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:heading {"level":3,"textColor":"contrast","fontFamily":"heading","fontSize":"medium","style":{"typography":{"fontWeight":"700"}}} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Dark mode and back to top', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Visitors can choose a comfortable reading surface and quickly return to the top after scrolling through long pages.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-checkmark","textColor":"contrast","fontSize":"small","fontFamily":"body"} -->
<ul class="wp-block-list is-style-checkmark has-contrast-color has-text-color has-body-font-family has-small-font-size"><li><?php echo esc_html__( 'Preference saved for later visits', 'twentytwentyseven' ); ?></li><li><?php echo esc_html__( 'Useful for long-form content', 'twentytwentyseven' ); ?></li></ul>
<!-- /wp:list -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|15"}}} -->
<div class="wp-block-group">
<!-- wp:twentytwentyseven/dark-mode-toggle /-->
<!-- wp:twentytwentyseven/back-to-top /-->
</div>
<!-- /wp:group -->
</article>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
