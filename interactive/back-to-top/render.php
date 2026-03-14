<?php
/**
 * Back to top button block render.
 *
 * @package twentytwentyseven
 */

wp_interactivity_state( 'twentytwentyseven/back-to-top', array(
	'showButton' => false,
) );
?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'tt7-back-to-top' ) ); ?>
	data-wp-interactive="twentytwentyseven/back-to-top"
	data-wp-on-window--scroll="callbacks.checkVisibility"
	data-wp-class--is-visible="state.showButton"
>
	<button
		data-wp-on--click="actions.scrollToTop"
		data-wp-bind--aria-hidden="!state.showButton"
		aria-label="<?php esc_attr_e( 'Back to top', 'twentytwentyseven' ); ?>"
		class="tt7-back-to-top__button"
		type="button"
	>&uarr;</button>
</div>
