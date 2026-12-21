<?php
/**
 * Text beside two overlapping photos (About: urban programs; Supporting Research).
 */

defined( 'ABSPATH' ) || exit;

$clue_right = 'right' === get_sub_field( 'side' );
$clue_muted = (bool) get_sub_field( 'muted' );
$clue_back  = get_sub_field( 'photo_back' );
$clue_front = get_sub_field( 'photo_front' );
?>
<div class="uk-section uk-section-small<?php echo $clue_muted ? ' uk-section-muted' : ''; ?>">
	<div class="uk-container">
		<div class="uk-grid-large<?php echo $clue_right ? ' research-grid' : ''; ?>" uk-grid>
			<div class="uk-width-1-2@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?>
					<h2 class="uk-text-primary uppercase border-title full research-title"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php endif; ?>
				<?php echo wp_kses_post( get_sub_field( 'text' ) ); ?>
				<?php echo clue_buttons( get_sub_field( 'buttons' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<?php if ( $clue_back || $clue_front ) : ?>
				<div class="uk-width-expand@m<?php echo $clue_right ? '' : ' uk-flex-first@m'; ?>">
					<div class="photo-stack<?php echo $clue_right ? ' photo-stack-right research-photos' : ''; ?>">
						<?php echo clue_img( $clue_back, array( 'class' => 'photo-stack-back' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php echo clue_img( $clue_front, array( 'class' => 'photo-stack-front' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
