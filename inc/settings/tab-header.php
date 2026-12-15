<?php
/**
 * VPDL Settings Tab: Header (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_header_settings() {
	$fields = array(
		'vpdl_header_direct_label'  => array( 'sanitize_text_field', 'DIRECT' ),
		'vpdl_header_email_label'   => array( 'sanitize_text_field', 'EMAIL' ),
		'vpdl_header_hours'         => array( 'sanitize_text_field', 'Mon–Fri · 08:33–17:30 GMT' ),
		'vpdl_header_calc_label'    => array( 'sanitize_text_field', 'Calculate in 60s' ),
		'vpdl_header_calc_badge'    => array( 'sanitize_text_field', 'Free' ),
		'vpdl_client_portal_url'    => array( 'esc_url_raw', home_url( '/client-portal' ) ),
		'vpdl_quote_calculator_url' => array( 'esc_url_raw', home_url( '/quote-calculator' ) ),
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
add_action( 'admin_init', 'vpdl_register_tab_header_settings' );

function vpdl_render_tab_header_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormHeader">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Header', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Topbar contact labels, operating hours, client portal & calculator action links.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_header_direct_label"><?php esc_html_e( 'Direct Phone Badge Label', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_header_direct_label" name="vpdl_header_direct_label" value="<?php echo esc_attr( get_option( 'vpdl_header_direct_label', 'DIRECT' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_header_email_label"><?php esc_html_e( 'Email Badge Label', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_header_email_label" name="vpdl_header_email_label" value="<?php echo esc_attr( get_option( 'vpdl_header_email_label', 'EMAIL' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_header_hours"><?php esc_html_e( 'Topbar Operating Hours', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_header_hours" name="vpdl_header_hours" value="<?php echo esc_attr( get_option( 'vpdl_header_hours', 'Mon–Fri · 08:33–17:30 GMT' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_header_calc_label"><?php esc_html_e( 'Calculator CTA Label', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_header_calc_label" name="vpdl_header_calc_label" value="<?php echo esc_attr( get_option( 'vpdl_header_calc_label', 'Calculate in 60s' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_header_calc_badge"><?php esc_html_e( 'Calculator Pill Badge', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_header_calc_badge" name="vpdl_header_calc_badge" value="<?php echo esc_attr( get_option( 'vpdl_header_calc_badge', 'Free' ) ); ?>" class="small-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_client_portal_url"><?php esc_html_e( 'Client Portal URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_client_portal_url" name="vpdl_client_portal_url" value="<?php echo esc_attr( get_option( 'vpdl_client_portal_url', home_url( '/client-portal' ) ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_quote_calculator_url"><?php esc_html_e( 'Quote Calculator URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_quote_calculator_url" name="vpdl_quote_calculator_url" value="<?php echo esc_attr( get_option( 'vpdl_quote_calculator_url', home_url( '/quote-calculator' ) ) ); ?>" class="regular-text"></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Header Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveHeader', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_header', 'vpdl_render_tab_header_content' );