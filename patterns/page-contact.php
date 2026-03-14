<?php
/**
 * Title: Contact page
 * Slug: twentytwentyseven/page-contact
 * Categories: page
 * Keywords: contact, form, page
 * Post Types: page
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"base"} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"600px"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"accent-1","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}}} -->
<p class="has-text-align-center has-accent-1-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php echo esc_html__( 'Get in Touch', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":"clamp(2rem, 4vw, 3rem)","fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"contrast","fontFamily":"heading"} -->
<h1 class="wp-block-heading has-text-align-center has-contrast-color has-text-color has-heading-font-family" style="font-size:clamp(2rem, 4vw, 3rem);font-weight:700;letter-spacing:-0.02em"><?php echo esc_html__( 'We Would Love to Hear From You', 'twentytwentyseven' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-text-align-center has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'Have a question, suggestion, or just want to say hello? Drop us a message and we will get back to you as soon as possible.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"16px"}},"backgroundColor":"accent-5","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-accent-5-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
<!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"large"} -->
<h3 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-large-font-size" style="font-weight:700"><?php echo esc_html__( 'Send Us a Message', 'twentytwentyseven' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"small","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-small-font-size"><?php echo esc_html__( 'Fill out the form below and we will respond within 24 hours.', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"contrast","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-contrast-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Name', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"label":"","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Your full name', 'twentytwentyseven' ); ?>","buttonPosition":"no-button","style":{"border":{"radius":"12px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base"} /-->
<!-- wp:paragraph {"textColor":"contrast","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-contrast-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Email', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"label":"","showLabel":false,"placeholder":"<?php echo esc_attr__( 'your@email.com', 'twentytwentyseven' ); ?>","buttonPosition":"no-button","style":{"border":{"radius":"12px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base"} /-->
<!-- wp:paragraph {"textColor":"contrast","fontSize":"small","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<p class="has-contrast-color has-text-color has-body-font-family has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'Message', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"accent-3","fontSize":"small","fontFamily":"body","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|50","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}},"border":{"radius":"12px","width":"1px","color":"var:preset|color|accent-4"}},"backgroundColor":"base"} -->
<p class="has-accent-3-color has-text-color has-body-font-family has-small-font-size has-base-background-color has-background has-border-color" style="border-color:var(--wp--preset--color--accent-4);border-width:1px;border-radius:12px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--20)"><?php echo esc_html__( 'Type your message here...', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"width":100,"backgroundColor":"accent-1","textColor":"base","style":{"border":{"radius":"100px"},"typography":{"fontWeight":"600"}},"fontFamily":"body"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100" style="font-weight:600"><a class="wp-block-button__link has-accent-1-background-color has-base-color has-text-color has-background wp-element-button" style="border-radius:100px"><?php echo esc_html__( 'Send Message', 'twentytwentyseven' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":4,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} -->
<h4 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Email', 'twentytwentyseven' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( 'hello@example.com', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":4,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} -->
<h4 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Phone', 'twentytwentyseven' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( '+1 (555) 123-4567', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":4,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} -->
<h4 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Location', 'twentytwentyseven' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"accent-2","fontSize":"medium","fontFamily":"body"} -->
<p class="has-accent-2-color has-text-color has-body-font-family has-medium-font-size"><?php echo esc_html__( '123 Design Street, Creative District, San Francisco, CA 94102', 'twentytwentyseven' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":4,"style":{"typography":{"fontWeight":"700"}},"textColor":"contrast","fontFamily":"heading","fontSize":"medium"} -->
<h4 class="wp-block-heading has-contrast-color has-text-color has-heading-font-family has-medium-font-size" style="font-weight:700"><?php echo esc_html__( 'Follow Us', 'twentytwentyseven' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:social-links {"iconColor":"accent-1","iconColorValue":"#C05621","size":"has-normal-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only">
<!-- wp:social-link {"url":"#","service":"twitter"} /-->
<!-- wp:social-link {"url":"#","service":"instagram"} /-->
<!-- wp:social-link {"url":"#","service":"linkedin"} /-->
<!-- wp:social-link {"url":"#","service":"github"} /-->
</ul>
<!-- /wp:social-links -->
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
