<?php
/**
 * VPDL Settings Tab: Services (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_services_settings() {
	$fields = array(
		'vpdl_services_page_url' => array( 'esc_url_raw', home_url( '/services' ) ),
		'vpdl_services_lead'     => array( 'sanitize_textarea_field', 'Eliminating the friction between conceptual design, statutory planning permissions, Eurocode structural calculations, and live site management.' ),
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
add_action( 'admin_init', 'vpdl_register_tab_services_settings' );

function vpdl_render_tab_services_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormServices">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Services', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Services page URL and discipline directory overview copy.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_services_page_url"><?php esc_html_e( 'Services Page URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_services_page_url" name="vpdl_services_page_url" value="<?php echo esc_attr( get_option( 'vpdl_services_page_url', home_url( '/services' ) ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_services_lead"><?php esc_html_e( 'Services Hero Lead', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_services_lead" name="vpdl_services_lead" rows="3" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_services_lead', 'Eliminating the friction between conceptual design, statutory planning permissions, Eurocode structural calculations, and live site management.' ) ); ?></textarea></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Services Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveServices', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_services', 'vpdl_render_tab_services_content' );