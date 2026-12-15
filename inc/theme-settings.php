<?php
/**
 * VPDL Theme Settings Shell & Tab Loader.
 *
 * Includes each self-contained tab file from inc/settings/ and renders
 * the left-column vertical settings layout for VPDL.
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Return settings tabs metadata in display order.
 *
 * @return array<string, array<string, string>>
 */
function vpdl_get_settings_tabs() {
	return array(
		'header'     => array(
			'label' => 'Header',
			'file'  => 'tab-header.php',
		),
		'footer'     => array(
			'label' => 'Footer',
			'file'  => 'tab-footer.php',
		),
		'practice'   => array(
			'label' => 'Practice',
			'file'  => 'tab-practice.php',
		),
		'about'      => array(
			'label' => 'About',
			'file'  => 'tab-about.php',
		),
		'guidelines' => array(
			'label' => 'Guidelines',
			'file'  => 'tab-guidelines.php',
		),
		'projects'   => array(
			'label' => 'Projects',
			'file'  => 'tab-projects.php',
		),
		'services'   => array(
			'label' => 'Services',
			'file'  => 'tab-services.php',
		),
		'careers'    => array(
			'label' => 'Careers',
			'file'  => 'tab-careers.php',
		),
		'contact'    => array(
			'label' => 'Contact Us',
			'file'  => 'tab-contact.php',
		),
		'quotes'     => array(
			'label' => 'Quotes',
			'file'  => 'tab-quotes.php',
		),
	);
}

/**
 * Include all individual settings tab files from inc/settings/.
 *
 * @return void
 */
function vpdl_include_settings_tab_files() {
	static $included = false;
	if ( $included ) { 	return; }$included = true;

	$dir = trailingslashit( get_template_directory() ) . 'inc/settings/';
	foreach ( vpdl_get_settings_tabs() as $tab ) {$path = $dir .$tab['file'];
		if ( file_exists( $path ) ) {
			require_once $path;
		}
	}
}
vpdl_include_settings_tab_files();

if ( ! function_exists( 'vpdl_get_client_portal_url' ) ) {
	/**
	 * Retrieve the Client Portal URL.
	 *
	 * @return string
	 */
	function vpdl_get_client_portal_url() {
		$saved = get_option( 'vpdl_client_portal_url', '' );
		if ( is_string( $saved ) && '' !== trim($saved ) ) {
			return esc_url_raw( $saved );
		}
		return esc_url_raw( home_url( '/client-portal' ) );
	}
}

if ( ! function_exists( 'vpdl_get_company_logo_url' ) ) {
	/**
	 * Retrieve the company logo URL from custom logo, theme option, or fallback asset.
	 *
	 * @return string
	 */
	function vpdl_get_company_logo_url() {
		$custom_url = (string) get_option( 'vpdl_logo_url', '' );
		if ( '' !== trim( $custom_url ) ) {
			return esc_url_raw( $custom_url );
		}

		$custom_logo_id = (int) get_theme_mod( 'custom_logo', 0 );
		if ( $custom_logo_id > 0 ) {
			$logo_src = wp_get_attachment_image_url($custom_logo_id, 'full' );
			if ( is_string( $logo_src ) && '' !==$logo_src ) {
				return esc_url_raw( $logo_src );
			}
		}

		return esc_url_raw( get_template_directory_uri() . '/assets/img/logo.png' );
	}
}

/**
 * Add VPDL Settings top-level admin menu right before Appearance (60).
 *
 * @return void
 */
function vpdl_add_theme_settings_menu() {
	add_menu_page(
		__( 'VPDL Settings', 'vpdl-theme' ),
		__( 'VPDL Settings', 'vpdl-theme' ),
		'manage_options',
		'vpdl-theme-settings',
		'vpdl_render_theme_settings_page',
		'dashicons-admin-generic',
		59
	);
}
add_action( 'admin_menu', 'vpdl_add_theme_settings_menu' );

/**
 * Enqueue clean styles for the VPDL left-sidebar settings screen.
 *
 * @param string $hook_suffix Current admin hook suffix.
 * @return void
 */
function vpdl_enqueue_settings_admin_styles( $hook_suffix ) {
	if ( 'toplevel_page_vpdl-theme-settings' !== $hook_suffix ) {
		return;
	}

	$css = '
		.vpdl-settings-wrap {
			max-width: 1220px;
			margin: 20px 20px 30px 0;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
		}
		.vpdl-settings-hero {
			background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
			color: #ffffff;
			padding: 24px 28px;
			border-radius: 14px;
			margin-bottom: 18px;
			box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
			border-left: 5px solid #e11d2a;
		}
		.vpdl-settings-hero h1 {
			color: #ffffff;
			font-size: 22px;
			font-weight: 700;
			margin: 0 0 6px 0;
			padding: 0;
		}
		.vpdl-settings-hero p {
			color: #cbd5e1;
			margin: 0;
			font-size: 13.5px;
		}
		.vpdl-settings-layout {
			display: grid;
			grid-template-columns: 240px minmax(0, 1fr);
			gap: 20px;
			align-items: start;
		}
		.vpdl-settings-nav {
			display: flex;
			flex-direction: column;
			gap: 6px;
			padding: 12px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
			position: sticky;
			top: 46px;
		}
		.vpdl-settings-nav-item {
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 10px 14px;
			border-radius: 9px;
			text-decoration: none;
			font-size: 13.5px;
			font-weight: 600;
			color: #334155;
			background: #f8fafc;
			border: 1px solid transparent;
			transition: all 0.15s ease;
		}
		.vpdl-settings-nav-item:hover {
			color: #0f172a;
			background: #f1f5f9;
			border-color: #cbd5e1;
		}
		.vpdl-settings-nav-item.vpdl-is-active {
			color: #ffffff;
			background: #0f172a;
			border-color: #0f172a;
			border-left: 4px solid #e11d2a;
		}
		.vpdl-settings-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 24px 28px;
			box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
		}
		.vpdl-settings-card-head {
			border-bottom: 1px solid #e2e8f0;
			padding-bottom: 14px;
			margin-bottom: 18px;
		}
		.vpdl-settings-card-head h2 {
			margin: 0 0 4px 0;
			font-size: 18px;
			font-weight: 700;
			color: #0f172a;
		}
		.vpdl-settings-card-head p {
			margin: 0;
			font-size: 13px;
			color: #64748b;
		}
		.vpdl-settings-card .form-table th {
			width: 240px;
			padding: 14px 16px 14px 0;
			font-weight: 600;
			color: #1e293b;
		}
		.vpdl-settings-card .form-table td {
			padding: 12px 0;
		}
		.vpdl-settings-card input[type="text"],
		.vpdl-settings-card input[type="email"],
		.vpdl-settings-card input[type="url"],
		.vpdl-settings-card textarea {
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			padding: 8px 12px;
			background: #f8fafc;
			color: #0f172a;
		}
		.vpdl-settings-card input:focus,
		.vpdl-settings-card textarea:focus {
			background: #ffffff;
			border-color: #e11d2a;
			box-shadow: 0 0 0 2px rgba(225, 29, 42, 0.14);
			outline: none;
		}
		.vpdl-settings-submit-bar {
			margin-top: 20px;
			padding-top: 16px;
			border-top: 1px solid #e2e8f0;
			display: flex;
			justify-content: flex-end;
		}
		.vpdl-settings-submit-bar .button-primary {
			background: #e11d2a;
			border-color: #e11d2a;
			padding: 6px 22px;
			font-size: 13.5px;
			font-weight: 600;
			border-radius: 8px;
		}
		.vpdl-settings-submit-bar .button-primary:hover,
		.vpdl-settings-submit-bar .button-primary:focus {
			background: #be123c;
			border-color: #be123c;
		}
		@media (max-width: 860px) {
			.vpdl-settings-layout {
				grid-template-columns: 1fr;
			}
			.vpdl-settings-nav {
				position: static;
			}
		}
	';

	wp_register_style( 'vpdl-admin-settings-style', false, array(), '1.0.0' );
	wp_enqueue_style( 'vpdl-admin-settings-style' );
	wp_add_inline_style( 'vpdl-admin-settings-style', $css );
}
add_action( 'admin_enqueue_scripts', 'vpdl_enqueue_settings_admin_styles' );

/**
 * Render the active tab's own self-contained content inside the VPDL settings layout.
 *
 * @return void
 */
function vpdl_render_theme_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs       = vpdl_get_settings_tabs();$active_tab = isset( $_GET['vpdl_tab'] ) ? sanitize_key( wp_unslash( $_GET['vpdl_tab'] ) ) : 'header';
	if ( ! isset( $tabs[ $active_tab ] ) ) {$active_tab = 'header';
	}

	$base_url = admin_url( 'admin.php?page=vpdl-theme-settings' );
	?>
	<div class="wrap vpdl-settings-wrap" id="vpdlSettingsWrap">
		<div class="vpdl-settings-hero" id="vpdlSettingsHero">
			<h1><?php esc_html_e( 'VPDL Theme Settings', 'vpdl-theme' ); ?></h1>
			<p><?php esc_html_e( 'Manage section settings for Volume Planning & Developments Ltd.', 'vpdl-theme' ); ?></p>
		</div>

		<?php settings_errors( 'vpdl_theme_settings_group' ); ?>

		<div class="vpdl-settings-layout" id="vpdlSettingsLayout">
			<nav class="vpdl-settings-nav" id="vpdlSettingsNav" aria-label="<?php esc_attr_e( 'VPDL Settings Sections', 'vpdl-theme' ); ?>">
				<?php foreach ( $tabs as $tab_key =>$tab_meta ) : ?>
					<?php $is_active = ( $tab_key ===$active_tab ); ?>
					<a
						href="<?php echo esc_url( add_query_arg( 'vpdl_tab', $tab_key,$base_url ) ); ?>"
						class="vpdl-settings-nav-item <?php echo $is_active ? 'vpdl-is-active' : ''; ?>"
						id="vpdlTabLink-<?php echo esc_attr( $tab_key ); ?>"
					>
						<span><?php echo esc_html( $tab_meta['label'] ); ?></span>
						<span aria-hidden="true">&rsaquo;</span>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="vpdl-settings-panel-col" id="vpdlSettingsPanelCol">
				<?php do_action( 'vpdl_render_settings_tab_' . $active_tab ); ?>
			</div>
		</div>
	</div>
	<?php
}