<?php
/**
 * VPDL Settings Tab: Guidelines (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_guidelines_settings() {
	$fields = array(
		'vpdl_guidelines_edition_tag' => array( 'sanitize_text_field', 'Statutory Framework · UK Building Law 2026 Edition' ),
		'vpdl_guidelines_lead'        => array( 'sanitize_textarea_field', 'An authoritative technical reference on town planning orders, Approved Documents, and statutory boundary rights.' ),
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
add_action( 'admin_init', 'vpdl_register_tab_guidelines_settings' );

function vpdl_render_tab_guidelines_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormGuidelines">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Guidelines', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Technical guidelines edition tag and overview copy.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_guidelines_edition_tag"><?php esc_html_e( 'Guidelines Edition Tag', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_guidelines_edition_tag" name="vpdl_guidelines_edition_tag" value="<?php echo esc_attr( get_option( 'vpdl_guidelines_edition_tag', 'Statutory Framework · UK Building Law 2026 Edition' ) ); ?>" class="large-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_guidelines_lead"><?php esc_html_e( 'Guidelines Overview Lead', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_guidelines_lead" name="vpdl_guidelines_lead" rows="3" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_guidelines_lead', 'An authoritative technical reference on town planning orders, Approved Documents, and statutory boundary rights.' ) ); ?></textarea></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Guidelines Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveGuidelines', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_guidelines', 'vpdl_render_tab_guidelines_content' );