<?php
/**
 * Faculty Spotlight: up to two chosen faculty members with photo, title and summary.
 */

defined( 'ABSPATH' ) || exit;

$clue_people = array_filter( array_map( 'get_post', array_map( 'intval', (array) get_sub_field( 'people' ) ) ), function ( $p ) {
	return $p && 'publish' === $p->post_status;
} );
if ( ! $clue_people ) {
	return;
}
?>
<div class="uk-section uk-section-default">
	<div class="uk-container-alt">
		<div class="uk-text-center">
			<h2 class="uk-text-primary border-title primary full"><?php echo esc_html( get_sub_field( 'heading' ) ? get_sub_field( 'heading' ) : __( 'Faculty Spotlight', 'clue' ) ); ?></h2>
		</div>
		<div class="uk-child-width-1-1 uk-child-width-1-2@l uk-grid-large uk-margin-medium-top spotlight-grid" uk-grid>
			<?php foreach ( $clue_people as $clue_p ) : ?>
				<?php
				$clue_url  = clue_faculty_url( $clue_p );
				$clue_href = $clue_url ? $clue_url : clue_page_link( 'faculty' );
				$clue_sum  = (string) get_post_meta( $clue_p->ID, 'summary', true );
				?>
				<div>
					<a href="<?php echo esc_url( $clue_href ); ?>" class="spotlight">
						<div class="spotlight-img"><?php echo get_the_post_thumbnail( $clue_p, 'clue-portrait', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></div>
						<div class="spotlight-body">
							<h3 class="uk-card-title"><?php echo esc_html( get_the_title( $clue_p ) ); ?></h3>
							<p class="spotlight-role"><?php echo esc_html( clue_faculty_title( $clue_p ) ); ?></p>
							<?php if ( $clue_sum ) : ?>
								<p><?php echo esc_html( wp_trim_words( $clue_sum, 32 ) ); ?></p>
							<?php endif; ?>
							<span class="spotlight-link"><?php echo esc_html( $clue_url ? __( 'View profile', 'clue' ) : __( 'Meet our faculty', 'clue' ) ); ?> <span uk-icon="icon: arrow-right"></span></span>
						</div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
