<?php
/**
 * Search modal block render.
 *
 * @package twentytwentyseven
 */

wp_interactivity_state( 'twentytwentyseven/search-modal', array(
	'isOpen'      => false,
	'searchQuery' => '',
) );
?>
<div
	<?php echo get_block_wrapper_attributes( array( 'class' => 'tt7-search-modal' ) ); ?>
	data-wp-interactive="twentytwentyseven/search-modal"
>
	<button
		data-wp-on--click="actions.open"
		data-wp-bind--aria-expanded="state.isOpen"
		aria-haspopup="dialog"
		aria-label="<?php esc_attr_e( 'Open search', 'twentytwentyseven' ); ?>"
		class="tt7-search-modal__trigger"
		type="button"
	>
		<span class="tt7-search-modal__trigger-icon" aria-hidden="true">
			<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
				<circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.75"/>
				<path d="M16 16L21 21" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
			</svg>
		</span>
		<span class="screen-reader-text"><?php esc_html_e( 'Search', 'twentytwentyseven' ); ?></span>
	</button>

	<div
		class="tt7-search-modal__overlay"
		data-wp-class--is-open="state.isOpen"
		data-wp-on--click="actions.close"
		data-wp-on-document--keydown="callbacks.handleKeydown"
		role="dialog"
		aria-modal="true"
		aria-label="<?php esc_attr_e( 'Search', 'twentytwentyseven' ); ?>"
		data-wp-bind--hidden="!state.isOpen"
		hidden
	>
		<div
			class="tt7-search-modal__content"
			data-wp-on--click="actions.stopPropagation"
		>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="tt7-search-input" class="screen-reader-text">
					<?php esc_html_e( 'Search for:', 'twentytwentyseven' ); ?>
				</label>
				<input
					id="tt7-search-input"
					class="tt7-search-modal__input"
					type="search"
					name="s"
					placeholder="<?php esc_attr_e( 'Search...', 'twentytwentyseven' ); ?>"
				/>
				<button type="submit" class="tt7-search-modal__submit">
					<?php esc_html_e( 'Search', 'twentytwentyseven' ); ?>
				</button>
			</form>
			<button
				data-wp-on--click="actions.close"
				class="tt7-search-modal__close"
				type="button"
				aria-label="<?php esc_attr_e( 'Close search', 'twentytwentyseven' ); ?>"
			>
				<span class="tt7-search-modal__close-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M6 6L18 18" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
						<path d="M18 6L6 18" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
					</svg>
				</span>
			</button>
		</div>
	</div>
</div>
