<?php
/**
 * Page intro: heading, lead and text beside a centered image with a link (About CLUE).
 */

defined( 'ABSPATH' ) || exit;

$clue_crumbs = (bool) get_sub_field( 'breadcrumbs' );
$clue_tag    = $clue_crumbs ? 'h1' : 'h2';
?>
<div class="uk-section uk-section-small">
	<div class="uk-container">
		<div class="eff-section">
			<?php echo $clue_crumbs ? clue_breadcrumbs() : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( get_sub_field( 'heading' ) ) : ?>
				<<?php echo esc_attr( $clue_tag ); ?> class="uk-text-primary page-title border-title full"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></<?php echo esc_attr( $clue_tag ); ?>>
			<?php endif; ?>
			<div class="uk-flex-middle" uk-grid>
				<div class="uk-width-1-2@m">
					<?php if ( get_sub_field( 'lead' ) ) : ?>
						<p class="uk-text-lead"><?php echo esc_html( get_sub_field( 'lead' ) ); ?></p>
					<?php endif; ?>
					<?php echo wp_kses_post( get_sub_field( 'text' ) ); ?>
				</div>
				<div class="uk-width-expand@m">
					<div class="uk-text-center">
						<?php echo clue_img( get_sub_field( 'side_image' ), array( 'class' => 'uk-margin-bottom' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php if ( get_sub_field( 'side_link' ) ) : ?>
							<p><?php echo clue_link( get_sub_field( 'side_link' ), 'featured-title uk-text-secondary report-link' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
