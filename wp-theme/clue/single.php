<?php
/**
 * News story, with "You Might Also Like" (stories sharing a tag or category).
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$clue_byline = clue_acf_active() ? (string) get_field( 'byline' ) : '';
	$clue_tags   = clue_story_tags();
	$clue_tagids = wp_get_post_tags( get_the_ID(), array( 'fields' => 'ids' ) );
	$clue_related = get_posts( array(
		'post__not_in'        => array( get_the_ID() ),
		'numberposts'         => 2,
		'ignore_sticky_posts' => true,
		'tag__in'             => $clue_tagids ? $clue_tagids : array( 0 ),
	) );
	if ( count( $clue_related ) < 2 ) {
		$clue_related = array_merge( $clue_related, get_posts( array(
			'post__not_in'        => array_merge( array( get_the_ID() ), wp_list_pluck( $clue_related, 'ID' ) ),
			'numberposts'         => 2 - count( $clue_related ),
			'ignore_sticky_posts' => true,
		) ) );
	}
	?>
	<div class="uk-section">
		<div class="uk-container uk-container-small">
			<?php echo clue_breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<article <?php post_class( 'story-article' ); ?>>
				<h1 class="uk-text-primary story-title"><?php the_title(); ?></h1>
				<p class="story-byline"><?php echo $clue_byline ? esc_html( $clue_byline ) . ' &middot; ' : ''; ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'class' => 'story-hero-img', 'loading' => false ) ); ?>
				<?php endif; ?>

				<?php the_content(); ?>

				<?php if ( $clue_tags ) : ?>
					<p class="news-tags"><?php echo esc_html( $clue_tags ); ?></p>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( clue_page_link( 'news' ) ); ?>" class="uk-button uk-button-primary">&larr; <?php esc_html_e( 'Back to News', 'clue' ); ?></a></p>
			</article>
		</div>
	</div>

	<div class="uk-section uk-section-default uk-section-small border-top primary">
		<div class="uk-container">
			<div class="uk-text-center">
				<h2 class="uk-text-primary callout-title"><?php esc_html_e( 'Subscribe to More News', 'clue' ); ?></h2>
				<div><a href="https://blogs.ifas.ufl.edu/clue/" target="_blank" rel="noopener" class="uk-button uk-button-primary"><?php esc_html_e( 'Visit the CLUE Blog', 'clue' ); ?></a></div>
			</div>
		</div>
	</div>

	<?php if ( $clue_related ) : ?>
		<div class="uk-section uk-section-muted border-top primary">
			<div class="uk-container">
				<h2 class="uk-text-primary uppercase border-title full related-heading"><?php esc_html_e( 'You Might Also Like', 'clue' ); ?></h2>
				<div class="uk-child-width-1-1 uk-child-width-1-2@m uk-grid-match uk-margin-medium-top" uk-grid>
					<?php foreach ( $clue_related as $clue_r ) : ?>
						<div>
							<a href="<?php echo esc_url( get_permalink( $clue_r ) ); ?>" class="related">
								<?php echo get_the_post_thumbnail( $clue_r, 'medium', array( 'alt' => '' ) ); ?>
								<div><p><?php echo esc_html( get_the_title( $clue_r ) ); ?></p><span class="related-more"><?php esc_html_e( 'Read more', 'clue' ); ?></span></div>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
