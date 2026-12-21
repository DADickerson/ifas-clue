<?php
/**
 * Centered title and button ("Support CLUE — Make a Gift").
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-section-small border-top primary">
	<div class="uk-container">
		<div class="uk-text-center">
			<h2 class="uk-text-primary callout-title"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h2>
			<div><?php echo clue_link( get_sub_field( 'button' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</div>
</div>
