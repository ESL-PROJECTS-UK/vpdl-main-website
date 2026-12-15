<?php
/**
 * VPDL Settings Tab: Footer (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_footer_settings() {
	$fields = array(
		'vpdl_footer_cta_heading'      => array( 'sanitize_textarea_field', "LET'S BUILD\nWHAT'S NEXT." ),
		'vpdl_footer_cta_text'         => array( 'sanitize_textarea_field', 'Tell us about your project and we will help you understand the next step — from planning and design through to structural calculations and construction delivery.' ),
		'vpdl_footer_whatsapp_number'  => array( 'sanitize_text_field', '443333445807' ),
		'vpdl_footer_whatsapp_label'   => array( 'sanitize_text_field', 'WhatsApp: +44 3333 445 807' ),
		'vpdl_footer_whatsapp_message' => array( 'sanitize_text_field', 'Hello VPDL team, I would like to discuss a project.' ),
		'vpdl_footer_summary'          => array( 'sanitize_textarea_field', 'Volume Planning and Developments Limited provides comprehensive civil, structural, planning, and property development consultancy across the UK.' ),
		'vpdl_footer_linkedin_url'     => array( 'esc_url_raw', 'https://linkedin.com' ),
		'vpdl_footer_facebook_url'     => array( 'esc_url_raw', 'https://facebook.com' ),
		'vpdl_footer_legal_note'       => array( 'sanitize_textarea_field', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED. Registered in England & Wales (Company No: 08456916). In market since 2013.' ),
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
add_action( 'admin_init', 'vpdl_register_tab_footer_settings' );

function vpdl_render_tab_footer_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormFooter">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Footer', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Pre-footer CTA, WhatsApp desk, brand summary, social profiles, and legal statement.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_footer_cta_heading"><?php esc_html_e( 'Pre-Footer CTA Heading', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_footer_cta_heading" name="vpdl_footer_cta_heading" rows="2" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_footer_cta_heading', "LET'S BUILD\nWHAT'S NEXT." ) ); ?></textarea></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_cta_text"><?php esc_html_e( 'Pre-Footer CTA Description', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_footer_cta_text" name="vpdl_footer_cta_text" rows="3" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_footer_cta_text', 'Tell us about your project and we will help you understand the next step — from planning and design through to structural calculations and construction delivery.' ) ); ?></textarea></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_whatsapp_number"><?php esc_html_e( 'WhatsApp Number (Digits Only)', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_footer_whatsapp_number" name="vpdl_footer_whatsapp_number" value="<?php echo esc_attr( get_option( 'vpdl_footer_whatsapp_number', '443333445807' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_whatsapp_label"><?php esc_html_e( 'WhatsApp Button Label', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_footer_whatsapp_label" name="vpdl_footer_whatsapp_label" value="<?php echo esc_attr( get_option( 'vpdl_footer_whatsapp_label', 'WhatsApp: +44 3333 445 807' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_whatsapp_message"><?php esc_html_e( 'Default WhatsApp Prefill Message', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_footer_whatsapp_message" name="vpdl_footer_whatsapp_message" value="<?php echo esc_attr( get_option( 'vpdl_footer_whatsapp_message', 'Hello VPDL team, I would like to discuss a project.' ) ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_summary"><?php esc_html_e( 'Footer Brand Summary', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_footer_summary" name="vpdl_footer_summary" rows="3" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_footer_summary', 'Volume Planning and Developments Limited provides comprehensive civil, structural, planning, and property development consultancy across the UK.' ) ); ?></textarea></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_linkedin_url"><?php esc_html_e( 'LinkedIn URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_footer_linkedin_url" name="vpdl_footer_linkedin_url" value="<?php echo esc_attr( get_option( 'vpdl_footer_linkedin_url', 'https://linkedin.com' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_facebook_url"><?php esc_html_e( 'Facebook URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_footer_facebook_url" name="vpdl_footer_facebook_url" value="<?php echo esc_attr( get_option( 'vpdl_footer_facebook_url', 'https://facebook.com' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_footer_legal_note"><?php esc_html_e( 'Statutory Legal Statement', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_footer_legal_note" name="vpdl_footer_legal_note" rows="2" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_footer_legal_note', 'VOLUME PLANNING AND DEVELOPMENTS LIMITED. Registered in England & Wales (Company No: 08456916). In market since 2013.' ) ); ?></textarea></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Footer Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveFooter', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_footer', 'vpdl_render_tab_footer_content' );