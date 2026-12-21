<?php
/**
 * Photo band with a heading at the bottom ("Our Mission").
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-background-cover uk-height-medium uk-light uk-flex uk-flex-bottom" style="background-image:url('<?php echo esc_url( clue_img_url( get_sub_field( 'image' ) ) ); ?>');">
	<div class="uk-width-1-1">
		<div class="uk-container">
			<div class="uk-padding uk-padding-remove-bottom">
				<h2 class="border-title short"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
			</div>
		</div>
	</div>
</div>
