<?php
/**
 * VPDL Settings Tab: Projects (Self-contained).
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_register_tab_projects_settings() {
	$fields = array(
		'vpdl_projects_page_url'       => array( 'esc_url_raw', home_url( '/projects' ) ),
		'vpdl_project_single_url'      => array( 'esc_url_raw', home_url( '/project-single' ) ),
		'vpdl_projects_gdv_stat'       => array( 'sanitize_text_field', '£28M+' ),
		'vpdl_projects_clearance_stat' => array( 'sanitize_text_field', '100%' ),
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
add_action( 'admin_init', 'vpdl_register_tab_projects_settings' );

function vpdl_render_tab_projects_content() {
	?>
	<form method="post" action="options.php" class="vpdl-settings-card" id="vpdlFormProjects">
		<?php settings_fields( 'vpdl_theme_settings_group' ); ?>
		<div class="vpdl-settings-card-head">
			<h2><?php esc_html_e( 'Projects', 'vpdl-theme' ); ?></h2>
			<p><?php esc_html_e( 'Projects page URLs and headline performance metrics.', 'vpdl-theme' ); ?></p>
		</div>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="vpdl_projects_page_url"><?php esc_html_e( 'Projects Archive URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_projects_page_url" name="vpdl_projects_page_url" value="<?php echo esc_attr( get_option( 'vpdl_projects_page_url', home_url( '/projects' ) ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_project_single_url"><?php esc_html_e( 'Single Project Case Study URL', 'vpdl-theme' ); ?></label></th>
				<td><input type="url" id="vpdl_project_single_url" name="vpdl_project_single_url" value="<?php echo esc_attr( get_option( 'vpdl_project_single_url', home_url( '/project-single' ) ) ); ?>" class="regular-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_projects_gdv_stat"><?php esc_html_e( 'Delivered GDV Stat', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_projects_gdv_stat" name="vpdl_projects_gdv_stat" value="<?php echo esc_attr( get_option( 'vpdl_projects_gdv_stat', '£28M+' ) ); ?>" class="small-text"></td>
			</tr>
			<tr>
				<th scope="row"><label for="vpdl_projects_clearance_stat"><?php esc_html_e( 'Building Control Clearance Stat', 'vpdl-theme' ); ?></label></th>
				<td><input type="text" id="vpdl_projects_clearance_stat" name="vpdl_projects_clearance_stat" value="<?php echo esc_attr( get_option( 'vpdl_projects_clearance_stat', '100%' ) ); ?>" class="small-text"></td>
			</tr>
		</table>
		<div class="vpdl-settings-submit-bar">
			<?php submit_button( __( 'Save Projects Settings', 'vpdl-theme' ), 'primary', 'vpdlSaveProjects', false ); ?>
		</div>
	</form>
	<?php
}
add_action( 'vpdl_render_settings_tab_projects', 'vpdl_render_tab_projects_content' );