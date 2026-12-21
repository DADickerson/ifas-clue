<?php
/**
 * Faculty card: round photo, Profile (or Contact) button, name and title. $args['person'].
 */

defined( 'ABSPATH' ) || exit;

$clue_p = isset( $args['person'] ) ? $args['person'] : null;
if ( ! $clue_p ) {
	return;
}
$clue_name  = get_the_title( $clue_p );
$clue_url   = clue_faculty_url( $clue_p );
$clue_email = (string) get_post_meta( $clue_p->ID, 'email', true );
?>
<div class="faculty-card">
	<div class="faculty-card-top">
		<span class="faculty-photo">
			<?php if ( has_post_thumbnail( $clue_p ) ) : ?>
				<?php echo get_the_post_thumbnail( $clue_p, 'clue-portrait', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<span class="faculty-photo-ph"><span uk-icon="icon: user; ratio: 2.2"></span></span>
			<?php endif; ?>
		</span>
		<?php if ( $clue_url ) : ?>
			<a href="<?php echo esc_url( $clue_url ); ?>" class="faculty-contact"><?php esc_html_e( 'Profile', 'clue' ); ?><span class="uk-hidden-visually">: <?php echo esc_html( $clue_name ); ?></span></a>
		<?php elseif ( $clue_email ) : ?>
			<a href="mailto:<?php echo esc_attr( antispambot( $clue_email ) ); ?>" class="faculty-contact"><?php esc_html_e( 'Contact', 'clue' ); ?><span class="uk-hidden-visually"> <?php echo esc_html( $clue_name ); ?></span></a>
		<?php endif; ?>
	</div>
	<h3 class="border-title full uk-text-primary"><?php echo esc_html( $clue_name ); ?></h3>
	<p><?php echo esc_html( clue_faculty_title( $clue_p ) ); ?></p>
</div>
