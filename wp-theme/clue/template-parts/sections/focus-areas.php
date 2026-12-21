<?php
/**
 * Intro text, three linked focus-area tiles, and a note below.
 */

defined( 'ABSPATH' ) || exit;

$clue_areas = array_filter( (array) get_sub_field( 'areas' ), function ( $a ) {
	return ! empty( $a['link']['title'] );
} );
?>
<div class="uk-section uk-section-small">
	<div class="uk-container">
		<div class="uk-text-lead focus-lead"><?php echo wp_kses_post( get_sub_field( 'lead' ) ); ?></div>
		<?php if ( $clue_areas ) : ?>
			<div class="uk-child-width-1-1 uk-child-width-1-<?php echo (int) min( 3, count( $clue_areas ) ); ?>@s uk-grid-match uk-margin-large focus-areas" uk-grid>
				<?php foreach ( $clue_areas as $clue_a ) : ?>
					<div><a href="<?php echo esc_url( $clue_a['link']['url'] ); ?>" class="focus-area"<?php echo clue_link_attrs( $clue_a['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><h3 class="uk-text-primary border-title short"><?php echo esc_html( $clue_a['link']['title'] ); ?></h3></a></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( get_sub_field( 'note' ) ) : ?>
			<div class="uk-width-3-4@m uk-align-center uk-text-center focus-note"><?php echo wp_kses_post( get_sub_field( 'note' ) ); ?></div>
		<?php endif; ?>
	</div>
</div>
