<?php
/**
 * Photo banner with a boxed title (News Center).
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="news-hero uk-background-cover" style="background-image:url('<?php echo esc_url( clue_img_url( get_sub_field( 'image' ) ) ); ?>');">
	<div class="uk-container-alt">
		<h1 class="background-title"><span><?php echo esc_html( get_sub_field( 'title' ) ? get_sub_field( 'title' ) : get_the_title() ); ?></span></h1>
	</div>
</div>
