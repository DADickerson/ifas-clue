<?php
/**
 * Tools > CLUE Setup: one click imports the approved static-site content (photos, pages and
 * their sections, faculty profiles, news stories, menus and Site Settings).
 * Safe to run again: anything that already exists is left alone.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'flush_rewrite_rules' );

add_action( 'admin_menu', function () {
	add_management_page( __( 'CLUE Setup', 'clue' ), __( 'CLUE Setup', 'clue' ), 'manage_options', 'clue-setup', 'clue_seed_screen' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( get_option( 'clue_seeded' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'tools_page_clue-setup' === $screen->id ) ) {
		return;
	}
	printf( '<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>', esc_html__( 'The UF/IFAS CLUE theme is active.', 'clue' ), esc_url( admin_url( 'tools.php?page=clue-setup' ) ), esc_html__( 'Import the site content', 'clue' ) );
} );

function clue_seed_screen() {
	$report = get_transient( 'clue_seed_report' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'CLUE Setup', 'clue' ); ?></h1>
		<?php if ( isset( $_GET['clue_seeded'] ) && $report ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<?php delete_transient( 'clue_seed_report' ); ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Import finished.', 'clue' ); ?></strong></p><ul style="list-style:disc;margin-left:20px">
				<?php foreach ( $report as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Imports the approved CLUE content: photos into the Media Library, the pages with their sections, faculty profiles, news stories, the main and footer menus, and Site Settings (footer contact, social links, county offices). Home becomes the front page.', 'clue' ); ?></p>
		<p><?php esc_html_e( 'Anything that already exists with the same name is left alone, so it is safe to run more than once.', 'clue' ); ?></p>
		<?php if ( ! function_exists( 'update_field' ) ) : ?>
			<div class="notice notice-error inline"><p><?php esc_html_e( 'Activate Advanced Custom Fields PRO first.', 'clue' ); ?></p></div>
		<?php else : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="clue_seed">
				<?php wp_nonce_field( 'clue_seed' ); ?>
				<?php submit_button( get_option( 'clue_seeded' ) ? __( 'Run the import again', 'clue' ) : __( 'Import content', 'clue' ) ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

add_action( 'admin_post_clue_seed', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'clue' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'clue_seed' );
	if ( ! function_exists( 'update_field' ) ) {
		wp_die( esc_html__( 'Advanced Custom Fields PRO must be active.', 'clue' ) );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$report = clue_seed();
	update_option( 'clue_seeded', time(), false );
	set_transient( 'clue_seed_report', $report, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'tools.php?page=clue-setup&clue_seeded=1' ) );
	exit;
} );

/* ---------------------------------------------------------------------- Helpers */

function clue_seed_img( $file, $alt = '' ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_clue_seed_file', 'meta_value' => $file ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $existing ) {
		return $cache[ $file ] = (int) $existing[0];
	}
	$src = CLUE_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return $cache[ $file ] = 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $src, $tmp ) ) {
		return $cache[ $file ] = 0;
	}
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $cache[ $file ] = 0;
	}
	update_post_meta( $id, '_clue_seed_file', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $cache[ $file ] = (int) $id;
}

/** URL for a seeded page key or an absolute link as given. */
function clue_seed_url( $target ) {
	if ( preg_match( '/^(https?:|tel:|mailto:|#)/', $target ) ) {
		return $target;
	}
	$pages = isset( $GLOBALS['clue_seed_pages'] ) ? $GLOBALS['clue_seed_pages'] : array();
	if ( 'home' === $target ) {
		return home_url( '/' );
	}
	return ! empty( $pages[ $target ] ) ? get_permalink( $pages[ $target ] ) : home_url( '/' . $target . '/' );
}

function clue_seed_link( $target, $title ) {
	$external = (bool) preg_match( '/^https?:/', $target ) && false === strpos( $target, home_url() );
	return array( 'url' => clue_seed_url( $target ), 'title' => $title, 'target' => $external ? '_blank' : '' );
}

function clue_seed_btn( $target, $title, $style = 'primary' ) {
	return array( 'link' => clue_seed_link( $target, $title ), 'style' => $style );
}

function clue_seed_find( $post_type, $title ) {
	$found = get_posts( array( 'post_type' => $post_type, 'post_status' => 'any', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids' ) );
	return $found ? (int) $found[0] : 0;
}

function clue_seed_term( $slug, $name, $taxonomy ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$made = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
	return is_wp_error( $made ) ? 0 : (int) $made['term_id'];
}

/* ---------------------------------------------------------------------- Import */

function clue_seed() {
	$report = array();

	if ( '' === get_option( 'permalink_structure' ) && ! defined( 'CLUE_KEEP_PLAIN_LINKS' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$report[] = 'Permalinks set to "Post name".';
	}
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$found = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $found && 'trash' !== $found->post_status ) {
			wp_trash_post( $found->ID );
			$report[] = sprintf( 'Moved the WordPress sample %s to the trash.', $sample[1] );
		}
	}

	// key => [title, slug, parent key, order]
	$pages = array(
		'home'         => array( 'Home', 'home', '', 0 ),
		'about'        => array( 'About Us', 'about', '', 1 ),
		'faculty'      => array( 'Faculty', 'faculty', '', 2 ),
		'horticulture' => array( 'Horticulture', 'horticulture', '', 3 ),
		'plants'       => array( 'Plants', 'plants', 'horticulture', 0 ),
		'news'         => array( 'News', 'news', '', 4 ),
		'contact'      => array( 'Contact', 'contact', '', 5 ),
	);
	$GLOBALS['clue_seed_pages'] = array();
	$made                       = 0;
	foreach ( $pages as $key => $page ) {
		$parent = $page[2] && ! empty( $GLOBALS['clue_seed_pages'][ $page[2] ] ) ? $GLOBALS['clue_seed_pages'][ $page[2] ] : 0;
		$path   = $parent ? get_page_uri( $parent ) . '/' . $page[1] : $page[1];
		$found  = get_page_by_path( $path );
		if ( $found ) {
			$GLOBALS['clue_seed_pages'][ $key ] = (int) $found->ID;
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page[0], 'post_name' => $page[1], 'post_parent' => $parent, 'menu_order' => $page[3] ) );
		if ( $id && ! is_wp_error( $id ) ) {
			$GLOBALS['clue_seed_pages'][ $key ] = (int) $id;
			$made++;
		}
	}
	$report[] = $made ? sprintf( 'Created %d pages.', $made ) : 'All pages already existed.';

	$report = array_merge( $report, clue_seed_faculty(), clue_seed_posts() );

	$filled = 0;
	foreach ( clue_seed_sections() as $key => $rows ) {
		$id = isset( $GLOBALS['clue_seed_pages'][ $key ] ) ? $GLOBALS['clue_seed_pages'][ $key ] : 0;
		if ( $id && ! get_post_meta( $id, 'sections', true ) ) {
			update_field( 'field_clue_page_sections', $rows, $id );
			$filled++;
		}
	}
	$report[] = $filled ? sprintf( 'Added sections to %d pages.', $filled ) : 'Every page already had sections (left as they were).';

	$descriptions = array(
		'home'    => 'The UF/IFAS Center for Land Use Efficiency (CLUE) brings together agricultural and urban best management practice programs to protect Florida\'s water and natural resources.',
		'about'   => 'CLUE unites Florida-Friendly Landscaping™, the Master Gardener Volunteer program, PREC and the Agricultural BMP program under one UF/IFAS center.',
		'faculty' => 'Meet the faculty and affiliated faculty of the UF/IFAS Center for Land Use Efficiency.',
		'plants'  => 'Information about trees, lawngrasses, flowers, edibles and houseplants common to Florida yards.',
		'news'    => 'News and stories from the UF/IFAS Center for Land Use Efficiency.',
		'contact' => 'Find your county Extension office and Master Gardener Volunteer coordinator.',
	);
	foreach ( $descriptions as $key => $desc ) {
		$id = isset( $GLOBALS['clue_seed_pages'][ $key ] ) ? $GLOBALS['clue_seed_pages'][ $key ] : 0;
		if ( $id && ! get_post_meta( $id, 'meta_description', true ) ) {
			update_field( 'field_clue_seo_meta_description', $desc, $id );
		}
	}

	if ( ! empty( $GLOBALS['clue_seed_pages']['home'] ) && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $GLOBALS['clue_seed_pages']['home'] );
		$report[] = 'Home is now the front page.';
	}

	if ( ! get_option( 'clue_options_seeded' ) ) {
		clue_seed_options();
		update_option( 'clue_options_seeded', 1, false );
		$report[] = 'Filled in Site Settings (footer contact, social links, Alachua County office).';
	}

	$report = array_merge( $report, clue_seed_menus() );
	flush_rewrite_rules();
	return $report;
}

function clue_seed_options() {
	$o = 'option';
	update_field( 'field_clue_opt_contact_heading', 'Contact', $o );
	update_field( 'field_clue_opt_contact', '<p><strong><a href="mailto:name@example.com">Site Feedback</a></strong><br><a href="https://ifas.ufl.edu/" target="_blank" rel="noopener">UF/IFAS Communications</a><br>2343 Mowry Rd. Bldg. 69<br>Gainesville, FL 32611<br><a href="tel:+13523922411">(352) 392-2411</a></p>', $o );
	update_field( 'field_clue_opt_social', array(
		array( 'network' => 'twitter', 'url' => 'https://x.com/UF_CLUE/' ),
		array( 'network' => 'linkedin', 'url' => 'https://www.linkedin.com/company/uf-ifas-clue/' ),
	), $o );
	update_field( 'field_clue_opt_copyright', 'University of Florida, UF/IFAS Center for Land Use Efficiency. An Equal Opportunity Institution.', $o );
	update_field( 'field_clue_opt_counties', array(
		array( 'county' => 'Alachua', 'coordinator' => 'Cynthia Nazario-Leary', 'phone' => '352 955-2402', 'fax' => '352 334-0122', 'email' => '', 'map' => clue_seed_img( 'small-map.png', 'Map of Alachua County' ) ),
	), $o );
}

/* ---------------------------------------------------------------------- Faculty */

function clue_seed_faculty() {
	$core       = clue_seed_term( 'faculty', 'Faculty', 'faculty_group' );
	$affiliated = clue_seed_term( 'affiliated', 'Affiliated Faculty', 'faculty_group' );

	// [name, title, photo, group, order, extra fields]
	$people = array(
		array( 'Dr. Michael Dukes', 'Director', 'dr-dukes.png', $core, 0, array(
			'summary'      => 'Dr. Dukes is a professor of irrigation and water conservation, and specializes in efficient use of water in irrigated systems. His research and extension programs focus on irrigation and drainage engineering, water quantity and quality issues, crop consumptive use / evapotranspiration, and Best Management Practices to reduce nonpoint source pollution.',
			'content'      => '<p>Dr. Dukes received his PhD in biological and agricultural engineering from North Carolina State University.</p>',
			'research'     => "Assessment of irrigation conservation program effectiveness in Orange County, FL\nDevelopment of irrigation conservation programs in Southwest Florida\nInfluence of irrigation and fertility Best Management Practices on nitrogen leaching on sandy soils\nEducation on efficient irrigation and water conservation potential of smart irrigation controllers",
			'publications' => array(
				array( 'link' => array( 'url' => '#', 'title' => 'Dr. Dukes on Google Scholar', 'target' => '_blank' ) ),
				array( 'link' => array( 'url' => '#', 'title' => 'Dr. Dukes on Scopus', 'target' => '_blank' ) ),
				array( 'link' => array( 'url' => 'https://edis.ifas.ufl.edu/', 'title' => 'Dr. Dukes’ publications on Ask IFAS', 'target' => '_blank' ) ),
			),
			'department'   => 'Agricultural and Biological Engineering Department',
			'address'      => "2140 NE Waldo Road\nBldg. 1603 East Campus\nPO Box 110675\nGainesville, FL 32609",
			'phone'        => '(352) 294-6720',
			'email'        => 'name@example.com',
			'social'       => array( 'url' => '#', 'title' => 'Follow @mddukes', 'target' => '_blank' ),
		) ),
		array( 'Dr. Andrea Albertin', 'Water Resources Regional Specialized Agent', 'dr-andrea.png', $core, 1, array() ),
		array( 'Dr. Eban Bean', 'Agricultural and Biological Engineering', 'dr-eban.png', $core, 2, array() ),
		array( 'Dr. Catherine Campbell', 'Family, Youth and Community Sciences', 'dr-cathrine.png', $core, 3, array() ),
		array( 'Dr. Gail Hansen', 'Environmental Horticulture', 'dr-gail.png', $core, 4, array() ),
		array( 'Dr. Basil Iannone', 'School of Forest Resources and Conservation', 'dr-basil.png', $core, 5, array() ),
		array( 'Dr. Pierce Jones', 'Program for Resource Efficient Communities Director', 'dr-pierce.png', $core, 6, array() ),
		array( 'Dr. Hayk Khachatryan', 'Economics', 'dr-hyak.png', $core, 7, array() ),
		array( 'M. Jennison Kipp', 'Program for Resource Efficient Communities', 'm-jenn.png', $core, 8, array(
			'summary' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
		) ),
		array( 'Affiliated Faculty Name', 'Department', '', $affiliated, 0, array() ),
		array( 'Affiliated Faculty Name 2', 'Department', '', $affiliated, 1, array() ),
		array( 'Affiliated Faculty Name 3', 'Department', '', $affiliated, 2, array() ),
	);
	$made = 0;
	foreach ( $people as $p ) {
		if ( clue_seed_find( 'faculty', $p[0] ) ) {
			continue;
		}
		$extra = $p[5];
		$id    = wp_insert_post( array(
			'post_type'    => 'faculty',
			'post_status'  => 'publish',
			'post_title'   => $p[0],
			'post_content' => isset( $extra['content'] ) ? $extra['content'] : '',
			'menu_order'   => $p[4],
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_field( 'field_clue_faculty_job_title', $p[1], $id );
		unset( $extra['content'] );
		foreach ( $extra as $name => $value ) {
			update_field( 'field_clue_faculty_' . $name, $value, $id );
		}
		if ( $p[2] ) {
			set_post_thumbnail( $id, clue_seed_img( $p[2], $p[0] ) );
		}
		wp_set_object_terms( $id, array( $p[3] ), 'faculty_group' );
		$made++;
	}
	$GLOBALS['clue_seed_groups'] = array( 'faculty' => $core, 'affiliated' => $affiliated );
	return array( $made ? sprintf( 'Added %d faculty profiles in 2 groups.', $made ) : 'Faculty already existed.' );
}

/* ---------------------------------------------------------------------- Stories */

function clue_seed_posts() {
	$cat = clue_seed_term( 'clue-news', 'CLUE News', 'category' );
	if ( $cat ) {
		update_option( 'default_category', $cat );
	}

	$award_img = clue_seed_img( 'national-award.png', 'National Award Winner - American Society for Horticultural Science, Extension Division' );
	$award_src = $award_img ? wp_get_attachment_image_url( $award_img, 'medium' ) : '';
	$winners   = array(
		'Outstanding App'              => 'Florida-Friendly Landscaping™ Bee Gardens – Sandra B. Wilson, Esen Momol, Heather Kalaman, Rachel Mallinger, Wendy L. Wilber, Tom A. Wichman, Gary Knox, Jennifer W. Marvin, CJ Bain, Claire E. Lewis, and Carol Kavalan',
		'Outstanding Bulletin'         => 'Plant This, Not That: A Guide to Avoid Invasive Species in Florida – Tina McIntyre, Rachel Gutner, Morgan Pinkerton, and Sandra Wilson',
		'Outstanding Column'           => '“Gardening” in Florida Farm and Family magazine – Wendy Wilber',
		'Outstanding Multimedia'       => '“Flip My Florida Yard” Television Show – Crawford Entertainment, Florida Department of Environmental Protection, UF/IFAS Extension Florida-Friendly Landscaping™ Program',
		'Outstanding Newsletter'       => 'The Neighborhood Gardener Email Newsletter – Jennifer Sykes, Madeline Iyer, Wendy Wilber, Emily Eubanks, and Michael Dukes',
		'Outstanding Podcast'          => '“Better Lawns & Gardens Podcast, Featuring Tina McIntyre” – Tina McIntyre',
		'Outstanding Podcast (Radio)'  => '“Florida-Friendly Landscaping™ in a Minute” Radio Spots – Florida-Friendly Landscaping™ Program, Florida Department of Environmental Protection, WUFT-FM',
		'Outstanding Primarily Visual' => '“Edibles to Plant” Infographic Series – Madeline Iyer, Wendy Wilber, Jennifer Sykes, Emily Eubanks, and Michael Dukes',
		'Outstanding Video'            => 'Butterfly Container Gardening Video – Tina McIntyre',
		'Outstanding Website'          => 'Florida-Friendly Landscaping™ Program Website – Florida-Friendly Landscaping™ Program, IFAS Communication Services, Florida Department of Environmental Protection',
	);
	$list = '';
	foreach ( $winners as $award => $who ) {
		$list .= '<li><strong>' . esc_html( str_replace( ' (Radio)', '', $award ) ) . ':</strong> ' . esc_html( $who ) . '</li>';
	}
	$awards = '<!-- wp:paragraph {"className":"uk-text-lead"} --><p class="uk-text-lead">The work of several CLUE programs was recognized recently at the 2022 American Society for Horticultural Science conference in Chicago.</p><!-- /wp:paragraph -->'
		. '<!-- wp:paragraph --><p>The Florida-Friendly Landscaping™ Program, the Master Gardener Volunteer Program, and the CLUE communications team all received Outstanding Educational Materials awards in the Extension division. Affiliate faculty members Tina McIntyre and Sandra Wilson were also recognized for their work. These awards recognize a single outstanding and innovative extension activity, project, or method that contributes to the horticultural (including turf) industry, such contribution being within the scope of horticultural extension activities in the broad areas of commercial production, processing and marketing, home grounds, and youth work.</p><!-- /wp:paragraph -->'
		. '<!-- wp:html --><div class="award-box">' . ( $award_src ? '<img src="' . esc_url( $award_src ) . '" alt="National Award Winner - American Society for Horticultural Science, Extension Division" class="award-badge">' : '' ) . '<h2 class="uk-text-primary award-heading">The winners</h2><ul class="award-list">' . $list . '</ul></div><!-- /wp:html -->';

	$placeholder = '<!-- wp:paragraph {"className":"uk-text-lead"} --><p class="uk-text-lead">Lorem ipsum dolor sit amet, consectetur adipiscing.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod.</p><!-- /wp:paragraph -->';

	// [title, date, image, excerpt, content, tags, sticky]
	$posts = array(
		array( 'CLUE programs win multiple awards at ASHS Conference', '2022-08-15', '1st-headline.png', 'The work of several CLUE programs was recognized recently at the 2022 American Society for Horticultural Science conference in Chicago, including Outstanding Educational Materials awards for the Florida-Friendly Landscaping™ Program, the Master Gardener Volunteer Program, and the CLUE communications team.', $awards, array( 'Awards', 'Horticulture', 'Florida-Friendly Landscaping™' ), true ),
		array( 'Headline for story', '2022-07-20', '2nd-headline.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut.', $placeholder, array( 'Horticulture' ), false ),
		array( 'Headline for another story', '2022-06-10', '3rd-headline.png', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut.', $placeholder, array( 'Agriculture' ), false ),
	);
	$made   = 0;
	$sticky = array();
	foreach ( $posts as $p ) {
		if ( clue_seed_find( 'post', $p[0] ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $p[0],
			'post_date'     => $p[1] . ' 09:00:00',
			'post_excerpt'  => $p[3],
			'post_content'  => $p[4],
			'post_category' => $cat ? array( $cat ) : array(),
			'tags_input'    => $p[5],
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		set_post_thumbnail( $id, clue_seed_img( $p[2] ) );
		update_field( 'field_clue_post_byline', 'By Author Name', $id );
		if ( $p[6] ) {
			$sticky[] = $id;
		}
		$made++;
	}
	if ( $sticky ) {
		update_option( 'sticky_posts', array_values( array_unique( array_merge( (array) get_option( 'sticky_posts' ), $sticky ) ) ) );
	}
	return array( $made ? sprintf( 'Added %d news stories.', $made ) : 'Stories already existed.' );
}

/* ---------------------------------------------------------------------- Sections */

function clue_seed_sections() {
	$groups = $GLOBALS['clue_seed_groups'];
	$gift   = 'https://www.uff.ufl.edu/give-now/?fund_id=019305';
	$ag     = 'https://clue.ifas.ufl.edu/agricultural-bmps/';
	$ce     = 'https://clue.ifas.ufl.edu/community-and-environment/';
	$gs     = 'https://gardeningsolutions.ifas.ufl.edu/';
	$grant  = 'https://clue.ifas.ufl.edu/faculty/grant-application/';
	$banner = function ( $file, $alt ) {
		return array( 'acf_fc_layout' => 'page_banner', 'image' => clue_seed_img( $file, $alt ) );
	};
	$callout = function ( $title, $target, $label ) {
		return array( 'acf_fc_layout' => 'callout', 'title' => $title, 'button' => clue_seed_link( $target, $label ) );
	};
	$s = array();

	$s['home'] = array(
		array( 'acf_fc_layout' => 'hero', 'image' => clue_seed_img( 'slide01.jpg', 'Sunset over a Florida lake and farmland' ), 'title' => "Center for\nLand Use\nEfficiency", 'text' => 'The Center for Land Use Efficiency (CLUE) was created to bring IFAS agricultural and urban BMP programs together.' ),
		array( 'acf_fc_layout' => 'featured_story', 'heading' => 'Featured Stories', 'story' => '' ),
		array(
			'acf_fc_layout' => 'program_cards',
			'cards'         => array(
				array( 'image' => clue_seed_img( 'cta01.jpg', 'A tractor working a field' ), 'title' => 'Agriculture', 'text' => 'Improving water quality while maintaining production.', 'buttons' => array( clue_seed_btn( 'https://bmp.ifas.ufl.edu/', 'Agricultural BMP Program', 'secondary' ), clue_seed_btn( $ag, 'Our Programs' ) ) ),
				array( 'image' => clue_seed_img( 'horticulture.png', 'Rows of plants in a greenhouse' ), 'title' => 'Horticulture', 'text' => 'Conduct interdisciplinary research and provide science-based education on urban landscape practices to protect and conserve Florida’s natural resources.', 'buttons' => array( clue_seed_btn( 'horticulture', 'Our Programs' ) ) ),
				array( 'image' => clue_seed_img( 'c-and-e.png', 'A residential community' ), 'title' => 'Community & Environment', 'text' => 'Empowering builders, developers, and residents to create communities that are less resource intensive.', 'buttons' => array( clue_seed_btn( $ce, 'Our Programs' ) ) ),
			),
		),
		$callout( 'Support CLUE', $gift, 'Make a Gift' ),
		array( 'acf_fc_layout' => 'video', 'video' => 'https://www.youtube.com/watch?v=c2pz2mlSfXA', 'heading' => 'CLUE Grants', 'text' => 'The CLUE Program Enhancement and Graduate Student Grants support research and extension projects, as well as graduate student activity related to the mission of the Center for Land Use Efficiency including projects related to agricultural and urban land use.', 'buttons' => array( clue_seed_btn( $grant, 'Grant Application', 'secondary' ) ) ),
		array( 'acf_fc_layout' => 'faculty_spotlight', 'heading' => 'Faculty Spotlight', 'people' => array( clue_seed_find( 'faculty', 'Dr. Michael Dukes' ), clue_seed_find( 'faculty', 'M. Jennison Kipp' ) ) ),
	);

	$s['about'] = array(
		$banner( 'hero-2.png', 'Sunset over a Florida lake' ),
		array(
			'acf_fc_layout' => 'intro',
			'breadcrumbs'   => 1,
			'heading'       => 'About the Center for Land Use Efficiency',
			'lead'          => 'The Center for Land Use Efficiency (CLUE) was created to bring IFAS agricultural and urban BMP programs together.',
			'text'          => '<p>Urban programs include the Florida-Friendly Landscaping™ program (FFL) and the Florida Master Gardener Volunteer program. These programs focus on topics such as resource (e.g. water and nutrients) efficient landscape design, irrigation water conservation, nutrient recommendations, consumer preference, and invasives.</p>',
			'side_image'    => clue_seed_img( 'clue_side_logo.png', 'CLUE - Center for Land Use Efficiency' ),
			'side_link'     => clue_seed_link( 'https://clue.ifas.ufl.edu/about-clue/annual-reports-for-clue/', 'CLUE Annual Reports' ),
		),
		array(
			'acf_fc_layout' => 'text_photos',
			'side'          => 'left',
			'muted'         => 0,
			'heading'       => '',
			'text'          => '<p>The other urban program included in CLUE is the Program for Resource Efficient Communities (PREC). This group provides planning, design, and training for builders and developers to create communities that are less resource intensive.</p><p>Where CLUE focuses at the lot level with the Master Gardener Volunteer and FFL programs, from supply of plant material to installation and maintenance over time, PREC focuses at a larger scale, such as how would we implement FFL or a similar program in large scale developments with thousands of homes.</p><p>Finally, the third program within CLUE is the IFAS Agricultural Best Management Practices program. This program works closely with the FDACS OAWP to provide research-based information to develop best management practices (BMPs) and education to facilitate the adoption of BMPs.</p><p>Agricultural BMPs and urban BMPs, while distinctly separate, also share synergies. One example with much interest is compost amendments to promote soil health, increase water holding capacity, and provide nutrients. Research and demonstration is occurring in urban landscapes and there is interest in agriculture.</p>',
			'buttons'       => array(),
			'photo_back'    => clue_seed_img( 'urban-img1.png', 'Aerial view of a Florida campus' ),
			'photo_front'   => clue_seed_img( 'urban-img2.png', 'A Master Gardener volunteer with plants' ),
		),
		array( 'acf_fc_layout' => 'banner_heading', 'image' => clue_seed_img( 'our-mission.png' ), 'heading' => 'Our Mission' ),
		array(
			'acf_fc_layout' => 'focus_areas',
			'lead'          => '<p>The Center for Land Use Efficiency <strong>promotes the adoption of science-based practices and policies that measurably support an environmentally and socially vibrant life for Florida’s citizens.</strong> Research and Extension programs largely relate to water quality and quantity and various best management practices (BMPs) in the following areas:</p>',
			'areas'         => array(
				array( 'link' => clue_seed_link( $ag, 'Agriculture' ) ),
				array( 'link' => clue_seed_link( 'plants', 'Urban and Suburban Landscapes' ) ),
				array( 'link' => clue_seed_link( $ce, 'Large-Scale Development' ) ),
			),
			'note'          => '<p>The center seeks to create an environment that values unique perspectives that are heard, appreciated, and respected at all levels. <a href="#" class="uk-button uk-button-text">Read our full statement on diversity, equity, and inclusion.</a></p>',
		),
		array(
			'acf_fc_layout' => 'text_photos',
			'side'          => 'right',
			'muted'         => 1,
			'heading'       => 'Supporting Research',
			'text'          => '<p class="uk-text-lead">The CLUE Program Enhancement and Graduate Student Grants support research and extension projects, as well as graduate student activity related to the mission of the Center for Land Use Efficiency including projects related to agricultural and urban land use. Projects that involve collaboration among center faculty, affiliates, and state and county specialists are strongly encouraged.</p><p>The extramural opportunities calendar lists funding opportunities of interest to our faculty. It is managed by Melissa Friedman, CLUE research coordinator, who works with our faculty in grant writing and collaboration.</p>',
			'buttons'       => array( clue_seed_btn( $grant, 'Grant Application' ), clue_seed_btn( 'https://clue.ifas.ufl.edu/faculty/anticipated-grant-calls/', 'Anticipated Grant Calls', 'text' ) ),
			'photo_back'    => clue_seed_img( 'support-1.png', 'Researchers in a field' ),
			'photo_front'   => clue_seed_img( 'support-2.png', 'Students working with plants' ),
		),
		$callout( 'Find Your Local Office', 'contact', 'Contact Your County' ),
	);

	$s['faculty'] = array(
		$banner( 'hero-3.png', 'CLUE faculty in a greenhouse' ),
		array( 'acf_fc_layout' => 'faculty_grid', 'breadcrumbs' => 1, 'heading' => 'Our Faculty', 'group' => $groups['faculty'] ),
		array( 'acf_fc_layout' => 'faculty_grid', 'breadcrumbs' => 0, 'heading' => 'Affiliated Faculty', 'group' => $groups['affiliated'] ),
		array( 'acf_fc_layout' => 'cta_band', 'heading' => 'Interested in becoming an affiliate faculty member?', 'button' => clue_seed_link( 'https://clue.ifas.ufl.edu/faculty/affiliate-faculty-process/', 'Affiliate Faculty Process' ) ),
	);

	$s['horticulture'] = array(
		$banner( 'hero-2.png', 'Sunset over a Florida lake' ),
		array(
			'acf_fc_layout' => 'topic',
			'breadcrumbs'   => 1,
			'heading'       => 'Horticulture',
			'lead'          => 'Conduct interdisciplinary research and provide science-based education on urban landscape practices to protect and conserve Florida’s natural resources.',
			'text'          => '<p>CLUE’s horticulture programs help Florida residents and professionals choose, plant and care for landscapes that use less water and fertilizer.</p>',
			'links'         => array(
				array( 'link' => clue_seed_link( 'plants', 'Plants' ) ),
				array( 'link' => clue_seed_link( 'https://ffl.ifas.ufl.edu/', 'Florida-Friendly Landscaping™' ) ),
				array( 'link' => clue_seed_link( 'https://gardeningsolutions.ifas.ufl.edu/mastergardener/', 'Master Gardener Volunteers' ) ),
				array( 'link' => clue_seed_link( $gs, 'Gardening Solutions' ) ),
			),
			'box_heading'   => 'Quick Links',
			'quick_links'   => array(
				array( 'label' => 'Plants', 'url' => clue_seed_url( 'plants' ), 'children' => array() ),
				array( 'label' => 'Ask IFAS (EDIS)', 'url' => 'https://edis.ifas.ufl.edu/', 'children' => array() ),
				array( 'label' => 'Find Your Local Office', 'url' => clue_seed_url( 'contact' ), 'children' => array() ),
			),
			'box_image'     => clue_seed_img( 'plant-img.png' ),
		),
		$callout( 'Have a Gardening Question?', 'contact', 'Ask Your County Office' ),
	);

	$gs_link = function ( $title ) use ( $gs ) {
		return array( 'link' => array( 'url' => $gs, 'title' => $title, 'target' => '_blank' ) );
	};
	$s['plants'] = array(
		$banner( 'hero-2.png', 'Sunset over a Florida lake' ),
		array(
			'acf_fc_layout' => 'topic',
			'breadcrumbs'   => 1,
			'heading'       => 'Plants',
			'lead'          => 'Whether you’re thinking of adding a tree to your landscape, choosing a lawngrass, or looking for colorful flowers, this section offers information about plants common to Florida yards.',
			'text'          => '<p>If you already know what plant you’re looking for, try searching the <a href="' . esc_url( $gs ) . '" target="_blank" rel="noopener" class="text-link">Gardening Solutions Plant Database</a>.</p>',
			'links'         => array( $gs_link( 'Edibles - Not Just Vegetables' ), $gs_link( 'Houseplants' ), $gs_link( 'Ornamentals - Flowers and Foliage' ), $gs_link( 'Trees & Shrubs' ) ),
			'box_heading'   => 'Quick Links',
			'quick_links'   => array(
				array( 'label' => 'Edibles', 'url' => '', 'children' => array( $gs_link( 'Vegetables' ), $gs_link( 'Fruits' ) ) ),
				array( 'label' => 'Ornamentals', 'url' => $gs, 'children' => array() ),
				array( 'label' => 'Houseplants', 'url' => $gs, 'children' => array() ),
				array( 'label' => 'Trees and Shrubs', 'url' => '', 'children' => array( $gs_link( 'Trees' ), $gs_link( 'Shrubs' ), $gs_link( 'Palms and Cycads' ) ) ),
			),
			'box_image'     => clue_seed_img( 'plant-img.png' ),
		),
		$callout( 'Have a Gardening Question?', 'contact', 'Ask Your County Office' ),
	);

	$s['news'] = array(
		array( 'acf_fc_layout' => 'news_hero', 'image' => clue_seed_img( 'blog-hero.png' ), 'title' => 'News Center' ),
		array(
			'acf_fc_layout' => 'news_list',
			'count'         => 6,
			'sidebar_links' => array(
				array( 'link' => clue_seed_link( 'https://blogs.ifas.ufl.edu/clue/2025/10/10/university-of-floridas-program-for-resource-efficient-communities-mission-continues-under-center-for-land-use-efficiency/', 'PREC’s mission continues under the Center for Land Use Efficiency' ), 'text' => 'The Program for Resource Efficient Communities continues its work as part of CLUE. Read the full story on the CLUE blog.' ),
				array( 'link' => clue_seed_link( 'https://blogs.ifas.ufl.edu/clue/', 'More from the CLUE blog' ), 'text' => 'See all CLUE news and announcements on the UF/IFAS blogs.' ),
			),
		),
		$callout( 'Subscribe to More News', 'https://blogs.ifas.ufl.edu/clue/', 'Visit the CLUE Blog' ),
	);

	$s['contact'] = array(
		array( 'acf_fc_layout' => 'page_intro', 'heading' => 'Contact Your County Office', 'lead' => 'Within Florida, each county Extension office chooses whether it wishes to participate in the Master Gardener Volunteer program. Active counties select a Master Gardener Volunteer Coordinator, typically the horticulture Extension agent for that county, who coordinates that county’s volunteer recruiting, training, and management efforts.' ),
		array( 'acf_fc_layout' => 'county_finder', 'default' => 'Alachua', 'help' => '<p>Don’t see your coordinator? Use the statewide <a href="https://sfyl.ifas.ufl.edu/find-your-local-office/" target="_blank" rel="noopener" class="text-link">Find Your Local Office</a> directory.</p>' ),
		$callout( 'Grow With Us', 'https://gardeningsolutions.ifas.ufl.edu/mastergardener/', 'Become a Master Gardener' ),
	);

	return $s;
}

/* ---------------------------------------------------------------------- Menus */

function clue_seed_menus() {
	$main   = array(
		array( 'about', 'About Us' ),
		array( 'faculty', 'Faculty' ),
		array( 'https://clue.ifas.ufl.edu/agricultural-bmps/', 'Agriculture' ),
		array( 'horticulture', 'Horticulture' ),
		array( 'https://clue.ifas.ufl.edu/community-and-environment/', 'Community & Environment' ),
		array( 'news', 'News' ),
		array( 'contact', 'Contact' ),
	);
	$footer = array(
		array( '#', 'CLUE Programs', array(
			array( 'https://bmp.ifas.ufl.edu/', 'Agricultural BMP Program' ),
			array( 'https://ffl.ifas.ufl.edu/', 'Florida-Friendly Landscaping™' ),
			array( 'https://gardeningsolutions.ifas.ufl.edu/mastergardener/', 'Master Gardener Volunteers' ),
			array( 'https://gardeningsolutions.ifas.ufl.edu/', 'Gardening Solutions' ),
		) ),
		array( '#', 'Information', array(
			array( 'https://edis.ifas.ufl.edu/', 'Ask IFAS (EDIS)' ),
			array( 'https://sfyl.ifas.ufl.edu/find-your-local-office/', 'Find Your Local Office' ),
			array( 'https://blogs.ifas.ufl.edu/news/', 'UF/IFAS News' ),
			array( 'https://www.uff.ufl.edu/give-now/?fund_id=019305', 'Make a Gift to CLUE' ),
		) ),
		array( '#', 'Policy', array(
			array( 'https://accessibility.ufl.edu/', 'Accessibility' ),
			array( 'https://privacy.ufl.edu/privacy-policies-and-procedures/onlineinternet-privacy-statement/', 'Privacy Statement' ),
			array( 'https://sfyl.ifas.ufl.edu/', 'UF/IFAS Extension' ),
			array( 'https://www.ufl.edu/', 'University of Florida' ),
		) ),
	);
	return array_filter( array( clue_seed_menu( 'Main Menu', 'primary', $main ), clue_seed_menu( 'Footer Columns', 'footer', $footer ) ) );
}

function clue_seed_menu( $name, $location, $items ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$existing  = wp_get_nav_menu_object( $name );
	if ( $existing ) {
		if ( empty( $locations[ $location ] ) ) {
			$locations[ $location ] = $existing->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
		return '';
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return '';
	}
	foreach ( $items as $item ) {
		clue_seed_menu_item( $menu_id, $item, 0 );
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return sprintf( 'Built the "%s" menu.', $name );
}

function clue_seed_menu_item( $menu_id, $item, $parent ) {
	$pages = $GLOBALS['clue_seed_pages'];
	$args  = array( 'menu-item-title' => $item[1], 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent );
	if ( ! empty( $pages[ $item[0] ] ) ) {
		$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $item[0] ] );
	} else {
		$external = (bool) preg_match( '/^https?:/', $item[0] );
		$args    += array( 'menu-item-type' => 'custom', 'menu-item-url' => $item[0], 'menu-item-target' => $external ? '_blank' : '' );
	}
	$id = wp_update_nav_menu_item( $menu_id, 0, $args );
	if ( ! is_wp_error( $id ) && ! empty( $item[2] ) ) {
		foreach ( $item[2] as $child ) {
			clue_seed_menu_item( $menu_id, $child, $id );
		}
	}
}
