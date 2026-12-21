<?php
/**
 * Program cards (Agriculture, Horticulture, Community & Environment).
 */

defined( 'ABSPATH' ) || exit;

$clue_cards = array_filter( (array) get_sub_field( 'cards' ) );
if ( ! $clue_cards ) {
	return;
}
?>
<div class="uk-section uk-section-muted border-top border-bottom primary">
	<div class="uk-container-alt">
		<div class="uk-child-width-1-1 uk-child-width-1-3@s uk-flex-center uk-grid-match program-grid" uk-grid uk-height-match="target: > div > .program-card h3; row: true">
			<?php foreach ( $clue_cards as $clue_card ) : ?>
				<div>
					<div class="card program-card uk-card uk-card-default">
						<?php if ( ! empty( $clue_card['image'] ) ) : ?>
							<div class="uk-card-media-top uk-cover-container image-border">
								<canvas width="600" height="400"></canvas>
								<?php echo clue_img( $clue_card['image'], array( 'uk-cover' => '' ), 'clue-card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</div>
						<?php endif; ?>
						<div class="uk-card-body">
							<h3 class="uk-text-primary border-title short"><?php echo esc_html( $clue_card['title'] ); ?></h3>
							<?php if ( ! empty( $clue_card['text'] ) ) : ?>
								<p><?php echo esc_html( $clue_card['text'] ); ?></p>
							<?php endif; ?>
							<?php echo clue_buttons( isset( $clue_card['buttons'] ) ? $clue_card['buttons'] : array(), 'div' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
