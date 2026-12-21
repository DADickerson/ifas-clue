<?php
/**
 * ACF field groups, registered in PHP so they travel with the theme.
 * Keys come from names: field_{group}_{parent}_{name}, e.g. field_clue_page_sections.
 * inc/seed.php relies on this.
 */

defined( 'ABSPATH' ) || exit;

function clue_f( $type, $name, $label, $extra = array() ) {
	return array_merge( array( 'type' => $type, 'name' => $name, 'label' => $label ), $extra );
}
function clue_f_image( $name, $label, $extra = array() ) {
	return clue_f( 'image', $name, $label, array_merge( array( 'return_format' => 'id', 'preview_size' => 'medium' ), $extra ) );
}
function clue_f_link( $name = 'button', $label = 'Button', $extra = array() ) {
	return clue_f( 'link', $name, $label, array_merge( array( 'return_format' => 'array' ), $extra ) );
}
function clue_f_text( $name = 'text', $label = 'Text', $rows = 3 ) {
	return clue_f( 'textarea', $name, $label, array( 'rows' => $rows, 'new_lines' => '' ) );
}
function clue_f_editor( $name = 'text', $label = 'Text', $toolbar = 'basic' ) {
	return clue_f( 'wysiwyg', $name, $label, array( 'tabs' => 'all', 'toolbar' => $toolbar, 'media_upload' => 0 ) );
}
function clue_f_crumbs() {
	return clue_f( 'true_false', 'breadcrumbs', 'Show breadcrumbs and use the heading as the page title (H1)', array( 'ui' => 1, 'default_value' => 0 ) );
}
function clue_f_buttons( $name = 'buttons', $label = 'Buttons' ) {
	return clue_f( 'repeater', $name, $label, array(
		'layout'       => 'table',
		'button_label' => 'Add Button',
		'sub_fields'   => array(
			clue_f_link( 'link', 'Link' ),
			clue_f( 'select', 'style', 'Style', array( 'choices' => array( 'primary' => 'Blue', 'secondary' => 'Orange', 'text' => 'Text link' ), 'default_value' => 'primary' ) ),
		),
	) );
}

function clue_acf_keyify( array $fields, $prefix ) {
	foreach ( $fields as $i => $field ) {
		$fields[ $i ]['key'] = 'field_' . $prefix . '_' . $field['name'];
		if ( ! empty( $field['sub_fields'] ) ) {
			$fields[ $i ]['sub_fields'] = clue_acf_keyify( $field['sub_fields'], $prefix . '_' . $field['name'] );
		}
		if ( ! empty( $field['layouts'] ) ) {
			$layouts = array();
			foreach ( $field['layouts'] as $name => $layout ) {
				$key                  = 'layout_' . $prefix . '_' . $field['name'] . '_' . $name;
				$layout['key']        = $key;
				$layout['name']       = $name;
				$layout['display']    = isset( $layout['display'] ) ? $layout['display'] : 'block';
				$layout['sub_fields'] = clue_acf_keyify( isset( $layout['sub_fields'] ) ? $layout['sub_fields'] : array(), $prefix . '_' . $field['name'] . '_' . $name );
				$layouts[ $key ]      = $layout;
			}
			$fields[ $i ]['layouts'] = $layouts;
		}
	}
	return $fields;
}

function clue_add_group( $key, $title, $fields, $location, $extra = array() ) {
	acf_add_local_field_group( array_merge( array(
		'key'      => 'group_' . $key,
		'title'    => $title,
		'fields'   => clue_acf_keyify( $fields, $key ),
		'location' => $location,
	), $extra ) );
}

function clue_section_layouts() {
	return array(
		'hero'              => array(
			'label'      => 'Home Hero',
			'sub_fields' => array(
				clue_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 30 ) ) ),
				clue_f( 'textarea', 'title', 'Title', array( 'rows' => 3, 'new_lines' => '', 'instructions' => 'One line per row of the stacked title.', 'wrapper' => array( 'width' => 35 ) ) ),
				clue_f_text( 'text', 'Text', 3 ),
			),
		),
		'page_banner'       => array(
			'label'      => 'Photo Banner',
			'display'    => 'row',
			'sub_fields' => array( clue_f_image( 'image', 'Photo', array( 'instructions' => 'The photo\'s Alt Text describes it for screen readers.' ) ) ),
		),
		'news_hero'         => array(
			'label'      => 'Photo Banner with Title',
			'display'    => 'row',
			'sub_fields' => array( clue_f_image( 'image', 'Photo' ), clue_f( 'text', 'title', 'Title' ) ),
		),
		'featured_story'    => array(
			'label'      => 'Featured Story Strip',
			'sub_fields' => array(
				clue_f( 'text', 'heading', 'Heading', array( 'default_value' => 'Featured Stories', 'wrapper' => array( 'width' => 40 ) ) ),
				clue_f( 'post_object', 'story', 'Story', array( 'post_type' => array( 'post' ), 'return_format' => 'id', 'allow_null' => 1, 'instructions' => 'Leave empty for the newest story marked "Stick to the top", else the newest story.', 'wrapper' => array( 'width' => 60 ) ) ),
			),
		),
		'program_cards'     => array(
			'label'      => 'Program Cards',
			'sub_fields' => array(
				clue_f( 'repeater', 'cards', 'Cards', array(
					'layout'       => 'block',
					'button_label' => 'Add Card',
					'sub_fields'   => array(
						clue_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 30 ) ) ),
						clue_f( 'text', 'title', 'Title', array( 'wrapper' => array( 'width' => 70 ) ) ),
						clue_f_text( 'text', 'Text', 2 ),
						clue_f_buttons(),
					),
				) ),
			),
		),
		'callout'           => array(
			'label'      => 'Callout (title + button)',
			'display'    => 'row',
			'sub_fields' => array( clue_f( 'text', 'title', 'Title' ), clue_f_link() ),
		),
		'video'             => array(
			'label'      => 'Video + Text (blue)',
			'sub_fields' => array(
				clue_f( 'oembed', 'video', 'YouTube video', array( 'instructions' => 'Paste the YouTube address.' ) ),
				clue_f( 'text', 'heading', 'Heading' ),
				clue_f_text( 'text', 'Text', 4 ),
				clue_f_buttons(),
			),
		),
		'faculty_spotlight' => array(
			'label'      => 'Faculty Spotlight',
			'sub_fields' => array(
				clue_f( 'text', 'heading', 'Heading', array( 'default_value' => 'Faculty Spotlight' ) ),
				clue_f( 'relationship', 'people', 'Faculty', array( 'post_type' => array( 'faculty' ), 'return_format' => 'id', 'max' => 2, 'filters' => array( 'search' ), 'instructions' => 'Up to two. Their photo, title and Summary are shown.' ) ),
			),
		),
		'intro'             => array(
			'label'      => 'Intro (text + side image)',
			'sub_fields' => array(
				clue_f_crumbs(),
				clue_f( 'text', 'heading', 'Heading' ),
				clue_f_text( 'lead', 'Lead sentence', 2 ),
				clue_f_editor(),
				clue_f_image( 'side_image', 'Side image', array( 'wrapper' => array( 'width' => 50 ) ) ),
				clue_f_link( 'side_link', 'Link under the side image', array( 'wrapper' => array( 'width' => 50 ) ) ),
			),
		),
		'text_photos'       => array(
			'label'      => 'Text + Stacked Photos',
			'sub_fields' => array(
				clue_f( 'select', 'side', 'Photos on the', array( 'choices' => array( 'left' => 'Left', 'right' => 'Right' ), 'default_value' => 'left', 'wrapper' => array( 'width' => 33 ) ) ),
				clue_f( 'true_false', 'muted', 'Grey background', array( 'ui' => 1, 'wrapper' => array( 'width' => 33 ) ) ),
				clue_f( 'text', 'heading', 'Heading (optional)', array( 'wrapper' => array( 'width' => 34 ) ) ),
				clue_f_editor( 'text', 'Text', 'full' ),
				clue_f_buttons(),
				clue_f_image( 'photo_back', 'Back photo', array( 'wrapper' => array( 'width' => 50 ) ) ),
				clue_f_image( 'photo_front', 'Front photo', array( 'wrapper' => array( 'width' => 50 ) ) ),
			),
		),
		'banner_heading'    => array(
			'label'      => 'Photo Band with Heading',
			'display'    => 'row',
			'sub_fields' => array( clue_f_image( 'image', 'Photo' ), clue_f( 'text', 'heading', 'Heading' ) ),
		),
		'focus_areas'       => array(
			'label'      => 'Focus Areas',
			'sub_fields' => array(
				clue_f_editor( 'lead', 'Intro' ),
				clue_f( 'repeater', 'areas', 'Areas', array(
					'layout'       => 'table',
					'button_label' => 'Add Area',
					'sub_fields'   => array( clue_f_link( 'link', 'Title and link' ) ),
				) ),
				clue_f_editor( 'note', 'Note below' ),
			),
		),
		'topic'             => array(
			'label'      => 'Topic Page (text + quick links)',
			'sub_fields' => array(
				clue_f_crumbs(),
				clue_f( 'text', 'heading', 'Heading' ),
				clue_f_text( 'lead', 'Lead', 2 ),
				clue_f_editor( 'text', 'Text' ),
				clue_f( 'repeater', 'links', 'Topic links', array(
					'layout'       => 'table',
					'button_label' => 'Add Link',
					'sub_fields'   => array( clue_f_link( 'link', 'Link' ) ),
				) ),
				clue_f( 'text', 'box_heading', 'Quick links heading', array( 'default_value' => 'Quick Links' ) ),
				clue_f( 'repeater', 'quick_links', 'Quick links', array(
					'layout'       => 'block',
					'button_label' => 'Add Quick Link',
					'sub_fields'   => array(
						clue_f( 'text', 'label', 'Label', array( 'wrapper' => array( 'width' => 40 ) ) ),
						clue_f( 'url', 'url', 'Link (leave empty for a heading with sub-links)', array( 'wrapper' => array( 'width' => 60 ) ) ),
						clue_f( 'repeater', 'children', 'Sub-links', array(
							'layout'       => 'table',
							'button_label' => 'Add Sub-link',
							'sub_fields'   => array( clue_f_link( 'link', 'Link' ) ),
						) ),
					),
				) ),
				clue_f_image( 'box_image', 'Image under the quick links' ),
			),
		),
		'faculty_grid'      => array(
			'label'      => 'Faculty Grid',
			'sub_fields' => array(
				clue_f( 'message', 'note', 'How it works', array( 'message' => 'People come from Faculty in the admin menu: everyone in the chosen Faculty Group, by Order, then name.' ) ),
				clue_f_crumbs(),
				clue_f( 'text', 'heading', 'Heading', array( 'wrapper' => array( 'width' => 50 ) ) ),
				clue_f( 'taxonomy', 'group', 'Faculty group', array( 'taxonomy' => 'faculty_group', 'field_type' => 'select', 'return_format' => 'id', 'add_term' => 1, 'load_terms' => 0, 'save_terms' => 0, 'allow_null' => 1, 'wrapper' => array( 'width' => 50 ) ) ),
			),
		),
		'cta_band'          => array(
			'label'      => 'Call to Action Band (grey)',
			'display'    => 'row',
			'sub_fields' => array( clue_f( 'text', 'heading', 'Heading' ), clue_f_link() ),
		),
		'news_list'         => array(
			'label'      => 'News List + Sidebar',
			'sub_fields' => array(
				clue_f( 'message', 'note', 'How it works', array( 'message' => 'Lists stories from Posts, newest first, with pages. The sidebar shows stories marked "Stick to the top", then the links below.' ) ),
				clue_f( 'number', 'count', 'Stories per page', array( 'default_value' => 6, 'min' => 1, 'max' => 30 ) ),
				clue_f( 'repeater', 'sidebar_links', 'Extra sidebar links', array(
					'layout'       => 'block',
					'button_label' => 'Add Link',
					'sub_fields'   => array( clue_f_link( 'link', 'Title and link' ), clue_f_text( 'text', 'Short text', 2 ) ),
				) ),
			),
		),
		'page_intro'        => array(
			'label'      => 'Page Title + Lead (grey)',
			'sub_fields' => array( clue_f( 'text', 'heading', 'Heading' ), clue_f_text( 'lead', 'Lead', 3 ) ),
		),
		'county_finder'     => array(
			'label'      => 'County Office Finder',
			'sub_fields' => array(
				clue_f( 'message', 'note', 'How it works', array( 'message' => 'County details come from Site Settings → County Offices. Counties without details show placeholders.' ) ),
				clue_f( 'select', 'default', 'County shown first', array( 'choices' => array_combine( clue_florida_counties(), clue_florida_counties() ), 'default_value' => 'Alachua' ) ),
				clue_f_editor( 'help', 'Help text under the picker' ),
			),
		),
	);
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	clue_add_group( 'clue_page', 'Page Sections', array(
		clue_f( 'flexible_content', 'sections', 'Sections', array( 'button_label' => 'Add Section', 'layouts' => clue_section_layouts() ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ), array(
		'hide_on_screen' => array( 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image' ),
	) );

	clue_add_group( 'clue_seo', 'Search Engines', array(
		clue_f_text( 'meta_description', 'Meta description', 2 ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ), array( 'position' => 'side', 'menu_order' => 10 ) );

	clue_add_group( 'clue_faculty', 'Profile', array(
		clue_f( 'text', 'job_title', 'Title or department', array( 'instructions' => 'Shown under the name, e.g. "Director" or "Environmental Horticulture".', 'wrapper' => array( 'width' => 50 ) ) ),
		clue_f( 'text', 'department', 'Department (contact box)', array( 'wrapper' => array( 'width' => 50 ) ) ),
		clue_f_text( 'summary', 'Summary', 3 ),
		clue_f( 'message', 'bio_note', 'Biography', array( 'message' => 'The editor above is the rest of the biography. A profile with neither a summary nor a biography links to email instead of its own page.' ) ),
		clue_f( 'textarea', 'research', 'Research focus', array( 'rows' => 4, 'new_lines' => '', 'instructions' => 'One item per line.' ) ),
		clue_f( 'repeater', 'publications', 'Publication links', array(
			'layout'       => 'table',
			'button_label' => 'Add Link',
			'sub_fields'   => array( clue_f_link( 'link', 'Link' ) ),
		) ),
		clue_f_text( 'address', 'Office address', 4 ),
		clue_f( 'text', 'phone', 'Phone', array( 'wrapper' => array( 'width' => 50 ) ) ),
		clue_f( 'email', 'email', 'Email', array( 'wrapper' => array( 'width' => 50 ) ) ),
		clue_f_link( 'social', 'Social button (e.g. Follow @mddukes)' ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'faculty' ) ) ), array( 'position' => 'normal' ) );

	clue_add_group( 'clue_post', 'Story Details', array(
		clue_f( 'text', 'byline', 'Byline', array( 'instructions' => 'e.g. "By Jennifer Sykes". The date is added automatically.' ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ), array( 'position' => 'side' ) );

	clue_add_group( 'clue_opt', 'Site Settings', array(
		clue_f( 'tab', 'tab_brand', 'Header & Footer' ),
		clue_f_image( 'logo', 'Header logo', array( 'wrapper' => array( 'width' => 50 ) ) ),
		clue_f_image( 'footer_logo', 'Footer logo', array( 'wrapper' => array( 'width' => 50 ) ) ),
		clue_f( 'text', 'contact_heading', 'Footer contact heading', array( 'default_value' => 'Contact' ) ),
		clue_f_editor( 'contact', 'Footer contact details' ),
		clue_f( 'repeater', 'social', 'Social links', array(
			'layout'       => 'table',
			'button_label' => 'Add Link',
			'sub_fields'   => array(
				clue_f( 'select', 'network', 'Network', array( 'choices' => array( 'twitter' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube' ) ) ),
				clue_f( 'url', 'url', 'Address' ),
			),
		) ),
		clue_f( 'text', 'copyright', 'Copyright line', array( 'default_value' => 'University of Florida, UF/IFAS Center for Land Use Efficiency. An Equal Opportunity Institution.' ) ),
		clue_f( 'tab', 'tab_counties', 'County Offices' ),
		clue_f( 'repeater', 'counties', 'County offices', array(
			'instructions' => 'Shown by the County Office Finder on the Contact page.',
			'layout'       => 'table',
			'button_label' => 'Add County',
			'collapsed'    => 'field_clue_opt_counties_county',
			'sub_fields'   => array(
				clue_f( 'select', 'county', 'County', array( 'choices' => array_combine( clue_florida_counties(), clue_florida_counties() ) ) ),
				clue_f( 'text', 'coordinator', 'Coordinator' ),
				clue_f( 'text', 'phone', 'Phone' ),
				clue_f( 'text', 'fax', 'Fax' ),
				clue_f( 'email', 'email', 'Email' ),
				clue_f_image( 'map', 'Map outline', array( 'preview_size' => 'thumbnail' ) ),
			),
		) ),
	), array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'clue-settings' ) ) ) );
} );
