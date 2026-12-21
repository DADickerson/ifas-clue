<?php
/**
 * Grid of faculty cards from one Faculty Group.
 */

defined( 'ABSPATH' ) || exit;

$clue_people = clue_faculty( (int) get_sub_field( 'group' ) );
$clue_crumbs = (bool) get_sub_field( 'breadcrumbs' );
$clue_tag    = $clue_crumbs ? 'h1' : 'h2';
if ( ! $clue_people && ! $clue_crumbs ) {
	return;
}
?>
<div class="uk-section<?php echo $clue_crumbs ? ' uk-section-small' : ''; ?>">
	<div class="uk-container">
		<?php echo $clue_crumbs ? clue_breadcrumbs() : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?>
			<<?php echo esc_attr( $clue_tag ); ?> class="uk-text-primary page-title border-title long"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></<?php echo esc_attr( $clue_tag ); ?>>
		<?php endif; ?>
		<?php if ( $clue_people ) : ?>
			<ul class="uk-child-width-1-1 uk-child-width-1-3@s uk-grid-match faculty-grid" uk-grid uk-height-match="target: > li > .faculty-card h3; row: true">
				<?php foreach ( $clue_people as $clue_p ) : ?>
					<li><?php get_template_part( 'template-parts/components/faculty-card', null, array( 'person' => $clue_p ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</div>
