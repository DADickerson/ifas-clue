<?php
/**
 * County office finder. The offices (Site Settings → County Offices) are printed as JSON for
 * site.js; the first county is also rendered in the HTML so it works before the script runs.
 */

defined( 'ABSPATH' ) || exit;

$clue_offices = clue_county_offices();
$clue_default = get_sub_field( 'default' ) ? get_sub_field( 'default' ) : 'Alachua';
$clue_first   = isset( $clue_offices[ $clue_default ] ) ? $clue_offices[ $clue_default ] : array();
$clue_ph      = __( 'TBD', 'clue' );
$clue_uid     = wp_unique_id( 'county-select-' );
?>
<div class="uk-section">
	<div class="uk-container">
		<div class="county-finder" uk-grid data-county-finder>
			<div class="uk-width-1-1 uk-width-1-3@m">
				<label for="<?php echo esc_attr( $clue_uid ); ?>" class="county-label"><?php esc_html_e( 'Select your county', 'clue' ); ?></label>
				<select id="<?php echo esc_attr( $clue_uid ); ?>" class="uk-select county-select">
					<?php foreach ( clue_florida_counties() as $clue_c ) : ?>
						<option value="<?php echo esc_attr( $clue_c ); ?>"<?php selected( $clue_default, $clue_c ); ?>><?php echo esc_html( $clue_c ); ?></option>
					<?php endforeach; ?>
				</select>
				<div class="county-help"><?php echo wp_kses_post( get_sub_field( 'help' ) ); ?></div>
			</div>
			<div class="uk-width-1-1 uk-width-expand@m">
				<div class="county-card" aria-live="polite">
					<div class="county-map">
						<img src="<?php echo esc_url( ! empty( $clue_first['map'] ) ? $clue_first['map'] : '' ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %s: county */ __( 'Map of %s County', 'clue' ), $clue_default ) ); ?>" class="county-map-img"<?php echo empty( $clue_first['map'] ) ? ' hidden' : ''; ?>>
						<span class="county-map-ph" uk-icon="icon: location; ratio: 3"<?php echo empty( $clue_first['map'] ) ? '' : ' hidden'; ?>></span>
					</div>
					<dl class="county-details">
						<div><dt><?php esc_html_e( 'County', 'clue' ); ?></dt><dd data-field="county"><?php echo esc_html( $clue_default ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Coordinator', 'clue' ); ?></dt><dd data-field="coordinator"><?php echo esc_html( ! empty( $clue_first['coordinator'] ) ? $clue_first['coordinator'] : $clue_ph ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Phone', 'clue' ); ?></dt><dd data-field="phone"><?php echo esc_html( ! empty( $clue_first['phone'] ) ? $clue_first['phone'] : $clue_ph ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Fax', 'clue' ); ?></dt><dd data-field="fax"><?php echo esc_html( ! empty( $clue_first['fax'] ) ? $clue_first['fax'] : $clue_ph ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Email', 'clue' ); ?></dt><dd data-field="email"><?php echo esc_html( ! empty( $clue_first['email'] ) ? $clue_first['email'] : $clue_ph ); ?></dd></div>
					</dl>
				</div>
			</div>
			<script type="application/json" class="county-data"><?php echo wp_json_encode( (object) $clue_offices, JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
		</div>
	</div>
</div>
