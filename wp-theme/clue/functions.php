<?php
/**
 * UF/IFAS CLUE theme.
 */

defined( 'ABSPATH' ) || exit;

define( 'CLUE_VERSION', '1.0.0' );
define( 'CLUE_DIR', get_template_directory() );
define( 'CLUE_URI', get_template_directory_uri() );

require CLUE_DIR . '/inc/setup.php';
require CLUE_DIR . '/inc/helpers.php';
require CLUE_DIR . '/inc/post-types.php';
require CLUE_DIR . '/inc/acf.php';
require CLUE_DIR . '/inc/acf-fields.php';
require CLUE_DIR . '/inc/seed.php';

require get_template_directory() . '/inc/meta-description.php';
