<?php
/**
 * Grey band with a heading and one button ("Interested in becoming an affiliate faculty member?").
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-muted border-top primary">
	<div class="uk-container uk-text-center">
		<h2 class="uk-text-primary uppercase"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
		<p><?php echo clue_link( get_sub_field( 'button' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
	</div>
</div>
