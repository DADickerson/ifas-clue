<?php
/**
 * One-line featured story strip under the home hero.
 */

defined( 'ABSPATH' ) || exit;

$clue_id = (int) get_sub_field( 'story' );
$clue_id = $clue_id && 'publish' === get_post_status( $clue_id ) ? $clue_id : clue_featured_story_id();
if ( ! $clue_id ) {
	return;
}
?>
<div class="uk-section uk-section-default uk-section-xsmall">
	<div class="uk-container">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-auto@m">
				<h2 class="featured-title uk-text-secondary"><?php echo esc_html( get_sub_field( 'heading' ) ? get_sub_field( 'heading' ) : __( 'Featured Stories', 'clue' ) ); ?></h2>
			</div>
			<div class="uk-width-expand@m">
				<p class="uk-text-primary uk-text-large w500 lh3 uk-margin-small"><?php echo esc_html( get_the_title( $clue_id ) ); ?></p>
				<p class="uk-margin-remove"><a href="<?php echo esc_url( get_permalink( $clue_id ) ); ?>" class="uk-button uk-button-text"><?php esc_html_e( 'Read More', 'clue' ); ?><span class="uk-hidden-visually">: <?php echo esc_html( get_the_title( $clue_id ) ); ?></span></a> &nbsp; <a href="<?php echo esc_url( clue_page_link( 'news' ) ); ?>" class="uk-button uk-button-text"><?php esc_html_e( 'All News', 'clue' ); ?></a></p>
			</div>
		</div>
	</div>
</div>
