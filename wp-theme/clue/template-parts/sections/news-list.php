<?php
/**
 * News Center list: story cards from Posts (newest first, with pages) and a sidebar with a
 * search box, stories marked "Stick to the top", and extra links.
 */

defined( 'ABSPATH' ) || exit;

$clue_per   = max( 1, (int) ( get_sub_field( 'count' ) ? get_sub_field( 'count' ) : 6 ) );
$clue_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$clue_q     = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $clue_per,
	'paged'               => $clue_paged,
	'ignore_sticky_posts' => true,
) );
$clue_sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
$clue_side   = $clue_sticky ? get_posts( array( 'post__in' => $clue_sticky, 'numberposts' => 3, 'ignore_sticky_posts' => true ) ) : array();
$clue_links  = array_filter( (array) get_sub_field( 'sidebar_links' ), function ( $l ) {
	return ! empty( $l['link']['url'] );
} );
?>
<div class="uk-section">
	<div class="uk-container">
		<?php echo clue_breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="uk-grid-large" uk-grid>
			<div class="uk-width-2-3@m">
				<?php if ( $clue_q->have_posts() ) : ?>
					<?php
					while ( $clue_q->have_posts() ) :
						$clue_q->the_post();
						$clue_tags = clue_story_tags();
						?>
						<article class="news-card">
							<a href="<?php the_permalink(); ?>" class="news-card-img" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'clue-card', array( 'alt' => '' ) ); ?></a>
							<div class="news-card-body">
								<h2 class="uk-text-primary border-title full news-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<?php if ( $clue_tags ) : ?>
									<p class="news-tags"><?php echo esc_html( $clue_tags ); ?></p>
								<?php endif; ?>
								<a href="<?php the_permalink(); ?>" class="uk-button uk-button-text"><?php esc_html_e( 'Read More', 'clue' ); ?><span class="uk-hidden-visually">: <?php the_title(); ?></span></a>
							</div>
						</article>
					<?php endwhile; ?>
					<?php
					$clue_pages = paginate_links( array(
						'total'     => $clue_q->max_num_pages,
						'current'   => $clue_paged,
						'type'      => 'list',
						'prev_text' => __( '&larr; Newer', 'clue' ),
						'next_text' => __( 'Older &rarr;', 'clue' ),
					) );
					if ( $clue_pages ) {
						echo '<nav class="news-pagination" aria-label="' . esc_attr__( 'More stories', 'clue' ) . '">' . wp_kses_post( $clue_pages ) . '</nav>';
					}
					wp_reset_postdata();
					?>
				<?php else : ?>
					<p><?php esc_html_e( 'No stories yet — check back soon.', 'clue' ); ?></p>
				<?php endif; ?>
			</div>

			<aside class="uk-width-1-3@m" aria-label="<?php esc_attr_e( 'News sidebar', 'clue' ); ?>">
				<div class="sidebar-box">
					<label class="sidebar-label uk-display-block" for="news-search"><?php esc_html_e( 'Search for a specific topic', 'clue' ); ?></label>
					<form class="search-form2" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<input id="news-search" class="uk-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Search', 'clue' ); ?>">
						<button type="submit"><?php esc_html_e( 'Go', 'clue' ); ?></button>
					</form>
				</div>
				<?php if ( $clue_side || $clue_links ) : ?>
					<h2 class="sidebar-label"><?php esc_html_e( 'Featured articles', 'clue' ); ?></h2>
					<?php foreach ( $clue_side as $clue_s ) : ?>
						<a href="<?php echo esc_url( get_permalink( $clue_s ) ); ?>" class="sidebar-story">
							<h3 class="uk-text-primary"><?php echo esc_html( get_the_title( $clue_s ) ); ?></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $clue_s ), 18 ) ); ?></p>
						</a>
					<?php endforeach; ?>
					<?php foreach ( $clue_links as $clue_l ) : ?>
						<a href="<?php echo esc_url( $clue_l['link']['url'] ); ?>" class="sidebar-story"<?php echo clue_link_attrs( $clue_l['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
							<h3 class="uk-text-primary"><?php echo esc_html( $clue_l['link']['title'] ); ?></h3>
							<?php if ( ! empty( $clue_l['text'] ) ) : ?>
								<p><?php echo esc_html( $clue_l['text'] ); ?></p>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</aside>
		</div>
	</div>
</div>
