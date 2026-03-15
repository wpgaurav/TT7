<?php
/**
 * Scroll progress bar block render.
 *
 * @package twentytwentyseven
 */

wp_interactivity_state( 'twentytwentyseven/scroll-progress', array(
	'progressWidth' => '0%',
	'progressValue' => 0,
	'hasScrolled'   => false,
) );
?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'tt7-scroll-progress' ) ); ?>
	data-wp-interactive="twentytwentyseven/scroll-progress"
	data-wp-init="callbacks.updateProgress"
	data-wp-on-window--scroll="callbacks.updateProgress"
	data-wp-class--is-visible="state.hasScrolled"
	data-wp-style--width="state.progressWidth"
	data-wp-bind--aria-valuenow="state.progressValue"
	role="progressbar"
	aria-valuenow="0"
	aria-valuemin="0"
	aria-valuemax="100"
	aria-label="<?php esc_attr_e( 'Reading progress', 'twentytwentyseven' ); ?>"
></div>
