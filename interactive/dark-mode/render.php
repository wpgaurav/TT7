<?php
/**
 * Dark mode toggle block render.
 *
 * @package twentytwentyseven
 */

wp_interactivity_state( 'twentytwentyseven/dark-mode', array(
	'isDark' => false,
) );
?>
<div
	<?php echo get_block_wrapper_attributes(); ?>
	data-wp-interactive="twentytwentyseven/dark-mode"
	data-wp-init="callbacks.init"
	<?php echo wp_interactivity_data_wp_context( array( 'isDark' => false ) ); ?>
>
	<button
		data-wp-on--click="actions.toggle"
		data-wp-bind--aria-pressed="state.isDark"
		data-wp-text="state.buttonLabel"
		aria-label="<?php esc_attr_e( 'Toggle dark mode', 'twentytwentyseven' ); ?>"
		class="tt7-dark-mode-toggle"
		type="button"
	></button>
</div>
