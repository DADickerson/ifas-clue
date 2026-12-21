<?php
/**
 * Footer: UF signature, social links, contact column, menu link columns.
 */

defined( 'ABSPATH' ) || exit;

$clue_cols   = clue_menu_tree( 'footer' );
$clue_flogo  = clue_opt( 'footer_logo' );
$clue_social = array_filter( (array) clue_opt( 'social', array() ), function ( $s ) {
	return ! empty( $s['url'] );
} );
$clue_names  = array( 'twitter' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube' );
?>
</main>

<footer class="footer uk-section uk-section-primary uk-section-small">
	<div class="uk-container-alt">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-1 uk-width-1-3@m uk-text-center uk-text-left@m">
				<a href="https://www.ufl.edu/" target="_blank" rel="noopener" title="<?php esc_attr_e( 'University of Florida', 'clue' ); ?>">
					<?php
					if ( $clue_flogo ) {
						echo clue_img( $clue_flogo, array( 'class' => 'logo', 'alt' => __( 'University of Florida', 'clue' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					} else {
						printf( '<img src="%s" class="logo" alt="%s" loading="lazy">', esc_url( clue_asset( 'images/uf-sig.png' ) ), esc_attr__( 'University of Florida', 'clue' ) );
					}
					?>
				</a>
			</div>
			<?php if ( $clue_social ) : ?>
				<div class="uk-width-1-1 uk-width-expand@m">
					<ul class="footer-social">
						<?php foreach ( $clue_social as $clue_s ) : ?>
							<?php $clue_net = isset( $clue_names[ $clue_s['network'] ] ) ? $clue_s['network'] : 'twitter'; ?>
							<li><a href="<?php echo esc_url( $clue_s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: network */ __( 'CLUE on %s', 'clue' ), $clue_names[ $clue_net ] ) ); ?>"><span uk-icon="icon: <?php echo esc_attr( $clue_net ); ?>; ratio: 1.1"></span></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>

		<div class="uk-child-width-1-2 uk-child-width-1-4@m uk-text-light footer-cols" uk-grid>
			<?php if ( clue_opt( 'contact' ) ) : ?>
				<div>
					<h2 class="border-title short footer-heading"><?php echo esc_html( clue_opt( 'contact_heading', __( 'Contact', 'clue' ) ) ); ?></h2>
					<?php echo wp_kses_post( clue_opt( 'contact' ) ); ?>
				</div>
			<?php endif; ?>
			<?php foreach ( $clue_cols as $clue_col ) : ?>
				<div>
					<h2 class="border-title short footer-heading"><?php echo esc_html( $clue_col->title ); ?></h2>
					<?php if ( $clue_col->children ) : ?>
						<ul class="uk-list">
							<?php foreach ( $clue_col->children as $clue_link ) : ?>
								<li><?php echo clue_menu_link( $clue_link ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<p class="footer-copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( clue_opt( 'copyright', __( 'University of Florida, UF/IFAS Center for Land Use Efficiency. An Equal Opportunity Institution.', 'clue' ) ) ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
