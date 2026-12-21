<?php
/**
 * Search results, tag and category lists, and the fallback for anything without a template.
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search words */
	$clue_title = sprintf( __( 'Results for “%s”', 'clue' ), get_search_query() );
} elseif ( is_404() ) {
	$clue_title = __( 'Page not found', 'clue' );
} else {
	$clue_title = wp_strip_all_tags( get_the_archive_title() );
}
$clue_types = array( 'post' => __( 'News', 'clue' ), 'page' => __( 'Page', 'clue' ), 'faculty' => __( 'Faculty', 'clue' ) );
?>
<div class="uk-section">
	<div class="uk-container uk-container-small">
		<?php echo clue_breadcrumbs( $clue_title ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<h1 class="uk-text-primary page-title border-title full"><?php echo esc_html( $clue_title ); ?></h1>

		<?php if ( is_search() || is_404() ) : ?>
			<label class="sidebar-label uk-display-block" for="search-again"><?php echo esc_html( is_404() ? __( 'Try a search', 'clue' ) : __( 'Search again', 'clue' ) ); ?></label>
			<form class="search-form2 uk-margin-medium-bottom" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input id="search-again" class="uk-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
				<button type="submit"><?php esc_html_e( 'Go', 'clue' ); ?></button>
			</form>
		<?php endif; ?>

		<?php if ( ! is_404() && have_posts() ) : ?>
			<ul class="search-rows">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<span class="search-type"><?php echo esc_html( isset( $clue_types[ get_post_type() ] ) ? $clue_types[ get_post_type() ] : '' ); ?><?php echo 'post' === get_post_type() ? ' · ' . esc_html( get_the_date() ) : ''; ?></span>
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php elseif ( ! is_404() ) : ?>
			<p><?php esc_html_e( 'Nothing matched. Try another word.', 'clue' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'The page you were looking for has moved or no longer exists.', 'clue' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-link"><?php esc_html_e( 'Go to the home page', 'clue' ); ?></a></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
