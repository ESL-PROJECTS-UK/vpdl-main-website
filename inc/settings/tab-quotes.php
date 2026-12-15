<?php
/**
 * VPDL Settings Tab: Quotes (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_quotes_settings() {
	$fields = array(
		'vpdl_quote_default_sqm' => array( 'sanitize_text_field', '45' ),
		'vpdl_quote_vat_rate'    => array( 'sanitize_text_field', '20' ),
		'vpdl_quote_cta_label'   => array( 'sanitize_text_field', 'Lock Estimate & Book Free Consultation' ),
	);

	foreach ( $fields as $option_key => $meta ) {
		register_setting(
			'vpdl_theme_settings_group',
			$option_key,
			array(
				'type'              => 'string',
				'sanitize_callback' => $meta[0],
				'default'           => $meta[1],
			)
		);
	}
}
add_action( 'admin_init', 'vpdl_register_tab_quotes_settings' );

function vpdl_render_tab_quotes_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormQuotes">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Quotes', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Default estimator area, UK VAT rate, and quote submission button label.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_quote_default_sqm"><?php esc_html_e( 'Default Floor Area (sq m)', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_quote_default_sqm" name="vpdl_quote_default_sqm" value="<?php echo esc_attr( get_option( 'vpdl_quote_default_sqm', '45' ) ); ?>" class="small-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_quote_vat_rate"><?php esc_html_e( 'UK VAT Percentage (%)', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_quote_vat_rate" name="vpdl_quote_vat_rate" value="<?php echo esc_attr( get_option( 'vpdl_quote_vat_rate', '20' ) ); ?>" class="small-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_quote_cta_label"><?php esc_html_e( 'Quote Submission Button Label', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_quote_cta_label" name="vpdl_quote_cta_label" value="<?php echo esc_attr( get_option( 'vpdl_quote_cta_label', 'Lock Estimate & Book Free Consultation' ) ); ?>" class="regular-text"></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Quotes Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveQuotes', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_quotes', 'vpdl_render_tab_quotes_content' );