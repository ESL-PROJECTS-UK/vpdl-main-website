<?php
/**
 * VPDL Settings Tab: About (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_about_settings() {
	$fields = array(
		'vpdl_about_hero_title'   => array( 'sanitize_textarea_field', "MORE THAN JUST ARCHITECTS.\nINTEGRATED DESIGN & DEVELOPMENT." ),
		'vpdl_about_hero_lead'    => array( 'sanitize_textarea_field', 'Volume Planning & Developments Ltd (VPDL) provides comprehensive project management, civil and structural engineering, planning design, and high-yield property investment consultancy across Wales, South West England (Newport/Bristol), Northern England, and international hubs.' ),
		'vpdl_about_hubs_summary' => array( 'sanitize_text_field', 'South Wales, Newport, Bristol, Northern England, London, Dhaka & Johor.' ),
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
add_action( 'admin_init', 'vpdl_register_tab_about_settings' );

function vpdl_render_tab_about_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormAbout">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'About', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Executive hero copy and regional/international hub summary for the About page.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_about_hero_title"><?php esc_html_e( 'About Hero Title', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_about_hero_title" name="vpdl_about_hero_title" rows="2" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_about_hero_title', "MORE THAN JUST ARCHITECTS.\nINTEGRATED DESIGN & DEVELOPMENT." ) ); ?></textarea></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_about_hero_lead"><?php esc_html_e( 'About Hero Lead', 'vpdl-theme' ); ?></label></th>
				<td><textarea id="vpdl_about_hero_lead" name="vpdl_about_hero_lead" rows="3" class="large-text"><?php echo esc_textarea( (string) get_option( 'vpdl_about_hero_lead', 'Volume Planning & Developments Ltd (VPDL) provides comprehensive project management, civil and structural engineering, planning design, and high-yield property investment consultancy across Wales, South West England (Newport/Bristol), Northern England, and international hubs.' ) ); ?></textarea></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_about_hubs_summary"><?php esc_html_e( 'Regional & International Hubs', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_about_hubs_summary" name="vpdl_about_hubs_summary" value="<?php echo esc_attr( get_option( 'vpdl_about_hubs_summary', 'South Wales, Newport, Bristol, Northern England, London, Dhaka & Johor.' ) ); ?>" class="large-text"></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save About Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveAbout', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_about', 'vpdl_render_tab_about_content' ); 