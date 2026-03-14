<?php
/**
 * Reading progress block render.
 *
 * @package twentytwentyseven
 */

$content    = get_the_content();
$word_count = str_word_count( wp_strip_all_tags( $content ) );
$read_time  = max( 1, (int) ceil( $word_count / 200 ) );

wp_interactivity_state( 'twentytwentyseven/reading-progress', array(
	'readTimeLabel' => sprintf(
		/* translators: %d: Estimated reading time in minutes. */
		_n( '%d min read', '%d min read', $read_time, 'twentytwentyseven' ),
		$read_time
	),
) );
?>
<span
	<?php echo get_block_wrapper_attributes( array( 'class' => 'tt7-reading-progress' ) ); ?>
	data-wp-interactive="twentytwentyseven/reading-progress"
	data-wp-text="state.readTimeLabel"
	data-wp-init="callbacks.calculateReadTime"
><?php
	printf(
		/* translators: %d: Estimated reading time in minutes. */
		esc_html( _n( '%d min read', '%d min read', $read_time, 'twentytwentyseven' ) ),
		(int) $read_time
	);
?></span>
