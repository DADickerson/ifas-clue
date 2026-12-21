<?php
/**
 * Home hero: photo with the stacked title on the right.
 */

defined( 'ABSPATH' ) || exit;

$clue_lines = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_sub_field( 'title' ) ) ), 'strlen' );
?>
<div class="slideshow home-hero">
	<div uk-slideshow="min-height: 420; max-height: 640; ratio: 1920:640">
		<ul class="uk-slideshow-items">
			<li>
				<?php echo clue_img( get_sub_field( 'image' ), array( 'uk-cover' => '', 'loading' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="hero-overlay"></div>
				<div class="uk-container-alt uk-position-cover uk-flex uk-flex-middle uk-flex-right">
					<div class="hero-copy uk-text-right" uk-scrollspy="cls: uk-animation-fade; delay: 300">
						<h1 class="slideshow-title"><?php echo implode( ' ', array_map( function ( $l ) { return '<span>' . esc_html( $l ) . '</span>'; }, $clue_lines ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
						<?php if ( get_sub_field( 'text' ) ) : ?>
							<div class="slideshow-text"><p><?php echo esc_html( get_sub_field( 'text' ) ); ?></p></div>
						<?php endif; ?>
					</div>
				</div>
			</li>
		</ul>
	</div>
</div>
