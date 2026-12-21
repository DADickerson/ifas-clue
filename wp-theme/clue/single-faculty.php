<?php
/**
 * Faculty profile: photo and title, biography, research focus, publications, contact box,
 * and four other faculty members.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$clue_f = function ( $name ) {
		return clue_acf_active() ? get_field( $name ) : get_post_meta( get_the_ID(), $name, true );
	};
	$clue_research = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $clue_f( 'research' ) ) ), 'strlen' );
	$clue_pubs     = array_filter( (array) $clue_f( 'publications' ), function ( $p ) {
		return ! empty( $p['link']['url'] );
	} );
	$clue_email    = (string) $clue_f( 'email' );
	$clue_phone    = (string) $clue_f( 'phone' );
	$clue_social   = $clue_f( 'social' );
	$clue_others   = clue_faculty( 0, array( get_the_ID() ), 4 );
	?>
	<div class="uk-section uk-section-muted">
		<div class="uk-container">
			<?php echo clue_breadcrumbs( get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="uk-flex-middle profile-head" uk-grid>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="uk-width-auto@s"><?php the_post_thumbnail( 'clue-portrait', array( 'class' => 'profile-photo', 'alt' => '', 'loading' => false ) ); ?></div>
				<?php endif; ?>
				<div class="uk-width-expand@s">
					<h1 class="uk-text-primary border-title full profile-name"><?php the_title(); ?></h1>
					<p class="uk-text-lead uk-margin-remove"><?php echo esc_html( $clue_f( 'job_title' ) ); ?></p>
				</div>
			</div>

			<hr>

			<div class="uk-grid-large" uk-grid>
				<div class="uk-width-3-5@m">
					<?php if ( $clue_f( 'summary' ) ) : ?>
						<p class="uk-text-lead"><?php echo esc_html( $clue_f( 'summary' ) ); ?></p>
					<?php endif; ?>
					<?php the_content(); ?>

					<?php if ( $clue_research ) : ?>
						<h2 class="uk-text-primary border-title full margin-bottom"><?php esc_html_e( 'Research Focus', 'clue' ); ?></h2>
						<ul class="arrow-list">
							<?php foreach ( $clue_research as $clue_item ) : ?>
								<li><?php echo esc_html( $clue_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $clue_pubs ) : ?>
						<h2 class="uk-text-primary border-title full margin-bottom"><?php esc_html_e( 'Publications', 'clue' ); ?></h2>
						<ul class="publication-links">
							<?php foreach ( $clue_pubs as $clue_p ) : ?>
								<li><a href="<?php echo esc_url( $clue_p['link']['url'] ); ?>"<?php echo clue_link_attrs( $clue_p['link'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $clue_p['link']['title'] ); ?> <span uk-icon="icon: arrow-right"></span></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<div class="uk-width-expand@m">
					<?php if ( $clue_f( 'department' ) || $clue_f( 'address' ) || $clue_email || $clue_phone ) : ?>
						<div class="contact-box">
							<?php if ( $clue_f( 'department' ) ) : ?>
								<p class="uk-text-primary uk-text-large lh3"><?php echo esc_html( $clue_f( 'department' ) ); ?></p>
							<?php endif; ?>
							<?php if ( $clue_f( 'address' ) ) : ?>
								<p><?php echo nl2br( esc_html( $clue_f( 'address' ) ), false ); ?></p>
							<?php endif; ?>
							<?php if ( $clue_phone || $clue_email ) : ?>
								<p>
									<?php if ( $clue_phone ) : ?><?php esc_html_e( 'Phone:', 'clue' ); ?> <a href="<?php echo esc_attr( clue_phone_href( $clue_phone ) ); ?>"><?php echo esc_html( $clue_phone ); ?></a><br><?php endif; ?>
									<?php if ( $clue_email ) : ?><?php esc_html_e( 'E-mail:', 'clue' ); ?> <a href="mailto:<?php echo esc_attr( antispambot( $clue_email ) ); ?>"><?php echo esc_html( antispambot( $clue_email ) ); ?></a><?php endif; ?>
								</p>
							<?php endif; ?>
							<?php if ( ! empty( $clue_social['url'] ) ) : ?>
								<a href="<?php echo esc_url( $clue_social['url'] ); ?>" class="uk-button uk-button-contrast follow-btn" target="_blank" rel="noopener"><span uk-icon="icon: twitter"></span> <?php echo esc_html( $clue_social['title'] ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<?php if ( $clue_others ) : ?>
		<div class="uk-section uk-section-default border-top primary">
			<div class="uk-container">
				<h2 class="uk-text-primary border-title full margin-bottom"><?php esc_html_e( 'Other Faculty', 'clue' ); ?></h2>
				<div class="uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-4@l uk-grid-match uk-grid-small" uk-grid>
					<?php foreach ( $clue_others as $clue_o ) : ?>
						<?php $clue_ourl = clue_faculty_url( $clue_o ); ?>
						<div>
							<a href="<?php echo esc_url( $clue_ourl ? $clue_ourl : clue_page_link( 'faculty' ) ); ?>" class="other-faculty">
								<?php echo get_the_post_thumbnail( $clue_o, 'clue-portrait', array( 'alt' => '' ) ); ?>
								<div>
									<h3 class="border-title short uk-text-primary"><?php echo esc_html( get_the_title( $clue_o ) ); ?></h3>
									<p><?php echo esc_html( clue_faculty_title( $clue_o ) ); ?></p>
								</div>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="uk-text-center uk-margin-medium-top"><a href="<?php echo esc_url( clue_page_link( 'faculty' ) ); ?>" class="uk-button uk-button-primary"><?php esc_html_e( 'All Faculty', 'clue' ); ?></a></p>
			</div>
		</div>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
