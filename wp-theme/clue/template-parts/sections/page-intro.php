<?php
/**
 * Grey band with breadcrumbs, the page title and a lead paragraph (Contact).
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-muted">
	<div class="uk-container">
		<?php echo clue_breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<h1 class="uk-text-primary page-title border-title full"><?php echo esc_html( get_sub_field( 'heading' ) ? get_sub_field( 'heading' ) : get_the_title() ); ?></h1>
		<?php if ( get_sub_field( 'lead' ) ) : ?>
			<p class="uk-text-lead uk-width-4-5@m"><?php echo esc_html( get_sub_field( 'lead' ) ); ?></p>
		<?php endif; ?>
	</div>
</div>
