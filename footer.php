<?php
/**
 * Global Footer Template: VPDL (Monochrome / Architectural Edition).
 *
 * Monochrome theme:
 * - Pure architectural black, graphite & white
 * - Dynamic WordPress Menus (Explore, Disciplines & Legal)
 * - Direct WhatsApp, phone, email, and office details
 *
 * @package VPDL_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$vpdl_phone_display = '+44 (0) 3333 44 5807';
$vpdl_phone_link    = 'tel:+443333445807';
$vpdl_wa_number     = '443333445807';
$vpdl_wa_text       = __( 'Hello VPDL team, I would like to discuss a project.', 'vpdl-theme' );
$vpdl_wa_cta_url    = add_query_arg(
	array(
		'text' => $vpdl_wa_text,
	),
	'https://wa.me/' . $vpdl_wa_number
);
$vpdl_wa_direct_url = 'https://wa.me/' . $vpdl_wa_number;
$vpdl_email         = 'vpdl.uk@gmail.com';
$vpdl_office_addr   = __( 'ESL Office 256B, 182-184 High Street North, London, E6 2JA', 'vpdl-theme' );
$vpdl_hours         = __( 'Mon–Fri · 08:30–17:30 GMT', 'vpdl-theme' );
$vpdl_logo_url      = get_template_directory_uri() . '/assets/img/logo.png';
?>
	<!-- FOOTER (MONOCHROME ARCHITECTURAL SYSTEM) -->
	<footer class="vpdl-footer-terminal" id="vpdlContactFooter">
		<div class="vpdl-container">

			<!-- Pre-Footer Call to Action (Monochrome Overlay) -->
			<div class="vpdl-footer-terminal-cta" data-reveal>
				<div>
					<h2><?php echo wp_kses( __( 'LET’S BUILD<br>WHAT’S NEXT.', 'vpdl-theme' ), array( 'br' => array() ) ); ?></h2>
					<p><?php esc_html_e( 'Tell us about your project and we’ll help you understand the next step — from planning and design through to structural calculations and construction delivery.', 'vpdl-theme' ); ?></p>
				</div>
				<div class="vpdl-footer-cta-deck">
					<!-- Monochrome WhatsApp Link -->
					<a class="vpdl-btn-whatsapp-mono" href="<?php echo esc_url( $vpdl_wa_cta_url ); ?>" target="_blank" rel="noopener noreferrer">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.59c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.71 4.3 3.8 2.53 1.09 2.53.73 2.99.69.45-.04 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.17-.48-.29z"/></svg>
						<span><?php esc_html_e( 'WhatsApp: +44 3333 445 807', 'vpdl-theme' ); ?></span>
					</a>
					<!-- Direct Telephone Call Link -->
					<a class="vpdl-btn-ghost-mono" href="<?php echo esc_url( $vpdl_phone_link ); ?>">
						<span><?php esc_html_e( 'Call Desk', 'vpdl-theme' ); ?></span>
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
					</a>
				</div>
			</div>

			<!-- Main Footer Multi-Column Grid -->
			<div class="vpdl-footer-matrix">
				<!-- Brand Summary & Social Profiles -->
				<div class="vpdl-footer-col">
					<div class="vpdl-brand-mark-badge">
						<img
							src="<?php echo esc_url( $vpdl_logo_url ); ?>"
							alt="<?php esc_attr_e( 'VPDL - Volume Planning and Developments Limited', 'vpdl-theme' ); ?>"
							width="160"
							height="48"
							loading="lazy"
							decoding="async"
						>
					</div>
					<p class="vpdl-brand-summary-text"><?php esc_html_e( 'Volume Planning and Developments Limited provides comprehensive civil, structural, planning, and property development consultancy across the UK.', 'vpdl-theme' ); ?></p>

					<div class="vpdl-footer-socials">
						<a class="vpdl-footer-social-btn" href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'VPDL LinkedIn', 'vpdl-theme' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
						</a>
						<a class="vpdl-footer-social-btn" href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'VPDL Facebook', 'vpdl-theme' ); ?>">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 8h-3v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.595 0 9 1.582 9 4.615V8z"/></svg>
						</a>
					</div>
				</div>

				<!-- Dynamic Explore Navigation -->
				<div class="vpdl-footer-col">
					<h4><?php esc_html_e( 'Explore', 'vpdl-theme' ); ?></h4>
					<nav class="vpdl-footer-nav" aria-label="<?php esc_attr_e( 'Footer Explore Navigation', 'vpdl-theme' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'vpdl-theme-footer-explore',
								'container'      => false,
								'menu_class'     => 'vpdl-footer-nav-list vpdl-footer-nav-explore',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				</div>

				<!-- Dynamic Services Navigation -->
				<div class="vpdl-footer-col">
					<h4><?php esc_html_e( 'Disciplines', 'vpdl-theme' ); ?></h4>
					<nav class="vpdl-footer-nav" aria-label="<?php esc_attr_e( 'Footer Disciplines Navigation', 'vpdl-theme' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'vpdl-theme-footer-services',
								'container'      => false,
								'menu_class'     => 'vpdl-footer-nav-list vpdl-footer-nav-services',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				</div>

				<!-- Contact & Operations Information -->
				<div class="vpdl-footer-col">
					<h4><?php esc_html_e( 'Contact & Operations', 'vpdl-theme' ); ?></h4>
					<div class="vpdl-footer-contact-stack">
						<div class="vpdl-contact-item">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
							<div>
								<strong class="vpdl-contact-subhead"><?php esc_html_e( 'Direct Line', 'vpdl-theme' ); ?></strong>
								<a href="<?php echo esc_url( $vpdl_phone_link ); ?>"><?php echo esc_html( $vpdl_phone_display ); ?></a>
							</div>
						</div>

						<div class="vpdl-contact-item">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.59c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.71 4.3 3.8 2.53 1.09 2.53.73 2.99.69.45-.04 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.17-.48-.29z"/></svg>
							<div>
								<strong class="vpdl-contact-subhead"><?php esc_html_e( 'WhatsApp Direct', 'vpdl-theme' ); ?></strong>
								<a href="<?php echo esc_url( $vpdl_wa_direct_url ); ?>" target="_blank" rel="noopener noreferrer">+44 3333 445 807</a>
							</div>
						</div>

						<div class="vpdl-contact-item">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
							<div>
								<strong class="vpdl-contact-subhead"><?php esc_html_e( 'Email Desk', 'vpdl-theme' ); ?></strong>
								<a href="<?php echo esc_url( 'mailto:' . antispambot( $vpdl_email ) ); ?>"><?php echo esc_html( antispambot( $vpdl_email ) ); ?></a>
							</div>
						</div>

						<div class="vpdl-contact-item">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
							<div>
								<strong class="vpdl-contact-subhead"><?php esc_html_e( 'London Office', 'vpdl-theme' ); ?></strong>
								<address class="vpdl-office-address"><p><?php echo esc_html( $vpdl_office_addr ); ?></p></address>
							</div>
						</div>

						<div class="vpdl-contact-item">
							<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
							<div>
								<strong class="vpdl-contact-subhead"><?php esc_html_e( 'Hours', 'vpdl-theme' ); ?></strong>
								<p><?php echo esc_html( $vpdl_hours ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Statutory UK Compliance Basement & Dynamic Legal Menu -->
			<div class="vpdl-footer-basement">
				<div class="vpdl-basement-legal">
					<?php
					printf(
						/* translators: %s: current year */
						esc_html__( '© %s VOLUME PLANNING AND DEVELOPMENTS LIMITED. Registered in England & Wales (Company No: 08456916). In market since 2013.', 'vpdl-theme' ),
						esc_html( gmdate( 'Y' ) )
					);
					?>
				</div>
				<nav class="vpdl-basement-links" aria-label="<?php esc_attr_e( 'Footer Legal Navigation', 'vpdl-theme' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'vpdl-theme-footer-legal',
							'container'      => false,
							'menu_class'     => 'vpdl-basement-links-list',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>