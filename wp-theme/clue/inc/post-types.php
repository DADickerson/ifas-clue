<?php
/**
 * Faculty: one entry per person with a profile page (/faculty/michael-dukes/), sorted into
 * Faculty Groups (Faculty, Affiliated Faculty). News stories are regular Posts.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'faculty', array(
		'labels'        => array(
			'name'          => __( 'Faculty', 'clue' ),
			'singular_name' => __( 'Faculty Member', 'clue' ),
			'add_new_item'  => __( 'Add Faculty Member', 'clue' ),
			'edit_item'     => __( 'Edit Faculty Member', 'clue' ),
			'all_items'     => __( 'All Faculty', 'clue' ),
			'search_items'  => __( 'Search Faculty', 'clue' ),
		),
		'public'        => true,
		'has_archive'   => false, // the Faculty page lists them, built from sections
		'rewrite'       => array( 'slug' => 'faculty', 'with_front' => false ),
		'menu_position' => 21,
		'menu_icon'     => 'dashicons-welcome-learn-more',
		'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'show_in_rest'  => true,
	) );

	register_taxonomy( 'faculty_group', 'faculty', array(
		'labels'            => array(
			'name'          => __( 'Faculty Groups', 'clue' ),
			'singular_name' => __( 'Faculty Group', 'clue' ),
			'add_new_item'  => __( 'Add Faculty Group', 'clue' ),
		),
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
	) );
} );

add_filter( 'enter_title_here', function ( $title, $post ) {
	return 'faculty' === $post->post_type ? __( 'Full name, e.g. Dr. Michael Dukes', 'clue' ) : $title;
}, 10, 2 );

// Photo and title columns on the Faculty list.
add_filter( 'manage_faculty_posts_columns', function ( $cols ) {
	return array_slice( $cols, 0, 1, true ) + array( 'clue_photo' => __( 'Photo', 'clue' ) ) + array_slice( $cols, 1, 1, true ) + array( 'clue_role' => __( 'Title / department', 'clue' ) ) + array_slice( $cols, 2, null, true );
} );
add_action( 'manage_faculty_posts_custom_column', function ( $col, $post_id ) {
	if ( 'clue_photo' === $col ) {
		echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'border-radius:50%;object-fit:cover;width:48px;height:48px' ) );
	} elseif ( 'clue_role' === $col ) {
		echo esc_html( get_post_meta( $post_id, 'job_title', true ) );
	}
}, 10, 2 );
