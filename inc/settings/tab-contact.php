<?php
/**
 * VPDL Settings Tab: Contact Us (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_contact_settings() {
	$fields = array(
		'vpdl_contact_page_url'      => array( 'esc_url_raw', home_url( '/contact' ) ),
		'vpdl_consultation_page_url' => array( 'esc_url_raw', home_url( '/consultation' ) ),
		'vpdl_contact_hours'         => array( 'sanitize_text_field', 'Mon – Fri · 08:33 – 17:30 GMT' ),
		'vpdl_map_embed_url'         => array( 'esc_url_raw', 'https://maps.google.com/maps?q=182-184+High+Street+North,+East+Ham,+London+E6+2JA&t=&z=15&ie=UTF8&iwloc=&output=embed' ),
		'vpdl_map_directions_url'    => array( 'esc_url_raw', 'https://www.google.com/maps/dir/?api=1&destination=182-184+High+Street+North+London+E6+2JA' ),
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
add_action( 'admin_init', 'vpdl_register_tab_contact_settings' );

function vpdl_render_tab_contact_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormContact">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Contact Us', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Contact & consultation URLs, office hours, and Google Maps links.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_contact_page_url"><?php esc_html_e( 'Contact Page URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_contact_page_url" name="vpdl_contact_page_url" value="<?php echo esc_attr( get_option( 'vpdl_contact_page_url', home_url( '/contact' ) ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_consultation_page_url"><?php esc_html_e( 'Consultation Page URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_consultation_page_url" name="vpdl_consultation_page_url" value="<?php echo esc_attr( get_option( 'vpdl_consultation_page_url', home_url( '/consultation' ) ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_contact_hours"><?php esc_html_e( 'Office Operating Hours', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_contact_hours" name="vpdl_contact_hours" value="<?php echo esc_attr( get_option( 'vpdl_contact_hours', 'Mon – Fri · 08:33 – 17:30 GMT' ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_map_embed_url"><?php esc_html_e( 'Google Map Embed URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_map_embed_url" name="vpdl_map_embed_url" value="<?php echo esc_attr( get_option( 'vpdl_map_embed_url', 'https://maps.google.com/maps?q=182-184+High+Street+North,+East+Ham,+London+E6+2JA&t=&z=15&ie=UTF8&iwloc=&output=embed' ) ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_map_directions_url"><?php esc_html_e( 'Google Map Directions URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_map_directions_url" name="vpdl_map_directions_url" value="<?php echo esc_attr( get_option( 'vpdl_map_directions_url', 'https://www.google.com/maps/dir/?api=1&destination=182-184+High+Street+North+London+E6+2JA' ) ); ?>" class="large-text"></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Contact Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveContact', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_contact', 'vpdl_render_tab_contact_content' );