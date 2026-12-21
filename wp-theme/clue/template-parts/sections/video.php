<?php
/**
 * Blue band: text on the left, YouTube video on the right ("CLUE Grants").
 * The video loads from youtube-nocookie.com, and only when the visitor scrolls near it.
 */

defined( 'ABSPATH' ) || exit;

$clue_embed = '';
$clue_raw   = (string) get_sub_field( 'video', false, false );
if ( preg_match( '~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $clue_raw, $clue_m ) ) {
	$clue_embed = 'https://www.youtube-nocookie.com/embed/' . $clue_m[1] . '?rel=0&modestbranding=1&playsinline=1';
}
?>
<div class="uk-section uk-section-primary video-section">
	<div class="uk-container-alt">
		<div class="uk-flex-middle" uk-grid>
			<?php if ( $clue_embed ) : ?>
				<div class="uk-width-1-1 uk-width-expand@m">
					<div class="embed-container">
						<iframe src="<?php echo esc_url( $clue_embed ); ?>" title="<?php echo esc_attr( get_sub_field( 'heading' ) ? get_sub_field( 'heading' ) : __( 'Video', 'clue' ) ); ?>" width="1920" height="1080" allowfullscreen loading="lazy"></iframe>
					</div>
				</div>
			<?php endif; ?>
			<div class="uk-width-1-1 uk-width-2-5@m uk-flex-first@m">
				<h2 class="border-title full"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p class="uk-text-large"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
				<?php echo clue_buttons( get_sub_field( 'buttons' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</div>
</div>
