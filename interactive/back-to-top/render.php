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
	data-wp-init="callbacks.checkVisibility"
	data-wp-on-window--scroll="callbacks.checkVisibility"
	data-wp-class--is-visible="state.showButton"
>
	<button
		data-wp-on--click="actions.scrollToTop"
		data-wp-bind--aria-hidden="!state.showButton"
		aria-label="<?php esc_attr_e( 'Back to top', 'twentytwentyseven' ); ?>"
		class="tt7-back-to-top__button"
		type="button"
	>
		<span class="tt7-back-to-top__icon" aria-hidden="true">
			<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M12 19V5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
				<path d="M6.75 10.25L12 5L17.25 10.25" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</span>
	</button>
</div>
