<?php
/**
 * Global Header Template: VPDL.
 *
 * Streamlined Clean Navigation:
 * - Dynamic WordPress Menus (Desktop & Mobile)
 * - Topbar with essential contact & hours
 * - Fixed scroll-pinned header engine
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_phone_display = '+44 (0) 3333 44 5807';
$vpdl_phone_link    = 'tel:+443333445807';
$vpdl_email         = 'vpdl.uk@gmail.com';
$vpdl_hours         = __( 'Mon–Fri · 08:30–17:30 GMT', 'vpdl-theme' );
$vpdl_calc_url      = home_url( '/quote-calculator' );
$vpdl_portal_url    = function_exists( 'vpdl_get_client_portal_url' ) ? vpdl_get_client_portal_url() : home_url( '/client-portal' );
$vpdl_logo_fallback = get_template_directory_uri() . '/assets/img/logo.png';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<a class="vpdl-skip-link screen-reader-text" href="#vpdl-primary">
		<?php esc_html_e( 'Skip to content', 'vpdl-theme' ); ?>
	</a>

	<!-- MASTER FIXED HEADER -->
	<div class="vpdl-site-header-master" id="vpdlSiteHeaderMaster">

		<!-- TOPBAR -->
		<aside class="vpdl-topbar" aria-label="<?php esc_attr_e( 'Contact Information', 'vpdl-theme' ); ?>">
			<div class="vpdl-container vpdl-topbar-wrapper">
				<div class="vpdl-topbar-contact">
					<a href="<?php echo esc_url( $vpdl_phone_link ); ?>">
						<span><?php esc_html_e( 'DIRECT', 'vpdl-theme' ); ?></span> <?php echo esc_html( $vpdl_phone_display ); ?>
					</a>
					<a href="<?php echo esc_url( 'mailto:' . antispambot( $vpdl_email ) ); ?>">
						<span><?php esc_html_e( 'EMAIL', 'vpdl-theme' ); ?></span> <?php echo esc_html( antispambot( $vpdl_email ) ); ?>
					</a>
					<span class="vpdl-topbar-hours"><?php echo esc_html( $vpdl_hours ); ?></span>
				</div>
			</div>
		</aside>

		<!-- NAVIGATION DOCK: DYNAMIC MENU -->
		<header class="vpdl-nav-dock">
			<div class="vpdl-container">
				<div class="vpdl-nav-dock-inner">
					<!-- Logo acts as Home -->
					<?php if ( has_custom_logo() ) : ?>
						<div class="vpdl-brand-mark">
							<?php the_custom_logo(); ?>
						</div>
					<?php else : ?>
						<a class="vpdl-brand-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'VPDL Homepage', 'vpdl-theme' ); ?>">
							<img
								src="<?php echo esc_url( $vpdl_logo_fallback ); ?>"
								alt="<?php esc_attr_e( 'VPDL - Volume Planning and Developments', 'vpdl-theme' ); ?>"
								width="180"
								height="54"
								fetchpriority="high"
								decoding="async"
							>
						</a>
					<?php endif; ?>

					<!-- Dynamic Desktop Navigation -->
					<nav class="vpdl-nav-menu" aria-label="<?php esc_attr_e( 'Main Navigation', 'vpdl-theme' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'vpdl-theme-primary-menu',
								'container'      => false,
								'menu_class'     => 'vpdl-nav-menu-list',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>

					<!-- Portal / Dashboard, 60-Second Calculator Action Button & Mobile Toggle -->
					<div class="vpdl-header-actions">
						<a class="vpdl-btn-ghost-dark" href="<?php echo esc_url( $vpdl_portal_url ); ?>">
							<span><?php echo is_user_logged_in() ? esc_html__( 'Dashboard', 'vpdl-theme' ) : esc_html__( 'Client Login', 'vpdl-theme' ); ?></span>
						</a>

						<a class="vpdl-btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_url ); ?>">
							<span><?php esc_html_e( 'Calculate in 60s', 'vpdl-theme' ); ?></span>
							<span class="vpdl-calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
							<i aria-hidden="true">↗</i>
						</a>

						<button
							type="button"
							class="vpdl-mobile-menu-btn"
							id="vpdlMobileMenuOpen"
							aria-label="<?php esc_attr_e( 'Open mobile navigation menu', 'vpdl-theme' ); ?>"
							aria-controls="vpdlMobileDrawer"
							aria-expanded="false"
						>
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<line x1="3" y1="6" x2="21" y2="6"></line>
								<line x1="3" y1="12" x2="21" y2="12"></line>
								<line x1="3" y1="18" x2="21" y2="18"></line>
							</svg>
						</button>
					</div>
				</div>
			</div>
		</header>
	</div>

	<!-- MOBILE NAVIGATION DRAWER -->
	<div class="vpdl-mobile-drawer" id="vpdlMobileDrawer" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'vpdl-theme' ); ?>">
		<div class="vpdl-mobile-drawer-body">
			<div class="vpdl-mobile-drawer-header">
				<div class="vpdl-brand-mark">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<img
							class="vpdl-mobile-drawer-logo"
							src="<?php echo esc_url( $vpdl_logo_fallback ); ?>"
							alt="<?php esc_attr_e( 'VPDL', 'vpdl-theme' ); ?>"
							width="150"
							height="45"
							loading="lazy"
							decoding="async"
						>
					<?php endif; ?>
				</div>
				<button type="button" class="vpdl-mobile-drawer-close" id="vpdlMobileMenuClose" aria-label="<?php esc_attr_e( 'Close menu', 'vpdl-theme' ); ?>">&times;</button>
			</div>

			<!-- Dynamic Mobile Navigation -->
			<nav class="vpdl-mobile-drawer-nav" aria-label="<?php esc_attr_e( 'Mobile Navigation Menu', 'vpdl-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'vpdl-theme-mobile-menu',
						'container'      => false,
						'menu_class'     => 'vpdl-mobile-menu-list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>

			<div class="vpdl-mobile-drawer-footer">
				<a class="vpdl-btn-ghost-dark vpdl-w-100" href="<?php echo esc_url( $vpdl_portal_url ); ?>">
					<span><?php echo is_user_logged_in() ? esc_html__( 'My Account / Dashboard', 'vpdl-theme' ) : esc_html__( 'Client Login / Sign Up', 'vpdl-theme' ); ?></span>
				</a>
				<a class="vpdl-btn-calc-fast" href="<?php echo esc_url( $vpdl_calc_url ); ?>">
					<span><?php esc_html_e( 'Calculate in 60s', 'vpdl-theme' ); ?></span>
					<span class="vpdl-calc-pill-time"><?php esc_html_e( 'Free', 'vpdl-theme' ); ?></span>
					<i aria-hidden="true">↗</i>
				</a>
				<a class="vpdl-mobile-drawer-phone" href="<?php echo esc_url( $vpdl_phone_link ); ?>">
					<?php
					/* translators: %s: telephone number */
					printf( esc_html__( 'Direct: %s', 'vpdl-theme' ), esc_html( $vpdl_phone_display ) );
					?>
				</a>
			</div>
		</div>
	</div>