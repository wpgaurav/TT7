<?php
/**
 * Twenty Twenty-Seven functions and definitions.
 *
 * @package twentytwentyseven
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register block styles.
 */
function twentytwentyseven_register_block_styles() {
	register_block_style( 'core/list', array(
		'name'  => 'checkmark',
		'label' => __( 'Checkmark', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/list', array(
		'name'  => 'arrow',
		'label' => __( 'Arrow', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/quote', array(
		'name'  => 'plain',
		'label' => __( 'Plain', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/separator', array(
		'name'  => 'wide',
		'label' => __( 'Wide', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/button', array(
		'name'  => 'outline',
		'label' => __( 'Outline', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/button', array(
		'name'  => 'ghost',
		'label' => __( 'Ghost', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/image', array(
		'name'  => 'rounded',
		'label' => __( 'Rounded', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/image', array(
		'name'  => 'shadow',
		'label' => __( 'Shadow', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/group', array(
		'name'  => 'card',
		'label' => __( 'Card', 'twentytwentyseven' ),
	) );

	register_block_style( 'core/group', array(
		'name'  => 'glass',
		'label' => __( 'Glass', 'twentytwentyseven' ),
	) );
}
add_action( 'init', 'twentytwentyseven_register_block_styles' );

/**
 * Enqueue block-specific styles.
 */
function twentytwentyseven_enqueue_block_styles() {
	$block_styles = array(
		array( 'block' => 'core/list',      'style' => 'list-checkmark' ),
		array( 'block' => 'core/list',      'style' => 'list-arrow' ),
		array( 'block' => 'core/quote',     'style' => 'quote-plain' ),
		array( 'block' => 'core/separator', 'style' => 'separator-wide' ),
		array( 'block' => 'core/button',    'style' => 'button-outline' ),
		array( 'block' => 'core/button',    'style' => 'button-ghost' ),
		array( 'block' => 'core/image',     'style' => 'image-rounded' ),
		array( 'block' => 'core/image',     'style' => 'image-shadow' ),
		array( 'block' => 'core/group',     'style' => 'card' ),
		array( 'block' => 'core/group',     'style' => 'glass' ),
	);

	foreach ( $block_styles as $block_style ) {
		$block = $block_style['block'];
		$style = $block_style['style'];
		$args  = array(
			'handle' => "twentytwentyseven-{$style}",
			'src'    => get_theme_file_uri( "assets/css/{$style}.css" ),
			'path'   => get_theme_file_path( "assets/css/{$style}.css" ),
		);
		wp_enqueue_block_style( $block, $args );
	}
}
add_action( 'after_setup_theme', 'twentytwentyseven_enqueue_block_styles' );

/**
 * Register block pattern categories.
 */
function twentytwentyseven_register_pattern_categories() {
	register_block_pattern_category( 'twentytwentyseven-pages', array(
		'label' => __( 'Pages', 'twentytwentyseven' ),
	) );

	register_block_pattern_category( 'twentytwentyseven-formats', array(
		'label' => __( 'Post Formats', 'twentytwentyseven' ),
	) );
}
add_action( 'init', 'twentytwentyseven_register_pattern_categories' );

/**
 * Register custom block bindings source for post format.
 */
function twentytwentyseven_register_block_bindings() {
	register_block_bindings_source( 'twentytwentyseven/format', array(
		'label'              => __( 'Post Format', 'twentytwentyseven' ),
		'get_value_callback' => 'twentytwentyseven_format_binding_callback',
		'uses_context'       => array( 'postId', 'postType' ),
	) );
}
add_action( 'init', 'twentytwentyseven_register_block_bindings' );

/**
 * Callback for the post format block binding.
 *
 * @param array    $source_args Source arguments.
 * @param WP_Block $block_instance The block instance.
 * @return string The post format label.
 */
function twentytwentyseven_format_binding_callback( $source_args, $block_instance ) {
	$post_id = $block_instance->context['postId'] ?? get_the_ID();
	if ( ! $post_id ) {
		return '';
	}

	$format = get_post_format( $post_id );
	if ( ! $format ) {
		return __( 'Standard', 'twentytwentyseven' );
	}

	return get_post_format_string( $format );
}

/**
 * Register interactive blocks.
 */
function twentytwentyseven_register_interactive_blocks() {
	$blocks = array(
		'dark-mode',
		'scroll-progress',
		'search-modal',
		'back-to-top',
		'reading-progress',
	);

	foreach ( $blocks as $block ) {
		$block_path = get_theme_file_path( "interactive/{$block}" );
		if ( file_exists( $block_path ) ) {
			register_block_type( $block_path );
		}
	}
}
add_action( 'init', 'twentytwentyseven_register_interactive_blocks' );
