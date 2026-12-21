<?php
/**
 * Full-width photo banner at the top of inner pages.
 */

defined( 'ABSPATH' ) || exit;

$clue_id  = (int) get_sub_field( 'image' );
$clue_alt = $clue_id ? (string) get_post_meta( $clue_id, '_wp_attachment_image_alt', true ) : '';
if ( ! $clue_id ) {
	return;
}
?>
<div class="page-banner" style="background-image:url('<?php echo esc_url( clue_img_url( $clue_id ) ); ?>');"<?php echo $clue_alt ? ' role="img" aria-label="' . esc_attr( $clue_alt ) . '"' : ' aria-hidden="true"'; ?>></div>
