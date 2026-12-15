<?php
/**
 * VPDL Settings Tab: Practice (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_practice_settings() {
	$fields = array(
		'vpdl_business_name' => array( 'sanitize_text_field', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' ),
		'vpdl_company_tag'   => array( 'sanitize_text_field', 'Offers Project Management, Civil and Structural Engineering, Planning and Survey Services' ),
		'vpdl_address'       => array( 'sanitize_text_field', 'ESL Office 256B, 182-184 High Street North, London, England, E6 2JA' ),
		'vpdl_phone'         => array( 'sanitize_text_field', '+44 (0) 3333 44 5807' ),
		'vpdl_email'         => array( 'sanitize_email', 'vpdl.uk@gmail.com' ),
		'vpdl_reg_no'        => array( 'sanitize_text_field', '08456916' ),
		'vpdl_vat_number'    => array( 'sanitize_text_field', '' ),
		'vpdl_currency'      => array( 'sanitize_text_field', '£' ),
		'vpdl_logo_url'      => array( 'esc_url_raw', '' ),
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
add_action( 'admin_init', 'vpdl_register_tab_practice_settings' );

function vpdl_render_tab_practice_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormPractice">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Practice', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Registered business name, address, phone, email, registration numbers, and logo.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_business_name"><?php esc_html_e( 'Registered Business Name', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_business_name" name="vpdl_business_name" value="<?php echo esc_attr( get_option( 'vpdl_business_name', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_company_tag"><?php esc_html_e( 'Practice Tagline', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_company_tag" name="vpdl_company_tag" value="<?php echo esc_attr( get_option( 'vpdl_company_tag', 'Offers Project Management, Civil and Structural Engineering, Planning and Survey Services' ) ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_address"><?php esc_html_e( 'Office Address', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_address" name="vpdl_address" value="<?php echo esc_attr( get_option( 'vpdl_address', 'ESL Office 256B, 182-184 High Street North, London, England, E6 2JA' ) ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_phone"><?php esc_html_e( 'Direct Telephone', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_phone" name="vpdl_phone" value="<?php echo esc_attr( get_option( 'vpdl_phone', '+44 (0) 3333 44 5807' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_email"><?php esc_html_e( 'Practice Email', 'vpdl-theme' ); ?></label></th>
				<td><input type="email" id="vpdl_email" name="vpdl_email" value="<?php echo esc_attr( get_option( 'vpdl_email', 'vpdl.uk@gmail.com' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_reg_no"><?php esc_html_e( 'Company Registration No.', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_reg_no" name="vpdl_reg_no" value="<?php echo esc_attr( get_option( 'vpdl_reg_no', '08456916' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_vat_number"><?php esc_html_e( 'VAT Registration No.', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_vat_number" name="vpdl_vat_number" value="<?php echo esc_attr( get_option( 'vpdl_vat_number', '' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_currency"><?php esc_html_e( 'Currency Symbol', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_currency" name="vpdl_currency" value="<?php echo esc_attr( get_option( 'vpdl_currency', '£' ) ); ?>" class="small-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_logo_url"><?php esc_html_e( 'Custom Logo URL (Optional)', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_logo_url" name="vpdl_logo_url" value="<?php echo esc_attr( get_option( 'vpdl_logo_url', '' ) ); ?>" class="regular-text"></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Practice Settings', 'vpdl-theme' ), 'primary', 'vpdlSavePractice', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_practice', 'vpdl_render_tab_practice_content' );