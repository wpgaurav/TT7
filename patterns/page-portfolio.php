<?php
/**
 * Title: Portfolio page
 * Slug: twentytwentyseven/page-portfolio
 * Categories: page
 * Keywords: portfolio, gallery, work
 * Post Types: page
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Portfolio', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 3.75rem)","fontWeight":"700","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"contrast","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(2.5rem, 5vw, 3.75rem);font-weight:700;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html__( 'Selected Works', 'twentytwentyseven' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"large","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-large-font-size"><?php echo esc_html__( 'A curated collection of our favorite projects, showcasing design excellence across various industries.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"accent-5","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:16px;box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":{"topLeft":"16px","topRight":"16px"}}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/portfolio-1.webp" alt="<?php echo esc_attr__( 'Portfolio project preview', 'twentytwentyseven' ); ?>" style="border-top-left-radius:16px;border-top-right-radius:16px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Brand Identity', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"large"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-large-font-size" style="font-weight:700"><?php echo esc_html__( 'Horizon Studio Rebrand', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Complete visual identity overhaul for a leading creative agency, including logo, typography, and brand guidelines.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"accent-5","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:16px;box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":{"topLeft":"16px","topRight":"16px"}}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/portfolio-2.webp" alt="<?php echo esc_attr__( 'Portfolio project preview', 'twentytwentyseven' ); ?>" style="border-top-left-radius:16px;border-top-right-radius:16px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Web Design', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"large"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-large-font-size" style="font-weight:700"><?php echo esc_html__( 'Artisan Coffee Co.', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'An elegant e-commerce experience for a specialty coffee roaster, featuring rich photography and seamless checkout flow.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"accent-5","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:16px;box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":{"topLeft":"16px","topRight":"16px"}}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/portfolio-3.webp" alt="<?php echo esc_attr__( 'Portfolio project preview', 'twentytwentyseven' ); ?>" style="border-top-left-radius:16px;border-top-right-radius:16px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Editorial', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"large"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-large-font-size" style="font-weight:700"><?php echo esc_html__( 'The Quarterly Journal', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'A long-form editorial platform designed for deep reading, with beautiful typography and thoughtful content hierarchy.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"border":{"radius":"16px"},"shadow":"var:preset|shadow|natural"},"backgroundColor":"accent-5","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:16px;box-shadow:var(--wp--preset--shadow--natural)">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":{"topLeft":"16px","topRight":"16px"}}}} -->
<figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/portfolio-4.webp" alt="<?php echo esc_attr__( 'Portfolio project preview', 'twentytwentyseven' ); ?>" style="border-top-left-radius:16px;border-top-right-radius:16px"/></figure>
<!-- /wp:image -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Product Design', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"large"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-large-font-size" style="font-weight:700"><?php echo esc_html__( 'Wellness App Dashboard', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'A calming, intuitive dashboard for a health and wellness platform focused on user wellbeing and data clarity.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"twentytwentyseven/cta-centered-heading"} /-->
