<?php
/**
 * Topic page body: text and topic links on the left, a Quick Links box on the right (Plants).
 */

defined( 'ABSPATH' ) || exit;

$clue_crumbs = (bool) get_sub_field( 'breadcrumbs' );
$clue_tag    = $clue_crumbs ? 'h1' : 'h2';
$clue_links  = array_filter( (array) get_sub_field( 'links' ), function ( $l ) {
	return ! empty( $l['link']['url'] );
} );
$clue_quick  = array_filter( (array) get_sub_field( 'quick_links' ), function ( $q ) {
	return ! empty( $q['label'] );
} );
?>
<div class="uk-section uk-section-muted">
	<div class="uk-container">
		<div class="uk-grid-large" uk-grid>
			<div class="uk-width-3-5@m">
				<?php echo $clue_crumbs ? clue_breadcrumbs() : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<<?php echo esc_attr( $clue_tag ); ?> class="uk-text-primary page-title border-title full"><?php echo esc_html( get_sub_field( 'heading' ) ? get_sub_field( 'heading' ) : get_the_title() ); ?></<?php echo esc_attr( $clue_tag ); ?>>
				<?php if ( get_sub_field( 'lead' ) ) : ?>
					<p class="uk-text-lead"><?php echo esc_html( get_sub_field( 'lead' ) ); ?></p>
				<?php endif; ?>
				<?php echo wp_kses_post( get_sub_field( 'text' ) ); ?>
				<?php if ( $clue_links ) : ?>
					<ul class="arrow-list uk-text-primary">
						<?php foreach ( $clue_links as $clue_l ) : ?>
							<li><a href="<?php echo esc_url( $clue_l['link']['url'] ); ?>"<?php echo clue_link_attrs( $clue_l['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $clue_l['link']['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<?php if ( $clue_quick ) : ?>
				<div class="uk-width-expand@m">
					<div class="quick-links-box">
						<h2 class="uk-text-primary border-title short uppercase quick-links-heading"><?php echo esc_html( get_sub_field( 'box_heading' ) ? get_sub_field( 'box_heading' ) : __( 'Quick Links', 'clue' ) ); ?></h2>
						<ul class="quick-links">
							<?php foreach ( $clue_quick as $clue_q ) : ?>
								<li>
									<?php if ( ! empty( $clue_q['url'] ) ) : ?>
										<a href="<?php echo esc_url( $clue_q['url'] ); ?>"<?php echo 0 === strpos( $clue_q['url'], home_url() ) ? '' : ' target="_blank" rel="noopener"'; ?>><?php echo esc_html( $clue_q['label'] ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $clue_q['label'] ); ?>
									<?php endif; ?>
									<?php if ( ! empty( $clue_q['children'] ) ) : ?>
										<ul>
											<?php foreach ( $clue_q['children'] as $clue_c ) : ?>
												<?php if ( ! empty( $clue_c['link']['url'] ) ) : ?>
													<li><a href="<?php echo esc_url( $clue_c['link']['url'] ); ?>"<?php echo clue_link_attrs( $clue_c['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $clue_c['link']['title'] ); ?></a></li>
												<?php endif; ?>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php echo clue_img( get_sub_field( 'box_image' ), array( 'alt' => '', 'class' => 'quick-links-img' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
