<?php
/**
 * Theme supports, menus, assets.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'clue-card', 600, 400, true );
	add_image_size( 'clue-portrait', 500, 500, true );

	register_nav_menus( array(
		'primary' => __( 'Main menu (header and mobile)', 'clue' ),
		'footer'  => __( 'Footer link columns (top level = column heading)', 'clue' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'clue-uikit', clue_asset( 'css/uikit.min.css' ), array(), CLUE_VERSION );
	wp_enqueue_style( 'clue-layout', clue_asset( 'css/layout.css' ), array( 'clue-uikit' ), CLUE_VERSION );
	wp_enqueue_style( 'clue-site', clue_asset( 'css/site.css' ), array( 'clue-layout' ), CLUE_VERSION . '.' . filemtime( get_template_directory() . '/assets/css/site.css' ) );
	wp_enqueue_style( 'clue-sections', clue_asset( 'css/sections.css' ), array( 'clue-site' ), CLUE_VERSION );

	wp_enqueue_script( 'clue-uikit', clue_asset( 'js/uikit.min.js' ), array(), CLUE_VERSION, false );
	wp_enqueue_script( 'clue-uikit-icons', clue_asset( 'js/uikit-icons.min.js' ), array( 'clue-uikit' ), CLUE_VERSION, false );
	wp_enqueue_script( 'clue-site', clue_asset( 'js/site.js' ), array( 'clue-uikit' ), CLUE_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( clue_asset( 'images/favicon.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( clue_asset( 'images/apple-touch-icon.png' ) ) );
}, 5 );

// Meta description: the page's field, a story's excerpt or a profile's summary.
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || ! is_singular() ) {
		return;
	}
	$desc = '';
	if ( clue_acf_active() ) {
		$desc = is_singular( 'faculty' ) ? get_field( 'summary' ) : get_field( 'meta_description' );
	}
	if ( ! $desc && has_excerpt() ) {
		$desc = get_the_excerpt();
	}
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	}
}, 2 );

// Pages and profiles are built from fields, so they use the classic screen.
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return in_array( $post_type, array( 'page', 'faculty' ), true ) ? false : $use;
}, 10, 2 );

// Search covers pages, stories and faculty profiles.
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', array( 'page', 'post', 'faculty' ) );
		$query->set( 'posts_per_page', 12 );
	}
} );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
