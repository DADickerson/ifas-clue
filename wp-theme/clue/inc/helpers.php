<?php
/**
 * Output helpers shared by the templates.
 */

defined( 'ABSPATH' ) || exit;

function clue_acf_active() {
	return function_exists( 'get_field' );
}

/** A Site Settings value. */
function clue_opt( $name, $default = '' ) {
	if ( ! clue_acf_active() ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	return ( null === $value || '' === $value || false === $value ) ? $default : $value;
}

function clue_asset( $path ) {
	return CLUE_URI . '/assets/' . ltrim( $path, '/' );
}

/** <img> for an attachment ID. Lazy unless 'loading' => false. */
function clue_img( $id, $attrs = array(), $size = 'full' ) {
	$id = is_array( $id ) ? (int) ( isset( $id['ID'] ) ? $id['ID'] : 0 ) : (int) $id;
	if ( ! $id ) {
		return '';
	}
	$attrs = array_filter( array_merge( array( 'loading' => 'lazy' ), $attrs ), function ( $v ) {
		return false !== $v && null !== $v;
	} );
	return wp_get_attachment_image( $id, $size, false, $attrs );
}

function clue_img_url( $id, $size = 'full' ) {
	$id = is_array( $id ) ? (int) ( isset( $id['ID'] ) ? $id['ID'] : 0 ) : (int) $id;
	return $id ? (string) wp_get_attachment_image_url( $id, $size ) : '';
}

/** Link attributes for an ACF link array (target, rel). */
function clue_link_attrs( $link ) {
	return ! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : '';
}

/** <a> for an ACF link array. */
function clue_link( $link, $class = 'uk-button uk-button-primary' ) {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	return sprintf(
		'<a href="%s" class="%s"%s>%s</a>',
		esc_url( $link['url'] ),
		esc_attr( $class ),
		clue_link_attrs( $link ),
		esc_html( ! empty( $link['title'] ) ? $link['title'] : __( 'Learn More', 'clue' ) )
	);
}

/** Buttons from a repeater of { link, style }. */
function clue_buttons( $rows, $wrap = 'p' ) {
	$out = '';
	foreach ( (array) $rows as $row ) {
		$style = isset( $row['style'] ) ? $row['style'] : 'primary';
		$out  .= clue_link( isset( $row['link'] ) ? $row['link'] : null, 'text' === $style ? 'uk-button uk-button-text uk-margin-small-left' : 'uk-button uk-button-' . $style ) . ' ';
	}
	$out = trim( $out );
	return $out ? ( $wrap ? '<' . $wrap . ' class="card-buttons">' . $out . '</' . $wrap . '>' : $out ) : '';
}

function clue_anchor_attr( $anchor ) {
	$anchor = sanitize_title( (string) $anchor );
	return $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
}

function clue_page_link( $path ) {
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function clue_phone_href( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'tel:+' . $digits;
}

/** "Home / About / Faculty" trail for the current page, story or profile. */
function clue_breadcrumbs( $current = '' ) {
	$items = array( array( home_url( '/' ), __( 'Home', 'clue' ) ) );
	if ( is_singular( 'post' ) ) {
		$items[] = array( clue_page_link( 'news' ), __( 'News', 'clue' ) );
	} elseif ( is_singular( 'faculty' ) ) {
		$items[] = array( clue_page_link( 'faculty' ), __( 'Faculty', 'clue' ) );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = array( get_permalink( $ancestor ), get_the_title( $ancestor ) );
		}
	}
	$label = $current ? $current : ( is_singular( 'post' ) ? __( 'Story', 'clue' ) : get_the_title() );
	$out   = '<nav aria-label="' . esc_attr__( 'Breadcrumb', 'clue' ) . '"><p class="breadcrumbs">';
	foreach ( $items as $item ) {
		$out .= '<span><a href="' . esc_url( $item[0] ) . '">' . esc_html( $item[1] ) . '</a></span> <span aria-hidden="true">/</span> ';
	}
	return $out . '<span aria-current="page">' . esc_html( $label ) . '</span></p></nav>';
}

/** Top-level menu items with ->children and ->is_current. */
function clue_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}
	$current = (int) get_queried_object_id();
	if ( is_singular( 'post' ) || is_category() || is_tag() ) {
		$news    = get_page_by_path( 'news' );
		$current = $news ? (int) $news->ID : $current;
	} elseif ( is_singular( 'faculty' ) ) {
		$fac     = get_page_by_path( 'faculty' );
		$current = $fac ? (int) $fac->ID : $current;
	}
	$tree = array();
	foreach ( $items as $item ) {
		$item->is_current = 'post_type' === $item->type && $current && (int) $item->object_id === $current;
		$item->children   = array();
		if ( ! $item->menu_item_parent ) {
			$tree[ $item->ID ] = $item;
		}
	}
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent && isset( $tree[ $item->menu_item_parent ] ) ) {
			$tree[ $item->menu_item_parent ]->children[] = $item;
		}
	}
	return $tree;
}

function clue_menu_link( $item, $class = '' ) {
	$class .= $item->is_current ? ' is-current' : '';
	return sprintf(
		'<a href="%s"%s%s%s>%s</a>',
		esc_url( $item->url ),
		trim( $class ) ? ' class="' . esc_attr( trim( $class ) ) . '"' : '',
		$item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '',
		$item->is_current ? ' aria-current="page"' : '',
		esc_html( $item->title )
	);
}

/** Renders the page's flexible-content sections. Returns false when there are none. */
function clue_render_sections( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! clue_acf_active() || ! have_rows( 'sections', $post_id ) ) {
		return false;
	}
	while ( have_rows( 'sections', $post_id ) ) {
		the_row();
		get_template_part( 'template-parts/sections/' . str_replace( '_', '-', get_row_layout() ) );
	}
	return true;
}

/* ----------------------------------------------------------------------
 * Faculty and news
 * ---------------------------------------------------------------------- */

/** Faculty in a group (term ID), by Order then name. All faculty when $term_id is 0. */
function clue_faculty( $term_id = 0, $exclude = array(), $limit = -1 ) {
	$args = array(
		'post_type'      => 'faculty',
		'post_status'    => 'publish',
		'posts_per_page' => $limit,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'post__not_in'   => $exclude,
	);
	if ( $term_id ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'faculty_group', 'terms' => (int) $term_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $args );
}

function clue_faculty_title( $post ) {
	return (string) get_post_meta( is_object( $post ) ? $post->ID : $post, 'job_title', true );
}

/** Profile URL, or '' when the profile has no page of its own yet (no bio). */
function clue_faculty_url( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	return ( trim( $post->post_content ) || get_post_meta( $post->ID, 'summary', true ) ) ? get_permalink( $post ) : '';
}

/** The story's tags as "Awards · Horticulture". */
function clue_story_tags( $post_id = null ) {
	$tags = get_the_tags( $post_id );
	return $tags ? implode( ' · ', wp_list_pluck( $tags, 'name' ) ) : '';
}

/** Newest sticky story, else newest story. */
function clue_featured_story_id() {
	$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
	$args   = array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids', 'ignore_sticky_posts' => true );
	if ( $sticky ) {
		$found = get_posts( $args + array( 'post__in' => $sticky ) );
		if ( $found ) {
			return (int) $found[0];
		}
	}
	$found = get_posts( $args );
	return $found ? (int) $found[0] : 0;
}

/** County offices from Site Settings, keyed by county name. */
function clue_county_offices() {
	$out = array();
	foreach ( (array) clue_opt( 'counties', array() ) as $row ) {
		if ( empty( $row['county'] ) ) {
			continue;
		}
		$out[ $row['county'] ] = array(
			'coordinator' => (string) $row['coordinator'],
			'phone'       => (string) $row['phone'],
			'fax'         => (string) $row['fax'],
			'email'       => (string) $row['email'],
			'map'         => clue_img_url( $row['map'], 'medium' ),
		);
	}
	return $out;
}

function clue_florida_counties() {
	return array( 'Alachua', 'Baker', 'Bay', 'Bradford', 'Brevard', 'Broward', 'Calhoun', 'Charlotte', 'Citrus', 'Clay', 'Collier', 'Columbia', 'DeSoto', 'Dixie', 'Duval', 'Escambia', 'Flagler', 'Franklin', 'Gadsden', 'Gilchrist', 'Glades', 'Gulf', 'Hamilton', 'Hardee', 'Hendry', 'Hernando', 'Highlands', 'Hillsborough', 'Holmes', 'Indian River', 'Jackson', 'Jefferson', 'Lafayette', 'Lake', 'Lee', 'Leon', 'Levy', 'Liberty', 'Madison', 'Manatee', 'Marion', 'Martin', 'Miami-Dade', 'Monroe', 'Nassau', 'Okaloosa', 'Okeechobee', 'Orange', 'Osceola', 'Palm Beach', 'Pasco', 'Pinellas', 'Polk', 'Putnam', 'St. Johns', 'St. Lucie', 'Santa Rosa', 'Sarasota', 'Seminole', 'Sumter', 'Suwannee', 'Taylor', 'Union', 'Volusia', 'Wakulla', 'Walton', 'Washington' );
}
