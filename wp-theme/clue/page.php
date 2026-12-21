<?php
/**
 * Pages are built from ACF sections. A page without sections shows its title and content.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ! clue_render_sections() ) :
		?>
		<div class="uk-section">
			<div class="uk-container uk-container-small">
				<?php echo clue_breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h1 class="uk-text-primary page-title border-title full"><?php the_title(); ?></h1>
				<div class="story-article"><?php the_content(); ?></div>
			</div>
		</div>
		<?php
	endif;
endwhile;

get_footer();
