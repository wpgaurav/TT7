<?php
/**
 * Title: Link in bio page
 * Slug: twentytwentyseven/page-link-in-bio
 * Categories: page
 * Keywords: link, bio, social, linktree
 * Post Types: page
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained","contentSize":"480px"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|40"},"dimensions":{"minHeight":"100vh"}},"backgroundColor":"accent-5"} -->
<div class="wp-block-group alignfull has-accent-5-background-color has-background" style="min-height:100vh;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:image {"width":"96px","height":"96px","sizeSlug":"thumbnail","linkDestination":"none","style":{"border":{"radius":"100px"}},"className":"is-resized"} -->
<figure class="wp-block-image size-thumbnail is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/avatar-bio.webp" alt="<?php echo esc_attr__( 'Profile photo', 'twentytwentyseven' ); ?>" style="border-radius:100px;width:96px;height:96px"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"x-large"} -->
<h1 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family has-x-large-font-size" style="font-weight:700"><?php echo esc_html__( '@yourusername', 'twentytwentyseven' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Designer, developer, and WordPress enthusiast. Building beautiful things for the web.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:spacer {"height":"var:preset|spacing|20"} -->
<div style="height:var(--wp--preset--spacing--20)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"16px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--accent-4);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"contrast","fontFamily":"body","style":{"typography":{"fontWeight":"600"}},"fontSize":"medium"} -->
<p class="has-contrast-color has-text-color has-body-font-family has-medium-font-size" style="font-weight:600"><a href="#" style="text-decoration: none; color: inherit;"><?php echo esc_html__( 'My Portfolio', 'twentytwentyseven' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"16px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--accent-4);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"contrast","fontFamily":"body","style":{"typography":{"fontWeight":"600"}},"fontSize":"medium"} -->
<p class="has-contrast-color has-text-color has-body-font-family has-medium-font-size" style="font-weight:600"><a href="#" style="text-decoration: none; color: inherit;"><?php echo esc_html__( 'Latest Blog Post', 'twentytwentyseven' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"16px"}},"backgroundColor":"accent-1","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group has-accent-1-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"base","fontFamily":"body","style":{"typography":{"fontWeight":"600"}},"fontSize":"medium"} -->
<p class="has-base-color has-text-color has-body-font-family has-medium-font-size" style="font-weight:600"><a href="#" style="text-decoration: none; color: inherit;"><?php echo esc_html__( 'Book a Consultation', 'twentytwentyseven' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"16px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--accent-4);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"contrast","fontFamily":"body","style":{"typography":{"fontWeight":"600"}},"fontSize":"medium"} -->
<p class="has-contrast-color has-text-color has-body-font-family has-medium-font-size" style="font-weight:600"><a href="#" style="text-decoration: none; color: inherit;"><?php echo esc_html__( 'Free WordPress Guide', 'twentytwentyseven' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"16px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--accent-4);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"contrast","fontFamily":"body","style":{"typography":{"fontWeight":"600"}},"fontSize":"medium"} -->
<p class="has-contrast-color has-text-color has-body-font-family has-medium-font-size" style="font-weight:600"><a href="#" style="text-decoration: none; color: inherit;"><?php echo esc_html__( 'Newsletter', 'twentytwentyseven' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"16px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--accent-4);border-width:1px;border-radius:16px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"textColor":"contrast","fontFamily":"body","style":{"typography":{"fontWeight":"600"}},"fontSize":"medium"} -->
<p class="has-contrast-color has-text-color has-body-font-family has-medium-font-size" style="font-weight:600"><a href="#" style="text-decoration: none; color: inherit;"><?php echo esc_html__( 'Shop Merch', 'twentytwentyseven' ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:spacer {"height":"var:preset|spacing|30"} -->
<div style="height:var(--wp--preset--spacing--30)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:social-links {"iconColor":"accent-2","iconColorValue":"#6B6560","size":"has-normal-icon-size","className":"is-style-logos-only","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only">
<!-- wp:social-link {"url":"#","service":"twitter"} /-->
<!-- wp:social-link {"url":"#","service":"instagram"} /-->
<!-- wp:social-link {"url":"#","service":"youtube"} /-->
<!-- wp:social-link {"url":"#","service":"tiktok"} /-->
<!-- wp:social-link {"url":"#","service":"github"} /-->
</ul>
<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
